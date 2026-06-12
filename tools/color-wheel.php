<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Wheel | DecisionMaker</title>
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

        /* --- WHEEL CONTAINER & SHADOW --- */
        .wheel-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
            flex-shrink: 0;
        }

        .wheel-outer-ring {
            position: relative;
            background: #1c1917;
            border: 6px solid #1c1917;
            border-radius: 50%;
            box-shadow: var(--shadow-flat-md);
            padding: 8px;
            display: inline-block;
        }

        .pointer-container {
            position: absolute;
            top: -24px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
        }

        .pointer-svg {
            display: block;
            transform-origin: 17px 4px; /* Pivot near top of needle */
        }

        /* --- CONTROLS / CONFIG PANEL --- */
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
        .input-field:focus { border-color: #ec4899; }
        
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
        <h1 class="title">Color Wheel</h1>

        <div class="tool-layout">
            <!-- Left: Wheel Area -->
            <div class="wheel-area">
                <div class="wheel-outer-ring">
                    <div class="pointer-container">
                        <svg class="pointer-svg" id="wheel-pointer" width="34" height="42" viewBox="0 0 34 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 40L2 4H32L17 40Z" fill="#facc15" stroke="#1c1917" stroke-width="4" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <canvas id="wheel-canvas" style="width: 400px; height: 400px; display: block;"></canvas>
                </div>
                <button class="btn-action" id="spin-btn">SPIN WHEEL</button>
            </div>

            <!-- Right: Config Area -->
            <div class="config-area">
                <div class="input-card">
                    <h3>Configure Wheel Segments</h3>
                    <div class="input-group">
                        <input type="text" class="input-field" id="choice-input" placeholder="Enter an option..." maxlength="20">
                        <button class="btn-action" id="add-btn" style="width: auto; padding: 0 20px; font-size: 15px;">Add</button>
                    </div>
                    
                    <div class="tags-container" id="tags-wrapper"></div>
                </div>

                <div class="modal-winner" id="winner-box"></div>
            </div>
        </div>
    </div>

    <script>
        // Track options array
        let options = ["Pizza", "Burgers", "Salad", "Sushi", "Tacos", "Pasta"];
        const colors = [
            '#14b8a6', // Teal
            '#ec4899', // Pink
            '#f97316', // Orange
            '#a855f7', // Purple
            '#3b82f6', // Blue
            '#facc15', // Yellow
            '#ef4444', // Red
            '#22c55e'  // Green
        ];

        const canvas = document.getElementById('wheel-canvas');
        const pointer = document.getElementById('wheel-pointer');
        const spinBtn = document.getElementById('spin-btn');
        const addBtn = document.getElementById('add-btn');
        const choiceInput = document.getElementById('choice-input');
        const tagsWrapper = document.getElementById('tags-wrapper');
        const winnerBox = document.getElementById('winner-box');

        // Setup Canvas Resolution (DPR support for clean rendering)
        const dpr = window.devicePixelRatio || 1;
        const logicalSize = 400;
        canvas.width = logicalSize * dpr;
        canvas.height = logicalSize * dpr;
        canvas.style.width = `${logicalSize}px`;
        canvas.style.height = `${logicalSize}px`;
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);

        let currentRotation = 0; // Cumulative angle in radians
        let spinning = false;

        function renderTags() {
            tagsWrapper.innerHTML = '';
            options.forEach((opt, idx) => {
                const tag = document.createElement('div');
                tag.className = 'choice-tag';
                tag.innerHTML = `<span>${opt}</span><button class="tag-remove" onclick="removeOption(${idx})">×</button>`;
                tagsWrapper.appendChild(tag);
            });
            spinBtn.disabled = options.length < 2;
        }

        function removeOption(index) {
            if (spinning) return;
            options.splice(index, 1);
            renderTags();
            drawWheel(currentRotation);
        }

        addBtn.addEventListener('click', () => {
            const val = choiceInput.value.trim();
            if (val && !options.includes(val)) {
                options.push(val);
                choiceInput.value = '';
                renderTags();
                drawWheel(currentRotation);
            }
        });

        choiceInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') addBtn.click();
        });

        // Normalize an angle to be between -PI and PI
        function normalizeAngle(angle) {
            let norm = angle % (2 * Math.PI);
            if (norm < -Math.PI) norm += 2 * Math.PI;
            if (norm > Math.PI) norm -= 2 * Math.PI;
            return norm;
        }

        // Draw current wheel state on Canvas
        function drawWheel(angle) {
            const width = logicalSize;
            const height = logicalSize;
            const centerX = width / 2;
            const centerY = height / 2;
            const radius = width / 2 - 10;

            ctx.clearRect(0, 0, width, height);

            const N = options.length;
            if (N === 0) return;
            const arcSize = (2 * Math.PI) / N;

            ctx.save();
            ctx.translate(centerX, centerY);
            ctx.rotate(angle);

            for (let i = 0; i < N; i++) {
                const startAngle = i * arcSize;
                const endAngle = startAngle + arcSize;

                // Segment path
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.arc(0, 0, radius, startAngle, endAngle);
                ctx.closePath();
                ctx.fillStyle = colors[i % colors.length];
                ctx.fill();

                // Segment outline
                ctx.lineWidth = 4;
                ctx.strokeStyle = '#1c1917';
                ctx.stroke();

                // Render option text inside slice
                ctx.save();
                const midAngle = startAngle + arcSize / 2;
                ctx.rotate(midAngle);
                
                ctx.fillStyle = '#1c1917';
                ctx.font = '800 13px "Lexend", sans-serif';
                ctx.textAlign = 'right';
                ctx.textBaseline = 'middle';
                
                let text = options[i];
                const maxTextWidth = radius - 45;
                if (ctx.measureText(text).width > maxTextWidth) {
                    while (text.length > 0 && ctx.measureText(text + '...').width > maxTextWidth) {
                        text = text.slice(0, -1);
                    }
                    text = text + '...';
                }
                
                ctx.fillText(text, radius - 20, 0);
                ctx.restore();
            }

            ctx.restore();

            // Center hub cap
            ctx.beginPath();
            ctx.arc(centerX, centerY, 32, 0, 2 * Math.PI);
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            ctx.lineWidth = 5;
            ctx.strokeStyle = '#1c1917';
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(centerX, centerY, 10, 0, 2 * Math.PI);
            ctx.fillStyle = '#1c1917';
            ctx.fill();
        }

        // Handle physical pointer needle wiggle in animation
        function updatePointerWiggle(angle) {
            const N = options.length;
            const arcSize = (2 * Math.PI) / N;
            
            // Pointer is at 12 o'clock, which maps to 1.5 * PI radians
            const pointerAngle = 1.5 * Math.PI; 
            
            let pointerRotation = 0;
            const thresholdLeft = -0.15; // radians before pointer
            const thresholdRight = 0.05;  // radians after pointer

            for (let i = 0; i < N; i++) {
                // Determine absolute dividing line angle on wheel
                const dividerAngle = angle + i * arcSize;
                const diff = normalizeAngle(dividerAngle - pointerAngle);

                if (diff >= thresholdLeft && diff <= thresholdRight) {
                    if (diff < 0) {
                        // Pushed clockwise by incoming segment divider
                        pointerRotation = 18 * (1 - (diff / thresholdLeft));
                    } else {
                        // Snapping back after divider clears
                        pointerRotation = 18 * (1 - (diff / thresholdRight));
                    }
                    break; // Only one divider wiggles the needle at any time
                }
            }

            pointer.style.transform = `rotate(${pointerRotation}deg)`;
        }

        // Spin triggers
        spinBtn.addEventListener('click', () => {
            if (spinning || options.length < 2) return;

            spinning = true;
            spinBtn.disabled = true;
            winnerBox.classList.remove('active');

            const winnerIndex = Math.floor(Math.random() * options.length);
            const finalChoice = options[winnerIndex];

            // Wheel segments start at 3 o'clock (0 rad) and rotate clockwise.
            // Pointer is at 12 o'clock (1.5 * PI rad).
            // To align winnerIndex's middle under pointer, target rotation:
            const N = options.length;
            const arcSize = (2 * Math.PI) / N;
            
            // Randomize stop offset within middle 60% of the segment to look organic
            const sliceRandomFactor = 0.2 + Math.random() * 0.6;
            const targetSegmentAngle = (winnerIndex + sliceRandomFactor) * arcSize;

            const pointerAngle = 1.5 * Math.PI;
            let targetOffset = pointerAngle - targetSegmentAngle;
            
            // Adjust offset to ensure we spin clockwise
            while (targetOffset < 0) {
                targetOffset += 2 * Math.PI;
            }

            // Spin 6-9 complete rotations before landing
            const baseRotations = 6 + Math.floor(Math.random() * 4);
            const totalRotation = baseRotations * (2 * Math.PI) + targetOffset;

            const startAngle = currentRotation;
            const duration = 5000; // 5 seconds spin animation
            let startTime = null;

            function animate(timestamp) {
                if (!startTime) startTime = timestamp;
                const elapsed = timestamp - startTime;
                const progress = Math.min(elapsed / duration, 1);

                // Cubic ease-out curve for smooth slowing down
                const easeOut = 1 - Math.pow(1 - progress, 3);
                currentRotation = startAngle + totalRotation * easeOut;

                drawWheel(currentRotation);
                updatePointerWiggle(currentRotation);

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    spinning = false;
                    spinBtn.disabled = false;

                    // Display winning modal/box
                    winnerBox.innerHTML = `<span style="font-size:12px; text-transform:uppercase; color:var(--text-muted); display:block; margin-bottom:4px;">Wheel Resolution</span> ✨ ${finalChoice} ✨`;
                    winnerBox.classList.add('active');
                }
            }

            requestAnimationFrame(animate);
        });

        // Initialize state
        renderTags();
        drawWheel(currentRotation);
    </script>
</body>
</html>
