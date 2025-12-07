<?php
session_start();
include("db.php");

// Expertise section
$query_expertise = "SELECT * FROM expertise"; 
$result_expertise = mysqli_query($conn, $query_expertise);
$expertise = mysqli_fetch_all($result_expertise, MYSQLI_ASSOC);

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
    <title>Expertise - Portfolio</title>
    <link rel="icon" type="image/png" href="../images/briefcase.png">
    <link rel="stylesheet" href="../user_css/expertise.css">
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
                <li><a href="hobbies.php">Hobbies</a></li>
                <li><a href="expertise.php" class="active">Expertise</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>


    <!-- Expertise Section -->
    <section id="expertise">
        <h2 class="heading">My <span>Expertise</span></h2>
        <div class="expertise-container">
            <?php foreach ($expertise as $item): ?>
                <div class="expertise-box">
                    <img src="<?= $item['image_url'] ?>" alt="<?= $item['expertise_name'] ?>">
                    <h3><?= $item['expertise_name'] ?></h3>
                    <p><?= $item['description'] ?></p>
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
