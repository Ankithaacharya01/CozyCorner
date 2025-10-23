<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_form";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch orders
$sql = "SELECT id, fname, lname, addr, email, mobile, paymentMethod FROM orders";
$result = $conn->query($sql);

// Start the table and header
echo "<table border='1'>
        <thead>
            <tr>
                <th>Id</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Address</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Payment Method</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>";

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['fname']}</td>
                <td>{$row['lname']}</td>
                <td>{$row['addr']}</td>
                <td>{$row['email']}</td>
                <td>{$row['mobile']}</td>
                <td>{$row['paymentMethod']}</td>
                <td>
                    <form method='POST' action='cancel_order.php'>
                        <input type='hidden' name='order_id' value='{$row['id']}'>
                        <input type='submit' value='Cancel'>
                    </form>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No orders found</td></tr>";
}

// Close the table
echo "</tbody></table>";

$conn->close();
?>
