<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/db.php';
include '../utilities/session-tracker.php';

$game = $_GET['game'] ?? '';
$sessionId = $_GET['session'] ?? 0;

if ($sessionId > 0) {
    abandonGameSession($conn, $sessionId);
}

// Clear game session variables
switch($game) {
    case 'quiz':
        unset($_SESSION['quiz_questions'], $_SESSION['quiz_current'], $_SESSION['quiz_answers'], $_SESSION['quiz_score'], $_SESSION['quiz_saved'], $_SESSION['quiz_session_id']);
        break;
    case 'math':
        unset($_SESSION['math_game'], $_SESSION['math_session_id']);
        break;
    case 'memory':
        unset($_SESSION['memory_cards'], $_SESSION['memory_matched'], $_SESSION['memory_first'], $_SESSION['memory_second'], $_SESSION['memory_moves'], $_SESSION['memory_close'], $_SESSION['memory_saved'], $_SESSION['memory_session_id']);
        break;
    case 'wordle':
        unset($_SESSION['wordle_secret'], $_SESSION['wordle_attempts'], $_SESSION['wordle_step'], $_SESSION['wordle_saved'], $_SESSION['wordle_session_id']);
        break;
}

header("Location: games.php");
exit();
?>