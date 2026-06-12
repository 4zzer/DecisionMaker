<?php
session_start();

// Check login status (based on your rapid-picks-plan.md)
$is_logged_in = isset($_SESSION['user_id']);

// Pull username if logged in
$username = $is_logged_in && isset($_SESSION['username']) ? $_SESSION['username'] : "Player 1";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DecisionMaker | Choose Wise</title>
    <!-- Google Fonts for Bold Geometric Look -->
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&family=Public+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* --- DESIGN CORE VARIABLES --- */
        :root {
            /* Anti-glare unbleached paper background */
            --bg-main: #dfded9; 
            --bg-card: #ffffff;
            --text-dark: #1c1917;
            --text-muted: #57534e;
            --border-thick: 4px solid #1c1917;
            --border-thin: 2px solid #1c1917;
            
            /* Saturated Flat Colors */
            --color-rapid: #facc15;      /* Sunny Gold */
            --color-smart: #a855f7;      /* Royal Lavender */
            --color-utility: #3b82f6;    /* Sky Blue */
            --color-warning: #f97316;    /* Amber Orange */
            
            /* Hard Block Shadows */
            --shadow-flat-sm: 5px 5px 0px #1c1917;
            --shadow-flat-md: 10px 10px 0px #1c1917;
            --shadow-flat-lg: 14px 14px 0px #1c1917;
            
            --font-display: 'Lexend', sans-serif;
            --font-body: 'Public Sans', sans-serif;
        }

        /* --- GLOBAL LAYOUT & SCROLLBAR ELIMINATION --- */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            background-color: var(--bg-main);
            color: var(--text-dark);
            font-family: var(--font-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            overflow-y: auto;
            position: relative;
            z-index: 0;

            /* Anti-glare architectural dot matrix background pattern */
            background-image: radial-gradient(rgba(28, 25, 23, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }
        
        a { text-decoration: none; color: inherit; }


        /* --- NAVIGATION --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 5%;
            background: var(--bg-card);
            border-bottom: var(--border-thick);
            position: relative;
            z-index: 10;
        }
        .logo {
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }
        .nav-actions { display: flex; gap: 15px; align-items: center; }
        
        .btn {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 15px;
            padding: 11px 22px;
            border: var(--border-thin);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.1s ease;
            box-shadow: var(--shadow-flat-sm);
        }
        .btn:active {
            transform: translate(3px, 3px);
            box-shadow: 1px 1px 0px var(--text-dark);
        }
        .btn-white { background: #ffffff; color: var(--text-dark); }
        .btn-utility { background: var(--color-utility); color: #ffffff; }
        
        .user-status {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 15px;
            background: #ffffff;
            padding: 9px 18px;
            border: var(--border-thin);
            border-radius: 8px;
        }

        /* --- HERO AREA (Optimized Content Layout) --- */
        .hero {
            text-align: center;
            padding: 40px 20px 25px;
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 5;
        }
        
        .hero-badge {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            background: var(--bg-card);
            border: var(--border-thick);
            padding: 6px 20px;
            border-radius: 50px;
            box-shadow: var(--shadow-flat-sm);
            margin-bottom: 18px;
            display: inline-block;
        }

        .hero h1 {
            font-family: var(--font-display);
            font-size: 3.8rem;
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -1.5px;
            text-shadow: 2px 2px 0px #ffffff;
        }
        .hero h1 span {
            background: var(--color-rapid);
            padding: 0 14px;
            display: inline-block;
            border: var(--border-thick);
            box-shadow: var(--shadow-flat-sm);
            transform: rotate(-2deg);
            text-shadow: none;
        }

        .guest-banner {
            background: #ffedd5;
            color: var(--text-dark);
            border: var(--border-thin);
            box-shadow: var(--shadow-flat-sm);
            padding: 12px 24px;
            border-radius: 8px;
            font-family: var(--font-body);
            font-weight: 700;
            font-size: 14px;
            margin-top: 18px;
            display: inline-block;
            border-left: 8px solid var(--color-warning);
        }

        /* --- CARDS DISPLAY GRID (Scaled up content cleanly) --- */
        .grid-container {
            display: flex;
            justify-content: center;
            gap: 45px;
            padding: 10px 5% 30px;
            max-width: 1150px;
            margin: 0 auto;
            width: 100%;
            flex-wrap: wrap;
            position: relative;
            z-index: 5;
        }
        
        .choice-card {
            background: var(--bg-card);
            border: var(--border-thick);
            border-radius: 14px;
            padding: 42px;
            flex: 1;
            min-width: 320px;
            max-width: 490px;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-flat-lg);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .choice-card:hover:not(.disabled) {
            transform: translate(-5px, -5px);
            box-shadow: 18px 18px 0px var(--text-dark);
        }

        .card-rapid-picks { border-top: 18px solid var(--color-rapid); }
        .card-smart-decision { border-top: 18px solid var(--color-smart); }

        .choice-card h2 {
            font-family: var(--font-display);
            font-size: 30px;
            font-weight: 900;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }
        .choice-card p {
            color: var(--text-muted);
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 35px;
            font-weight: 500;
            flex-grow: 1;
        }

        /* Action Buttons */
        .card-action {
            display: block;
            text-align: center;
            padding: 16px;
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 17px;
            border: var(--border-thin);
            border-radius: 9px;
            box-shadow: var(--shadow-flat-sm);
            transition: transform 0.1s, box-shadow 0.1s;
        }
        .card-action:active {
            transform: translate(3px, 3px);
            box-shadow: 1px 1px 0px var(--text-dark);
        }
        .action-rapid { background: var(--color-rapid); color: var(--text-dark); }
        .action-smart { background: var(--color-smart); color: #ffffff; }

        /* Lock States */
        .disabled {
            background: #e4e2dd;
            opacity: 0.9;
            cursor: not-allowed;
        }
        .action-locked {
            background: #d6d3d1;
            color: var(--text-muted);
            box-shadow: none;
            pointer-events: none;
        }

        @media (max-width: 1024px) {
            .hero h1 {
                font-size: 3rem;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 30px 15px 15px;
            }
            .hero h1 {
                font-size: 2.2rem;
            }
            .grid-container {
                gap: 25px;
                padding: 10px 5% 40px;
            }
            .choice-card {
                padding: 30px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                flex-direction: column;
                gap: 12px;
                padding: 15px 5%;
                text-align: center;
            }
            .nav-actions {
                width: 100%;
                justify-content: center;
            }
            .hero h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

    <!-- MASSIVE BACKGROUND ELEMENTS REMOVED -->
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">🎯 DecisionMaker</div>
        <div class="nav-actions">
            <a href="index.php" class="btn btn-white">🏠 Home</a>
            <?php if (!$is_logged_in): ?>
                <a href="login.php" class="btn btn-white">Log In</a>
                <a href="register.php" class="btn btn-utility">Sign Up</a>
            <?php else: ?>
                <div class="user-status">👤 <?php echo htmlspecialchars($username); ?></div>
                <a href="logout.php" class="btn btn-white">Log Out</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="hero">
        <div class="hero-badge">⚙️ The Ultimate Decision Engine</div>
        
        <h1>Overthinking ends here.<br>Turn options into <span>answers.</span></h1>

        <?php if (!$is_logged_in): ?>
            <!-- Guest Banner -->
            <div class="guest-banner">
                💡 Guest Session: Register a free profile to unlock the AI-guided Smart Logic Engine.
            </div>
        <?php endif; ?>
    </header>

    <!-- DUAL OPTION SELECTION GRID -->
    <main class="grid-container">
        
        <!-- RAPID PICKS (Always Open) -->
        <div class="choice-card card-rapid-picks">
            <h2>Rapid Picks</h2>
            <p>Fast, friction-free random choice tools. Settle quick dilemmas instantly using custom wheels, simple coin flips, or randomized draws. No account configuration required.</p>
            <a href="rapid-picks.php" class="card-action action-rapid">Launch Quick Tools &rarr;</a>
        </div>

        <!-- SMART DECISION (Requires Authentication) -->
        <?php if (!$is_logged_in): ?>
            <!-- Locked View -->
            <div class="choice-card card-smart-decision disabled" title="Please log in or sign up to access Smart Decisions.">
                <h2>Smart Decision</h2>
                <p>Guided analytical evaluator. Weigh multiple items precisely, go through structured questions, and use deep background logic to break close ties.</p>
                <div class="card-action action-locked">🔒 Sign In to Unlock</div>
            </div>
        <?php else: ?>
            <!-- Logged-in view -->
            <div class="choice-card card-smart-decision">
                <h2>Smart Decision</h2>
                <p>Guided analytical evaluator. Weigh multiple items precisely, go through structured questions, and use deep background logic to break close ties.</p>
                <a href="smart-decision.php" class="card-action action-smart">Analyze Decision &rarr;</a>
            </div>
        <?php endif; ?>

    </main>

</body>
</html>