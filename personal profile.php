<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bonface Stailo Jomo | Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f8;
            color: #333;
        }

        /* NAVBAR */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            background: #111;
        }

        nav h2 {
            color: #28a745;
            margin: 0;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(to right, #111, #333);
            color: white;
        }

        .hero img {
            width: 160px;
            border-radius: 50%;
            border: 4px solid #28a745;
        }

        .hero h1 {
            margin: 15px 0 5px;
            font-size: 36px;
        }

        .hero p {
            max-width: 600px;
            margin: auto;
            font-size: 16px;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        /* SECTIONS */
        section {
            padding: 60px 40px;
            background: white;
            margin: 30px;
            border-radius: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        /* SKILLS */
        .skills {
            max-width: 700px;
            margin: auto;
        }

        .skill {
            margin-bottom: 15px;
        }

        .skill span {
            font-size: 14px;
        }

        .bar {
            background: #ddd;
            height: 10px;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress {
            height: 10px;
            background: #28a745;
        }

        /* PROJECTS */
        .projects {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .project-card {
            background: #f1f1f1;
            width: 260px;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 20px;
            background: #111;
            color: white;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <h2>Bonface</h2>
    <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="profile.html">Profile</a></li>
        <li><a href="projects.html">Projects</a></li>
        <li><a href="contact.html">Contact</a></li>
    </ul>
</nav>

<!-- HERO SECTION -->
<div class="hero">
    <img src="ank.jpeg" alt="Profile">
    <h1>Bonface Stailo</h1>
    <p>
        IT student passionate about web development, networking, and system design.
        I build clean, responsive, and functional websites.
    </p>
    <a href="profile.html" class="btn">View Profile</a>
</div>

<!-- SKILLS SECTION -->
<section>
    <h2>My Skills</h2>
    <div class="skills">
        <div class="skill">
            <span>HTML</span>
            <div class="bar"><div class="progress" style="width:90%"></div></div>
        </div>
        <div class="skill">
            <span>CSS</span>
            <div class="bar"><div class="progress" style="width:80%"></div></div>
        </div>
        <div class="skill">
            <span>PHP</span>
            <div class="bar"><div class="progress" style="width:70%"></div></div>
        </div>
        <div class="skill">
            <span>Networking</span>
            <div class="bar"><div class="progress" style="width:75%"></div></div>
        </div>
    </div>
</section>

<!-- PROJECTS SECTION -->
<section>
    <h2>Latest Projects</h2>
    <div class="projects">
        <div class="project-card">
            <h3>Student Registration System</h3>
            <p>PHP & MySQL based system for managing students.</p>
        </div>
        <div class="project-card">
            <h3>Online Marketing Website</h3>
            <p>Responsive website for small businesses.</p>
        </div>
        <div class="project-card">
            <h3>Login System</h3>
            <p>Secure authentication system using PHP.</p>
        </div>
    </div>
</section>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Personal Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 40px 20px;
        }

        .profile-card {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            background: #ffffff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .profile-image {
            text-align: center;
        }

        .profile-image img {
            width: 200px;
            border-radius: 50%;
            border: 4px solid #28a745;
        }

        .profile-details h1 {
            margin: 0;
            font-size: 28px;
        }

        .profile-details h3 {
            color: #28a745;
            margin-top: 5px;
        }

        .profile-details p {
            line-height: 1.6;
            color: #555;
        }

        .info {
            margin-top: 15px;
        }

        .info p {
            margin: 6px 0;
            font-size: 14px;
        }

        .skills {
            margin-top: 25px;
        }

        .skill {
            margin-bottom: 12px;
        }

        .skill span {
            font-size: 14px;
        }

        .bar {
            background: #ddd;
            height: 10px;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress {
            height: 10px;
            background: #28a745;
        }

        .actions {
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            margin-right: 10px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .profile-card {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="profile-card">
        
        <!-- PROFILE IMAGE -->
        <div class="profile-image">
            <img src="stailo.jpeg" alt="stailo.jpeg">
        </div>

        <!-- PROFILE DETAILS -->
        <div class="profile-details">
            <h1>Bonface Stailo</h1>
            <h3>Web Developer | IT Student</h3>

            <p>
                I am an IT student passionate about web development, networking, and system design.
                I enjoy building modern, responsive websites and learning new technologies.
            </p>

            <div class="info">
                <p><strong>Email:</strong> jomobone22@gmail.com</p>
                <p><strong>Phone:</strong> 0716825872</p>
                <p><strong>Location:</strong>Butali-Kakamega, Kenya</p>
            </div>

            <!-- SKILLS -->
            <div class="skills">
                <div class="skill">
                    <span>HTML</span>
                    <div class="bar"><div class="progress" style="width:90%"></div></div>
                </div>
                <div class="skill">
                    <span>CSS</span>
                    <div class="bar"><div class="progress" style="width:80%"></div></div>
                </div>
                <div class="skill">
                    <span>PHP</span>
                    <div class="bar"><div class="progress" style="width:70%"></div></div>
                </div>
                <div class="skill">
                    <span>Networking</span>
                    <div class="bar"><div class="progress" style="width:75%"></div></div>
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="actions">
                <a href="cv.pdf" class="btn">Download CV</a>
                <a href="contact.html" class="btn">Contact Me</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>

<!-- FOOTER -->
<footer>
    <p>© 2025 Bonface Stailo | All Rights Reserved</p>
</footer>

</body>
</html>

