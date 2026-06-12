<?php
// Gut Feeling Tiebreaker (included by smart-decision.php)
$tiedChoices = $_SESSION['smart_decision']['tied_choices'] ?? [];

if (empty($tiedChoices)) {
    header('Location: smart-decision.php?stage=choices');
    exit;
}

// Handle selection via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gut_choice'])) {
    $selected = $_POST['gut_choice'];
    
    if (in_array($selected, $tiedChoices)) {
        $_SESSION['smart_decision']['result'] = $selected;
        $_SESSION['smart_decision']['explanation'] = "You chose \"$selected\" on pure instinct — sometimes your gut knows best. When the data says it's a toss-up, trusting your intuition is a perfectly valid way to decide.";
        $_SESSION['smart_decision']['tiebreaker_method'] = 'Gut Feeling';
        
        header('Location: smart-decision.php?stage=result');
        exit;
    }
}

$icons = ['🔵', '🟣', '🟠', '🟢', '🔴', '🟡'];
?>

<div class="header-stage">
    <h1 class="stage-title">Gut Feeling</h1>
    <span class="badge-stage">Tiebreaker — Instinct</span>
</div>

<div class="card" style="text-align: center; padding: 40px 30px;">
    <p style="font-family: var(--font-display); font-weight: 900; font-size: 1.3rem; margin-bottom: 8px;">
        Don't overthink it.
    </p>
    <p style="color: var(--text-muted); font-weight: 500; margin-bottom: 35px; font-size: 15px;">
        Just pick the one that feels right.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px;">
        <?php foreach ($tiedChoices as $i => $choice): ?>
        <form method="POST" action="smart-decision.php?stage=gut" style="display: contents;">
            <input type="hidden" name="gut_choice" value="<?php echo htmlspecialchars($choice); ?>">
            <button type="submit" class="gut-card" style="
                background: var(--bg-card);
                border: var(--border-thick);
                border-radius: 16px;
                padding: 35px 20px;
                cursor: pointer;
                transition: all 0.12s ease;
                box-shadow: var(--shadow-flat-md);
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 15px;
                font-family: inherit;
            ">
                <span style="font-size: 48px;"><?php echo $icons[$i % count($icons)]; ?></span>
                <span style="font-family: var(--font-display); font-weight: 900; font-size: 1.2rem;">
                    <?php echo htmlspecialchars($choice); ?>
                </span>
            </button>
        </form>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .gut-card:hover {
        transform: translate(-5px, -5px);
        box-shadow: 16px 16px 0px var(--text-dark);
        background: #f3e8ff !important;
        border-color: var(--color-smart);
    }
    .gut-card:active {
        transform: translate(3px, 3px);
        box-shadow: 2px 2px 0px var(--text-dark);
    }
</style>
