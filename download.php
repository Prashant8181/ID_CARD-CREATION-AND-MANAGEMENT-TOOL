<?php
include 'SQL/database.php';

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = intval($_GET['id']);

$sql = "SELECT approved_id FROM user_requests WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("ID card not found");
}

$row = $result->fetch_assoc();
$file = __DIR__ . "/python/" . $row['approved_id']; // use absolute path only

if (!file_exists($file)) {
    die("File not found: " . $file);
}

header('Content-Type: image/png');
header('Content-Disposition: attachment; filename="ID_Card_'.$id.'.png"');
readfile($file);
exit;

?>
