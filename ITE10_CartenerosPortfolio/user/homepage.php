<?php
session_start();
include("db.php"); 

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
    <title>Homepage - Portfolio</title>
    <link rel="icon" type="image/png" href="../images/briefcase.png">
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
                <li><a href="homepage.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="hobbies.php">Hobbies</a></li>
                <li><a href="expertise.php">Expertise</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
            </ul>
        </div>
    </header>

    <!-- Home Section -->
    <section id="home">
        <div class="home-img">
            <img src="../images/yas.jpg" alt="Home Image">
        </div>

        <div class="home-content">
            <h1>Hi! It's <span>Yasin</span> 👋</h1>
            
        <div class="home-btn">
            <p> Learn more about me and my journey!</p>
            <a href="about.php" class="btn">
                <i class="fas fa-user"></i> View My About
            </a>
        </div>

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

<script>
    (function () {
        const stayHere = function () {
            history.pushState(null, '', location.href);
        };

        stayHere();
        window.addEventListener('load', stayHere);
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                stayHere();
            }
        });
        window.addEventListener('popstate', function () {
            location.replace('homepage.php');
        });
    })();
</script>

</body>
</html>
