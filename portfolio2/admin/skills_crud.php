<?php
include '../db.php';

// Add Skill
if (isset($_POST['add_skill'])) {
    $name = $_POST['name'];
    $level = $_POST['level'];
    $percentage = $_POST['percentage'];
    mysqli_query($conn, "INSERT INTO skills (skill_name, skill_level, percentage) VALUES ('$name','$level','$percentage')");
}

// Delete Skill
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM skills WHERE id=$id");
}

// Fetch Skills
$result = mysqli_query($conn, "SELECT * FROM skills ORDER BY id DESC");
?>

<div class="glass-card p-4">
    <h3 class="mb-3">Manage Skills</h3>
    <!-- Add Skill Form -->
    <form method="POST" class="mb-4" style="display:flex; gap:10px; flex-wrap:wrap;">
        <input type="text" name="name" placeholder="Skill Name" class="glass-input" required>
        <select name="level" class="glass-input" required>
            <option value="">Select Level</option>
            <option value="Beginner">Beginner</option>
            <option value="Intermediate">Intermediate</option>
            <option value="Advanced">Advanced</option>
        </select>
        <input type="number" name="percentage" placeholder="Percentage" class="glass-input" required min="0" max="100">
        <button type="submit" name="add_skill" class="btn-accent">Add Skill</button>
    </form>

    <!-- Skills Table -->
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <th>ID</th><th>Name</th><th>Level</th><th>Percentage</th><th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr style="border-bottom:1px solid rgba(148,163,184,0.3);">
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['skill_name']) ?></td>
            <td><?= $row['skill_level'] ?></td>
            <td><?= $row['percentage'] ?>%</td>
            <td>
                <a href="?page=skills&delete=<?= $row['id'] ?>" class="btn-outline-light">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
