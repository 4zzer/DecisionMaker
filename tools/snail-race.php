<?php
session_start();
// Security check: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snail Race | DecisionMaker</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&family=Public+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #dfded9; 
            --bg-card: #ffffff;
            --text-dark: #1c1917;
            --text-muted: #57534e;
            --border-thick: 4px solid #1c1917;
            --border-thin: 2px solid #1c1917;
            --shadow-flat-sm: 4px 4px 0px #1c1917;
            --shadow-flat-md: 8px 8px 0px #1c1917;
            --font-display: 'Lexend', sans-serif;
            --font-body: 'Public Sans', sans-serif;
            --color-snail: #facc15; /* Snail Yellow */
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: var(--bg-main); color: var(--text-dark);
            font-family: var(--font-body); min-height: 100vh; padding-bottom: 60px;
            background-image: radial-gradient(rgba(28, 25, 23, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }

        .tool-header { padding: 20px 5%; }
        .back-link { font-family: var(--font-display); font-weight: 800; text-decoration: none; color: var(--text-dark); background: var(--bg-card); padding: 10px 20px; border: var(--border-thin); border-radius: 8px; box-shadow: var(--shadow-flat-sm); display: inline-block; transition: transform 0.1s; }
        .back-link:active { transform: translate(2px, 2px); box-shadow: 2px 2px 0px #1c1917; }
        
        .main-wrapper { max-width: 1000px; margin: 0 auto; padding: 0 20px; display: flex; flex-direction: column; gap: 30px; align-items: center; }
        .title { font-family: var(--font-display); font-size: 2.5rem; font-weight: 900; letter-spacing: -1px; text-align: center; }

        /* --- LAYOUT GRID --- */
        .tool-layout {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            justify-content: center;
            width: 100%;
            margin-top: 10px;
        }

        /* --- RACETRACK AREA --- */
        .race-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            flex-shrink: 0;
            width: 100%;
            max-width: 580px;
        }

        .racetrack {
            position: relative;
            background: #292524;
            border: var(--border-thick);
            border-radius: 16px;
            box-shadow: var(--shadow-flat-md);
            width: 100%;
            display: flex;
            flex-direction: column;
            padding: 15px 0;
            gap: 12px;
            overflow: hidden;
        }

        /* Racetrack Lanes styling */
        .race-lane {
            position: relative;
            height: 64px;
            border-bottom: 2px dashed rgba(250, 204, 21, 0.3); /* dashed yellow dividers */
            width: 100%;
            display: flex;
            align-items: center;
            padding-left: 20px;
        }
        .race-lane:last-child {
            border-bottom: none;
        }

        .lane-number {
            font-family: var(--font-display);
            font-weight: 900;
            font-size: 16px;
            color: rgba(255, 255, 255, 0.15);
            position: absolute;
            left: 20px;
        }

        /* Pure CSS Checkered Finish Line */
        .finish-line {
            position: absolute;
            right: 50px;
            top: 0;
            width: 20px;
            height: 100%;
            background-color: #ffffff;
            background-image: 
                linear-gradient(45deg, #1c1917 25%, transparent 25%, transparent 75%, #1c1917 75%, #1c1917), 
                linear-gradient(45deg, #1c1917 25%, transparent 25%, transparent 75%, #1c1917 75%, #1c1917);
            background-size: 10px 10px;
            background-position: 0 0, 5px 5px;
            border-left: 3px solid #1c1917;
            border-right: 3px solid #1c1917;
            z-index: 1;
        }

        /* Snail element styling */
        .snail-runner {
            position: absolute;
            left: 10px;
            width: 50px;
            height: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            z-index: 5;
        }

        .snail-emoji {
            font-size: 32px;
            line-height: 1;
            filter: drop-shadow(2px 2px 0px rgba(0,0,0,0.5));
            transform: scaleX(-1); /* Face right */
        }

        /* Cute speech bubble hovering above snails */
        .snail-bubble {
            position: absolute;
            top: -24px;
            left: 50%;
            transform: translateX(-50%);
            background: #ffffff;
            border: 2px solid #1c1917;
            border-radius: 6px;
            padding: 2px 8px;
            font-family: var(--font-display);
            font-size: 10px;
            font-weight: 800;
            color: #1c1917;
            white-space: nowrap;
            box-shadow: 2px 2px 0px #1c1917;
            max-width: 80px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .snail-bubble::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            border-width: 5px 5px 0;
            border-style: solid;
            border-color: #1c1917 transparent;
            display: block;
            width: 0;
        }

        /* Highlight winner lane styling */
        .race-lane.winner-lane {
            background: rgba(250, 204, 21, 0.15);
            transition: background 0.3s ease;
        }

        /* --- CONFIG PANEL --- */
        .config-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 380px;
            width: 100%;
        }

        .input-card {
            background: var(--bg-card); border: var(--border-thick); border-radius: 16px;
            padding: 24px; width: 100%; box-shadow: var(--shadow-flat-md);
        }
        .input-card h3 { font-family: var(--font-display); font-size: 1.2rem; font-weight: 800; margin-bottom: 4px; }
        .input-card p { font-size: 13px; color: var(--text-muted); margin-bottom: 14px; font-weight: 500; }
        
        .input-group { display: flex; gap: 10px; margin-bottom: 16px; }
        .input-field {
            flex-grow: 1; padding: 12px; font-family: var(--font-body); font-weight: 600;
            border: var(--border-thin); border-radius: 8px; outline: none; font-size: 15px;
        }
        .input-field:focus { border-color: var(--color-snail); }
        
        .tags-container { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 8px; max-height: 200px; overflow-y: auto; padding: 2px; }
        .choice-tag {
            background: #f3f4f6; border: var(--border-thin); padding: 6px 12px;
            border-radius: 6px; font-weight: 700; display: flex; align-items: center; gap: 8px;
        }
        .tag-remove { border: none; background: none; font-weight: 900; cursor: pointer; color: #ef4444; }

        .btn-action {
            width: 100%; font-family: var(--font-display); font-size: 1.2rem; font-weight: 900;
            padding: 16px; border: var(--border-thick); border-radius: 12px;
            background: #1c1917; color: white; cursor: pointer; box-shadow: var(--shadow-flat-sm);
            transition: all 0.1s;
        }
        .btn-action:active { transform: translate(2px, 2px); box-shadow: 2px 2px 0px #1c1917; }
        .btn-action:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: var(--shadow-flat-sm); }

        .modal-winner {
            text-align: center; font-family: var(--font-display); font-size: 1.6rem;
            font-weight: 900; padding: 20px; border: var(--border-thick); border-radius: 12px;
            width: 100%; display: none; background: var(--bg-card);
            box-shadow: var(--shadow-flat-md); transform: scale(0.95); transition: transform 0.2s;
        }
        .modal-winner.active { display: block; transform: scale(1); animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }

        @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        @media (max-width: 800px) {
            .tool-layout {
                flex-direction: column;
                align-items: center;
                gap: 40px;
            }
            .config-area {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="tool-header">
        <a href="../rapid-picks.php" class="back-link">← Back to Tools</a>
    </div>

    <div class="main-wrapper">
        <h1 class="title">Snail Race</h1>

        <div class="tool-layout">
            <!-- Left: Racetrack Area -->
            <div class="race-area">
                <div class="racetrack" id="track-wrapper">
                    <div class="finish-line"></div>
                    <!-- Dynamic Lanes injected here -->
                </div>
                <button class="btn-action" id="start-btn">START RACE</button>
            </div>

            <!-- Right: Config Area -->
            <div class="config-area">
                <div class="input-card">
                    <h3>Racing Snails</h3>
                    <p>Enter 2 to 6 options to generate lanes.</p>
                    <div class="input-group">
                        <input type="text" class="input-field" id="choice-input" placeholder="Enter option..." maxlength="16">
                        <button class="btn-action" id="add-btn" style="width: auto; padding: 0 20px; font-size: 15px;">Add</button>
                    </div>
                    
                    <div class="tags-container" id="tags-wrapper"></div>
                </div>

                <div class="modal-winner" id="winner-box"></div>
            </div>
        </div>
    </div>

    <script>
        // Track options list (2 to 6 snails)
        let options = ["Pizza", "Burgers", "Salad", "Sushi"];
        
        const trackWrapper = document.getElementById('track-wrapper');
        const startBtn = document.getElementById('start-btn');
        const addBtn = document.getElementById('add-btn');
        const choiceInput = document.getElementById('choice-input');
        const tagsWrapper = document.getElementById('tags-wrapper');
        const winnerBox = document.getElementById('winner-box');

        let racing = false;
        let snailData = []; // Array of { id, x, speedBoost, element }
        
        // Snail emojis with different styles or varieties
        const snailIcons = ["🐌", "🐌", "🐌", "🐌", "🐌", "🐌"];

        function renderTrack() {
            // Re-render lanes
            const finishLine = '<div class="finish-line"></div>';
            trackWrapper.innerHTML = finishLine;
            
            snailData = [];
            
            options.forEach((opt, idx) => {
                const lane = document.createElement('div');
                lane.className = 'race-lane';
                lane.id = `lane-${idx}`;
                lane.innerHTML = `
                    <div class="lane-number">LANE ${idx + 1}</div>
                    <div class="snail-runner" id="snail-runner-${idx}" style="left: 10px;">
                        <div class="snail-bubble">${opt}</div>
                        <div class="snail-emoji">${snailIcons[idx % snailIcons.length]}</div>
                    </div>
                `;
                
                trackWrapper.appendChild(lane);
                
                snailData.push({
                    id: idx,
                    optionName: opt,
                    x: 10, // starting position px
                    boost: 1.0,
                    element: lane.querySelector('.snail-runner'),
                    laneElement: lane
                });
            });
        }

        function renderTags() {
            tagsWrapper.innerHTML = '';
            options.forEach((opt, idx) => {
                const tag = document.createElement('div');
                tag.className = 'choice-tag';
                tag.innerHTML = `<span>${opt}</span><button class="tag-remove" onclick="removeOption(${idx})">×</button>`;
                tagsWrapper.appendChild(tag);
            });

            addBtn.disabled = options.length >= 6;
            choiceInput.disabled = options.length >= 6;
            startBtn.disabled = options.length < 2;

            renderTrack();
        }

        function removeOption(index) {
            if (racing) return;
            options.splice(index, 1);
            renderTags();
        }

        addBtn.addEventListener('click', () => {
            const val = choiceInput.value.trim();
            if (val && !options.includes(val) && options.length < 6) {
                options.push(val);
                choiceInput.value = '';
                renderTags();
            }
        });

        choiceInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') addBtn.click();
        });

        // Racing Loop animation
        let animationFrameId;
        let lastTime = 0;

        function raceStep(timestamp) {
            if (!racing) return;

            // Determine width of track dynamically
            const trackWidth = trackWrapper.offsetWidth;
            const finishLineX = trackWidth - 75; // checkered boundary line

            let winnerFound = null;

            // Randomize boosts periodically (every 1.5 seconds) to make race suspenseful
            const timeSeconds = Math.floor(timestamp / 1000);
            if (timeSeconds !== lastTime) {
                lastTime = timeSeconds;
                snailData.forEach(snail => {
                    snail.boost = 0.5 + Math.random() * 1.5;
                });
            }

            // Move each snail
            snailData.forEach(snail => {
                // Snail speed: base speed + random element + boost factor
                const step = (0.2 + Math.random() * 0.5) * snail.boost;
                snail.x += step;
                
                // Keep boundary check inside limits
                if (snail.x > finishLineX) {
                    snail.x = finishLineX;
                    if (!winnerFound) {
                        winnerFound = snail;
                    }
                }
                
                // Apply update
                snail.element.style.left = `${snail.x}px`;
            });

            if (winnerFound) {
                racing = false;
                startBtn.disabled = false;
                
                // Highlight winning lane
                winnerFound.laneElement.classList.add('winner-lane');

                // Display winner box modal
                winnerBox.innerHTML = `<span style="font-size:12px; text-transform:uppercase; color:var(--text-muted); display:block; margin-bottom:4px;">Snail Race Winner</span> ✨ Lane ${winnerFound.id + 1}: ${winnerFound.optionName} ✨`;
                winnerBox.classList.add('active');
                return;
            }

            animationFrameId = requestAnimationFrame(raceStep);
        }

        startBtn.addEventListener('click', () => {
            if (racing || options.length < 2) return;

            racing = true;
            startBtn.disabled = true;
            winnerBox.classList.remove('active');
            
            // Clean old winner highlights
            snailData.forEach(snail => {
                snail.laneElement.classList.remove('winner-lane');
                snail.x = 10;
                snail.element.style.left = '10px';
                snail.boost = 1.0;
            });

            lastTime = 0;

            // Start animation loop
            requestAnimationFrame(raceStep);
        });

        // Initialize state
        renderTags();
    </script>
</body>
</html>
