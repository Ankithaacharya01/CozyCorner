
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CozyCorner 1 Seater Sofa</title>
    <link rel="stylesheet" href="sale.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script>
        function checkLoginStatus(action, product, price) {
            console.log("Checking login status..."); // Debugging line
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'check_login.php', true);
            xhr.onload = function() {
                console.log("Response received:", this.responseText); // Debugging line
                if (this.status === 200 && this.responseText.trim() === 'logged_in') {
                    if (action === 'payment') {
                        window.location.href = 'payment1.html';
                    } else if (action === 'addToCart') {
                        addToCart(product, price);
                    }
                } else {
                    alert('Please log in to continue.');
                    window.location.href = 'login2.php';
                }
            };
            xhr.send();
        }

        function addToCart(product, price) {
            alert('Added ' + product + ' to the cart at price Rs.' + price);
        }
    </script>
</head>
<body>
    <header>
        <div class="header-logo">
            <img src="img/logo.png" alt="Your Furniture Store Logo">
        </div>
        <div class="logo">
            <a href="#"><h1 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif">CozyCorner</h1></a>
        </div>
        <div class="heading">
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
        </div>
    </header>