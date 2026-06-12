<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coin Flip | DecisionMaker</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&family=Public+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #dfded9; 
            --bg-card: #ffffff;
            --text-dark: #1c1917;
            --border-thick: 4px solid #1c1917;
            --color-rapid: #facc15;
            --shadow-flat-md: 8px 8px 0px #1c1917;
            --font-display: 'Lexend', sans-serif;
            --font-body: 'Public Sans', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: var(--bg-main); color: var(--text-dark);
            font-family: var(--font-body); height: 100vh;
            display: flex; flex-direction: column;
            background-image: radial-gradient(rgba(28, 25, 23, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }

        /* Top Nav Area */
        .tool-header { padding: 20px 5%; display: flex; align-items: center; }
        .back-link { font-weight: 800; font-size: 16px; text-decoration: none; color: var(--text-dark); background: var(--bg-card); padding: 10px 20px; border: 2px solid var(--text-dark); border-radius: 8px; box-shadow: 4px 4px 0px var(--text-dark); transition: transform 0.1s; }
        .back-link:active { transform: translate(3px, 3px); box-shadow: 1px 1px 0px var(--text-dark); }

        /* Centered Tool Area */
        .tool-container {
            flex-grow: 1; display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 40px;
        }

        .title { font-family: var(--font-display); font-size: 2.5rem; font-weight: 900; }

        /* --- COIN FLIP 3D CSS --- */
        .coin-scene { width: 200px; height: 200px; perspective: 600px; }
        .coin {
            width: 100%; height: 100%; position: relative;
            transition: transform 2s cubic-bezier(0.25, 1, 0.5, 1); /* Smooth snap at the end */
            transform-style: preserve-3d;
        }
        .coin-face {
            position: absolute; width: 100%; height: 100%;
            border-radius: 50%; border: 8px solid var(--text-dark);
            display: flex; align-items: center; justify-content: center;
            font-family: var(--font-display); font-size: 2rem; font-weight: 900;
            backface-visibility: hidden; background: var(--color-rapid);
            box-shadow: inset 0px 0px 0px 8px rgba(0,0,0,0.1);
        }
        .coin-face-front { transform: rotateY(0deg); }
        .coin-face-back { transform: rotateY(180deg); background: #fef08a; /* Lighter yellow for tails */ }

        /* Action UI */
        .btn-flip {
            font-family: var(--font-display); font-size: 1.2rem; font-weight: 900;
            padding: 16px 40px; border: var(--border-thick); border-radius: 12px;
            background: var(--text-dark); color: #fff; cursor: pointer;
            box-shadow: var(--shadow-flat-md); transition: all 0.1s;
        }
        .btn-flip:active { transform: translate(4px, 4px); box-shadow: 4px 4px 0px var(--text-dark); }
        .btn-flip:disabled { opacity: 0.7; cursor: not-allowed; transform: translate(4px, 4px); box-shadow: 4px 4px 0px var(--text-dark); }

        .result-text { font-family: var(--font-display); font-size: 1.5rem; font-weight: 800; min-height: 36px; color: var(--text-muted); }
        .result-text.highlight { color: var(--text-dark); transform: scale(1.1); transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    </style>
</head>
<body>

    <div class="tool-header">
        <a href="../rapid-picks.php" class="back-link">← Back to Tools</a>
    </div>

    <div class="tool-container">
        <h1 class="title">Coin Flip</h1>

        <div class="coin-scene">
            <div class="coin" id="coin">
                <div class="coin-face coin-face-front">HEADS</div>
                <div class="coin-face coin-face-back">TAILS</div>
            </div>
        </div>

        <button class="btn-flip" id="flip-btn">FLIP COIN</button>
        <div class="result-text" id="result-text">Ready to flip.</div>
    </div>

    <script>
        const coin = document.getElementById('coin');
        const flipBtn = document.getElementById('flip-btn');
        const resultText = document.getElementById('result-text');
        
        let isFlipping = false;
        let currentRotation = 0; // Keep track so consecutive flips keep spinning in the same direction

        flipBtn.addEventListener('click', () => {
            if (isFlipping) return;
            
            isFlipping = true;
            flipBtn.disabled = true;
            resultText.innerText = "Flipping...";
            resultText.classList.remove('highlight');

            // Logic: 0 for Heads, 1 for Tails
            const isHeads = Math.random() < 0.5;
            
            // To make it look like a real flip, we add multiple full rotations (360s)
            // Plus an extra 180 if it lands on tails.
            const spins = 5; // Spin 5 times in the air
            const spinDegrees = spins * 360;
            const extraDegrees = isHeads ? 0 : 180;
            
            currentRotation += spinDegrees + extraDegrees;

            // Apply CSS transform
            coin.style.transform = `rotateY(${currentRotation}deg)`;

            // Wait for CSS transition to finish (2 seconds as defined in CSS)
            setTimeout(() => {
                isFlipping = false;
                flipBtn.disabled = false;
                resultText.innerText = isHeads ? "It's HEADS!" : "It's TAILS!";
                resultText.classList.add('highlight');
                
                // Optional: Normalize the rotation back to a standard 0/180 so the number doesn't grow infinitely
                // Done silently by briefly disabling transition
                setTimeout(() => {
                    coin.style.transition = 'none';
                    currentRotation = isHeads ? 0 : 180;
                    coin.style.transform = `rotateY(${currentRotation}deg)`;
                    // Re-enable transition for next flip
                    setTimeout(() => { coin.style.transition = 'transform 2s cubic-bezier(0.25, 1, 0.5, 1)'; }, 50);
                }, 500);

            }, 2000);
        });
    </script>
</body>
</html>