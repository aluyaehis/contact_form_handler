<?php
require_once "includes/db.php";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=contact_messages.csv');

// Open output stream
$output = fopen('php://output', 'w');

// Add column headers
fputcsv($output, ['ID', 'Name', 'Email', 'Message', 'Submitted At']);

// Fetch messages
$sql = "SELECT * FROM contacts ORDER BY submitted_at DESC";
$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}

fclose($output);
exit;
