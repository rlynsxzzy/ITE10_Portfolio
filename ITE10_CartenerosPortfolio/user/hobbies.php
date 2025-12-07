<?php
session_start();
include("db.php");

// Hobbies section
$query_hobbies = "SELECT * FROM hobbies"; 
$result_hobbies = mysqli_query($conn, $query_hobbies);
$hobbies = mysqli_fetch_all($result_hobbies, MYSQLI_ASSOC);

// Social Media section
$query_social = "SELECT * FROM social_media"; 
$result_social = mysqli_query($conn, $query_social);
$social_links = mysqli_fetch_all($result_social, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Hobbies - Portfolio</title>
    <link rel="icon" type="image/png" href="../images/briefcase.png">
    <link rel="stylesheet" href="../user_css/hobbies.css">
    <link rel="stylesheet" href="../user_css/homepage.css">
</head>
<body>
    <header>
        <a href="homepage.php" class="logo">
            <span class="letter">Y</span>
            <span class="letter">A</span>
            <span class="letter">S</span>
            <span class="letter">I</span>
            <span class="letter">N</span>
            <span class="letter">💫</span>
        </a>

        <nav>
            <ul>
                <li><a href="homepage.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="hobbies.php" class="active">Hobbies</a></li>
                <li><a href="expertise.php">Expertise</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    <!-- Hobbies Section -->
    <section id="hobbies">
        <h2 class="heading">Hobbies</h2>
        <div class="projects-box">
            <?php foreach ($hobbies as $hobby): ?>
                <div class="project-card">
                    <img src="<?= $hobby['image_url'] ?>" alt="Hobby Image">
                    <h3><?= $hobby['hobby_name'] ?></h3>
                    <p><?= $hobby['description'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer class="footer">
    <div class="footer-content">
        <p>&copy; 2025 Alexa. All rights reserved.</p>
        <?php if (!empty($social_links)): ?>
            <div class="footer-socials">
                <?php foreach ($social_links as $social): ?>
                    <a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener noreferrer">
                        <i class="fab <?= htmlspecialchars($social['icon']) ?>"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</footer>
</body>
</html>
