<!DOCTYPE HTML>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Contact Us Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet"  href="cont.css">
</head>
<body>
    <video id="bg-video" autoplay muted loop>
        <source src="img/bg.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
   
    <center><h2 style="color:white;">Contact us</h2></center>
    <div class="contactForm"><br><br>
        <?php
        // Check if the form is submitted and all fields are filled
        if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['message'])) {
            // Database connection settings
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "user_form";

            // Establish a connection to the database
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Extract form data
            $name = $_POST['name']; // corrected variable name
            $email = $_POST['email'];
            $message = $_POST['message'];

            // Prepare SQL statement to insert data into the database
            $sql = "INSERT INTO contact_msg (name, email, message) VALUES ('$name', '$email', '$message')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Message sent successfully!');</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            // Close database connection
            $conn->close();
        }
        ?>
        <form id="contactForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <center><h3>Send Message</h3>
            <div class="inputBox">
                <input type="text" name="name" required="required">
                <span>Full Name</span>
            </div>
            <div class="inputBox">
                <input type="email" name="email" required="required">
                <span>Email</span>
            </div>
            <div class="inputBox">
                <textarea name="message" required="required"></textarea>
                <span>Type your Message...</span>
            </div><br><br><br>
            <div class="inputBox">
                <center><input type="submit" value="Send"></center>
            </div>
        </form>
    </div>
</body>
</html>
