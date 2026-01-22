<?php
include '../db.php';
$result = mysqli_query($conn, "SELECT * FROM contact ORDER BY created_at DESC");
?>

<div class="glass-card p-4">
    <h3 class="mb-3">Contact Messages</h3>

    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <th>ID</th><th>Full Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Time</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr style="border-bottom:1px solid rgba(148,163,184,0.3);">
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['fullname']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['message']) ?></td>
            <td><?= $row['created_at'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
