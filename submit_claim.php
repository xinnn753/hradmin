<?php
// submit_claim.php
header('Content-Type: application/json'); // Tells JS to expect JSON
include 'config.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    $enroll_id = $_POST['enrollment_id'] ?? null;
    $amount = $_POST['amount'] ?? 0;
    $plan = strtolower($_POST['plan'] ?? '');

    // 1. Calculate Reimbursement based on plan tier
    $multiplier = 0.5; // Bronze
    if (strpos($plan, 'gold') !== false) $multiplier = 1.0;
    elseif (strpos($plan, 'silver') !== false) $multiplier = 0.7;
    $reimbursement = $amount * $multiplier;

    // 2. Handle Image Upload
    $filename = 'default.png';
    if (!empty($_FILES['evidence_image']['name'])) {
        $target_dir = "uploads/receipts/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . '_' . basename($_FILES['evidence_image']['name']);
        move_uploaded_file($_FILES['evidence_image']['tmp_name'], $target_dir . $filename);
    }
    // Use the table that actually has your data
    $check_sql = "SELECT id FROM employee_benefits WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $enroll_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'The selected Enrollment ID does not exist in our records.']);
        exit;
    }

    // 3. Database Insert
    $stmt = $conn->prepare("INSERT INTO benefit_claims (enrollment_id, amount, approved_amount, provider_reference, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("idds", $enroll_id, $amount, $reimbursement, $filename);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        throw new Exception($stmt->error);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>