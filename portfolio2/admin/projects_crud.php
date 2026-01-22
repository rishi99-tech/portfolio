<?php
include '../db.php';

// Add Project
if (isset($_POST['add_project'])) {
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $description = $_POST['description'];
    $tech_stack = $_POST['tech_stack'];
    $github = $_POST['github_link'];
    $category = $_POST['category'];
    mysqli_query($conn, "INSERT INTO projects (title, subtitle, description, tech_stack, github_link, category, created_at) VALUES ('$title','$subtitle','$description','$tech_stack','$github','$category', NOW())");
}

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM projects WHERE id=$id");
}

// Fetch
$result = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>

<div class="glass-card p-4">
    <h3 class="mb-3">Manage Projects</h3>

    <form method="POST" class="mb-4" style="display:flex; gap:10px; flex-wrap:wrap;">
        <input type="text" name="title" placeholder="Project Title" class="glass-input" required>
        <input type="text" name="subtitle" placeholder="Subtitle" class="glass-input" required>
        <textarea name="description" placeholder="Description" class="glass-input" required></textarea>
        <input type="text" name="tech_stack" placeholder="Tech Stack (comma separated)" class="glass-input" required>
        <input type="text" name="github_link" placeholder="GitHub Link" class="glass-input">
        <input type="text" name="category" placeholder="Category (News/API/etc)" class="glass-input" required>
        <button type="submit" name="add_project" class="btn-accent">Add Project</button>
    </form>

    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <th>ID</th><th>Title</th><th>Subtitle</th><th>Tech Stack</th><th>Category</th><th>GitHub</th><th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr style="border-bottom:1px solid rgba(148,163,184,0.3);">
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['subtitle']) ?></td>
            <td><?= htmlspecialchars($row['tech_stack']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td><a href="<?= $row['github_link'] ?>" target="_blank">Link</a></td>
            <td>
                <a href="?page=projects&delete=<?= $row['id'] ?>" class="btn-outline-light">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
