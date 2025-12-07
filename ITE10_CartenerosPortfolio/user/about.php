<?php
session_start();
include("db.php");

// About Me section query
$query_about = "SELECT description, url FROM about_me WHERE id = 1";
$result_about = mysqli_query($conn, $query_about);

// Check if the query was successful and data exists
if ($result_about && mysqli_num_rows($result_about) > 0) {
    $about_me = mysqli_fetch_assoc($result_about);
} else {
    // Fallback if no data is found
    $about_me = ['url' => 'default_image.jpg', 'description' => 'Description not available.'];
}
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
    <title>About - Portfolio</title>
    <link rel="icon" type="image/png" href="../images/briefcase.png">
    <link rel="stylesheet" href="../user_css/about.css">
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
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="hobbies.php">Hobbies</a></li>
                <li><a href="expertise.php">Expertise</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- About Me Section -->
<section id="about">
    <div class="about-img">
        <img src="<?= htmlspecialchars($about_me['url'], ENT_QUOTES, 'UTF-8') ?>" alt="About Me Image">
    </div>

    <div class="about-content">
        <h2>About <span>Me</span></h2>
        <p id="aboutText" class="about-description">
            <?= nl2br(htmlspecialchars(mb_strimwidth($about_me['description'], 0, 300, '...'))) ?>
        </p>
        <button id="toggleBtn" class="see-more-btn">See More</button>
    </div>
</section>

<script>
    const fullText = `<?= nl2br(htmlspecialchars($about_me['description'])) ?>`;
    const shortText = `<?= nl2br(htmlspecialchars(mb_strimwidth($about_me['description'], 0, 300, '...'))) ?>`;
    const aboutText = document.getElementById('aboutText');
    const toggleBtn = document.getElementById('toggleBtn');
    let expanded = false;

    toggleBtn.addEventListener('click', () => {
        if (expanded) {
            aboutText.innerHTML = shortText;
            toggleBtn.textContent = "See More";
        } else {
            aboutText.innerHTML = fullText;
            toggleBtn.textContent = "See Less";
        }
        expanded = !expanded;
    });
</script>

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
