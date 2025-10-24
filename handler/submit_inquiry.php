<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic inputs
    $couple_names = $_POST['couple_names'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $coverage = $_POST['coverage'];
    $wedding_date = $_POST['wedding_date'];
    $venue = $_POST['venue'];
    $albums = $_POST['albums'];
    $budget = $_POST['budget'];
    $guests = $_POST['guests'];
    $message = $_POST['message'];
    $consent = isset($_POST['consent']) ? 1 : 0;

    // Multiple checkbox values
    $ceremonies = isset($_POST['events']) ? implode(', ', $_POST['events']) : '';

    // Ceremony details (optional)
    $haldi_details = json_encode([
        'date' => $_POST['haldi_date'] ?? '',
        'time' => $_POST['haldi_time'] ?? '',
        'location' => $_POST['haldi_location'] ?? ''
    ]);
    $mehndi_details = json_encode([
        'date' => $_POST['mehndi_date'] ?? '',
        'time' => $_POST['mehndi_time'] ?? '',
        'location' => $_POST['mehndi_location'] ?? ''
    ]);
    $baraat_details = json_encode([
        'date' => $_POST['baraat_date'] ?? '',
        'time' => $_POST['baraat_time'] ?? '',
        'start' => $_POST['baraat_start'] ?? '',
        'end' => $_POST['baraat_end'] ?? ''
    ]);
    $prewedding_details = json_encode([
        'date' => $_POST['prewedding_date'] ?? '',
        'time' => $_POST['prewedding_time'] ?? '',
        'location' => $_POST['prewedding_location'] ?? '',
        'duration' => $_POST['prewedding_duration'] ?? ''
    ]);
    $reception_details = json_encode([
        'date' => $_POST['reception_date'] ?? '',
        'time' => $_POST['reception_time'] ?? '',
        'location' => $_POST['reception_location'] ?? ''
    ]);

    // Insert query
    $stmt = $conn->prepare("
        INSERT INTO wedding_inquiries (
            couple_names, email, phone, coverage, wedding_date, venue,
            ceremonies, haldi_details, mehndi_details, baraat_details,
            prewedding_details, reception_details,
            albums, budget, guests, message, consent
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssssssssssssssi",
        $couple_names, $email, $phone, $coverage, $wedding_date, $venue,
        $ceremonies, $haldi_details, $mehndi_details, $baraat_details,
        $prewedding_details, $reception_details,
        $albums, $budget, $guests, $message, $consent
    );

    if ($stmt->execute()) {
        echo "<script>alert('Inquiry submitted successfully!'); window.location.href='index.php#inquiry';</script>";
    } else {
        echo "<script>alert('Error saving inquiry. Please try again.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
