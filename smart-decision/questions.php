<?php
// Stage 1B — Answer Questions (included by smart-decision.php)
$questions = $_SESSION['smart_decision']['questions'] ?? [];
$choices = $_SESSION['smart_decision']['choices'] ?? [];

// If no questions, redirect back to loading
if (empty($questions)) {
    header('Location: smart-decision.php?stage=loading');
    exit;
}

$totalQuestions = count($questions);
?>

<div class="header-stage">
    <h1 class="stage-title">Your Questions</h1>
    <span class="badge-stage">Stage 1B — Reflect</span>
</div>

<!-- Context Strip — shows user's choices as pills -->
<div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 25px;">
    <?php foreach ($choices as $i => $choice): ?>
        <span style="
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 13px;
            background: var(--bg-card);
            border: var(--border-thin);
            padding: 6px 14px;
            border-radius: 20px;
            box-shadow: 3px 3px 0px var(--text-dark);
        "><?php echo htmlspecialchars($choice); ?></span>
    <?php endforeach; ?>
</div>

<!-- Progress Bar -->
<div style="margin-bottom: 25px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
        <span id="progress-label" style="font-family: var(--font-display); font-weight: 800; font-size: 14px;">Question 1 of <?php echo $totalQuestions; ?></span>
        <span id="progress-pct" style="font-family: var(--font-display); font-weight: 800; font-size: 14px;">0%</span>
    </div>
    <div style="background: var(--color-gray); border: var(--border-thin); border-radius: 8px; height: 14px; overflow: hidden;">
        <div id="progress-fill" style="background: var(--color-smart); height: 100%; width: 0%; transition: width 0.4s ease; border-radius: 6px;"></div>
    </div>
</div>

<!-- Questions Form -->
<form action="smart-decision.php?stage=questions" method="POST" id="questions-form">

    <?php foreach ($questions as $qIndex => $question): ?>
    <div class="question-slide card" data-question="<?php echo $qIndex; ?>" style="display: <?php echo $qIndex === 0 ? 'block' : 'none'; ?>;">
        <!-- Question Number -->
        <div style="font-family: var(--font-display); font-weight: 800; font-size: 12px; text-transform: uppercase; color: var(--color-smart); margin-bottom: 8px;">
            Question <?php echo $qIndex + 1; ?>
        </div>

        <!-- Question Text -->
        <h2 style="font-family: var(--font-display); font-weight: 900; font-size: 1.3rem; margin-bottom: 20px; line-height: 1.4;">
            <?php echo htmlspecialchars($question['text']); ?>
        </h2>

        <!-- Answer Options -->
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <?php foreach ($question['options'] as $oIndex => $option): 
                $sentiment = $option['sentiment'] ?? 'neutral';
                $badgeColor = 'var(--color-gray)';
                $badgeText = '#57534e';
                if ($sentiment === 'positive') { $badgeColor = '#dcfce7'; $badgeText = '#166534'; }
                elseif ($sentiment === 'negative') { $badgeColor = '#ffe4e6'; $badgeText = '#9f1239'; }
            ?>
            <label class="option-card" style="
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 16px 18px;
                border: var(--border-thin);
                border-radius: 10px;
                cursor: pointer;
                transition: all 0.12s ease;
                background: var(--bg-card);
            ">
                <input type="radio"
                       name="answers[q<?php echo $qIndex; ?>]"
                       value="<?php echo htmlspecialchars($option['choice']); ?>"
                       style="display: none;"
                       class="answer-radio"
                       data-question="<?php echo $qIndex; ?>">
                <div style="
                    width: 22px; height: 22px;
                    border: 3px solid var(--text-dark);
                    border-radius: 50%;
                    flex-shrink: 0;
                    display: flex; align-items: center; justify-content: center;
                    transition: all 0.12s ease;
                " class="radio-circle">
                    <div class="radio-dot" style="width: 10px; height: 10px; border-radius: 50%; background: var(--color-smart); display: none;"></div>
                </div>
                <div style="flex-grow: 1;">
                    <div style="font-family: var(--font-display); font-weight: 800; font-size: 15px;">
                        <?php echo htmlspecialchars($option['choice']); ?>
                    </div>
                    <div style="font-size: 13px; color: var(--text-muted); margin-top: 3px;">
                        <?php echo htmlspecialchars($option['hint'] ?? ''); ?>
                    </div>
                </div>
                <span style="
                    font-family: var(--font-display);
                    font-weight: 800;
                    font-size: 11px;
                    padding: 4px 10px;
                    border-radius: 6px;
                    background: <?php echo $badgeColor; ?>;
                    color: <?php echo $badgeText; ?>;
                    border: 1px solid <?php echo $badgeText; ?>;
                    text-transform: uppercase;
                    flex-shrink: 0;
                "><?php echo htmlspecialchars($sentiment); ?></span>
            </label>
            <?php endforeach; ?>
        </div>

        <!-- Skip Question -->
        <div style="text-align: center; margin-top: 15px;">
            <button type="button" class="skip-btn" data-question="<?php echo $qIndex; ?>" style="
                background: none;
                border: none;
                color: var(--text-muted);
                font-family: var(--font-body);
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                text-decoration: underline;
            ">Skip this question</button>
            <input type="hidden" name="answers[q<?php echo $qIndex; ?>]" value="skip" class="skip-input" data-question="<?php echo $qIndex; ?>" disabled>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Navigation Buttons -->
    <div style="display: flex; justify-content: space-between; gap: 15px; margin-top: 10px;">
        <button type="button" id="prev-btn" class="btn btn-white" style="flex: 1; display: none;">
            ← Back
        </button>
        <button type="button" id="next-btn" class="btn btn-smart" style="flex: 1;">
            Next →
        </button>
        <button type="submit" id="submit-btn" class="btn btn-smart" style="flex: 1; display: none;">
            See My Result →
        </button>
    </div>
</form>

<style>
    .option-card:hover {
        background: #f5f5f4 !important;
        box-shadow: 4px 4px 0px var(--text-dark);
        transform: translate(-2px, -2px);
    }
    .option-card.selected {
        background: #f3e8ff !important;
        border-color: var(--color-smart) !important;
        box-shadow: 5px 5px 0px var(--color-smart);
    }
    .option-card.selected .radio-dot {
        display: block !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const totalQuestions = <?php echo $totalQuestions; ?>;
    let currentQ = 0;

    const slides = document.querySelectorAll('.question-slide');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');
    const progressLabel = document.getElementById('progress-label');
    const progressPct = document.getElementById('progress-pct');
    const progressFill = document.getElementById('progress-fill');

    function showSlide(index) {
        slides.forEach((s, i) => {
            s.style.display = i === index ? 'block' : 'none';
        });

        // Update progress
        const pct = Math.round(((index) / totalQuestions) * 100);
        progressLabel.textContent = `Question ${index + 1} of ${totalQuestions}`;
        progressPct.textContent = `${pct}%`;
        progressFill.style.width = `${pct}%`;

        // Button visibility
        prevBtn.style.display = index > 0 ? 'inline-block' : 'none';
        
        if (index === totalQuestions - 1) {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'inline-block';
        } else {
            nextBtn.style.display = 'inline-block';
            submitBtn.style.display = 'none';
        }
    }

    prevBtn.addEventListener('click', function() {
        if (currentQ > 0) {
            currentQ--;
            showSlide(currentQ);
        }
    });

    nextBtn.addEventListener('click', function() {
        if (currentQ < totalQuestions - 1) {
            currentQ++;
            showSlide(currentQ);
        }
    });

    // Option card selection
    document.querySelectorAll('.option-card').forEach(card => {
        card.addEventListener('click', function() {
            const radio = this.querySelector('.answer-radio');
            const qIndex = radio.dataset.question;

            // Deselect siblings in the same question
            const parentSlide = this.closest('.question-slide');
            parentSlide.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
            
            // Select this one
            this.classList.add('selected');
            radio.checked = true;

            // Disable skip hidden input for this question
            const skipInput = document.querySelector(`.skip-input[data-question="${qIndex}"]`);
            if (skipInput) skipInput.disabled = true;
        });
    });

    // Skip button handling
    document.querySelectorAll('.skip-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const qIndex = this.dataset.question;
            const parentSlide = this.closest('.question-slide');

            // Deselect all option cards in this question
            parentSlide.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
            parentSlide.querySelectorAll('.answer-radio').forEach(r => r.checked = false);

            // Enable the skip hidden input
            const skipInput = document.querySelector(`.skip-input[data-question="${qIndex}"]`);
            if (skipInput) skipInput.disabled = false;

            // Auto-advance
            if (currentQ < totalQuestions - 1) {
                currentQ++;
                showSlide(currentQ);
            }
        });
    });

    // Initialize
    showSlide(0);
});
</script>
