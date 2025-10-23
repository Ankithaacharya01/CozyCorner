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
        $fname = $_POST['fname'] ?? null;
        $lname = $_POST['lname'] ?? null;
        $addr = $_POST['addr'] ?? null;
        $email = $_POST['email'] ?? null;
        $mobile = $_POST['mobile'] ?? null;
        $paymentMethod = $_POST['paymentMethod'] ?? null;

        if ($fname && $lname && $addr && $email && $mobile && $paymentMethod) {
            $sql = "INSERT INTO orders (fname, lname, addr, email, mobile, paymentMethod) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $fname, $lname, $addr, $email, $mobile, $paymentMethod);

            if ($stmt->execute()) {
                $order_id = $stmt->insert_id;
                $response = [
                    'success' => true,
                    'order_id' => $order_id,
                    'paymentMethod' => $paymentMethod
                ];
            } else {
                $response = ['success' => false, 'message' => $stmt->error];
            }

            $stmt->close();
        } else {
            $response = ['success' => false, 'message' => 'Missing required fields'];
        }
    } else {
        $response = ['success' => false, 'message' => 'Invalid request method'];
    }

    $conn->close();
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
