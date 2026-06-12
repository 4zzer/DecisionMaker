<?php
// Tiebreaker Picker — shown when scores are tied (included by smart-decision.php)
$scores = $_SESSION['smart_decision']['scores'] ?? [];
$tiedChoices = $_SESSION['smart_decision']['tied_choices'] ?? [];

if (empty($tiedChoices)) {
    header('Location: smart-decision.php?stage=choices');
    exit;
}
?>

<div class="header-stage">
    <h1 class="stage-title">It's Too Close</h1>
    <span class="badge-stage">Stage 2 — Tiebreaker</span>
</div>

<!-- Amber Tie Banner -->
<div style="
    background: #fef3c7;
    border: var(--border-thick);
    border-left: 10px solid var(--color-warning);
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: var(--shadow-flat-sm);
">
    <div style="font-family: var(--font-display); font-weight: 900; font-size: 1.2rem; margin-bottom: 5px;">
        ⚖️ It's too close to call
    </div>
    <p style="color: var(--text-muted); font-weight: 500; font-size: 14px;">
        Two or more choices are neck and neck. Pick a method below to settle this.
    </p>
</div>

<!-- Tied Choice Pills + Scores -->
<div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px;">
    <?php foreach ($tiedChoices as $choice): ?>
    <div style="
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 14px;
        background: var(--bg-card);
        border: var(--border-thick);
        padding: 10px 18px;
        border-radius: 10px;
        box-shadow: var(--shadow-flat-sm);
        display: flex;
        align-items: center;
        gap: 10px;
    ">
        <span><?php echo htmlspecialchars($choice); ?></span>
        <span style="
            background: var(--color-warning);
            color: #fff;
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 6px;
        "><?php echo $scores[$choice] ?? 0; ?>pts</span>
    </div>
    <?php endforeach; ?>
</div>

<!-- Method Picker -->
<div style="font-family: var(--font-display); font-weight: 900; font-size: 1.1rem; margin-bottom: 20px;">
    How do you want to decide?
</div>

<div id="method-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px; margin-bottom: 30px;">
    <!-- Method 1: Priority Sliders -->
    <div class="method-card" data-method="sliders" style="
        background: var(--bg-card);
        border: var(--border-thick);
        border-radius: 14px;
        padding: 22px;
        cursor: pointer;
        transition: all 0.12s ease;
        box-shadow: var(--shadow-flat-sm);
    ">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
            <span style="font-size: 28px;">🎚️</span>
            <span style="font-family: var(--font-display); font-weight: 900; font-size: 1rem;">Priority Sliders</span>
        </div>
        <p style="color: var(--text-muted); font-size: 13px; font-weight: 500; line-height: 1.5;">
            Rate how much each decision factor matters to you. AI re-scores based on your priorities.
        </p>
        <span style="font-family: var(--font-display); font-size: 11px; font-weight: 800; color: var(--color-smart); text-transform: uppercase; margin-top: 8px; display: inline-block;">Logical</span>
    </div>

    <!-- Method 2: Gut Feeling -->
    <div class="method-card" data-method="gut" style="
        background: var(--bg-card);
        border: var(--border-thick);
        border-radius: 14px;
        padding: 22px;
        cursor: pointer;
        transition: all 0.12s ease;
        box-shadow: var(--shadow-flat-sm);
    ">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
            <span style="font-size: 28px;">💡</span>
            <span style="font-family: var(--font-display); font-weight: 900; font-size: 1rem;">Gut Feeling</span>
        </div>
        <p style="color: var(--text-muted); font-size: 13px; font-weight: 500; line-height: 1.5;">
            Don't overthink it. Just pick the one that feels right. Pure instinct.
        </p>
        <span style="font-family: var(--font-display); font-size: 11px; font-weight: 800; color: var(--color-pink); text-transform: uppercase; margin-top: 8px; display: inline-block;">Instinct</span>
    </div>

    <!-- Method 3: Quick Pros & Cons -->
    <div class="method-card" data-method="proscons" style="
        background: var(--bg-card);
        border: var(--border-thick);
        border-radius: 14px;
        padding: 22px;
        cursor: pointer;
        transition: all 0.12s ease;
        box-shadow: var(--shadow-flat-sm);
    ">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
            <span style="font-size: 28px;">📝</span>
            <span style="font-family: var(--font-display); font-weight: 900; font-size: 1rem;">Quick Pros & Cons</span>
        </div>
        <p style="color: var(--text-muted); font-size: 13px; font-weight: 500; line-height: 1.5;">
            Write one pro and one con for each tied choice. AI weighs them to pick the strongest.
        </p>
        <span style="font-family: var(--font-display); font-size: 11px; font-weight: 800; color: var(--color-utility); text-transform: uppercase; margin-top: 8px; display: inline-block;">Deeper</span>
    </div>

    <!-- Method 4: Leave It to Chance -->
    <div class="method-card" data-method="chance" style="
        background: var(--bg-card);
        border: var(--border-thick);
        border-radius: 14px;
        padding: 22px;
        cursor: pointer;
        transition: all 0.12s ease;
        box-shadow: var(--shadow-flat-sm);
    ">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
            <span style="font-size: 28px;">🎰</span>
            <span style="font-family: var(--font-display); font-weight: 900; font-size: 1rem;">Leave It to Chance</span>
        </div>
        <p style="color: var(--text-muted); font-size: 13px; font-weight: 500; line-height: 1.5;">
            Spin the wheel with only the tied options. Let fate decide.
        </p>
        <span style="font-family: var(--font-display); font-size: 11px; font-weight: 800; color: var(--color-rapid); text-transform: uppercase; margin-top: 8px; display: inline-block;">Random</span>
    </div>
</div>

<!-- Action Button -->
<a href="#" id="go-btn" class="btn btn-smart" style="
    width: 100%;
    text-align: center;
    padding: 15px;
    font-size: 1.1rem;
    opacity: 0.5;
    pointer-events: none;
">
    Let's Do It &rarr;
</a>

<style>
    .method-card:hover {
        transform: translate(-3px, -3px);
        box-shadow: 8px 8px 0px var(--text-dark);
    }
    .method-card.selected {
        border-color: var(--color-smart);
        box-shadow: 8px 8px 0px var(--color-smart);
        transform: translate(-3px, -3px);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.method-card');
    const goBtn = document.getElementById('go-btn');
    let selectedMethod = null;

    cards.forEach(card => {
        card.addEventListener('click', function() {
            // Deselect all
            cards.forEach(c => c.classList.remove('selected'));
            // Select this one
            this.classList.add('selected');
            selectedMethod = this.dataset.method;

            // Enable button
            goBtn.style.opacity = '1';
            goBtn.style.pointerEvents = 'auto';
            goBtn.href = `smart-decision.php?stage=${selectedMethod}`;
        });
    });
});
</script>
