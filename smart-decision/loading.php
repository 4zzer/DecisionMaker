<!-- Loading Screen — Shown while AI generates questions -->
<div class="header-stage">
    <h1 class="stage-title">Analyzing...</h1>
    <span class="badge-stage">Processing</span>
</div>

<div class="card" style="text-align: center; padding: 60px 30px;">
    <!-- Geometric Spinner -->
    <div id="spinner-container" style="margin-bottom: 30px;">
        <div class="neo-spinner">
            <div class="spinner-block block-1"></div>
            <div class="spinner-block block-2"></div>
            <div class="spinner-block block-3"></div>
        </div>
    </div>

    <h2 class="card-title" style="margin-bottom: 10px;" id="loading-title">Building your questions...</h2>
    <p style="color: var(--text-muted); font-weight: 500;" id="loading-sub">Analysing your choices and context</p>

    <!-- Error state (hidden by default) -->
    <div id="loading-error" style="display: none; margin-top: 25px;">
        <div class="alert-box" style="text-align: left;">
            ⚠️ <span id="error-message">Something went wrong with the AI service.</span>
        </div>
        <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px; flex-wrap: wrap;">
            <button onclick="retryGeneration()" class="btn btn-smart">🔄 Retry AI</button>
            <button onclick="generateGenericQuestions()" class="btn btn-warning">📝 Use Backup Questions</button>
            <a href="smart-decision.php?stage=choices" class="btn btn-white">← Go Back</a>
        </div>
    </div>
</div>

<style>
    .neo-spinner {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        height: 60px;
    }

    .spinner-block {
        width: 22px;
        height: 22px;
        border: 3px solid var(--text-dark);
        animation: neo-bounce 1.4s ease-in-out infinite;
    }

    .block-1 {
        background: var(--color-smart);
        animation-delay: 0s;
        border-radius: 4px;
    }
    .block-2 {
        background: var(--color-rapid);
        animation-delay: 0.2s;
        border-radius: 50%;
    }
    .block-3 {
        background: var(--color-pink);
        animation-delay: 0.4s;
        border-radius: 4px;
        transform: rotate(45deg);
    }

    @keyframes neo-bounce {
        0%, 80%, 100% {
            transform: scale(1) translateY(0);
        }
        40% {
            transform: scale(1.3) translateY(-18px);
        }
    }

    .block-3 {
        animation-name: neo-bounce-diamond;
    }

    @keyframes neo-bounce-diamond {
        0%, 80%, 100% {
            transform: rotate(45deg) scale(1) translateY(0);
        }
        40% {
            transform: rotate(45deg) scale(1.3) translateY(-18px);
        }
    }
</style>

<script>
function retryGeneration() {
    document.getElementById('loading-error').style.display = 'none';
    document.getElementById('spinner-container').style.display = 'block';
    document.getElementById('loading-title').textContent = 'Building your questions...';
    document.getElementById('loading-sub').textContent = 'Analysing your choices and context';
    generateQuestions();
}

function generateGenericQuestions() {
    document.getElementById('loading-error').style.display = 'none';
    document.getElementById('spinner-container').style.display = 'block';
    document.getElementById('loading-title').textContent = 'Generating backup questions...';
    document.getElementById('loading-sub').textContent = 'Loading standard decision framework';

    fetch('ajax-generate-questions.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ fallback: true })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'smart-decision.php?stage=questions';
        } else {
            document.getElementById('spinner-container').style.display = 'none';
            document.getElementById('loading-title').textContent = 'Generation Failed';
            document.getElementById('loading-sub').textContent = '';
            document.getElementById('error-message').textContent = data.error || 'Failed to load backup questions.';
            document.getElementById('loading-error').style.display = 'block';
        }
    })
    .catch(err => {
        document.getElementById('spinner-container').style.display = 'none';
        document.getElementById('loading-title').textContent = 'Connection Error';
        document.getElementById('loading-sub').textContent = '';
        document.getElementById('error-message').textContent = 'Could not reach the server. Check your connection and try again.';
        document.getElementById('loading-error').style.display = 'block';
    });
}

function generateQuestions() {
    fetch('ajax-generate-questions.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Questions stored in session, redirect to questions stage
            window.location.href = 'smart-decision.php?stage=questions';
        } else {
            // Show error UI
            document.getElementById('spinner-container').style.display = 'none';
            document.getElementById('loading-title').textContent = 'Generation Failed';
            document.getElementById('loading-sub').textContent = '';
            document.getElementById('error-message').textContent = data.error || 'AI service unavailable. Please try again.';
            document.getElementById('loading-error').style.display = 'block';
        }
    })
    .catch(err => {
        document.getElementById('spinner-container').style.display = 'none';
        document.getElementById('loading-title').textContent = 'Connection Error';
        document.getElementById('loading-sub').textContent = '';
        document.getElementById('error-message').textContent = 'Could not reach the server. Check your connection and try again.';
        document.getElementById('loading-error').style.display = 'block';
    });
}

// Fire generation on page load
document.addEventListener('DOMContentLoaded', generateQuestions);
</script>
