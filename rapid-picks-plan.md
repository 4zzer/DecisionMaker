# Rapid Picks — Feature & UI Plan

> Part of the **DecisionMaker** website project.
> Smart Decision is documented separately.

---

## Overview

**Rapid Picks** is the quick, no-friction decision tool hub of the site. It is accessible from the homepage and does not require a login to use the free tools. It works like an arcade-style tool picker — users land on a grid of tools and jump straight in.

Built with: **PHP / XAMPP** (plain PHP sessions, no framework)

---

## User Types

| Type | Access |
|---|---|
| Guest (not logged in) | Free tools only |
| Registered user (logged in) | Free + Members-only tools |

---

## Page Flow

```
Homepage (index.php)
    └── Click "Quick Decision"
            └── rapid-picks.php  ← tool picker grid
                    ├── [Free tool] → opens tool immediately
                    └── [Locked tool] → modal prompt to sign up / log in
```

---

## Homepage (index.php)

The landing page for all users — logged in or not.

### Layout

- **Navbar** — logo left, Login + Sign Up buttons right (hidden when logged in, replaced with user menu)
- **Hero section** — tagline, short description
- **Guest banner** — soft info bar reminding guests they can sign up to unlock more (hidden when logged in)
- **Mode cards** — two cards side by side:
  - **Rapid Picks** — fully clickable for everyone
  - **Smart Decision** — visible but locked for guests, clicking redirects to login/signup

### Guest vs Logged-in differences

| Element | Guest | Logged in |
|---|---|---|
| Navbar buttons | Login / Sign Up | User avatar / Logout |
| Guest banner | Visible | Hidden |
| Smart Decision card | Locked, shows sign-up prompt | Fully clickable |
| Rapid Picks card | Clickable | Clickable |

---

## Rapid Picks Page (rapid-picks.php)

The arcade-style tool picker. Opened when the user clicks Rapid Picks from the homepage.

### Layout

- **Back button** — returns to homepage
- **Page title** — "Rapid Picks"
- **Soft banner** — one-line note that some tools need an account, with a sign-up link (hidden when logged in)
- **Free section** — labeled "Free — play now", grid of free tool cards
- **Members section** — labeled "Members only", grid of locked tool cards (grayed out for guests)

### Tool Cards

Each card shows:
- Color-coded icon
- Tool name
- One-line description
- Lock pill badge (members-only tools only)

Clicking a **free card** → opens the tool (same page or new section, TBD)
Clicking a **locked card (guest)** → triggers a small modal: "Sign up free to use this tool" with Login and Sign Up buttons
Clicking a **locked card (logged in)** → should never happen; all tools are unlocked for members

---

## Tools List

### Free Tools (guests + members)

| Tool | Icon | Description |
|---|---|---|
| Coin Flip | Circle half | Heads or tails, instant |
| Yes or No | Checkmark | Simple answer to a simple question |
| Random Picker | Shuffle arrows | Type in options, one gets picked randomly |
| Spin the Wheel | Rotate icon | Add choices, give it a spin |
| Dice Roll | Dice icon | Roll 1 or more dice |
| Number Picker | Hash icon | Random number within a custom range |

### Members-Only Tools

| Tool | Icon | Description |
|---|---|---|
| Pros & Cons | Scale | Weigh both sides of a choice |
| Priority Ranker | List check | Rank options by what matters most |
| Group Vote | Users | Let a group vote and decide together |
| Decision History | History clock | Review and revisit past decisions |
| Custom Wheel | Template | Save and reuse personal wheel setups |
| AI Suggestion | Brain | Let AI recommend the best option |

---

## PHP Logic Notes

### Session check (used on every page)

```php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
```

### Rendering locked cards

```php
<?php if (!$is_logged_in): ?>
  <!-- show lock pill, disable click, attach modal trigger -->
<?php else: ?>
  <!-- fully clickable card -->
<?php endif; ?>
```

### Locked tool click (guest) — modal trigger

A lightweight modal (no redirect) pops up with:
- Message: "This tool is for members only."
- Two buttons: **Log in** → login.php | **Sign up free** → register.php
- Close / dismiss option

---

## Color System (Tool Icons)

| Color | Used for |
|---|---|
| Teal | Coin Flip, Priority Ranker |
| Green | Yes or No |
| Amber | Random Picker, Decision History |
| Coral | Spin the Wheel, AI Suggestion |
| Blue | Dice Roll, Custom Wheel |
| Gray | Number Picker |
| Purple | Pros & Cons |
| Pink | Group Vote |

---

## Files Involved

| File | Purpose |
|---|---|
| `index.php` | Homepage with mode cards |
| `rapid-picks.php` | Tool picker grid page |
| `tools/coin-flip.php` | Coin Flip tool |
| `tools/yes-no.php` | Yes or No tool |
| `tools/random-picker.php` | Random Picker tool |
| `tools/spin-wheel.php` | Spin the Wheel tool |
| `tools/dice-roll.php` | Dice Roll tool |
| `tools/number-picker.php` | Number Picker tool |
| `tools/pros-cons.php` | Pros & Cons (members only) |
| `tools/priority-ranker.php` | Priority Ranker (members only) |
| `tools/group-vote.php` | Group Vote (members only) |
| `tools/history.php` | Decision History (members only) |
| `tools/custom-wheel.php` | Custom Wheel (members only) |
| `tools/ai-suggestion.php` | AI Suggestion (members only) |
| `includes/session.php` | Session start + login check |
| `includes/navbar.php` | Shared navbar component |

---

## What's Next

- [ ] Plan individual free tool UIs (Coin Flip, Spin the Wheel, etc.)
- [ ] Plan the login / register pages
- [ ] Plan the logged-in homepage view
- [ ] Start **Smart Decision** planning doc (separate file)
- [ ] Database schema (users table, decision history table)
