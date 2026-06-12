<?php
// Result Screen — Clear winner or post-tiebreaker result (included by smart-decision.php)
$scores = $_SESSION['smart_decision']['scores'] ?? [];
$winner = $_SESSION['smart_decision']['result'] ?? null;
$explanation = $_SESSION['smart_decision']['explanation'] ?? '';
$choices = $_SESSION['smart_decision']['choices'] ?? [];
$tiebreakerMethod = $_SESSION['smart_decision']['tiebreaker_method'] ?? null;
$totalQuestions = count($_SESSION['smart_decision']['questions'] ?? []);

if (!$winner) {
    header('Location: smart-decision.php?stage=choices');
    exit;
}

// Handle "Save Decision" POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_decision'])) {
    try {
        $stmt = $pdo->prepare("INSERT INTO decisions (user_id, title, choices, questions, answers, tiebreaker_method, result, created_at) 
                               VALUES (:uid, :title, :choices, :questions, :answers, :tiebreaker, :result, NOW())");
        $stmt->execute([
            ':uid' => $_SESSION['user_id'],
            ':title' => 'Decision: ' . implode(' vs ', $choices),
            ':choices' => json_encode($choices),
            ':questions' => json_encode($_SESSION['smart_decision']['questions'] ?? []),
            ':answers' => json_encode($_SESSION['smart_decision']['answers'] ?? []),
            ':tiebreaker' => $tiebreakerMethod,
            ':result' => $winner
        ]);
        $_SESSION['decision_saved'] = true;
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = 'Failed to save decision. Please try again.';
    }
    // Redirect to prevent re-submit
    header('Location: smart-decision.php?stage=result');
    exit;
}

$saved = isset($_SESSION['decision_saved']);
if ($saved) unset($_SESSION['decision_saved']);
?>

<div class="header-stage">
    <h1 class="stage-title">Your Result</h1>
    <span class="badge-stage">Recommendation</span>
</div>

<?php if ($saved): ?>
<div style="
    background: #dcfce7;
    border: var(--border-thin);
    padding: 14px 18px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 20px;
    box-shadow: 4px 4px 0px #22c55e;
    font-family: var(--font-display);
">
    ✅ Decision saved to your history!
</div>
<?php endif; ?>

<!-- Winner Card -->
<div class="card" style="border-top: 8px solid var(--color-smart); text-align: center; padding: 40px 30px;">
    <!-- Success Icon -->
    <div style="
        width: 70px; height: 70px;
        background: #dcfce7;
        border: var(--border-thick);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 32px;
        margin: 0 auto 20px;
        box-shadow: var(--shadow-flat-sm);
    ">✓</div>

    <p style="font-family: var(--font-display); font-weight: 800; font-size: 14px; text-transform: uppercase; color: var(--text-muted); margin-bottom: 5px;">
        Based on your answers...
    </p>
    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 25px;">Here's what we recommend</p>

    <!-- Winner Name -->
    <div style="
        display: inline-block;
        background: #f3e8ff;
        border: var(--border-thick);
        border-radius: 12px;
        padding: 20px 40px;
        box-shadow: var(--shadow-flat-md);
        margin-bottom: 25px;
    ">
        <span style="font-family: var(--font-display); font-weight: 800; font-size: 12px; text-transform: uppercase; color: var(--color-smart); display: block; margin-bottom: 5px;">
            Top Recommendation
        </span>
        <span style="font-family: var(--font-display); font-weight: 900; font-size: 1.8rem; letter-spacing: -0.5px;">
            <?php echo htmlspecialchars($winner); ?>
        </span>
    </div>

    <!-- Tiebreaker method note -->
    <?php if ($tiebreakerMethod): ?>
    <div style="
        font-family: var(--font-display);
        font-size: 12px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        margin-bottom: 15px;
    ">
        Decided by: <?php echo htmlspecialchars($tiebreakerMethod); ?>
    </div>
    <?php endif; ?>

    <!-- AI Explanation -->
    <div style="
        background: #fafaf9;
        border: var(--border-thin);
        border-radius: 10px;
        padding: 20px;
        text-align: left;
        font-size: 15px;
        line-height: 1.7;
        color: var(--text-dark);
        font-weight: 500;
        margin-bottom: 25px;
    ">
        <?php echo nl2br(htmlspecialchars($explanation)); ?>
    </div>

    <!-- Score Tally Cards -->
    <?php if (!empty($scores)): ?>
    <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; margin-bottom: 25px;">
        <?php foreach ($scores as $choice => $score): 
            $isWinner = ($choice === $winner);
        ?>
        <div style="
            background: <?php echo $isWinner ? '#f3e8ff' : 'var(--bg-card)'; ?>;
            border: <?php echo $isWinner ? '3px solid var(--color-smart)' : 'var(--border-thin)'; ?>;
            border-radius: 10px;
            padding: 14px 20px;
            text-align: center;
            min-width: 120px;
            box-shadow: 3px 3px 0px <?php echo $isWinner ? 'var(--color-smart)' : 'var(--text-dark)'; ?>;
        ">
            <div style="font-family: var(--font-display); font-weight: 900; font-size: 1.4rem;">
                <?php echo $score; ?> / <?php echo $totalQuestions; ?>
            </div>
            <div style="font-family: var(--font-display); font-weight: 700; font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                <?php echo htmlspecialchars($choice); ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Action Buttons -->
<div style="display: flex; gap: 15px;">
    <a href="smart-decision.php?reset=1" class="btn btn-white" style="flex: 1; text-align: center; padding: 14px;">
        🔄 Start Over
    </a>
    <?php if (!$saved): ?>
    <form method="POST" style="flex: 1;">
        <input type="hidden" name="save_decision" value="1">
        <button type="submit" class="btn btn-smart" style="width: 100%; padding: 14px;">
            💾 Save Decision
        </button>
    </form>
    <?php else: ?>
    <a href="index.php" class="btn btn-smart" style="flex: 1; text-align: center; padding: 14px;">
        🏠 Back to Home
    </a>
    <?php endif; ?>
</div>
