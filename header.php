<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="index.css">
  <!-- <script>
            $(function () {
                $("#email").blur(function () {
                    $.get("verify.php", {'id': $(this).val()}, function (output) {
                        if (output.trim() == "no") {
                            $("#err").html("Userid is not available");
                        } else {
                            $("#err").html("");
                        }
                    });
                });
            });
        </script> -->
</head>
<body>
  <div class="video-container">
    <div class="header">
      <div class="brand">
        <div class="logo">
          <img src="img/l1.png" alt="CozyCorner Logo">
        </div>
        <div class="logo"><a href="#"><h1 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif">CozyCorner</h1></a>
        </div>
      </div>
      <div class="search-bar">
       
       
      </div>
      <nav class="navigation">
   <ul>
      <li><a href="index.php" class="under">HOME</a></li>
      <li><a href="mcat.php" class="under">CATEGORY</a></li>
      <li><a href="about.html" class="under">ABOUT US</a></li>
      <li><a href="contact.html" class="under">CONTACT US</a></li>
      
      <?php if(isset($_SESSION["user"])){ ?>
         <li><a href="logout.php" class="under">LOGOUT</a></li>
         <li><a href="#" class="under">Welcome <?php echo $_SESSION["user"]; ?></a></li>
      <?php } else{?>
         <li><a href="login2.php" class="under">LOG IN</a></li>
         <li><a href="registration2.php" class="under">SIGN IN</a></li>
         <li><a href="cart.html" class="cart-icon" onclick="toggleCart()"><i class="fas fa-shopping-cart"></i></a></li>
      <?php } ?>
   </ul>
</nav>

     
    </div>