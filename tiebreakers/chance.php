<?php
// Leave It to Chance — Spin Wheel Tiebreaker (included by smart-decision.php)
$tiedChoices = $_SESSION['smart_decision']['tied_choices'] ?? [];

if (empty($tiedChoices)) {
    header('Location: smart-decision.php?stage=choices');
    exit;
}

// Handle POST after spin result
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['chance_winner'])) {
    $winner = $_POST['chance_winner'];
    
    if (in_array($winner, $tiedChoices)) {
        $_SESSION['smart_decision']['result'] = $winner;
        $_SESSION['smart_decision']['explanation'] = "The wheel has spoken! \"$winner\" was randomly selected. Sometimes when the numbers are too close, leaving it to fate is the best way to break the deadlock.";
        $_SESSION['smart_decision']['tiebreaker_method'] = 'Leave It to Chance';
        
        header('Location: smart-decision.php?stage=result');
        exit;
    }
}

$choicesJson = json_encode($tiedChoices);
?>

<div class="header-stage">
    <h1 class="stage-title">Leave It to Chance</h1>
    <span class="badge-stage">Tiebreaker — Random</span>
</div>

<div class="card" style="text-align: center; padding: 35px;">
    <p style="font-family: var(--font-display); font-weight: 900; font-size: 1.2rem; margin-bottom: 5px;">
        Spin the wheel!
    </p>
    <p style="color: var(--text-muted); font-weight: 500; margin-bottom: 25px; font-size: 14px;">
        Loaded with your tied choices only. Let fate decide.
    </p>

    <!-- Wheel Canvas -->
    <div style="position: relative; display: inline-block; margin-bottom: 25px;">
        <!-- Pointer Triangle -->
        <div style="
            position: absolute;
            top: -16px;
            left: 50%;
            transform: translateX(-50%);
            width: 0; height: 0;
            border-left: 14px solid transparent;
            border-right: 14px solid transparent;
            border-top: 22px solid var(--text-dark);
            z-index: 5;
        "></div>
        <canvas id="wheel-canvas" width="320" height="320" style="
            border: 4px solid var(--text-dark);
            border-radius: 50%;
            box-shadow: var(--shadow-flat-md);
        "></canvas>
    </div>

    <br>

    <!-- Spin Button -->
    <button type="button" id="spin-btn" class="btn btn-smart" style="padding: 14px 50px; font-size: 1.1rem;">
        🎲 Spin!
    </button>

    <!-- Result display (hidden until spin ends) -->
    <div id="spin-result" style="display: none; margin-top: 25px;">
        <div style="
            background: #f3e8ff;
            border: var(--border-thick);
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--shadow-flat-sm);
            margin-bottom: 18px;
        ">
            <span style="font-family: var(--font-display); font-weight: 800; font-size: 12px; text-transform: uppercase; color: var(--color-smart);">
                The wheel landed on
            </span>
            <div id="winner-name" style="font-family: var(--font-display); font-weight: 900; font-size: 1.6rem; margin-top: 5px;"></div>
        </div>
        <form method="POST" action="smart-decision.php?stage=chance">
            <input type="hidden" name="chance_winner" id="chance-winner-input" value="">
            <button type="submit" class="btn btn-smart" style="width: 100%; padding: 14px; font-size: 1rem;">
                Accept This Result &rarr;
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const choices = <?php echo $choicesJson; ?>;
    const canvas = document.getElementById('wheel-canvas');
    const ctx = canvas.getContext('2d');
    const spinBtn = document.getElementById('spin-btn');
    const resultDiv = document.getElementById('spin-result');
    const winnerName = document.getElementById('winner-name');
    const winnerInput = document.getElementById('chance-winner-input');

    const segmentColors = ['#a855f7', '#facc15', '#3b82f6', '#ec4899', '#f97316', '#22c55e'];
    const textColors = ['#ffffff', '#1c1917', '#ffffff', '#ffffff', '#ffffff', '#ffffff'];
    const numSegments = choices.length;
    const segmentAngle = (2 * Math.PI) / numSegments;
    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;
    const radius = canvas.width / 2 - 4;

    let currentAngle = 0;
    let spinning = false;

    function drawWheel(angle) {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        for (let i = 0; i < numSegments; i++) {
            const startAngle = angle + i * segmentAngle;
            const endAngle = startAngle + segmentAngle;

            // Draw segment
            ctx.beginPath();
            ctx.moveTo(centerX, centerY);
            ctx.arc(centerX, centerY, radius, startAngle, endAngle);
            ctx.closePath();
            ctx.fillStyle = segmentColors[i % segmentColors.length];
            ctx.fill();
            ctx.strokeStyle = '#1c1917';
            ctx.lineWidth = 3;
            ctx.stroke();

            // Draw text
            ctx.save();
            ctx.translate(centerX, centerY);
            ctx.rotate(startAngle + segmentAngle / 2);
            ctx.textAlign = 'right';
            ctx.fillStyle = textColors[i % textColors.length];
            ctx.font = 'bold 14px Lexend, sans-serif';

            // Truncate long names
            let name = choices[i];
            if (name.length > 18) name = name.substring(0, 16) + '…';
            ctx.fillText(name, radius - 16, 5);
            ctx.restore();
        }

        // Center circle
        ctx.beginPath();
        ctx.arc(centerX, centerY, 18, 0, 2 * Math.PI);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.strokeStyle = '#1c1917';
        ctx.lineWidth = 3;
        ctx.stroke();
    }

    function getWinnerIndex(angle) {
        // The pointer is at the top (270 degrees = -PI/2)
        const pointerAngle = -Math.PI / 2;
        let normalizedAngle = (pointerAngle - angle) % (2 * Math.PI);
        if (normalizedAngle < 0) normalizedAngle += 2 * Math.PI;
        return Math.floor(normalizedAngle / segmentAngle) % numSegments;
    }

    function spin() {
        if (spinning) return;
        spinning = true;
        spinBtn.style.opacity = '0.5';
        spinBtn.style.pointerEvents = 'none';
        resultDiv.style.display = 'none';

        const totalRotation = (Math.random() * 5 + 8) * Math.PI * 2; // 8-13 full rotations
        const duration = 4000; // 4 seconds
        const startTime = Date.now();
        const startAngle = currentAngle;

        function animate() {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            currentAngle = startAngle + totalRotation * eased;

            drawWheel(currentAngle);

            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                // Spin done — determine winner
                const winnerIdx = getWinnerIndex(currentAngle);
                const winner = choices[winnerIdx];

                winnerName.textContent = winner;
                winnerInput.value = winner;
                resultDiv.style.display = 'block';

                spinning = false;
                spinBtn.style.opacity = '1';
                spinBtn.style.pointerEvents = 'auto';
            }
        }

        animate();
    }

    spinBtn.addEventListener('click', spin);

    // Initial draw
    drawWheel(currentAngle);
});
</script>
