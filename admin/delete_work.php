<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db_connect.php';
$id = $_GET['id'];
$conn->query("DELETE FROM our_work WHERE id = $id");
header("Location: manage_our_work.php");
exit;
?>
