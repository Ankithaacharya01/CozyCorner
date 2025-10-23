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
        $account_from = $_POST['account_from'];
        $account_to = $_POST['account_to'];
        $amount = $_POST['amount'];
        $bank_name = $_POST['bank_name'];
        $ifsc = $_POST['ifsc'];
        $remarks = $_POST['remarks'];

        $sql = "INSERT INTO bank_transfer_payments (order_id, account_from, account_to, amount, bank_name, ifsc, remarks) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issdsss", $order_id, $account_from, $account_to, $amount, $bank_name, $ifsc, $remarks);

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
