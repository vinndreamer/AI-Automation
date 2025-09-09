<?php
require '../config.php';
if (isset($_GET['id'], $_GET['status'])) {
    $id = intval($_GET['id']);
    $status = ($_GET['status'] === 'APPROVED') ? 'APPROVED' : 'REJECTED';
    $stmt = $conn->prepare("UPDATE drivers SET status = ? WHERE id = ?");
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
}
header('Location: index.php');
exit;
