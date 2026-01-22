<?php
include "config/db.php"; // DB connection

$heroQuery = "SELECT * FROM hero LIMIT 1";
$heroResult = mysqli_query($conn, $heroQuery);

if (!$heroResult) {
    die("Query failed: " . mysqli_error($conn));
}

$hero = mysqli_fetch_assoc($heroResult);

if (!$hero) {
    die("No rows found in hero table");
}
?>


<?php
$webSkillQuery = "SELECT * FROM skills WHERE category_id = 1 ORDER BY id ASC";
$webSkillResult = mysqli_query($conn, $webSkillQuery);

if (!$webSkillResult) {
    die("Web Skills Query Failed: " . mysqli_error($conn));
}
?>



<?php
$progSkillQuery = "SELECT * FROM programming_skills ORDER BY id ASC";
$progSkillResult = mysqli_query($conn, $progSkillQuery);

if (!$progSkillResult) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<?php
// DB connection
include "config/db.php";

// Fetch all projects
$projectQuery = "SELECT * FROM projects ORDER BY created_at DESC";
$projectResult = mysqli_query($conn, $projectQuery);

if (!$projectResult) {
    die("Query failed: " . mysqli_error($conn));
}
?>


<?php
include "config/db.php"; // DB connection

// Contact form handling
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['full_name'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $subject   = mysqli_real_escape_string($conn, $_POST['subject']);
    $message   = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contacts (full_name, email, subject, message) 
            VALUES ('$full_name', '$email', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        $success_msg = "Your message has been sent successfully!";
    } else {
        $error_msg = "Error sending message: " . mysqli_error($conn);
    }
}
?>



<!-- index.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfolio | RISHI KARNA</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    />

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top glass-nav">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="#home">
                <span class="brand-accent">&lt;</span>RISHI KARNA<span class="brand-accent">/&gt;</span>
            </a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#skills">Skills</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-accent ms-lg-3 px-3 py-1" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Home / Hero Section -->
    <section id="home" class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7" data-aos="fade-right">
                    <p class="hero-subtitle mb-2">Hello, I'm</p>
                    <h1 class="hero-title mb-3"><?= $hero['name']; ?></h1>
                    <h2 class="hero-roles mb-4">
                        <span id="typewriter"></span>
                        <span class="cursor">|</span>
                    </h2>
                    <p class="hero-text mb-4">
                        <?= $hero['description']; ?>
                        </p>
                       <div class="d-flex flex-wrap gap-3">
                        <a href="#projects" class="btn btn-accent btn-lg">
                            View Projects <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                        <a href="#contact" class="btn btn-outline-light btn-lg">
                            Hire Me <i class="fa-regular fa-paper-plane ms-2"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-flex justify-content-lg-end justify-content-center" data-aos="fade-left">
                    <div class="profile-wrapper">
                        <div class="glow-circle"></div>
                        <!-- Replace this placeholder with your own image -->
                        <div class="profile-image glass-card">
                            <img src="<?= $hero['profile_image']; ?>" alt="<?= $hero['name']; ?> Profile Photo">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
     <section id="about" class="section-padding"> 
        <div class="container"> <div class="section-header" data-aos="fade-up">
             <h2 class="section-title">About <span>Me</span></h2>
              <p class="section-subtitle"> A brief snapshot of who I am and how I approach building digital products. </p> 
            </div> 
            <div class="row align-items-center gy-4">
             <div class="col-lg-6" data-aos="fade-right">
             <div class="glass-card p-4 h-100"> <h3 class="mb-3">Professional Summary</h3> 
             <p class="mb-3"> I am a dedicated 
            <strong>Web Developer</strong> and 
            <strong>Python Programmer</strong> focused on building scalable, maintainable, and elegant web applications. My work emphasizes performance, accessibility, and clean UI/UX. </p>
            <p class="mb-3"> From prototyping interactive interfaces to consuming APIs and managing data, I enjoy solving complex problems and turning ideas into live, production‑ready experiences. </p> 
            <p class="mb-0"> I stay updated with modern web standards and best practices, ensuring every project is reliable, responsive, and future‑ready. </p> 
        </div> 
    </div> 
    <div class="col-lg-6" data-aos="fade-left"> 
    <div class="row g-4"> <div class="col-sm-6"> 
    <div class="glass-card p-4 h-100"> <h4 class="mb-2"><i class="fa-solid fa-code me-2 text-accent"></i>Web Focused</h4>
    <p class="mb-0 small"> Specialized in modern front‑end development with strong foundations in HTML, CSS, JavaScript, and Bootstrap. </p>
    </div> 
    </div> 
    <div class="col-sm-6">
    <div class="glass-card p-4 h-100"> 
    <h4 class="mb-2"><i class="fa-solid fa-microchip me-2 text-accent"></i>Problem Solver</h4> 
    <p class="mb-0 small"> Enjoys debugging, optimizing code, and designing robust logic with Python and other programming languages. </p> 
   </div> 
   </div> 
   <div class="col-sm-6"> 
   <div class="glass-card p-4 h-100">
    <h4 class="mb-2"><i class="fa-solid fa-layer-group me-2 text-accent"></i>Clean Architecture</h4> 
    <p class="mb-0 small"> Emphasizes reusability, readability, and maintainable project structure across front‑end and back‑end. </p> 
   </div> 
   </div>
    <div class="col-sm-6"> <div class="glass-card p-4 h-100"> 
    <h4 class="mb-2"><i class="fa-solid fa-users-gear me-2 text-accent"></i>Team Ready</h4> 
    <p class="mb-0 small"> Comfortable with collaborative workflows, Git, and agile‑style iteration for shipping features quickly and safely. </p>
    </div>
    </div>
    </div> 
   </div> 
    </div> 
    </div> 
    </section>


      <!-- Skills Section -->
<section id="skills" class="section-padding">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">My <span>Skills</span></h2>
            <p class="section-subtitle">
                A snapshot of the tools and technologies I use to design, build, and ship digital experiences.
            </p>
        </div>

        <div class="row g-4">
            <!-- Web Development Skills -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="glass-card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fa-solid fa-laptop-code text-accent fs-3 me-2"></i>
                        <h3 class="mb-0">Web Development</h3>
                    </div>

                    <p class="small mb-4">
                        Building responsive UIs, integrating APIs, and crafting robust front-end experiences.
                    </p>

                    <?php while ($skill = mysqli_fetch_assoc($webSkillResult)) { ?>
                        <div class="skill-item mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span><?= htmlspecialchars($skill['skill_name']); ?></span>
                                <span class="small text-muted">
                                    <?= htmlspecialchars($skill['skill_level']); ?>
                                </span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-accent"
                                     style="width: <?= (int)$skill['percentage']; ?>%">
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>


               <!-- Programming Languages -->
<div class="col-lg-6" data-aos="fade-left">
    <div class="glass-card p-4 h-100">
        <div class="d-flex align-items-center mb-3">
            <i class="fa-solid fa-terminal text-accent fs-3 me-2"></i>
            <h3 class="mb-0">Programming Languages</h3>
        </div>
        <p class="small mb-4">
            Strong foundation in algorithmic thinking, problem solving, and language ecosystems.
        </p>

        <div class="skill-grid">
            <?php
            // Query to get programming skills
            $progQuery = "SELECT * FROM programming_skills ORDER BY id ASC";
            $progResult = mysqli_query($conn, $progQuery);

            while ($prog = mysqli_fetch_assoc($progResult)) { ?>
                <div class="skill-card">
                    <i class="<?= htmlspecialchars($prog['icon_class']); ?> skill-icon"></i>
                    <h4><?= htmlspecialchars($prog['name']); ?></h4>
                    <p class="small mb-1"><?= htmlspecialchars($prog['description']); ?></p>
                    <span class="badge rounded-pill bg-accent-soft"><?= htmlspecialchars($prog['level']); ?></span>
                </div>
            <?php } ?>
        </div>
    </div>
</div>


    
<!-- Projects Section -->
<section id="projects" class="section-padding">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Featured <span>Projects</span></h2>
            <p class="section-subtitle">
                A selection of projects that highlight my experience with front‑end, APIs, and modern web tooling.
            </p>
        </div>

        <div class="row g-4">
            <?php while ($project = mysqli_fetch_assoc($projectResult)) { ?>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in-up">
                    <div class="project-card glass-card h-100 d-flex flex-column">
                        <div class="project-header">
                            <?php
                                // tech_stack ko badges me show karna
                                $techs = explode(',', $project['tech_stack']);
                                foreach ($techs as $tech) {
                                    $tech = trim($tech);
                                    echo '<span class="badge bg-accent-soft">' . htmlspecialchars($tech) . '</span> ';
                                }
                            ?>
                        </div>
                        <h3 class="project-title mt-3"><?= htmlspecialchars($project['title']); ?></h3>
                        <p class="project-subtitle"><?= htmlspecialchars($project['subtitle']); ?></p>
                        <p class="project-description flex-grow-1">
                            <?= htmlspecialchars($project['description']); ?>
                        </p>
                        <a href="<?= htmlspecialchars($project['github_link']); ?>" class="project-link" target="_blank">
                            View GitHub <i class="fa-brands fa-github ms-2"></i>
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

    <!-- Contact Section -->
<section id="contact" class="section-padding">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Contact <span>Me</span></h2>
            <p class="section-subtitle">
                Interested in working together or have a question? Drop a message and I’ll get back to you.
            </p>
        </div>

        <div class="row gy-4">
            <!-- Contact Info -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="glass-card p-4 h-100">
                    <h3 class="mb-3"><i class="fa-regular fa-envelope-open me-2 text-accent"></i>Let’s Talk</h3>
                    <p class="small mb-4">
                        Share details about your project, collaboration ideas, or any query. I aim to respond promptly with helpful insights and next steps.
                    </p>
                    <ul class="list-unstyled contact-info mb-0">
                        <li class="mb-3">
                            <i class="fa-solid fa-location-dot me-2 text-accent"></i>
                            <span>Chakradharpur, India</span>
                        </li>
                        <li class="mb-3">
                            <i class="fa-regular fa-envelope me-2 text-accent"></i>
                            <a href="mailto:rishikumarkarna@gmai.com">rishikumarkarna@gmai.com</a>
                        </li>
                        <li class="mb-3">
                            <i class="fa-solid fa-phone me-2 text-accent"></i>
                            <a href="tel:+919142771362">+91 914 277 1362</a>
                        </li>
                    </ul>
                    <div class="mt-4">
                        <p class="small text-uppercase text-muted mb-2">Social</p>
                        <div class="d-flex gap-3">
                            <a href="https://github.com/rishi99-tech/wheatherapp" class="social-link">
                                <i class="fa-brands fa-github"></i>
                            </a>
                            <a href="https://linkedin.com/in/rishi-kumar-karna-0406bb324" class="social-link">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                            <a href="https://www.instagram.com/sha_dow.99/" class="social-link">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="glass-card p-4">

                    <!-- Success / Error Messages -->
                    <?php if(isset($success_msg)): ?>
                        <div class="alert alert-success"><?= $success_msg ?></div>
                    <?php elseif(isset($error_msg)): ?>
                        <div class="alert alert-danger"><?= $error_msg ?></div>
                    <?php endif; ?>

                    <form method="POST" action="#contact">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control glass-input" id="name" placeholder="Enter your name" required />
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control glass-input" id="email" placeholder="Enter your email" required />
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control glass-input" id="subject" placeholder="How can I help you?" required />
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control glass-input" name="message" id="message" rows="4" placeholder="Write your message..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-accent w-100">
                            Send Message <i class="fa-regular fa-paper-plane ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Footer -->
    <footer class="footer py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0 small text-muted">
                &copy; <span id="year"></span> Rishi Karna. All rights reserved.
            </p>
            <p class="mb-0 small text-muted">
                Built with <span class="text-accent">HTML</span>, <span class="text-accent">CSS</span>, <span class="text-accent">JavaScript</span>, and <span class="text-accent">Bootstrap 5</span>.
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"
    ></script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <!-- Custom JS -->

    <script>
    const ROLES_FROM_DB = "<?= $hero['roles']; ?>";
   </script>

    <script src="js/script.js"></script>
</body>
</html>