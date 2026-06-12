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
    <title>Shell Game | DecisionMaker</title>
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
            --color-shell: #3b82f6; /* Blue Theme */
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

        /* --- SHELL BOARD CONTAINER --- */
        .game-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            flex-shrink: 0;
            width: 100%;
            max-width: 550px;
        }

        .shell-board {
            position: relative;
            background: #292524;
            border: var(--border-thick);
            border-radius: 16px;
            box-shadow: var(--shadow-flat-md);
            height: 280px;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            padding-bottom: 20px;
        }

        /* Ambient table line */
        .shell-board::after {
            content: '';
            position: absolute;
            bottom: 30px;
            left: 0;
            width: 100%;
            height: 6px;
            background: #1c1917;
            opacity: 0.8;
        }

        /* Individual Cup Container */
        .cup-container {
            position: absolute;
            bottom: 30px;
            width: 28%;
            height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            transition: left 0.12s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            z-index: 10;
        }

        .cup-container.disabled {
            cursor: not-allowed;
        }

        /* Cup SVG element */
        .cup-svg {
            position: relative;
            z-index: 5;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            filter: drop-shadow(4px 4px 0px #1c1917);
        }

        /* Lifting animation when cup is revealed */
        .cup-container.lifted .cup-svg {
            transform: translateY(-55px) rotate(-10deg);
        }

        /* Hidden Choice Ball underneath */
        .choice-ball {
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%);
            background: #facc15; /* Sunshine Gold */
            border: 3px solid #1c1917;
            border-radius: 20px;
            padding: 6px 14px;
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 13px;
            color: #1c1917;
            box-shadow: 3px 3px 0px rgba(0,0,0,0.3);
            z-index: 2;
            white-space: nowrap;
            max-width: 110%;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .cup-container.lifted .choice-ball {
            opacity: 1;
        }

        /* --- CONFIG PANEL --- */
        .config-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 400px;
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
        .input-field:focus { border-color: var(--color-shell); }
        
        .tags-container { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 8px; }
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

        .game-status-bar {
            width: 100%;
            text-align: center;
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 15px;
            color: #ffffff;
            background: #1c1917;
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
            min-height: 40px;
        }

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
        <h1 class="title">Shell Game</h1>

        <div class="tool-layout">
            <!-- Left: Game Area -->
            <div class="game-area">
                <div class="shell-board">
                    <!-- Three Cups positioned absolutely -->
                    <div class="cup-container lifted" id="cup-0" onclick="chooseCup(0)">
                        <div class="choice-ball" id="ball-0">Pizza</div>
                        <svg class="cup-svg" width="90" height="100" viewBox="0 0 90 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 90L22 15H68L78 90H12Z" fill="var(--color-shell)" stroke="#1c1917" stroke-width="5" stroke-linejoin="round"/>
                            <path d="M6 90H84" stroke="#1c1917" stroke-width="5" stroke-linecap="round"/>
                            <circle cx="45" cy="50" r="10" fill="#ffffff" stroke="#1c1917" stroke-width="3"/>
                        </svg>
                    </div>

                    <div class="cup-container lifted" id="cup-1" onclick="chooseCup(1)">
                        <div class="choice-ball" id="ball-1">Burgers</div>
                        <svg class="cup-svg" width="90" height="100" viewBox="0 0 90 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 90L22 15H68L78 90H12Z" fill="var(--color-shell)" stroke="#1c1917" stroke-width="5" stroke-linejoin="round"/>
                            <path d="M6 90H84" stroke="#1c1917" stroke-width="5" stroke-linecap="round"/>
                            <circle cx="45" cy="50" r="10" fill="#ffffff" stroke="#1c1917" stroke-width="3"/>
                        </svg>
                    </div>

                    <div class="cup-container lifted" id="cup-2" onclick="chooseCup(2)">
                        <div class="choice-ball" id="ball-2">Salad</div>
                        <svg class="cup-svg" width="90" height="100" viewBox="0 0 90 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 90L22 15H68L78 90H12Z" fill="var(--color-shell)" stroke="#1c1917" stroke-width="5" stroke-linejoin="round"/>
                            <path d="M6 90H84" stroke="#1c1917" stroke-width="5" stroke-linecap="round"/>
                            <circle cx="45" cy="50" r="10" fill="#ffffff" stroke="#1c1917" stroke-width="3"/>
                        </svg>
                    </div>
                </div>

                <div class="game-status-bar" id="status-bar">Configure options and start the shuffle!</div>
                <button class="btn-action" id="shuffle-btn">SHUFFLE CUPS</button>
            </div>

            <!-- Right: Config Area -->
            <div class="config-area">
                <div class="input-card">
                    <h3>Shell Options</h3>
                    <p>Enter exactly 3 choices to play the shell game.</p>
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
        // Exactly 3 options required for shell game
        let options = ["Pizza", "Burgers", "Salad"];
        
        const cupElements = [
            document.getElementById('cup-0'),
            document.getElementById('cup-1'),
            document.getElementById('cup-2')
        ];
        const ballElements = [
            document.getElementById('ball-0'),
            document.getElementById('ball-1'),
            document.getElementById('ball-2')
        ];

        const shuffleBtn = document.getElementById('shuffle-btn');
        const addBtn = document.getElementById('add-btn');
        const choiceInput = document.getElementById('choice-input');
        const tagsWrapper = document.getElementById('tags-wrapper');
        const winnerBox = document.getElementById('winner-box');
        const statusBar = document.getElementById('status-bar');

        // Layout percentage values for cups left alignments
        const positionStyles = ["5%", "36%", "67%"];
        let cupPositions = [0, 1, 2]; // index is cup ID, value is active position (0, 1, 2)
        
        let shuffling = false;
        let canPick = false;

        function renderTags() {
            tagsWrapper.innerHTML = '';
            options.forEach((opt, idx) => {
                const tag = document.createElement('div');
                tag.className = 'choice-tag';
                tag.innerHTML = `<span>${opt}</span><button class="tag-remove" onclick="removeOption(${idx})">×</button>`;
                tagsWrapper.appendChild(tag);
            });

            // Enforce exactly 3 options limits
            addBtn.disabled = options.length >= 3;
            choiceInput.disabled = options.length >= 3;
            shuffleBtn.disabled = options.length !== 3;

            // Sync balls HTML
            for (let i = 0; i < 3; i++) {
                if (options[i]) {
                    ballElements[i].textContent = options[i];
                    cupElements[i].style.display = 'flex';
                } else {
                    cupElements[i].style.display = 'none';
                }
            }
        }

        function removeOption(index) {
            if (shuffling || canPick) return;
            options.splice(index, 1);
            renderTags();
        }

        addBtn.addEventListener('click', () => {
            const val = choiceInput.value.trim();
            if (val && !options.includes(val) && options.length < 3) {
                options.push(val);
                choiceInput.value = '';
                renderTags();
                revealAllCups();
            }
        });

        choiceInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') addBtn.click();
        });

        function updateCupPositions() {
            for (let i = 0; i < 3; i++) {
                const pos = cupPositions[i];
                cupElements[i].style.left = positionStyles[pos];
            }
        }

        function revealAllCups() {
            cupElements.forEach(cup => {
                cup.classList.add('lifted');
                cup.classList.remove('disabled');
            });
        }

        function lowerAllCups() {
            cupElements.forEach(cup => {
                cup.classList.remove('lifted');
                cup.classList.add('disabled');
            });
        }

        // Swap the cups occupying position p1 and p2
        function swapCups(p1, p2) {
            let cupA = -1;
            let cupB = -1;
            for (let i = 0; i < 3; i++) {
                if (cupPositions[i] === p1) cupA = i;
                if (cupPositions[i] === p2) cupB = i;
            }

            if (cupA !== -1 && cupB !== -1) {
                cupPositions[cupA] = p2;
                cupPositions[cupB] = p1;
                updateCupPositions();
            }
        }

        // Shuffling cycle execution sequence
        function executeShuffle() {
            shuffling = true;
            canPick = false;
            shuffleBtn.disabled = true;
            winnerBox.classList.remove('active');
            statusBar.textContent = "Hiding options...";

            lowerAllCups();

            // Allow cups to drop down fully
            setTimeout(() => {
                let swapsLeft = 16;
                statusBar.textContent = "Shuffling cups... Keep your eyes peeled!";
                
                const interval = setInterval(() => {
                    // Choose two random distinct positions to swap
                    const p1 = Math.floor(Math.random() * 3);
                    let p2 = Math.floor(Math.random() * 3);
                    while (p1 === p2) {
                        p2 = Math.floor(Math.random() * 3);
                    }

                    swapCups(p1, p2);
                    swapsLeft--;

                    if (swapsLeft <= 0) {
                        clearInterval(interval);
                        
                        setTimeout(() => {
                            shuffling = false;
                            canPick = true;
                            statusBar.textContent = "Click a cup to make your pick!";
                            cupElements.forEach(cup => cup.classList.remove('disabled'));
                        }, 150);
                    }
                }, 130);
            }, 400);
        }

        function chooseCup(cupId) {
            if (!canPick || shuffling) return;
            
            canPick = false;
            const chosenOption = options[cupId];
            
            // Lift clicked cup
            cupElements[cupId].classList.add('lifted');
            statusBar.textContent = `You found the choice!`;

            // Reveal other cups after delay
            setTimeout(() => {
                revealAllCups();
                shuffleBtn.disabled = false;

                // Show winner modal
                winnerBox.innerHTML = `<span style="font-size:12px; text-transform:uppercase; color:var(--text-muted); display:block; margin-bottom:4px;">Shell Game Resolution</span> ✨ ${chosenOption} ✨`;
                winnerBox.classList.add('active');
            }, 500);
        }

        shuffleBtn.addEventListener('click', () => {
            if (shuffling || options.length !== 3) return;
            executeShuffle();
        });

        // Initialize state
        updateCupPositions();
        renderTags();
    </script>
</body>
</html>
