<?php
session_start();

// Configuration
$min = 1;
$max = 100;
$maxAttempts = 7;

// Start a new game if requested or if session not set
if (isset($_POST['new_game']) || !isset($_SESSION['target'])) {
    $_SESSION['target'] = random_int($min, $max);
    $_SESSION['attempts'] = 0;
    $_SESSION['history'] = [];
    $_SESSION['message'] = "New game started: guess a number between $min and $max. You have $maxAttempts attempts.";
}

// Handle a guess
if (isset($_POST['guess'])) {
    $guessRaw = trim($_POST['guess']);
    if ($guessRaw === '' || !is_numeric($guessRaw)) {
        $_SESSION['message'] = "Please enter a valid number.";
    } else {
        $guess = (int)$guessRaw;
        if ($guess < $min || $guess > $max) {
            $_SESSION['message'] = "Guess must be between $min and $max.";
        } else {
            $_SESSION['attempts']++;
            $_SESSION['history'][] = $guess;

            if ($guess === $_SESSION['target']) {
                $_SESSION['message'] = "🎉 Correct! You guessed {$_SESSION['target']} in {$_SESSION['attempts']} attempt(s).";
                // Optionally end game: clear target so user can start new game
                unset($_SESSION['target']);
            } elseif ($_SESSION['attempts'] >= $maxAttempts) {
                $_SESSION['message'] = "Game over — you've used all $maxAttempts attempts. The number was {$_SESSION['target']}.";
                unset($_SESSION['target']);
            } elseif ($guess < $_SESSION['target']) {
                $diff = $_SESSION['target'] - $guess;
                $hint = $diff <= 2 ? "Very close — a little higher." : ($diff <= 10 ? "Close — try higher." : "Too low — try much higher.");
                $_SESSION['message'] = "Too low. $hint";
            } else {
                $diff = $guess - $_SESSION['target'];
                $hint = $diff <= 2 ? "Very close — a little lower." : ($diff <= 10 ? "Close — try lower." : "Too high — try much lower.");
                $_SESSION['message'] = "Too high. $hint";
            }
        }
    }
}

// Read values to display
$attemptsLeft = isset($_SESSION['attempts']) ? $maxAttempts - $_SESSION['attempts'] : $maxAttempts;
$history = $_SESSION['history'] ?? [];
$message = $_SESSION['message'] ?? "Welcome! Start a new game.";
$gameActive = isset($_SESSION['target']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>PHP Guessing Game</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 640px; margin: 40px auto; padding: 20px; }
    .box { border: 1px solid #ddd; padding: 20px; border-radius: 8px; }
    .message { margin-bottom: 10px; font-weight: bold; }
    .history { margin-top: 10px; color: #333; }
    input[type="number"] { padding: 8px; width: 120px; }
    button { padding: 8px 12px; }
  </style>
</head>
<body>
  <div class="box">
    <h1>Guess the Number</h1>
    <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php if ($gameActive): ?>
      <p>Attempts left: <strong><?= $attemptsLeft ?></strong></p>
      <form method="post">
        <input type="number" name="guess" min="<?= $min ?>" max="<?= $max ?>" required />
        <button type="submit">Guess</button>
      </form>
    <?php else: ?>
      <form method="post">
        <button name="new_game" type="submit">Start New Game</button>
      </form>
    <?php endif; ?>

    <?php if (!empty($history)): ?>
      <div class="history">
        <strong>Your guesses:</strong>
        <?= implode(', ', array_map('htmlspecialchars', $history)) ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
