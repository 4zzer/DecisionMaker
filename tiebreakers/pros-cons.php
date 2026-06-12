<?php
// Quick Pros & Cons Tiebreaker (included by smart-decision.php)
$tiedChoices = $_SESSION['smart_decision']['tied_choices'] ?? [];
$context = $_SESSION['smart_decision']['context'] ?? '';

if (empty($tiedChoices)) {
    header('Location: smart-decision.php?stage=choices');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proscons_submit'])) {
    $pros = $_POST['pros'] ?? [];
    $cons = $_POST['cons'] ?? [];

    // Build prompt
    $prosConsText = '';
    foreach ($tiedChoices as $i => $choice) {
        $pro = trim($pros[$i] ?? 'Not provided');
        $con = trim($cons[$i] ?? 'Not provided');
        $prosConsText .= "Choice: $choice\n  Pro: $pro\n  Con: $con\n\n";
    }

    $tiedList = implode(', ', $tiedChoices);

    try {
        $messages = [
            [
                'role' => 'system',
                'content' => 'You are a decision analysis engine. Based on the user\'s stated pros and cons for each tied choice, determine which choice has the stronger overall case. Return ONLY valid JSON: {"winner": "exact choice name", "explanation": "2-3 sentence explanation"}'
            ],
            [
                'role' => 'user',
                'content' => "Context: $context\n\nPros and Cons:\n$prosConsText\nWhich choice has the stronger case? The winner MUST be one of: $tiedList"
            ]
        ];

        $response = call_groq_api($messages, true);
        $parsed = json_decode($response, true);

        $winner = $parsed['winner'] ?? $tiedChoices[0];
        $explanation = $parsed['explanation'] ?? "Based on your pros and cons, $winner has the stronger overall case.";

        // Validate
        if (!in_array($winner, $tiedChoices)) {
            $winner = $tiedChoices[0];
        }
    } catch (Exception $e) {
        $winner = $tiedChoices[0];
        $explanation = "Based on your stated pros and cons, $winner appears to have the stronger case. (AI analysis was unavailable.)";
    }

    $_SESSION['smart_decision']['result'] = $winner;
    $_SESSION['smart_decision']['explanation'] = $explanation;
    $_SESSION['smart_decision']['tiebreaker_method'] = 'Quick Pros & Cons';

    header('Location: smart-decision.php?stage=result');
    exit;
}
?>

<div class="header-stage">
    <h1 class="stage-title">Pros & Cons</h1>
    <span class="badge-stage">Tiebreaker — Deeper</span>
</div>

<p style="color: var(--text-muted); font-weight: 500; margin-bottom: 25px; font-size: 15px;">
    Write one thing going for each choice, and one concern. The AI will weigh them up.
</p>

<form method="POST" action="smart-decision.php?stage=proscons">
    <input type="hidden" name="proscons_submit" value="1">

    <?php foreach ($tiedChoices as $i => $choice): ?>
    <div class="card" style="margin-bottom: 18px; border-left: 8px solid var(--color-smart);">
        <h3 style="font-family: var(--font-display); font-weight: 900; font-size: 1.1rem; margin-bottom: 18px;">
            <?php echo htmlspecialchars($choice); ?>
        </h3>

        <div style="display: flex; flex-direction: column; gap: 14px;">
            <!-- Pro -->
            <div>
                <label style="font-family: var(--font-display); font-weight: 800; font-size: 12px; text-transform: uppercase; color: #166534; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                    <span style="background: #dcfce7; padding: 2px 8px; border-radius: 4px; border: 1px solid #166534;">👍 PRO</span>
                    One thing going for it
                </label>
                <input type="text"
                       name="pros[<?php echo $i; ?>]"
                       placeholder="e.g. Better career growth"
                       required
                       style="width: 100%; padding: 12px; border: var(--border-thin); border-radius: 8px; font-family: var(--font-body); font-weight: 600; font-size: 14px; outline: none;">
            </div>

            <!-- Con -->
            <div>
                <label style="font-family: var(--font-display); font-weight: 800; font-size: 12px; text-transform: uppercase; color: #9f1239; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                    <span style="background: #ffe4e6; padding: 2px 8px; border-radius: 4px; border: 1px solid #9f1239;">👎 CON</span>
                    One concern
                </label>
                <input type="text"
                       name="cons[<?php echo $i; ?>]"
                       placeholder="e.g. Requires relocation"
                       required
                       style="width: 100%; padding: 12px; border: var(--border-thin); border-radius: 8px; font-family: var(--font-body); font-weight: 600; font-size: 14px; outline: none;">
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <button type="submit" class="btn btn-smart" style="width: 100%; padding: 15px; font-size: 1.1rem; margin-top: 10px;">
        Find My Answer &rarr;
    </button>
</form>
