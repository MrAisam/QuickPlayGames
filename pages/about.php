<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="about-container">
        <h2 class="animate__animated animate__fadeInDown">About QuickPlay Games </h2>
        <div class="about-box">
            <p>This game website is built with <strong>PHP, MySQL, and WAMP server</strong>.</p>
            <p>It is designed to make learning fun and interactive. You can register, log in, and challenge yourself with various games and quizzes.</p>
            
            <h3>✨ Features:</h3>
            <ul>
                <li class="about-item">🎯 Variety of Games to choose from!</li>
                <li class="about-item">⚡ Fast paced and fun!</li>
                <li class="about-item">🔐 Secure user login and registration</li>
                <li class="about-item">📊 Score tracking</li>
                <li class="about-item">🎨 Simple and responsive design</li>
            </ul>

            <p>Our goal is to help you <strong>learn something new</strong> while having fun. Play daily to sharpen your knowledge!</p>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const items = document.querySelectorAll(".about-item");
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add("animate__animated", "animate__fadeInLeft");
                    }, index * 150);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        items.forEach(item => observer.observe(item));
    });
    </script>
</body>
</html>
