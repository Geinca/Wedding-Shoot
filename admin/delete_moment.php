<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db_connect.php';
$id = $_GET['id'];
$conn->query("DELETE FROM wedding_moments WHERE id=$id");
header("Location: manage_moments.php");
exit;
?>
