<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $bday = $_POST['bday'] ?? '';
    $contact = trim($_POST['contact'] ?? '');

    if (empty($fname) || empty($lname) || empty($address) || empty($bday) || empty($contact)) {
        echo json_encode(['success' => false, 'message' => 'All fields required']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO farmers (first_name, last_name, address, birth_date, contact) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$fname, $lname, $address, $bday, $contact]);
        $farmer_id = $pdo->lastInsertId();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Registration successful!',
            'id' => $farmer_id,
            'redirect' => "dashboard.php?id=$farmer_id"
        ]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
