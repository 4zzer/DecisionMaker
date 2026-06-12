<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Opener | DecisionMaker</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&family=Public+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #dfded9; 
            --bg-card: #ffffff;
            --text-dark: #1c1917;
            --border-thick: 4px solid #1c1917;
            --border-thin: 2px solid #1c1917;
            --shadow-flat-sm: 4px 4px 0px #1c1917;
            --shadow-flat-md: 8px 8px 0px #1c1917;
            --font-display: 'Lexend', sans-serif;
            --font-body: 'Public Sans', sans-serif;

            /* CS Case Rarity Colorways */
            --rarity-common: #3b82f6;       /* Blue Mil-spec */
            --rarity-classified: #a855f7;   /* Purple Classified */
            --rarity-special: #facc15;      /* Gold Special Item */
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: var(--bg-main); color: var(--text-dark);
            font-family: var(--font-body); min-height: 100vh; padding-bottom: 60px;
            background-image: radial-gradient(rgba(28, 25, 23, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }

        .tool-header { padding: 20px 5%; }
        .back-link { font-family: var(--font-display); font-weight: 800; text-decoration: none; color: var(--text-dark); background: var(--bg-card); padding: 10px 20px; border: var(--border-thin); border-radius: 8px; box-shadow: var(--shadow-flat-sm); display: inline-block; }
        
        .main-wrapper { max-width: 900px; margin: 0 auto; padding: 0 20px; display: flex; flex-direction: column; gap: 40px; align-items: center; }
        .title { font-family: var(--font-display); font-size: 2.5rem; font-weight: 900; letter-spacing: -1px; text-align: center; }

        /* --- TICKER MECHANICS --- */
        .ticker-viewport {
            position: relative; width: 100%; max-width: 750px; height: 140px;
            background: #1c1917; border: var(--border-thick); border-radius: 16px;
            overflow: hidden; box-shadow: var(--shadow-flat-md);
        }
        /* Center marker target line */
        .ticker-viewport::before {
            content: ''; position: absolute; top: 0; left: 50%; width: 6px; height: 100%;
            background: #ef4444; z-index: 10; transform: translateX(-50%);
            box-shadow: 0 0 8px rgba(239, 68, 68, 0.8);
        }
        .ticker-ribbon {
            display: flex; position: absolute; left: 0; top: 15px; height: 106px;
            transform: translateX(0px);
        }
        .case-item {
            width: 120px; height: 106px; margin: 0 4px; background: #292524;
            border: 3px solid #44403c; border-radius: 8px; flex-shrink: 0;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 8px; text-align: center; color: #fff; font-family: var(--font-display);
            font-size: 13px; font-weight: 800; overflow: hidden; word-break: break-word;
            border-bottom: 8px solid var(--rarity-special); /* Default fallback strip */
            transition: border-bottom 0.5s ease, box-shadow 0.5s ease;
        }
        .case-item.winner {
            border-bottom: 8px solid var(--rarity-special) !important;
            box-shadow: 0 0 15px var(--rarity-special);
        }

        /* --- CONTROLS / INPUT MANAGEMENT --- */
        .input-card {
            background: var(--bg-card); border: var(--border-thick); border-radius: 16px;
            padding: 24px; width: 100%; max-width: 600px; box-shadow: var(--shadow-flat-md);
        }
        .input-card h3 { font-family: var(--font-display); font-size: 1.2rem; font-weight: 800; margin-bottom: 12px; }
        .input-group { display: flex; gap: 10px; margin-bottom: 16px; }
        .input-field {
            flex-grow: 1; padding: 12px; font-family: var(--font-body); font-weight: 600;
            border: var(--border-thin); border-radius: 8px; outline: none; font-size: 15px;
        }
        .input-field:focus { border-color: var(--rarity-classified); }
        
        .tags-container { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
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
            font-weight: 900; padding: 15px; border: var(--border-thick); border-radius: 12px;
            width: 100%; max-width: 600px; display: none; background: var(--bg-card);
            box-shadow: var(--shadow-flat-md); transform: scale(0.95); transition: transform 0.2s;
        }
        .modal-winner.active { display: block; transform: scale(1); animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }

        @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body>

    <div class="tool-header">
        <a href="../rapid-picks.php" class="back-link">← Back to Tools</a>
    </div>

    <div class="main-wrapper">
        <h1 class="title">CS Case Opener</h1>

        <div class="ticker-viewport">
            <div class="ticker-ribbon" id="ribbon">
                </div>
        </div>

        <div class="modal-winner" id="winner-box"></div>

        <div class="input-card">
            <h3>Configure Unboxing Pool</h3>
            <div class="input-group">
                <input type="text" class="input-field" id="choice-input" placeholder="Enter an option..." maxlength="24">
                <button class="btn-action" id="add-btn" style="width: auto; padding: 0 20px; font-size: 15px;">Add</button>
            </div>
            
            <div class="tags-container" id="tags-wrapper">
                </div>

            <button class="btn-action" id="open-btn" disabled>UNBOX CASE</button>
        </div>
    </div>

    <script>
        // Track input dataset entirely on front-end array
        let options = ["Pizza", "Burgers", "Salad", "Sushi"];
        const rarities = [
            { class: 'rarity-common', color: 'var(--rarity-common)', label: 'MIL-SPEC' },
            { class: 'rarity-classified', color: 'var(--rarity-classified)', label: 'CLASSIFIED' },
            { class: 'rarity-special', color: 'var(--rarity-special)', label: '🌟 SPECIAL' }
        ];

        const ribbon = document.getElementById('ribbon');
        const openBtn = document.getElementById('open-btn');
        const addBtn = document.getElementById('add-btn');
        const choiceInput = document.getElementById('choice-input');
        const tagsWrapper = document.getElementById('tags-wrapper');
        const winnerBox = document.getElementById('winner-box');

        const itemWidth = 128; // width (120px) + margins (4px left/right)
        let spinning = false;

        function renderTags() {
            tagsWrapper.innerHTML = '';
            options.forEach((opt, idx) => {
                const tag = document.createElement('div');
                tag.className = 'choice-tag';
                tag.innerHTML = `<span>${opt}</span><button class="tag-remove" onclick="removeOption(${idx})">×</button>`;
                tagsWrapper.appendChild(tag);
            });
            openBtn.disabled = options.length < 2;
        }

        function removeOption(index) {
            if (spinning) return;
            options.splice(index, 1);
            renderTags();
            buildRibbon();
        }

        addBtn.addEventListener('click', () => {
            const val = choiceInput.value.trim();
            if (val && !options.includes(val)) {
                options.push(val);
                choiceInput.value = '';
                renderTags();
                buildRibbon();
            }
        });

        choiceInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') addBtn.click();
        });

        // Generate dynamic deck of items across ribbon
        function buildRibbon() {
            ribbon.innerHTML = '';
            ribbon.style.transition = 'none';
            ribbon.style.transform = 'translateX(0px)';
            
            // Generate 60 structural array placeholders to simulate real scroll weight
            for (let i = 0; i < 60; i++) {
                const itemText = options[i % options.length];
                const element = document.createElement('div');
                element.className = 'case-item';
                
                // Randomize rarities dynamically to make the ticker look natural and organic
                const rand = Math.random();
                let rarity;
                if (rand < 0.70) {
                    rarity = rarities[0]; // 70% Mil-spec (Blue)
                } else if (rand < 0.95) {
                    rarity = rarities[1]; // 25% Classified (Purple)
                } else {
                    rarity = rarities[2]; // 5% Special (Gold)
                }

                element.style.borderBottom = `8px solid ${rarity.color}`;
                element.innerHTML = `<span style="font-size:10px; opacity:0.4; margin-bottom:4px;">${rarity.label}</span><div>${itemText}</div>`;
                ribbon.appendChild(element);
            }
        }

        openBtn.addEventListener('click', () => {
            if (spinning || options.length < 2) return;
            
            spinning = true;
            openBtn.disabled = true;
            winnerBox.classList.remove('active');

            // --- 1. RESET TICKER STATE INSTANTLY ---
            ribbon.style.transition = 'none';
            ribbon.style.transform = 'translateX(0px)';
            
            // Re-shuffle and clean out the old winner text/borders from the previous spin
            buildRibbon(); 
            
            // --- 2. FORCE BROWSER REFLOW ---
            // This line forces the browser to commit the 0px snap layout instantly 
            // before calculating the next CSS transition framework.
            ribbon.offsetHeight; 

            // --- 3. EXECUTE NEW SPIN ANIMATION ---
            requestAnimationFrame(() => {
                // Pick standard random targeting block index near end of ribbon sequence
                const targetIndex = 48; 
                const finalChoice = options[Math.floor(Math.random() * options.length)];
                
                // Hot patch target structural cell element manually before starting execution sequence
                const targetCard = ribbon.children[targetIndex];
                // Keep the randomly assigned border-bottom and label during the spin, just replace the inner text
                const textDiv = targetCard.querySelector('div');
                if (textDiv) textDiv.textContent = finalChoice;

                // Calculate precise viewport align layout geometry transform
                const viewportWidth = document.querySelector('.ticker-viewport').offsetWidth;
                const centerOffset = viewportWidth / 2;
                
                // Randomize position shift values inside the block boundary so it doesn't always lock dead center
                const innerCardVariance = Math.floor(Math.random() * 80) - 40; 
                const stopPoint = -((targetIndex * itemWidth) + (itemWidth / 2) - centerOffset + innerCardVariance);

                // Re-apply long ease transform properties
                ribbon.style.transition = 'transform 4.5s cubic-bezier(0.1, 0.75, 0.15, 1)';
                ribbon.style.transform = `translateX(${stopPoint}px)`;

                setTimeout(() => {
                    spinning = false;
                    openBtn.disabled = false;
                    
                    // Style the target card as the special winner drop now!
                    const goldRarity = rarities[2];
                    targetCard.style.borderBottom = ''; // Clear inline border styling to let .winner class take precedence
                    targetCard.classList.add('winner');
                    targetCard.innerHTML = `<span style="font-size:10px; color:${goldRarity.color}; font-weight:900;">★ DROP ★</span><div>${finalChoice}</div>`;

                    // Flash neon result frame updates
                    winnerBox.innerHTML = `<span style="font-size:12px; text-transform:uppercase; color:var(--text-muted); display:block; margin-bottom:4px;">Unboxed Resolution</span> ✨ ${finalChoice} ✨`;
                    winnerBox.classList.add('active');
                }, 4600);
            });
        });

        // Initialize view blocks on mount
        renderTags();
        buildRibbon();
    </script>
</body>
</html>