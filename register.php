<?php

include 'config.php';

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = md5($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = md5($_POST['cpass']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   $image = $_FILES['image']['name'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_size = $_FILES['image']['size'];
   $image_folder = 'uploaded_img/'.$image;

   $select = $conn->prepare("SELECT * FROM users WHERE email = ?");
   $select->execute([$email]);

   if($select->rowCount() > 0){
      $message[] = 'user already exist!';
   }else{
      if($pass != $cpass){
         $message[] = 'confirm password not matched!';
      }elseif($image_size > 2000000){
         $message[] = 'image size is too large!';
      }else{
         $insert = $conn->prepare("INSERT INTO users(name, email, password, image) VALUES(?,?,?,?)");
         $insert->execute([$name, $email, $cpass, $image]);
         if($insert){
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'registered succesfully!';
            header('location:login.php');
         }
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register</title>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    /* Variables */
    :root {
      --color-p: #00CCFF;
      --color-gray: #849496;
    }

    /* Primary Colors */
    .color-p {
      color: var(--color-p);
    }

    .color-gray {
      color: var(--color-gray);
    }

    /* Helpers */
    .mt-1 {
      margin-top: .75rem;
    }

    .mt-2 {
      margin-top: 1.5rem;
    }

    .text-center {
      text-align: center;
    }

    body {
      height: 100dvh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: "Roboto", sans-serif;
      font-weight: 300;
      font-style: normal;
      background-color:#EFE2D4;
    }

    .login-container {
      width: 100%;
      max-width: 58rem;
      box-shadow: 0px 2px 15px 1px grey;
    }

    .login-container .wrapper {
      display: flex;
      border-radius: 5rem;
    }

    .login-container .bg {
      position: relative;
      width: 50%;
      height: auto;
    }

    .login-container .bg video.video-bg {
      position: absolute;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .form-container {
      width: 50%;
      background-color: #CFAD8A;
      padding: 4rem;
    }

    .form-container .form-wrapper {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .title-container {
      display: flex;
    }

    .title-container .title {
      margin-left: .5rem;
      display: flex;
      align-items: center;
    }

    .desc {
      width: 100%;
      max-width: 20rem;
      text-align: center;
      color:black;

      font-weight: 400;
      margin-top: .625rem;
    }

    form {
      width: 100%;
      margin-top: .75rem;
    }

    form input[type=email],
    form input[type=password] {
      width: 100%;
      padding: 1.0625rem 1.25rem;
      border: 1px solid transparent;
      margin: .5rem 0;
      border-radius: .625rem;
      background-color:#eef5f5;
    }

    .form-input input {
         width: 100%;
         padding: 1.0625rem 1.25rem;
         border: 1px solid transparent;
         margin: .5rem 0;
         border-radius: .625rem;
         background-color: #eef5f5;
      }

      /* Apply consistent styling to the file input */
      .form-input input[type=file] {
         cursor: pointer;
      }

      /* Apply consistent styling to the submit button */
      input[type=submit] {
         width: 100%;
         padding: 1.0625rem 1.25rem;
         border: 0;
         border-radius: .625rem;
         color: black;
         background: #66401A;
         transition: opacity .25s;
         cursor: pointer;
      }

      input[type=submit]:hover {
         opacity: .8;
      }

    form input:focus {
      border-color: var(--color-p);
      outline: none;
    }

    form .options {
      margin: .5rem 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    form .option {
      position: relative;
      padding-left: 2rem;
      font-size: .9375rem;
    }

    form input[type=checkbox] {
      position: absolute;
      top: 0;
      opacity: 0;
      cursor: pointer;
      width: 0;
      height: 0;
    }

    form .checkmark {
      position: absolute;
      top: -.125rem;
      left: 0;
      width: 1.375rem;
      height: 1.375rem;
      border-radius: .25rem;
      background-color: #eef5f5;
      cursor: pointer;
    }

    form input:checked~.checkmark {
      background-color: var(--color-p);
    }

    form .checkmark:after {
      content: "";
      position: absolute;
      display: none;
    }

    form input:checked~.checkmark:after {
      display: block;
      background-color: var(--color-p);
    }

    form .checkmark::after {
      left: 7.5px;
      top: 3px;
      width: 5px;
      height: 10px;
      border: solid #ffffff;
      border-width: 0 3px 3px 0;
      -webkit-transform: rotate(45deg);
      -ms-transform: rotate(45deg);
      transform: rotate(45deg);
      cursor: pointer;
    }

    button.btn-login {
      width: 100%;
      padding: 1.0625rem 1.25rem;
      border: 0;
      border-radius: .625rem;
      color: #ffffff;
      background: var(--color-p);
      transition: opacity .25s;
      cursor: pointer;
    }

    button.btn-login:hover {
      opacity: .8;
    }

    form .fg-password {
      display: block;
      text-decoration: none;
      color: var(--color-p);
    }

    form .btns {
      width: 100%;
      display: flex;
      justify-content: space-between;
    }

    form .btn-social {
      display: flex;
      align-items: center;
      padding: .875rem;
      width: 10rem;
      border-radius: .375rem;
      background: #eef5f5;
      cursor: pointer;
      transition: opacity .25s;
    }

    form .btn-social:hover {
      opacity: .8;
    }

    form .btn-social:first-child {
      margin-right: 1rem;
    }

    form .btn-social .icon {
      width: 1.5rem;
      height: 1.5rem;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    form .btn-social .icon img {
      display: block;
      max-width: 100%;
      width: auto;
      max-height: 100%;
      height: 1.4375rem;
    }

    form .btn-social .text {
      padding: 0 .5rem;
    }

    @media screen and (max-width: 991.98px) {
      .form-container {
        padding: 2.5rem;
      }
    }

    @media screen and (max-width: 767.98px) {
      .login-container .bg {
        display: none;
      }

      .login-container .wrapper {
        justify-content:
        center;
      }

      .form-container {
        width: 100%;
        max-width: 26rem;
      }
    }

    p{
      text-align:center;
      margin-bottom:10px
    }

    .message {
    position: fixed;
    top: 20px; 
    left: 50%;
    transform: translateX(-50%);
    width: 90%;
    height:5%;
    max-width: 400px;
    background: linear-gradient(to right,white,rgb(0, 97, 171));
    color: #005c9e;  
    padding: 15px 20px;
    margin: 0 auto;
    border-radius: 5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-sizing: border-box;
    font-size: 20px;
    font-weight: bold;
    z-index: 9999; /* Ensure it's above other elements */
}

.message span {
    flex: 1;
}

.message i {
    cursor: pointer;
    font-size: 20px;
    font-weight: bold;
    color: white;
}

  </style>
</head>
<body>

<?php
   if(isset($message)){
      foreach($message as $message){
         echo '
         <div class="message">
            <span>'.$message.'</span>
            <i class="bx bx-x" onclick="this.parentElement.remove();"></i>
         </div>
         ';
      }
   }
?>
   
<div class="login-container">
<div class="wrapper">
<div class="bg">
      <video class="video-bg" autoplay muted loop>
        <source src="b2.mp4" type="video/mp4">
      </video>
    </div>
    <div class="form-container">
      <div class="form-wrapper">
        <div class="title-container">
         <h1>COZY CORNER</h2>
        </div>
        <p class="desc">
          Sign in to access your dream furniture"Where Style Meets Comfort, Where Homes Come Alive".
        </p>
   <form action="" method="post" enctype="multipart/form-data">
      <div class="form-input"><input type="text" required placeholder="enter your username" class="box" name="name"></div>
      <div class="form-input"><input type="email" required placeholder="enter your email" class="box" name="email"></div>
      <div class="form-input"><input type="password" required placeholder="enter your password" class="box" name="pass"></div>
      <div class="form-input"><input type="password" required placeholder="confirm your password" class="box" name="cpass"></div>
      <div class="form-input"><input type="file" name="image" required class="box" accept="image/jpg, image/png, image/jpeg"></div>
      <p>Already have an account? <a href="login.php">Login now</a></p>
      <input type="submit" value="register now" class="btn" name="submit">
   </form>
</div>
</section>

</body>
</html>