<?php
function startGameSession($conn, $username, $game_type) {
    $stmt = $conn->prepare("INSERT INTO game_sessions (username, game_type) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $game_type);
    $stmt->execute();
    $session_id = $conn->insert_id;
    $stmt->close();
    return $session_id;
}

function endGameSession($conn, $session_id, $completed = true) {
    $stmt = $conn->prepare("UPDATE game_sessions SET ended_at = NOW(), completed = ? WHERE id = ?");
    $stmt->bind_param("ii", $completed, $session_id);
    $stmt->execute();
    $stmt->close();
}

function abandonGameSession($conn, $session_id) {
    endGameSession($conn, $session_id, false);
}
?>