<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>User Profile</title>
   <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <!-- Custom CSS file link -->
   <style>
      /* Additional custom styles */
      body {
         font-family: Arial, sans-serif;
         background-color:brown;
         margin: 0;
         padding: 0;
      }
      .container {
         width: 500px;
         height:800px;
         margin: 90px auto;
         padding: 20px;
         background-color: #fff;
         border-radius: 5rem;
         box-shadow: 1px 3px 10px 3px rgb(179, 179, 179); /* Apply box shadow */
      }
      .title {
         text-align: center;
         margin-bottom: 20px;
         color: brown;
      }
      .btn,  .home-btn {
        display: inline-block;
         padding:15px 10px;
         border-radius: 5px;
         text-decoration: none;
         cursor: pointer;
         font-size: 18px;
         height:30px;
      }
      .btn {
     
       
         background: brown;

 
         color: #fff;
         margin-right: 8px;
         width:150px;
         border-radius: 3rem;
         margin-top:20px;
      }
    

      .home-btn{
      
         background:brown;
color: #fff;
         margin-right: 8px;
         width:150px;
         border-radius: 3rem;
         font-size:30px
         margin-top:30px;
      }

      .profile-container {
         display: flex;
         justify-content: center;
         margin-bottom: 50px; /* Add margin to separate profile container from buttons */
      }
      .profile {
         text-align: center;
      }
      .profile img {
         width: 2+00px;
         height: 200px;
         border-radius: 50%;
         border: 4px solid #fff;
         box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Apply box shadow */
      }
      .profile h3 {
         margin-bottom: 2px;
         font-size: 40px;
         color: #333;
      }
   </style>
</head>
<body>

<div class="container">
   <h1 class="title">User Profile</h1>
   <section class="profile-container">

      <?php
         $select_profile = $conn->prepare("SELECT * FROM users WHERE id = ?");
         $select_profile->execute([$user_id]);
         $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
      ?>

      <div class="profile">
         <img src="uploaded_img/<?= $fetch_profile['image']; ?>" alt="Profile Image">
         <h3><?= $fetch_profile['name']; ?></h3>
         <h3><?= $fetch_profile['email']; ?></h3>
         <a href="user_profile_update.php" class="btn">Update Profile</a>
         <a href="index.php" class="home-btn">Home</a>
      </div>
   </section>

</div>

</body>
</html>


