<?php
// Priority Sliders Tiebreaker (included by smart-decision.php)
$tiedChoices = $_SESSION['smart_decision']['tied_choices'] ?? [];
$factors = $_SESSION['smart_decision']['factors'] ?? ['Practicality', 'Personal satisfaction', 'Long-term impact'];
$choices = $_SESSION['smart_decision']['choices'] ?? [];
$context = $_SESSION['smart_decision']['context'] ?? '';

if (empty($tiedChoices)) {
    header('Location: smart-decision.php?stage=choices');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['slider_submit'])) {
    $sliderValues = $_POST['sliders'] ?? [];
    
    // Build prompt for AI
    $priorityText = '';
    foreach ($factors as $i => $factor) {
        $val = intval($sliderValues[$i] ?? 3);
        $label = ['Doesn\'t matter', 'Slightly important', 'Neutral', 'Important', 'Very important'][$val - 1] ?? 'Neutral';
        $priorityText .= "- $factor: $val/5 ($label)\n";
    }

    $tiedList = implode(', ', $tiedChoices);

    try {
        $messages = [
            [
                'role' => 'system',
                'content' => 'You are a decision analysis engine. Based on the user\'s priority weights and the tied choices, determine which choice best aligns with their priorities. Return ONLY valid JSON: {"winner": "exact choice name", "explanation": "2-3 sentence explanation"}'
            ],
            [
                'role' => 'user',
                'content' => "Tied choices: $tiedList\nContext: $context\n\nUser priority ratings:\n$priorityText\n\nWhich tied choice best aligns with these priorities? The winner MUST be one of: $tiedList"
            ]
        ];

        $response = call_groq_api($messages, true);
        $parsed = json_decode($response, true);
        
        $winner = $parsed['winner'] ?? $tiedChoices[0];
        $explanation = $parsed['explanation'] ?? "Based on your priority weights, $winner aligns best with what matters most to you.";
        
        // Validate winner is actually one of the tied choices
        if (!in_array($winner, $tiedChoices)) {
            $winner = $tiedChoices[0];
        }
    } catch (Exception $e) {
        // Fallback: pick the first tied choice
        $winner = $tiedChoices[0];
        $explanation = "Based on your priority ratings, $winner appears to align best with your stated priorities. (AI analysis was unavailable.)";
    }

    $_SESSION['smart_decision']['result'] = $winner;
    $_SESSION['smart_decision']['explanation'] = $explanation;
    $_SESSION['smart_decision']['tiebreaker_method'] = 'Priority Sliders';

    header('Location: smart-decision.php?stage=result');
    exit;
}
?>

<div class="header-stage">
    <h1 class="stage-title">Priority Sliders</h1>
    <span class="badge-stage">Tiebreaker — Logical</span>
</div>

<p style="color: var(--text-muted); font-weight: 500; margin-bottom: 25px; font-size: 15px;">
    Rate how much each factor matters to you. We'll re-score the tied choices based on your priorities.
</p>

<form method="POST" action="smart-decision.php?stage=sliders">
    <input type="hidden" name="slider_submit" value="1">
    
    <?php foreach ($factors as $i => $factor): ?>
    <div class="card" style="padding: 22px 25px; margin-bottom: 18px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span style="font-family: var(--font-display); font-weight: 900; font-size: 15px;">
                <?php echo htmlspecialchars($factor); ?>
            </span>
            <span id="label-<?php echo $i; ?>" style="
                font-family: var(--font-display);
                font-weight: 800;
                font-size: 12px;
                text-transform: uppercase;
                background: var(--color-gray);
                padding: 4px 10px;
                border-radius: 6px;
                border: 1px solid var(--text-dark);
            ">Neutral</span>
        </div>
        <input type="range" name="sliders[<?php echo $i; ?>]" min="1" max="5" value="3"
               class="neo-slider" data-index="<?php echo $i; ?>"
               style="width: 100%; height: 12px; cursor: pointer;">
        <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--text-muted); font-weight: 600; margin-top: 5px;">
            <span>Doesn't matter</span>
            <span>Very important</span>
        </div>
    </div>
    <?php endforeach; ?>

    <button type="submit" class="btn btn-smart" style="width: 100%; padding: 15px; font-size: 1.1rem; margin-top: 10px;">
        Find My Answer &rarr;
    </button>
</form>

<style>
    .neo-slider {
        -webkit-appearance: none;
        appearance: none;
        background: var(--color-gray);
        border: 2px solid var(--text-dark);
        border-radius: 6px;
        outline: none;
    }
    .neo-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 26px;
        height: 26px;
        background: var(--color-smart);
        border: 3px solid var(--text-dark);
        border-radius: 6px;
        cursor: pointer;
        box-shadow: 2px 2px 0px var(--text-dark);
    }
    .neo-slider::-moz-range-thumb {
        width: 26px;
        height: 26px;
        background: var(--color-smart);
        border: 3px solid var(--text-dark);
        border-radius: 6px;
        cursor: pointer;
        box-shadow: 2px 2px 0px var(--text-dark);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const labels = ["Doesn't matter", "Slightly important", "Neutral", "Important", "Very important"];
    const colors = ['#fecaca', '#fed7aa', '#d6d3d1', '#c4b5fd', '#a855f7'];
    const textColors = ['#9f1239', '#9a3412', '#57534e', '#5b21b6', '#ffffff'];

    document.querySelectorAll('.neo-slider').forEach(slider => {
        slider.addEventListener('input', function() {
            const idx = this.dataset.index;
            const val = parseInt(this.value);
            const label = document.getElementById('label-' + idx);
            label.textContent = labels[val - 1];
            label.style.background = colors[val - 1];
            label.style.color = textColors[val - 1];
        });
    });
});
</script>
