<?php
include 'config.php';

session_start();

if(isset($_POST['submit'])){
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = md5($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
   $select->execute([$email, $pass]);
   $row = $select->fetch(PDO::FETCH_ASSOC);

   if($select->rowCount() > 0){
      // Set the username in the session
      $_SESSION['id'] = $row['id'];
      $_SESSION['name'] = $row['username'];

      if($row['user_type'] == 'admin'){
         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');
      }elseif($row['user_type'] == 'user'){
         $_SESSION['user_id'] = $row['id'];
         header('location:index.php');
      }else{
         $message[] = 'No user found!';
      }
   }else{
      $message[] = 'Incorrect email or password!';
   }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
   <style>
      *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
  }
  body{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
 background-color:#CFAD8A;
    background-size: cover;
    background-position: center;
  }
  .wrapper{
    width: 420px;
    background: transparent;
    border: 2px solid rgba(255, 255, 255, .2);
    backdrop-filter: blur(10px);
    color: #ffffff;
    border-radius: 12px;
    padding: 60px 40px;
    box-shadow: 1px 2px 15px 1px rgb(132, 202, 255);
  }
  .wrapper h1{
    font-size: 36px;
    text-align: center;
  }
  .wrapper .input-box{
    position: relative;
    width: 100%;
    height: 50px;
    
    margin: 30px 0;
  }
  .input-box input{
    width: 100%;
    height: 100%;
    background: transparent;
    border: none;
    outline: none;
    border: 2px solid rgba(255, 255, 255, .2);
    border-radius: 40px;
    font-size: 16px;
    color: #fff;
    padding: 20px 45px 20px 20px;
  }
  .input-box input::placeholder{
    color: #fff;
  }
  .input-box i{
    position: absolute;
    right: 20px;
    top: 30%;
    transform: translate(-50%);
    font-size: 20px;
  
  }
  .wrapper .remember-forgot{
    display: flex;
    justify-content: space-between;
    font-size: 14.5px;
    margin: -15px 0 15px;
  }
  .remember-forgot label input{
    accent-color: #fff;
    margin-right: 3px;
  
  }
  .remember-forgot a{
    color: #fff;
    text-decoration: none;
  
  }
  .remember-forgot a:hover{
    text-decoration: underline;
  }
  .wrapper .btn{
    width: 100%;
    height: 45px;
    background: #fff;
    border: none;
    outline: none;
    border-radius: 40px;
    box-shadow: 0 0 10px rgba(0, 0, 0, .1);
    cursor: pointer;
    font-size: 16px;
    color: #333;
    font-weight: 600;
  }
  .wrapper .register-link{
    font-size: 14.5px;
    text-align: center;
    margin: 20px 0 15px;
  
  }
  .register-link p a{
    color: #fff;
    text-decoration: none;
    font-weight: 600;
  }
  .register-link p a:hover{
    text-decoration: underline;
  }

  .message{
    position: fixed;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 90%;
    height: 7%;
    max-width: 400px;
    background-color: #ffffff; /* Red background color */
    color: rgb(1, 46, 181); /* Text color */
    padding: 15px 20px; /* Padding */
    margin: 20px auto 0; /* Centered horizontally and top margin */
    border-radius: 5rem; /* Rounded corners */
    display: flex;
    justify-content: space-between; /* Align close button to the right */
    align-items: center; /* Center vertically */
    box-sizing: border-box;
  }
  
  .message span {
    flex: 1; /* Occupy remaining space */
  }
  
  .message i {
    cursor: pointer; 
    font-size: 20px;/* Cursor as pointer */
  }
  
  .message i:hover{
    background-color: rgb(0, 145, 255);
    color: white;
    border-radius: 10rem;
    padding: 5px;
  }
   </style>
   <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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
   
   <section class="form-container">
      <div class="wrapper">
         <form action="" method="post" enctype="multipart/form-data">
            <h1>LOGIN</h1>
            <div class="input-box"><input type="email" required placeholder="Enter your email" class="box" name="email"> <i class='bx bxs-user'></i></div>
            <div class="input-box"><input type="password" required placeholder="Enter your password" class="box" name="pass"> <i class='bx bxs-lock-alt'></i></div>
            <p>Don't have an account? <a href="register.php">Sign Up</a></p>
            <input type="submit" value="Login Now" class="btn" name="submit">
         </form>
      </div>
   </section>

</body>
</html>
