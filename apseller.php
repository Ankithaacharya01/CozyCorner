<?php
// Establish connection to the user_form database
$conn1 = new mysqli('localhost', 'root', '', 'user_form');
if ($conn1->connect_error) {
    die("Connection to user_form failed: " . $conn1->connect_error);
}

// Establish connection to the seller_module database
$conn2 = new mysqli('localhost', 'root', '', 'seller_module');
if ($conn2->connect_error) {
    die("Connection to seller_module failed: " . $conn2->connect_error);
}

if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn2->query("UPDATE sellers SET approval_status = 'approved' WHERE id = $id");
} elseif (isset($_GET['disapprove'])) {
    $id = intval($_GET['disapprove']);
    $conn2->query("UPDATE sellers SET approval_status = 'disapproved' WHERE id = $id");
}

$result = $conn2->query("SELECT id, username FROM sellers WHERE approval_status = 'pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Approve Sellers</title>
</head>
<body>
    <h1>Approve Sellers</h1>
    <table>
        <tr>
            <th>Username</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td>
                <a href="?approve=<?php echo $row['id']; ?>">Approve</a>
                <a href="?disapprove=<?php echo $row['id']; ?>">Disapprove</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php
// Close connections
$conn1->close();
$conn2->close();
?>
