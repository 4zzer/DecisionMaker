<div class="header-stage">
    <h1 class="stage-title">Smart Decision</h1>
    <span class="badge-stage">Stage 1A — Choices</span>
</div>

<!-- API Limits Disclaimer Banner -->
<div class="alert-warning" style="border: var(--border-thin);">
    <strong style="font-family: var(--font-display);">⚠️ AI API Usage Notice:</strong>
    <p style="margin-top: 5px; font-size: 14px; color: var(--text-muted); font-weight: 500;">
        Smart Decision uses a free AI tier (Groq Cloud). If requests fail or rate limits are reached, the system will offer local manual methods to help you proceed.
    </p>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">What are you choosing between?</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">Enter between 2 and 6 choices. The AI will build a personalized reflection framework for them.</p>
    </div>

    <form action="smart-decision.php?stage=choices" method="POST" id="choices-form">
        <!-- Choice Inputs Container -->
        <div id="choices-container" style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 25px;">
            <!-- Initial Choice 1 -->
            <div class="choice-row" style="display: flex; align-items: center; gap: 10px;">
                <span class="choice-badge" style="background: var(--color-rapid); border: var(--border-thin); font-family: var(--font-display); font-weight: 900; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">1</span>
                <input type="text" name="choices[]" class="form-input" placeholder="e.g. Relocate to Tokyo" style="flex-grow: 1; padding: 12px; border: var(--border-thin); border-radius: 8px; font-weight: 600;" required>
            </div>
            <!-- Initial Choice 2 -->
            <div class="choice-row" style="display: flex; align-items: center; gap: 10px;">
                <span class="choice-badge" style="background: var(--color-rapid); border: var(--border-thin); font-family: var(--font-display); font-weight: 900; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">2</span>
                <input type="text" name="choices[]" class="form-input" placeholder="e.g. Stay at current job" style="flex-grow: 1; padding: 12px; border: var(--border-thin); border-radius: 8px; font-weight: 600;" required>
            </div>
        </div>

        <!-- Add Button -->
        <button type="button" id="add-choice-btn" class="btn btn-white" style="margin-bottom: 30px; font-size: 14px; padding: 8px 16px;">
            ➕ Add Choice
        </button>

        <!-- Context Description -->
        <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 30px;">
            <label for="context" style="font-family: var(--font-display); font-weight: 800; font-size: 13px; text-transform: uppercase;">
                Give us a bit of context (Optional)
            </label>
            <textarea id="context" name="context" rows="3" placeholder="e.g. I need to make a decision by next week. Tokyo has higher pay but stay-at-home offers more work-life balance..." style="padding: 12px; border: var(--border-thin); border-radius: 8px; font-family: var(--font-body); font-weight: 500; font-size: 15px; outline: none; resize: vertical;"></textarea>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-smart" style="width: 100%; font-size: 1.1rem; padding: 15px;">
            Analyze My Decision &rarr;
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('choices-container');
    const addBtn = document.getElementById('add-choice-btn');
    const maxChoices = 6;

    // Helper to update badges and remove buttons
    function updateRowIndices() {
        const rows = container.querySelectorAll('.choice-row');
        rows.forEach((row, index) => {
            const badge = row.querySelector('.choice-badge');
            badge.textContent = index + 1;
            
            // Remove button handling (choices > 2 can be deleted)
            const existingRemove = row.querySelector('.remove-btn');
            if (rows.length > 2) {
                if (!existingRemove) {
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'remove-btn';
                    removeBtn.textContent = '✖';
                    removeBtn.style = 'background: var(--color-coral); color: white; border: var(--border-thin); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 800; box-shadow: 2px 2px 0px #1c1917;';
                    removeBtn.onclick = function() {
                        row.remove();
                        updateRowIndices();
                    };
                    row.appendChild(removeBtn);
                }
            } else {
                if (existingRemove) {
                    existingRemove.remove();
                }
            }
        });

        // Hide/Show add choice button
        if (rows.length >= maxChoices) {
            addBtn.style.display = 'none';
        } else {
            addBtn.style.display = 'inline-block';
        }
    }

    addBtn.addEventListener('click', function() {
        const rowsCount = container.querySelectorAll('.choice-row').length;
        if (rowsCount >= maxChoices) return;

        const newRow = document.createElement('div');
        newRow.className = 'choice-row';
        newRow.style = 'display: flex; align-items: center; gap: 10px;';
        newRow.innerHTML = `
            <span class="choice-badge" style="background: var(--color-rapid); border: var(--border-thin); font-family: var(--font-display); font-weight: 900; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"></span>
            <input type="text" name="choices[]" class="form-input" placeholder="e.g. Another choice" style="flex-grow: 1; padding: 12px; border: var(--border-thin); border-radius: 8px; font-weight: 600;" required>
        `;
        
        container.appendChild(newRow);
        updateRowIndices();
    });

    // Run initial configuration
    updateRowIndices();
});
</script>
