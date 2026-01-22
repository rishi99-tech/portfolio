<?php
include '../db.php';

// Add Programming Skill
if (isset($_POST['add_programming'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $level = $_POST['level'];
    $icon = $_POST['icon_class'];
    mysqli_query($conn, "INSERT INTO programming_skills (name, description, level, icon_class) VALUES ('$name','$description','$level','$icon')");
}

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM programming_skills WHERE id=$id");
}

// Fetch
$result = mysqli_query($conn, "SELECT * FROM programming_skills ORDER BY id DESC");
?>

<div class="glass-card p-4">
    <h3 class="mb-3">Manage Programming Skills</h3>

    <form method="POST" class="mb-4" style="display:flex; gap:10px; flex-wrap:wrap;">
        <input type="text" name="name" placeholder="Language Name" class="glass-input" required>
        <input type="text" name="description" placeholder="Description" class="glass-input" required>
        <select name="level" class="glass-input" required>
            <option value="">Select Level</option>
            <option value="Supporting Stack">Supporting Stack</option>
            <option value="Intermediate">Intermediate</option>
            <option value="Advanced">Advanced</option>
        </select>
        <input type="text" name="icon_class" placeholder="Icon Class (fa-python)" class="glass-input" required>
        <button type="submit" name="add_programming" class="btn-accent">Add</button>
    </form>

    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <th>ID</th><th>Name</th><th>Description</th><th>Level</th><th>Icon</th><th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr style="border-bottom:1px solid rgba(148,163,184,0.3);">
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td><?= $row['level'] ?></td>
            <td><i class="<?= $row['icon_class'] ?>"></i></td>
            <td>
                <a href="?page=programming&delete=<?= $row['id'] ?>" class="btn-outline-light">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
