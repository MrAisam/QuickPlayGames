<?php
function saveScore($conn, $username, $game_type, $score) {
    $stmt = $conn->prepare("INSERT INTO scores (username, game_type, score) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $username, $game_type, $score);
    $stmt->execute();
    $stmt->close();
}
?>