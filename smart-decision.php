<?php
ob_start();
require_once 'includes/session.php';
require_once 'connection/db.php';
require_once 'includes/ai-api.php';

// Initialize session state if not already set
if (!isset($_SESSION['smart_decision'])) {
    $_SESSION['smart_decision'] = [
        'choices' => [],
        'context' => '',
        'questions' => [],
        'factors' => [],
        'answers' => [],
        'scores' => [],
        'tiebreaker_method' => null,
        'tied_choices' => [],
        'result' => null,
        'explanation' => null
    ];
}

$stage = isset($_GET['stage']) ? $_GET['stage'] : 'choices';

// Helper function to reset decision state
if (isset($_GET['reset'])) {
    $_SESSION['smart_decision'] = [
        'choices' => [],
        'context' => '',
        'questions' => [],
        'factors' => [],
        'answers' => [],
        'scores' => [],
        'tiebreaker_method' => null,
        'tied_choices' => [],
        'result' => null,
        'explanation' => null
    ];
    header('Location: smart-decision.php?stage=choices');
    exit;
}

// POST Handling for Transitions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Stage Choices Form Submission
    if ($stage === 'choices') {
        $choices_raw = $_POST['choices'] ?? [];
        $context = trim($_POST['context'] ?? '');
        
        $choices = [];
        foreach ($choices_raw as $c) {
            $c_clean = trim($c);
            if (!empty($c_clean)) {
                $choices[] = $c_clean;
            }
        }
        
        if (count($choices) < 2 || count($choices) > 6) {
            $_SESSION['error_msg'] = 'Please enter between 2 and 6 choices.';
            header('Location: smart-decision.php?stage=choices');
            exit;
        }
        
        $_SESSION['smart_decision']['choices'] = $choices;
        $_SESSION['smart_decision']['context'] = $context;
        $_SESSION['smart_decision']['questions'] = [];
        $_SESSION['smart_decision']['factors'] = [];
        $_SESSION['smart_decision']['answers'] = [];
        $_SESSION['smart_decision']['scores'] = [];
        $_SESSION['smart_decision']['tiebreaker_method'] = null;
        $_SESSION['smart_decision']['tied_choices'] = [];
        $_SESSION['smart_decision']['result'] = null;
        $_SESSION['smart_decision']['explanation'] = null;
        
        header('Location: smart-decision.php?stage=loading');
        exit;
    }
    
    // 2. Stage Questions Tallying
    if ($stage === 'questions') {
        $answers = $_POST['answers'] ?? [];
        $_SESSION['smart_decision']['answers'] = $answers;
        
        // Calculate scores
        $scores = [];
        foreach ($_SESSION['smart_decision']['choices'] as $choice) {
            $scores[$choice] = 0;
        }
        
        foreach ($answers as $q_id => $selected_choice) {
            if ($selected_choice !== 'skip' && isset($scores[$selected_choice])) {
                $scores[$selected_choice] += 1;
            }
        }
        
        $_SESSION['smart_decision']['scores'] = $scores;
        
        // Tie detection
        $max = max($scores);
        $tied = array_keys(array_filter($scores, fn($s) => $s >= $max - 1));
        
        if (count($tied) > 1) {
            // It's a tie or too close (within 1 point of max)
            $_SESSION['smart_decision']['tied_choices'] = $tied;
            header('Location: smart-decision.php?stage=tiebreaker');
            exit;
        } else {
            // Clear winner
            $winner = $tied[0];
            $_SESSION['smart_decision']['result'] = $winner;
            $_SESSION['smart_decision']['tiebreaker_method'] = null;
            
            // Call AI to generate explanation synchronously
            try {
                $promptMessages = [
                    [
                        'role' => 'system',
                        'content' => 'You are an insightful decision analysis assistant. Write a short, personalized explanation of 2 to 3 sentences explaining why the winner is the best choice based on the user\'s inputs and context. Be direct and avoid generic fluff.'
                    ],
                    [
                        'role' => 'user',
                        'content' => "Context: " . $_SESSION['smart_decision']['context'] . "\n" .
                                     "Choices: " . implode(', ', $_SESSION['smart_decision']['choices']) . "\n" .
                                     "Winner: " . $winner . "\n" .
                                     "Questions & Answers:\n" .
                                     json_encode($answers)
                    ]
                ];
                
                $explanation = call_groq_api($promptMessages, false);
                $_SESSION['smart_decision']['explanation'] = $explanation;
            } catch (Exception $e) {
                // Fallback explanation if API fails
                $_SESSION['smart_decision']['explanation'] = "Based on your scores, $winner was selected. We encountered a temporary connection issue while generating a customized explanation.";
            }
            
            header('Location: smart-decision.php?stage=result');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Decision | DecisionMaker</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&family=Public+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* --- CORE STYLING VARIABLES --- */
        :root {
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
            --color-pink: #ec4899;       /* Neobrutalist Pink */
            --color-green: #22c55e;      /* Success Green */
            --color-coral: #f43f5e;      /* Danger Coral */
            --color-gray: #d6d3d1;       /* Neutral Gray */
            
            /* Shadows */
            --shadow-flat-sm: 5px 5px 0px #1c1917;
            --shadow-flat-md: 10px 10px 0px #1c1917;
            --shadow-flat-lg: 14px 14px 0px #1c1917;
            
            --font-display: 'Lexend', sans-serif;
            --font-body: 'Public Sans', sans-serif;
        }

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
            background-image: radial-gradient(rgba(28, 25, 23, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }
        
        a { text-decoration: none; color: inherit; }

        /* --- NAVBAR --- */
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
            display: inline-block;
            text-align: center;
        }
        .btn:active {
            transform: translate(3px, 3px);
            box-shadow: 1px 1px 0px var(--text-dark);
        }
        .btn-white { background: #ffffff; color: var(--text-dark); }
        .btn-utility { background: var(--color-utility); color: #ffffff; }
        .btn-smart { background: var(--color-smart); color: #ffffff; }
        .btn-warning { background: var(--color-warning); color: #ffffff; }
        .btn-pink { background: var(--color-pink); color: #ffffff; }
        
        .user-status {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 15px;
            background: #ffffff;
            padding: 9px 18px;
            border: var(--border-thin);
            border-radius: 8px;
        }

        /* --- STAGE CONTENT WRAPPER --- */
        .container {
            max-width: 800px;
            width: 90%;
            margin: 40px auto;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .header-stage {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .stage-title {
            font-family: var(--font-display);
            font-weight: 900;
            font-size: 2.2rem;
            letter-spacing: -1px;
        }

        .badge-stage {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            background: var(--bg-card);
            border: var(--border-thin);
            padding: 5px 12px;
            border-radius: 20px;
            box-shadow: 3px 3px 0px var(--text-dark);
        }

        /* --- ALERTS & NOTIFICATIONS --- */
        .alert-box {
            background: #fecaca;
            border: var(--border-thin);
            color: var(--text-dark);
            padding: 15px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 25px;
            box-shadow: 5px 5px 0px #ef4444;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-warning {
            background: #ffedd5;
            box-shadow: 5px 5px 0px var(--color-warning);
            border: var(--border-thin);
            margin-bottom: 25px;
            padding: 16px;
            border-radius: 8px;
            font-weight: 600;
        }

        /* --- DECORATIVE NEOBRUTALIST CARDS --- */
        .card {
            background: var(--bg-card);
            border: var(--border-thick);
            border-radius: 16px;
            padding: 30px;
            box-shadow: var(--shadow-flat-md);
            margin-bottom: 30px;
            position: relative;
        }
        
        .card-header {
            margin-bottom: 20px;
            border-bottom: var(--border-thin);
            padding-bottom: 15px;
        }

        .card-title {
            font-family: var(--font-display);
            font-size: 1.6rem;
            font-weight: 900;
        }
    </style>
</head>
<body>

    <!-- NAVBAR component -->
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        
        <!-- Render Error Alert if present -->
        <?php if (isset($_SESSION['error_msg'])): ?>
            <div class="alert-box">
                ⚠️ <?php 
                    echo htmlspecialchars($_SESSION['error_msg']); 
                    unset($_SESSION['error_msg']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Router for Stages -->
        <?php
        switch ($stage) {
            case 'choices':
                include 'smart-decision/step1.php';
                break;
            case 'loading':
                include 'smart-decision/loading.php';
                break;
            case 'questions':
                include 'smart-decision/questions.php';
                break;
            case 'tiebreaker':
                include 'smart-decision/tiebreaker.php';
                break;
            case 'sliders':
                include 'tiebreakers/priority-sliders.php';
                break;
            case 'gut':
                include 'tiebreakers/gut-feeling.php';
                break;
            case 'proscons':
                include 'tiebreakers/pros-cons.php';
                break;
            case 'chance':
                include 'tiebreakers/chance.php';
                break;
            case 'result':
                include 'smart-decision/result.php';
                break;
            default:
                include 'smart-decision/step1.php';
                break;
        }
        ?>

    </div>

</body>
</html>
