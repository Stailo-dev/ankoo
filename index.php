<?php
include "config/db.php";

// Fetch profile
$profile = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");
$profileData = mysqli_fetch_assoc($profile);

// Fetch skills
$skills = mysqli_query($conn, "SELECT * FROM skills");

// Fetch projects
$projects = mysqli_query($conn, "SELECT * FROM projects LIMIT 3");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $profileData['name']; ?> | Portfolio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- HERO SECTION -->
<section class="hero">
    <img src="assets/images/<?php echo $profileData['image']; ?>" class="profile-img">
    <h1><?php echo $profileData['name']; ?></h1>
    <p><?php echo $profileData['bio']; ?></p>
</section>

<!-- SKILLS -->
<section class="skills">
    <h2>My Skills</h2>
    <?php while($skill = mysqli_fetch_assoc($skills)) { ?>
        <div class="skill">
            <span><?php echo $skill['skill']; ?></span>
            <div class="bar">
                <div class="progress" style="width: <?php echo $skill['level']; ?>%"></div>
            </div>
        </div>
    <?php } ?>
</section>

<!-- PROJECTS -->
<section class="projects">
    <h2>Projects</h2>
    <div class="project-box">
        <?php while($project = mysqli_fetch_assoc($projects)) { ?>
            <div class="project">
                <img src="assets/images/<?php echo $project['image']; ?>">
                <h3><?php echo $project['title']; ?></h3>
                <p><?php echo $project['description']; ?></p>
                <a href="<?php echo $project['github']; ?>" target="_blank">GitHub</a>
                <a href="<?php echo $project['live']; ?>" target="_blank">Live</a>
            </div>
        <?php } ?>
    </div>
</section>

<!-- CONTACT -->
<section class="contact">
    <a href="contact.php" class="btn">Contact Me</a>
</section>

</body>
</html>
