<?php
// ajax-generate-questions.php
// AJAX endpoint that calls Groq to generate questions from the user's choices

session_start();
require_once 'includes/ai-api.php';

header('Content-Type: application/json');

// Validate session data exists
if (!isset($_SESSION['smart_decision']) || empty($_SESSION['smart_decision']['choices'])) {
    echo json_encode(['success' => false, 'error' => 'No choices found in session. Please start over.']);
    exit;
}

$choices = $_SESSION['smart_decision']['choices'];
$context = $_SESSION['smart_decision']['context'];
$choiceList = implode(', ', $choices);
$choiceCount = count($choices);

// Check if fallback requested (e.g. if API is rate-limited or key is missing)
$input = json_decode(file_get_contents('php://input'), true);
if (isset($input['fallback']) && $input['fallback'] == true) {
    $fallbackQuestions = [
        [
            'id' => 1,
            'text' => 'Which option offers the best immediate payoff or satisfaction?',
            'options' => array_map(function($choice) {
                return [
                    'choice' => $choice,
                    'hint' => 'Short-term focus',
                    'sentiment' => 'neutral'
                ];
            }, $choices)
        ],
        [
            'id' => 2,
            'text' => 'Which option aligns better with your long-term goals and security?',
            'options' => array_map(function($choice) {
                return [
                    'choice' => $choice,
                    'hint' => 'Long-term value focus',
                    'sentiment' => 'neutral'
                ];
            }, $choices)
        ],
        [
            'id' => 3,
            'text' => 'Which option is more practical to execute with your current resources?',
            'options' => array_map(function($choice) {
                return [
                    'choice' => $choice,
                    'hint' => 'Practicality focus',
                    'sentiment' => 'neutral'
                ];
            }, $choices)
        ],
        [
            'id' => 4,
            'text' => 'If you had to choose right now, which option makes you feel most confident?',
            'options' => array_map(function($choice) {
                return [
                    'choice' => $choice,
                    'hint' => 'Confidence focus',
                    'sentiment' => 'neutral'
                ];
            }, $choices)
        ],
        [
            'id' => 5,
            'text' => 'Which option presents the biggest risk if things go wrong?',
            'options' => array_map(function($choice) {
                return [
                    'choice' => $choice,
                    'hint' => 'Risk focus',
                    'sentiment' => 'negative'
                ];
            }, $choices)
        ],
        [
            'id' => 6,
            'text' => 'Which option would you regret passing up more?',
            'options' => array_map(function($choice) {
                return [
                    'choice' => $choice,
                    'hint' => 'Regret minimization',
                    'sentiment' => 'neutral'
                ];
            }, $choices)
        ],
        [
            'id' => 7,
            'text' => 'Which option would be easier to reverse if you change your mind later?',
            'options' => array_map(function($choice) {
                return [
                    'choice' => $choice,
                    'hint' => 'Flexibility focus',
                    'sentiment' => 'neutral'
                ];
            }, $choices)
        ]
    ];

    $_SESSION['smart_decision']['questions'] = $fallbackQuestions;
    $_SESSION['smart_decision']['factors'] = ['Practicality', 'Personal satisfaction', 'Long-term impact'];

    echo json_encode(['success' => true, 'fallback' => true]);
    exit;
}

$prompt = <<<PROMPT
The user is deciding between these options: {$choiceList}.
Context provided: {$context}

Generate exactly 7 short, thoughtful questions that help the user reflect on their decision. Each question should explore a different angle (e.g. practicality, emotion, long-term impact, lifestyle fit). 

CRITICAL: Make sure the questions force a tradeoff where the user has to pick a winner (e.g., "Which one expresses your style *more*?" or "Which is more urgent?"). Avoid asking questions where both choices would equally apply.

For each question, provide answer options corresponding to the user's choices. For each answer option, generate:
- A short 1-line contextual hint (max 8 words, e.g. "+30% pay", "closer to family", "flexible hours")
- A sentiment tag: "positive", "negative", or "neutral"

Also generate 3-4 decision factors relevant to this decision (e.g. "Financial gain", "Career growth", "Work-life balance"). These will be used later if there is a tie.

Return ONLY valid JSON in this exact format:
{
  "questions": [
    {
      "id": 1,
      "text": "Which option best supports your long-term career goals?",
      "options": [
        {
          "choice": "Option A",
          "hint": "rapid promotion track",
          "sentiment": "positive"
        }
      ]
    }
  ],
  "factors": ["Financial gain", "Career growth", "Work-life balance"]
}

IMPORTANT: The "choice" field in each option MUST exactly match one of the user's original choices: {$choiceList}. Each question must have exactly {$choiceCount} options, one per choice.
PROMPT;

try {
    $messages = [
        [
            'role' => 'system',
            'content' => 'You are a decision analysis engine. You output only valid JSON. Never include markdown formatting, code fences, or explanations outside the JSON.'
        ],
        [
            'role' => 'user',
            'content' => $prompt
        ]
    ];

    $response = call_groq_api($messages, true);
    $parsed = json_decode($response, true);

    // Validate structure
    if (!$parsed || !isset($parsed['questions']) || !is_array($parsed['questions']) || count($parsed['questions']) < 1) {
        echo json_encode(['success' => false, 'error' => 'AI returned an invalid response structure. Please retry.']);
        exit;
    }

    // Validate each question has correct options matching user choices
    foreach ($parsed['questions'] as &$q) {
        if (!isset($q['options']) || !is_array($q['options'])) {
            $q['options'] = [];
        }
        // Ensure every user choice has an option entry
        $existingChoices = array_column($q['options'], 'choice');
        foreach ($choices as $choice) {
            if (!in_array($choice, $existingChoices)) {
                $q['options'][] = [
                    'choice' => $choice,
                    'hint' => 'Consider this option',
                    'sentiment' => 'neutral'
                ];
            }
        }
    }
    unset($q);

    // Store in session
    $_SESSION['smart_decision']['questions'] = $parsed['questions'];
    $_SESSION['smart_decision']['factors'] = $parsed['factors'] ?? ['Practicality', 'Personal satisfaction', 'Long-term impact'];

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
