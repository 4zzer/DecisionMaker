<?php
session_start();
// Toggle this to test guest vs logged-in states
$is_logged_in = isset($_SESSION['user_id']) ? true : false; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapid Picks | DecisionMaker</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&family=Public+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #dfded9; 
            --bg-card: #ffffff;
            --text-dark: #1c1917;
            --text-muted: #57534e;
            --border-thick: 4px solid #1c1917;
            --border-thin: 2px solid #1c1917;
            
            /* Neubrutalist Tool Colors */
            --color-teal: #14b8a6;      
            --color-pink: #ec4899;      
            --color-orange: #f97316;    
            --color-purple: #a855f7;    
            --color-blue: #3b82f6;      
            --color-yellow: #facc15;    
            
            --shadow-flat-sm: 4px 4px 0px #1c1917;
            --shadow-flat-md: 8px 8px 0px #1c1917;
            
            --font-display: 'Lexend', sans-serif;
            --font-body: 'Public Sans', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: var(--bg-main);
            color: var(--text-dark);
            font-family: var(--font-body);
            background-image: radial-gradient(rgba(28, 25, 23, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
            padding-bottom: 60px;
        }

        /* --- NAVBAR --- */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 5%; background: var(--bg-card); border-bottom: var(--border-thick);
        }
        .logo { font-family: var(--font-display); font-size: 24px; font-weight: 900; letter-spacing: -0.5px; }
        .btn {
            font-family: var(--font-display); font-weight: 800; font-size: 15px;
            padding: 11px 22px; border: var(--border-thin); border-radius: 8px;
            cursor: pointer; box-shadow: var(--shadow-flat-sm); background: #ffffff;
            text-decoration: none; color: var(--text-dark); display: inline-block;
        }

        /* --- HEADER --- */
        .page-header { max-width: 1200px; margin: 40px auto 20px; padding: 0 5%; }
        .back-link { font-weight: 800; text-decoration: none; color: var(--text-dark); display: inline-block; margin-bottom: 10px; transition: transform 0.1s; }
        .back-link:hover { transform: translateX(-4px); }
        .page-header h1 { font-family: var(--font-display); font-size: 3rem; font-weight: 900; letter-spacing: -1px; }

        /* --- GRID --- */
        .section-title {
            max-width: 1200px; margin: 40px auto 20px; padding: 0 5%;
            font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;
            display: flex; align-items: center; gap: 12px;
        }
        .section-title span { background: var(--text-dark); color: #fff; padding: 4px 12px; border-radius: 50px; font-size: 14px; }
        
        .tools-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px; max-width: 1200px; margin: 0 auto; padding: 0 5%;
        }

        .tool-card {
            background: var(--bg-card); border: var(--border-thick); border-radius: 12px;
            padding: 24px; box-shadow: var(--shadow-flat-md);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            display: flex; flex-direction: column; gap: 12px; text-decoration: none; color: inherit;
            position: relative; cursor: pointer;
        }
        .tool-card:hover:not(.locked) { transform: translate(-4px, -4px); box-shadow: 12px 12px 0px var(--text-dark); }
        
        .tool-icon { font-size: 32px; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border: var(--border-thick); border-radius: 12px; box-shadow: var(--shadow-flat-sm); }
        .tool-card h3 { font-family: var(--font-display); font-size: 1.3rem; font-weight: 800; }
        .tool-card p { color: var(--text-muted); font-weight: 500; font-size: 15px; line-height: 1.4; }

        /* Locked Styles */
        .tool-card.locked { background: #e7e5e4; cursor: not-allowed; }
        .tool-card.locked .tool-icon { filter: grayscale(100%); opacity: 0.5; }
        .lock-badge {
            position: absolute; top: 20px; right: 20px; background: var(--text-dark); color: #fff;
            font-family: var(--font-display); font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 50px;
        }

        /* --- MODAL --- */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(28, 25, 23, 0.6); backdrop-filter: blur(4px);
            display: flex; align-items: center; justify-content: center;
            z-index: 100; opacity: 0; pointer-events: none; transition: opacity 0.2s;
        }
        .modal-overlay.active { opacity: 1; pointer-events: auto; }
        .modal-card {
            background: var(--bg-card); border: var(--border-thick); border-radius: 16px;
            padding: 40px; max-width: 400px; text-align: center; box-shadow: 16px 16px 0px var(--text-dark);
        }
        .modal-card h2 { font-family: var(--font-display); font-size: 1.8rem; font-weight: 900; margin-bottom: 12px; }
        .modal-card p { margin-bottom: 24px; color: var(--text-muted); font-weight: 500; }
        .modal-actions { display: flex; flex-direction: column; gap: 12px; }
        .btn-close { margin-top: 16px; background: none; border: none; font-weight: 800; color: var(--text-muted); cursor: pointer; text-decoration: underline; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">⚙️ DecisionMaker</div>
        <a href="index.php" class="btn">Home</a>
    </nav>

    <div class="page-header">
        <a href="index.php" class="back-link">← Back to Dashboard</a>
        <h1>Rapid Picks</h1>
    </div>

    <div class="section-title">Free Arcade <span>No Account Required</span></div>
    <div class="tools-grid">
        <a href="tools/coin-flip.php" class="tool-card">
            <div class="tool-icon" style="background: var(--color-teal);">🪙</div>
            <h3>Coin Flip</h3>
            <p>Heads or tails. Pure, unadulterated 50/50 balance.</p>
        </a>
        <a href="tools/color-wheel.php" class="tool-card">
            <div class="tool-icon" style="background: var(--color-pink);">🎡</div>
            <h3>Color Wheel</h3>
            <p>Spin a vibrant geometric matrix to pick your fate.</p>
        </a>
        <a href="tools/case-opener.php" class="tool-card">
            <div class="tool-icon" style="background: var(--color-orange);">📦</div>
            <h3>Case Opener</h3>
            <p>CS-style horizontal scrolling ticker. Spin for high-tier resolutions.</p>
        </a>
    </div>

    <div class="section-title">High-Octane Dynamics <span>Members Only</span></div>
    <div class="tools-grid">
        
        <?php 
        $members_tools = [
            ["icon" => "🟢", "color" => "var(--color-purple)", "title" => "Plinko Drop", "desc" => "Drop the chip down a chaotic peg grid to map directly onto random decisions.", "url" => "tools/plinko.php"],
            ["icon" => "🥛", "color" => "var(--color-blue)", "title" => "Shell Game", "desc" => "Three cups, one solution. Shifts at blind, ultra-peak speeds.", "url" => "tools/shell-game.php"],
            ["icon" => "🐌", "color" => "var(--color-yellow)", "title" => "Snail Race", "desc" => "Place your options on micro-snails. A lightning-fast 5-8 second racetrack.", "url" => "tools/snail-race.php"]
        ];

        foreach ($members_tools as $tool): 
            if (!$is_logged_in): ?>
                <div class="tool-card locked" onclick="openModal()">
                    <div class="lock-badge">🔒 Members Only</div>
                    <div class="tool-icon" style="background: <?php echo $tool['color']; ?>;"><?php echo $tool['icon']; ?></div>
                    <h3><?php echo $tool['title']; ?></h3>
                    <p><?php echo $tool['desc']; ?></p>
                </div>
            <?php else: ?>
                <a href="<?php echo $tool['url']; ?>" class="tool-card">
                    <div class="tool-icon" style="background: <?php echo $tool['color']; ?>;"><?php echo $tool['icon']; ?></div>
                    <h3><?php echo $tool['title']; ?></h3>
                    <p><?php echo $tool['desc']; ?></p>
                </a>
            <?php endif; 
        endforeach; ?>

    </div>

    <div class="modal-overlay" id="authModal">
        <div class="modal-card">
            <h2>Unlock Premium Modules</h2>
            <p>Create a free account to gain full access to physics-driven Plinko, hyper-speed shell setups, and instant snail racing.</p>
            <div class="modal-actions">
                <a href="register.php" class="btn" style="background: var(--text-dark); color: white;">Register Free</a>
                <a href="login.php" class="btn">Log In</a>
            </div>
            <button class="btn-close" onclick="closeModal()">Return to Free Mode</button>
        </div>
    </div>

    <script>
        const modal = document.getElementById('authModal');
        function openModal() { modal.classList.add('active'); }
        function closeModal() { modal.classList.remove('active'); }
        modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    </script>
</body>
</html>