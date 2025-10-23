<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_form";

header('Content-Type: application/json');

try {
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $order_id = $_POST['order_id'];
        $cc_holder = $_POST['cc-holder'];
        $cc_number = $_POST['cc-number'];
        $cc_expiry = $_POST['cc-expiry'];
        $cc_cvc = $_POST['cc-cvc'];
        $cc_amount = $_POST['cc-amount'];

        $sql = "INSERT INTO credit_card_payments (order_id, cc_holder, cc_number, cc_expiry, cc_cvc, cc_amount) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssd", $order_id, $cc_holder, $cc_number, $cc_expiry, $cc_cvc, $cc_amount);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => $stmt->error]);
        }

        $stmt->close();
    }

    $conn->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>