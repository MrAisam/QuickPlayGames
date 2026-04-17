<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QuickPlay Home</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="home-container">

    <section class="hero">
        <h1 class="animate__animated animate__zoomIn">
            Welcome to QuickPlay Games 
        </h1>
        <p>Think you know it all? Test your knowledge with fun questions across different topics.</p>
        <p>Compete, learn, and have fun while discovering new facts every day!</p>
        <a href="../games/games.php"><button>Start Playing</button></a>
    </section>

    <section class="features">
        <h2>Why Play on QuickPlay?</h2>
        <ul>
            <li class="feature-item">⚡ Fast paced and simple games!</li>
            <li class="feature-item">🧠 Sharpen your brain with challenging questions</li>
            <li class="feature-item">🎉 Fun and interactive gameplay</li>
            <li class="feature-item">🏆 Compete with friends!</li>
            <li class="feature-item">📚 Learn something new with every question</li>
        </ul>
    </section>

</main>

<?php include '../includes/footer.php'; ?>

<!--Animation Script -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const items = document.querySelectorAll(".feature-item");

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add(
                        "animate__animated",
                        "animate__fadeInLeft"
                    );
                }, index * 200);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    items.forEach(item => {
        observer.observe(item);
    });

});
</script>

</body>
</html>