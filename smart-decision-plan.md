# Smart Decision — Feature & UI Plan

> Part of the **DecisionMaker** website project.
> Rapid Picks is documented separately in `rapid-picks-plan.md`.
> This feature is for **registered users only**.

---

## Overview

**Smart Decision** is the guided, AI-powered decision tool. It walks the user through a structured flow — entering their choices, answering AI-generated questions, and getting a final recommendation. If the result is a tie, a second stage activates where the user picks how they want to break it.

The AI is invisible to the user at all times. No chat interface, no "AI" branding on the front end — it just powers the questions and the final recommendation behind the scenes.

Built with: **PHP / XAMPP** + **Anthropic API (or similar)** on the backend.

---

## Access

| User type | Access |
|---|---|
| Guest (not logged in) | Blocked — redirected to login/signup |
| Registered user (logged in) | Full access |

---

## Full Page Flow

```
Homepage (index.php)
    └── Click "Smart Decision"
            └── smart-decision.php
                    ├── Stage 1A — Enter choices
                    ├── [Loading] — AI generates questions in background
                    ├── Stage 1B — Answer questions
                    │
                    ├── [Clear winner] ────────────────────────→ Result screen
                    │
                    └── [Tie / too close]
                              └── Tiebreaker picker
                                      ├── Priority sliders ──→ Result screen
                                      ├── Gut feeling ───────→ Result screen
                                      ├── Quick pros & cons ─→ Result screen
                                      └── Leave it to chance → Result screen
```

---

## Stage 1A — Enter Choices

The first screen the user sees. Clean form, no AI visible.

### Elements

- Back button → homepage
- Page title: "Smart Decision"
- Field: "What are you deciding between?"
  - Minimum 2 choices required
  - Up to 6 choices
  - Each choice has a numbered badge and a text input
  - "+ Add another choice" button (hidden when 6 reached)
- Field: "Give us a bit of context" (optional textarea)
  - Helps the AI generate more relevant questions
- Primary button: "Analyse my decision →"

### PHP Logic

```php
if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}
```

On submit, choices + context are sent to the backend. The AI call is made server-side. User is shown a loading screen while waiting.

---

## Loading Screen

Shown between Stage 1A and Stage 1B while the AI generates questions.

### Elements

- Spinner animation
- Message: "Building your questions..."
- Sub-message: "Analysing your choices and context"

### What happens in the background

The PHP backend sends a prompt to the AI API along these lines:

```
The user is deciding between: [choices].
Context: [user context].

Generate 4 short, thoughtful questions that help the user reflect on their decision.
For each question, the answer options are the user's own choices.
Also generate a short 1-line context badge for each choice per question (e.g. "+30% pay", "relocate", "flexible").
Return as JSON.
```

The AI response is stored in the session and the user is forwarded to Stage 1B.

---

## Stage 1B — Answer Questions

The main questions screen. Feels like a guided form, not a chatbot.

### Elements

- Back button
- Progress bar — "Question X of Y" + percentage
- Context strip — shows the user's choices as pills so they never lose sight of what they're deciding
- Per question:
  - Question number label (e.g. "Question 1")
  - Question text (AI-generated, 1 sentence)
  - Answer options — one per choice, each showing:
    - Choice name
    - Short contextual sub-text (AI-generated)
    - Colored badge: green (positive angle), coral (downside), gray (neutral)
  - Radio select — one choice per question
- Back / Next navigation buttons
- "Skip this question" link (quiet, below buttons)
- On last question: "Next" becomes "See my result"

### Scoring logic

Each time the user selects a choice for a question, that choice gets +1 point. Skipped questions award no points. Final scores are tallied after all questions are answered.

---

## Result — Clear Winner

Shown when one choice has a strictly higher score than all others.

### Elements

- Green check icon
- Heading: "Based on your answers..."
- Sub: "Here's what we recommend"
- Winner card (purple accent border) showing:
  - "Top recommendation" label
  - Winning choice name (large)
  - AI-generated explanation of why it won based on the user's answers
- Score tally — small metric cards for each choice showing their score (e.g. "2 / 4")
- Two buttons:
  - "Start over" → back to Stage 1A
  - "Save decision" → saves to user's Decision History

---

## Result — Tie / Too Close

Triggered when two or more choices share the top score, or are within 1 point of each other.

### Tie detection (PHP)

```php
$max = max($scores);
$tied = array_keys(array_filter($scores, fn($s) => $s >= $max - 1));

if(count($tied) > 1){
    // route to tiebreaker picker
}
```

### Tie banner

- Amber warning banner: "It's too close to call"
- Sub: "Two choices are tied. How do you want to settle this?"
- Tied choice pills showing each tied choice name + their score

---

## Stage 2 — Tiebreaker Picker

The user chooses how they want to break the tie. Four options available.

### Elements

- "Stage 2" pill badge in navbar
- Tie banner (same as above)
- Tied choice pills
- Section heading: "How do you want to decide?"
- Method cards (pick one):
  - Priority sliders — logical
  - Gut feeling — instinct
  - Quick pros & cons — deeper
  - Leave it to chance — random
- "Let's do it →" button (disabled until a method is selected)

---

## Tiebreaker Methods

### 1. Priority sliders

The user rates how much each decision factor matters to them on a 1–5 scale.

**Elements**
- One slider card per factor (AI-generated based on context, e.g. "Financial gain", "Career growth", "Work-life balance")
- Each slider shows a live label: "Doesn't matter" → "Neutral" → "Very important"
- "Find my answer →" button

**Logic**
Slider values are sent back to the AI along with the tied choices. The AI re-scores based on how well each tied choice aligns with the user's stated priorities and returns a winner.

---

### 2. Gut feeling

Shows the tied choices side by side as large tap targets. No analysis — pure instinct.

**Elements**
- Instruction: "Don't overthink it. Just pick the one that feels right."
- Two (or more) large choice cards side by side
- Each card shows only the choice name and a relevant icon
- Tapping one immediately selects it and routes to the result screen

**Logic**
No AI involved. The tapped choice is the winner.

---

### 3. Quick pros & cons

The user writes one pro and one con for each tied choice.

**Elements**
- One card per tied choice, each with:
  - Choice name
  - "One thing going for it" input (pro)
  - "One concern" input (con)
- "Find my answer →" button

**Logic**
Inputs are sent to the AI. It reads the pros and cons and determines which choice has the stronger overall case, returning a winner + a short explanation.

---

### 4. Leave it to chance

Spins a wheel between only the tied choices. Reuses the Spin the Wheel tool from Rapid Picks.

**Elements**
- Spin wheel pre-loaded with tied choices only
- Spin button
- Result shown after spin stops
- "Accept this result" button → routes to result screen

**Logic**
No AI involved. Pure random. The landed choice is the winner.

---

## Final Result Screen (post-tiebreaker)

Same layout as the clear winner result screen, but includes a small note indicating how the tie was broken.

Example: *"Decided by: Priority sliders"* shown as a subtle tag below the winner card.

---

## AI Prompt Strategy

All AI calls happen server-side in PHP. Never expose the API key on the frontend.

| Stage | AI used? | What it does |
|---|---|---|
| Stage 1A | No | Just collects input |
| Loading | Yes | Generates questions + badge hints |
| Stage 1B | No | User just picks answers |
| Result (clear winner) | Yes | Generates explanation text |
| Priority sliders | Yes | Re-scores tied choices by priority weights |
| Gut feeling | No | User picks directly |
| Quick pros & cons | Yes | Reads pros/cons, picks strongest choice |
| Leave it to chance | No | Random wheel spin |

---

## Files Involved

| File | Purpose |
|---|---|
| `smart-decision.php` | Main controller, handles all stages via `$_GET['stage']` |
| `smart-decision-step1.php` | Stage 1A — enter choices form |
| `smart-decision-loading.php` | Loading screen + triggers AI API call |
| `smart-decision-questions.php` | Stage 1B — questions + answer form |
| `smart-decision-result.php` | Result screen (clear winner or post-tiebreaker) |
| `smart-decision-tiebreaker.php` | Tiebreaker picker screen |
| `tiebreakers/priority-sliders.php` | Priority sliders method |
| `tiebreakers/gut-feeling.php` | Gut feeling method |
| `tiebreakers/pros-cons.php` | Quick pros & cons method |
| `tiebreakers/chance.php` | Spin the wheel method |
| `includes/ai-api.php` | Shared PHP helper for making AI API calls |
| `includes/session.php` | Session start + login check |
| `includes/navbar.php` | Shared navbar component |

---

## Database (relevant tables)

```sql
CREATE TABLE decisions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255),
  choices JSON,
  questions JSON,
  answers JSON,
  tiebreaker_method VARCHAR(50),
  result VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## What's Next

- [ ] Design the result screen (clear winner) in detail
- [ ] Design each tiebreaker method screen
- [ ] Write `ai-api.php` helper and define all prompt templates
- [ ] Plan the login / register pages
- [ ] Plan Decision History page (saved decisions)
- [ ] Database schema (full)
- [ ] Plan the logged-in homepage view
