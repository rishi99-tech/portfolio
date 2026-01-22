<?php
session_start();
require_once '../config/db.php';

/* 🔐 Admin login protection */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';

/* ====== Skills CRUD ====== */
if (isset($_POST['add_skill'])) {
    $skill_name = mysqli_real_escape_string($conn, $_POST['skill_name']);
    $skill_level = mysqli_real_escape_string($conn, $_POST['skill_level']);
    $percentage = intval($_POST['percentage']);
     
   $category_id = 1; // Default web skills category
   $insert = mysqli_query($conn, "INSERT INTO skills (skill_name, skill_level, percentage, category_id) VALUES ('$skill_name','$skill_level','$percentage','$category_id')");

    if ($insert) echo "<div class='alert alert-success'>Skill added successfully!</div>";
    else echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
}

if (isset($_GET['delete_skill'])) {
    $id = intval($_GET['delete_skill']);
    $del = mysqli_query($conn, "DELETE FROM skills WHERE id=$id");
    if ($del) echo "<div class='alert alert-success'>Skill deleted successfully!</div>";
    else echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
}

/* ====== Projects CRUD ====== */
if (isset($_POST['add_project'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $tech_stack = mysqli_real_escape_string($conn, $_POST['tech_stack']);
    $github_link = mysqli_real_escape_string($conn, $_POST['github_link']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $insert = mysqli_query($conn, "INSERT INTO projects (title, subtitle, description, tech_stack, github_link, category, created_at) VALUES ('$title','$subtitle','$description','$tech_stack','$github_link','$category',NOW())");

    if ($insert) echo "<div class='alert alert-success'>Project added successfully!</div>";
    else echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
}

if (isset($_GET['delete_project'])) {
    $id = intval($_GET['delete_project']);
    $del = mysqli_query($conn, "DELETE FROM projects WHERE id=$id");
    if ($del) echo "<div class='alert alert-success'>Project deleted successfully!</div>";
    else echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div style="display:flex; min-height:100vh;">

    <!-- Sidebar -->
     <aside class="admin-sidebar">

        <h2 class="text-accent text-center mb-4">Admin</h2>
        <a href="?page=dashboard" class="btn-accent mb-2">Dashboard</a>
        <a href="?page=skills" class="btn-accent mb-2">Skills</a>
        <a href="?page=projects" class="btn-accent mb-2">Projects</a>
        <a href="?page=contacts" class="btn-accent mb-2">Contacts</a>
        <a href="logout.php" class="btn-outline-light mt-auto text-center">Logout</a>
    </aside>

    <!-- Main Content -->
    <main style="flex:1; padding:30px; background:var(--bg-main); overflow:auto;">

    <!-- Dashboard -->
    <?php if ($page === 'dashboard'): ?>
        <div class="glass-card p-4 text-center">
            <h2 class="section-title">Welcome <span><?= $_SESSION['admin']; ?></span></h2>
            <p class="text-muted mt-2">Use sidebar to manage skills, projects & contact messages.</p>
        </div>

    <!-- Skills Section -->
    <?php elseif ($page === 'skills'): 
        $skills = mysqli_query($conn, "SELECT * FROM skills ORDER BY created_at DESC");
    ?>
        <div class="glass-card p-4">
            <h2 class="section-title mb-3">Manage <span>Skills</span></h2>

            <!-- Add Skill Form -->
            <form method="POST" class="mb-4 row g-2">
                <div class="col-md-4">
                    <input type="text" name="skill_name" placeholder="Skill Name" class="glass-input form-control" required>
                </div>
                <div class="col-md-4">
                    <select name="skill_level" class="glass-input form-control" required>
                        <option value="">Select Level</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="percentage" placeholder="Percentage" class="glass-input form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" name="add_skill" class="btn btn-accent w-100">Add Skill</button>
                </div>
            </form>

            <!-- Skills Table -->
            <table class="table table-dark table-striped mt-3">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Level</th>
                        <th>%</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($skills)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['skill_name']); ?></td>
                            <td><?= htmlspecialchars($row['skill_level']); ?></td>
                            <td><?= $row['percentage'] ?? '-'; ?></td>
                            <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <a href="?page=skills&delete_skill=<?= $row['id']; ?>" class="btn btn-sm btn-outline-light" onclick="return confirm('Delete this skill?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <!-- Projects Section -->
    <?php elseif ($page === 'projects'): 
        $projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY created_at DESC");
    ?>
        <div class="glass-card p-4">
            <h2 class="section-title mb-4">Manage <span>Projects</span></h2>

            <!-- Add Project Form -->
            <form method="POST" class="mb-4">
                <div class="row g-2 mb-2">
                    <div class="col">
                        <input type="text" name="title" class="glass-input form-control" placeholder="Title" required>
                    </div>
                    <div class="col">
                        <input type="text" name="subtitle" class="glass-input form-control" placeholder="Subtitle" required>
                    </div>
                </div>
                <div class="mb-2">
                    <textarea name="description" class="glass-input form-control" rows="3" placeholder="Description" required></textarea>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col">
                        <input type="text" name="tech_stack" class="glass-input form-control" placeholder="Tech Stack (comma separated)" required>
                    </div>
                    <div class="col">
                        <input type="text" name="github_link" class="glass-input form-control" placeholder="GitHub Link" required>
                    </div>
                    <div class="col">
                        <input type="text" name="category" class="glass-input form-control" placeholder="Category" required>
                    </div>
                </div>
                <button type="submit" name="add_project" class="btn btn-accent">Add Project</button>
            </form>

            <!-- Projects Table -->
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Subtitle</th>
                            <th>Description</th>
                            <th>Tech Stack</th>
                            <th>GitHub</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($projects)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']); ?></td>
                                <td><?= htmlspecialchars($row['subtitle']); ?></td>
                                <td style="max-width:250px;"><?= htmlspecialchars($row['description']); ?></td>
                                <td><?= htmlspecialchars($row['tech_stack']); ?></td>
                                <td><a href="<?= htmlspecialchars($row['github_link']); ?>" target="_blank" class="text-accent">Link</a></td>
                                <td><?= htmlspecialchars($row['category']); ?></td>
                                <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="?page=projects&delete_project=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this project?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <!-- Contacts Section -->
    <?php elseif ($page === 'contacts'):
        $contacts = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created_at DESC");
    ?>
        <div class="glass-card p-4">
            <h2 class="section-title mb-4">Contact <span>Messages</span></h2>

            <?php if(mysqli_num_rows($contacts) === 0): ?>
                <p class="text-muted">No messages yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($contacts)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['full_name']); ?></td>
                                    <td><?= htmlspecialchars($row['email']); ?></td>
                                    <td><?= htmlspecialchars($row['subject']); ?></td>
                                    <td style="max-width:250px;"><?= htmlspecialchars($row['message']); ?></td>
                                    <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <h2>Page not found</h2>
    <?php endif; ?>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/script.js"></script>
</body>
</html>
