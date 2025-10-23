<?php
include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit; // Exit to prevent further execution
}

// Fetch user data from the database
$select_profile = $conn->prepare("SELECT * FROM users WHERE id = ?");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <title>User Profile</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <style>
      body {
         font-family: Arial, sans-serif;
         margin: 0;
         padding: 0;
         background-color: #f4f4f4;
      }

      .title {
         text-align: center;
         margin-top: 20px;
         color: #333;
      }

      .profile-container {
         max-width: 800px;
         margin: 20px auto;
         background-color: #fff;
         padding: 20px;
         border-radius: 8px;
         box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      }

      .profile-container img {
         width: 200px;
         height: 200px;
         border-radius: 50%;
         margin-bottom: 20px;
         box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
         display: block;
         margin: 0 auto 20px; /* Center the image */
      }

      .profile-info {
         text-align: center;
      }

      .profile-info span {
         display: block;
         margin-bottom: 10px;
      }
   </style>
</head>
<body>

<h1 class="title">User Profile</h1>

<section class="profile-container">
   <img src="uploaded_img/<?= $fetch_profile['image']; ?>" alt="Profile Image">
   <div class="profile-info">
      <span><strong>Username:</strong> <?= $fetch_profile['name']; ?></span>
      <span><strong>Email:</strong> <?= $fetch_profile['email']; ?></span>
   </div>
   <div class="profile-btn">
     <a href="home.html" class="option-btn"><button> Go Back</button></a>
   </div>
</section>

</body>
</html>
