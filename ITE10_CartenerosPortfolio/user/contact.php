<?php
session_start();
include("db.php");

// Fetch contact information
$query_info = "SELECT * FROM contact_info WHERE id = 1";
$result_info = mysqli_query($conn, $query_info);
$contact_info = mysqli_fetch_assoc($result_info);

// Fetch social media links
$query_social = "SELECT * FROM social_media";
$result_social = mysqli_query($conn, $query_social);
$social_links = mysqli_fetch_all($result_social, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../images/briefcase.png">
    <link rel="stylesheet" href="../user_css/contact.css">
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
                <li><a href="expertise.php">Expertise</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section id="contact">
        <h2 class="heading">Contact <span>Me!</span></h2>

        <div class="contact-info">
        <?php if ($contact_info): ?>
            <p><i class="fas fa-envelope"></i> Email: <a href="mailto:<?= htmlspecialchars($contact_info['email']) ?>"><?= htmlspecialchars($contact_info['email']) ?></a></p>
            <p><i class="fas fa-phone"></i> Phone: <a href="tel:<?= htmlspecialchars($contact_info['phone']) ?>"><?= htmlspecialchars($contact_info['phone']) ?></a></p>
            <p><i class="fas fa-map-marker-alt"></i> Location: <a href="https://www.google.com/maps/search/?q=<?= urlencode($contact_info['location']) ?>" target="_blank"><?= htmlspecialchars($contact_info['location']) ?></a></p>
        </div>
        <?php endif; ?>

        <form action="submit_contact.php" method="POST" class="contact-form">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
            <button type="submit" class="button">Send Message</button>
        </form>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 Alexa. All rights reserved.</p>
            <?php if (!empty($social_links)): ?>
            <div class="footer-socials">
                <?php foreach ($social_links as $social): ?>
                    <a href="<?= htmlspecialchars($social['url']) ?>" target="_blank">
                        <i class="fab <?= htmlspecialchars($social['icon']) ?>"></i>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </footer>
</body>
</html>
