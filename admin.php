<?php
require_once "includes/db.php";

// Fetch all messages
$sql = "SELECT * FROM contacts ORDER BY submitted_at DESC";
$stmt = $pdo->query($sql);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin - Contact Messages</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h2>Contact Messages</h2>
    <a href="export_csv.php"><button>Export to CSV</button></a>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Submitted At</th>
        </tr>
        <?php foreach ($messages as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['message']) ?></td>
                <td><?= htmlspecialchars($row['submitted_at']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>