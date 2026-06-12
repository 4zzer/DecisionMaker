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
    <title>Plinko Drop | DecisionMaker</title>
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
            --color-plinko: #a855f7; /* Royal Purple */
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

        /* --- PLINKO CANVAS AREA --- */
        .canvas-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            flex-shrink: 0;
        }

        .plinko-canvas-wrapper {
            position: relative;
            background: #1c1917;
            border: 6px solid #1c1917;
            border-radius: 16px;
            box-shadow: var(--shadow-flat-md);
            overflow: hidden;
        }

        #plinko-canvas {
            display: block;
            background: #292524;
        }

        /* --- CONFIG PANEL --- */
        .config-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 450px;
            width: 100%;
        }

        .input-card {
            background: var(--bg-card); border: var(--border-thick); border-radius: 16px;
            padding: 24px; width: 100%; box-shadow: var(--shadow-flat-md);
        }
        .input-card h3 { font-family: var(--font-display); font-size: 1.2rem; font-weight: 800; margin-bottom: 12px; }
        .input-group { display: flex; gap: 10px; margin-bottom: 16px; }
        .input-field {
            flex-grow: 1; padding: 12px; font-family: var(--font-body); font-weight: 600;
            border: var(--border-thin); border-radius: 8px; outline: none; font-size: 15px;
        }
        .input-field:focus { border-color: var(--color-plinko); }
        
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
        <h1 class="title">Plinko Drop</h1>

        <div class="tool-layout">
            <!-- Left: Plinko Canvas Area -->
            <div class="canvas-area">
                <div class="plinko-canvas-wrapper">
                    <canvas id="plinko-canvas" style="width: 400px; height: 500px;"></canvas>
                </div>
                <button class="btn-action" id="drop-btn">DROP CHIP</button>
            </div>

            <!-- Right: Options/Winner Configuration Area -->
            <div class="config-area">
                <div class="input-card">
                    <h3>Configure Decision Buckets</h3>
                    <div class="input-group">
                        <input type="text" class="input-field" id="choice-input" placeholder="Enter option..." maxlength="20">
                        <button class="btn-action" id="add-btn" style="width: auto; padding: 0 20px; font-size: 15px;">Add</button>
                    </div>
                    
                    <div class="tags-container" id="tags-wrapper"></div>
                </div>

                <div class="modal-winner" id="winner-box"></div>
            </div>
        </div>
    </div>

    <script>
        // Options setup
        let options = ["Pizza", "Burgers", "Salad", "Sushi"];
        const colors = [
            '#14b8a6', // Teal
            '#ec4899', // Pink
            '#f97316', // Orange
            '#a855f7', // Purple
            '#3b82f6', // Blue
            '#facc15'  // Yellow
        ];

        const canvas = document.getElementById('plinko-canvas');
        const dropBtn = document.getElementById('drop-btn');
        const addBtn = document.getElementById('add-btn');
        const choiceInput = document.getElementById('choice-input');
        const tagsWrapper = document.getElementById('tags-wrapper');
        const winnerBox = document.getElementById('winner-box');

        // Setup high resolution canvas (DPR)
        const dpr = window.devicePixelRatio || 1;
        const logicalWidth = 400;
        const logicalHeight = 500;
        canvas.width = logicalWidth * dpr;
        canvas.height = logicalHeight * dpr;
        canvas.style.width = `${logicalWidth}px`;
        canvas.style.height = `${logicalHeight}px`;
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);

        let activeDrop = false;
        let pegHitEffectRadius = 10;
        
        // Plinko pegs grid configuration
        const pegs = [];
        const rows = 9;
        const startY = 60;
        const rowHeight = 35;
        const binStartY = 430;

        function buildPegs() {
            pegs.length = 0;
            const colsEven = 8;
            const colsOdd = 7;
            const spacing = 44;
            const startY = 70;
            const rowHeight = 35;

            // Calculate starting offsets to center the grid perfectly
            const marginEven = (logicalWidth - (colsEven - 1) * spacing) / 2;
            const marginOdd = (logicalWidth - (colsOdd - 1) * spacing) / 2;

            for (let r = 0; r < rows; r++) {
                const y = startY + r * rowHeight;
                const isEven = r % 2 === 0;
                
                const cols = isEven ? colsEven : colsOdd;
                const margin = isEven ? marginEven : marginOdd;

                for (let c = 0; c < cols; c++) {
                    const x = margin + c * spacing;
                    pegs.push({
                        x: x,
                        y: y,
                        radius: 4.5,
                        hitTimer: 0 // Used to draw ripple when hit
                    });
                }
            }
        }

        // Chip physics variables
        const chip = {
            x: 0,
            y: 0,
            vx: 0,
            vy: 0,
            radius: 8,
            color: '#ef4444' // Neon Red Chip
        };

        function renderTags() {
            tagsWrapper.innerHTML = '';
            options.forEach((opt, idx) => {
                const tag = document.createElement('div');
                tag.className = 'choice-tag';
                tag.innerHTML = `<span>${opt}</span><button class="tag-remove" onclick="removeOption(${idx})">×</button>`;
                tagsWrapper.appendChild(tag);
            });
            dropBtn.disabled = options.length < 2;
        }

        function removeOption(index) {
            if (activeDrop) return;
            options.splice(index, 1);
            renderTags();
            drawBoard();
        }

        addBtn.addEventListener('click', () => {
            const val = choiceInput.value.trim();
            if (val && !options.includes(val) && options.length < 6) {
                options.push(val);
                choiceInput.value = '';
                renderTags();
                drawBoard();
            }
        });

        choiceInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') addBtn.click();
        });

        // Drawing loops
        function drawBoard() {
            ctx.clearRect(0, 0, logicalWidth, logicalHeight);

            // 1. Draw Bins / Buckets at the bottom
            const N = options.length;
            const binWidth = logicalWidth / N;
            
            for (let i = 0; i < N; i++) {
                const bx = i * binWidth;
                
                // Draw bin background
                ctx.fillStyle = colors[i % colors.length];
                ctx.fillRect(bx, binStartY, binWidth, logicalHeight - binStartY);
                
                // Draw bin borders
                ctx.lineWidth = 4;
                ctx.strokeStyle = '#1c1917';
                ctx.strokeRect(bx, binStartY, binWidth, logicalHeight - binStartY);

                // Write text inside bucket
                ctx.save();
                ctx.fillStyle = '#1c1917';
                ctx.font = '800 12px "Lexend", sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                
                let label = options[i];
                // Truncate if text doesn't fit bucket
                if (ctx.measureText(label).width > binWidth - 10) {
                    while (label.length > 0 && ctx.measureText(label + '...').width > binWidth - 10) {
                        label = label.slice(0, -1);
                    }
                    label += '...';
                }
                ctx.fillText(label, bx + binWidth / 2, binStartY + 35);
                ctx.restore();
            }

            // 2. Draw peg grid
            pegs.forEach(peg => {
                ctx.beginPath();
                ctx.arc(peg.x, peg.y, peg.radius, 0, 2 * Math.PI);
                ctx.fillStyle = '#ffffff';
                ctx.fill();
                ctx.lineWidth = 2;
                ctx.strokeStyle = '#1c1917';
                ctx.stroke();

                // Draw hit animation ripple if peg was hit
                if (peg.hitTimer > 0) {
                    ctx.beginPath();
                    ctx.arc(peg.x, peg.y, peg.radius + (1 - peg.hitTimer) * pegHitEffectRadius, 0, 2 * Math.PI);
                    ctx.strokeStyle = `rgba(255, 255, 255, ${peg.hitTimer})`;
                    ctx.lineWidth = 2;
                    ctx.stroke();
                    peg.hitTimer -= 0.08; // fade out effect
                }
            });

            // 3. Draw drop funnel indicator
            ctx.beginPath();
            ctx.moveTo(logicalWidth / 2 - 20, 0);
            ctx.lineTo(logicalWidth / 2 - 12, 25);
            ctx.lineTo(logicalWidth / 2 + 12, 25);
            ctx.lineTo(logicalWidth / 2 + 20, 0);
            ctx.closePath();
            ctx.fillStyle = '#374151';
            ctx.fill();
            ctx.lineWidth = 3;
            ctx.strokeStyle = '#1c1917';
            ctx.stroke();

            // 4. Draw Chip (if currently dropping)
            if (activeDrop) {
                ctx.beginPath();
                ctx.arc(chip.x, chip.y, chip.radius, 0, 2 * Math.PI);
                ctx.fillStyle = chip.color;
                ctx.fill();
                ctx.lineWidth = 3;
                ctx.strokeStyle = '#1c1917';
                ctx.stroke();
            }
        }

        // Physics engine loop
        function updatePhysics() {
            // Gravity acceleration
            chip.vy += 0.22;
            
            // Drag deceleration
            chip.vx *= 0.99;
            chip.vy *= 0.99;

            // Update position
            chip.x += chip.vx;
            chip.y += chip.vy;

            // 1. Check collision with pegs first
            pegs.forEach(peg => {
                const dx = chip.x - peg.x;
                const dy = chip.y - peg.y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                const minDist = chip.radius + peg.radius;

                if (dist < minDist) {
                    // Resolve overlap instantly
                    const overlap = minDist - dist;
                    const nx = dx / dist;
                    const ny = dy / dist;

                    chip.x += nx * overlap;
                    chip.y += ny * overlap;

                    // Reflect velocity vector against collision normal
                    const dotProduct = chip.vx * nx + chip.vy * ny;
                    
                    // Restitution bounce factor
                    chip.vx = (chip.vx - 2 * dotProduct * nx) * 0.55;
                    chip.vy = (chip.vy - 2 * dotProduct * ny) * 0.55;

                    // Jitter chip velocity vectors with minor random noise to avoid vertical locks
                    chip.vx += (Math.random() - 0.5) * 0.8;

                    // Trigger peg ripple effect timer
                    peg.hitTimer = 1.0;
                }
            });

            // 2. Bounce off left/right board bounds (Resolved after peg collisions to prevent out-of-bounds trapping)
            if (chip.x - chip.radius < 4) {
                chip.x = 4 + chip.radius;
                chip.vx = -chip.vx * 0.6;
            } else if (chip.x + chip.radius > logicalWidth - 4) {
                chip.x = logicalWidth - 4 - chip.radius;
                chip.vx = -chip.vx * 0.6;
            }

            // Check if chip reached bottom bins
            if (chip.y + chip.radius >= binStartY) {
                activeDrop = false;
                
                // Determine which bin index chip landed in
                const N = options.length;
                const binWidth = logicalWidth / N;
                let binIndex = Math.floor(chip.x / binWidth);
                if (binIndex < 0) binIndex = 0;
                if (binIndex >= N) binIndex = N - 1;

                const winner = options[binIndex];
                
                // Show winner box
                winnerBox.innerHTML = `<span style="font-size:12px; text-transform:uppercase; color:var(--text-muted); display:block; margin-bottom:4px;">Plinko Drop Resolution</span> ✨ ${winner} ✨`;
                winnerBox.classList.add('active');
                
                // Re-enable interface controls
                dropBtn.disabled = false;
                return;
            }

            // Continue loop
            drawBoard();
            if (activeDrop) {
                requestAnimationFrame(updatePhysics);
            }
        }

        dropBtn.addEventListener('click', () => {
            if (activeDrop || options.length < 2) return;

            activeDrop = true;
            dropBtn.disabled = true;
            winnerBox.classList.remove('active');

            // Position chip at the top funnel drop entry with subtle randomized offset
            chip.x = logicalWidth / 2 + (Math.random() - 0.5) * 6;
            chip.y = 10;
            chip.vx = (Math.random() - 0.5) * 1.5;
            chip.vy = 1;

            // Start physics tick
            requestAnimationFrame(updatePhysics);
        });

        // Initialize state
        buildPegs();
        renderTags();
        drawBoard();
    </script>
</body>
</html>
