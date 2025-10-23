<?php include_once 'header2.php';
?>
<style>
  /* CSS for styling */
  .page-center {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Full viewport height */
  }

  .container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
  }

  .main-image {
    margin-right: 10px;
    position: relative;
  }

  .main-image img {
    width: 350px;
    height: 300px;
    cursor: pointer;
  }

  .thumbnails {
    display: flex;
    margin-top: 10px;
  }

  .thumbnails img {
    width: 120px;
    height: auto;
    margin-right: 5px;
    cursor: pointer;
  }

  .details {
    margin-top: 10px;
    text-align: center; /* Center the text */
    border: 2px solid #ddd; /* Border styling */
    border-radius: 10px; /* Rounded corners */
    padding: 20px; /* Padding inside the border */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Box shadow for depth */
    max-width: 400px; /* Limit width for better readability */
  }

  .details h2 {
    font-size: 24px;
    margin-bottom: 10px;
  }

  .details p {
    font-size: 18px;
    margin-bottom: 15px;
  }

  .details button {
    margin: 5px;
    padding: 10px 20px;
    background-color: #4CAF50;
    color: rgb(247, 244, 244);
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 18px;
  }

  .wishlist-icon {
    color: rgb(222, 211, 211); /* Default color */
    font-size: 25px;
  }

  .wishlist-icon.active {
    color: red; /* Red color when active */
  }

  /* CSS for radio buttons */
  input[type="radio"] {
    display: none; /* Hide the radio button */
  }

  /* Radio button colors */
  .color-option {
    display: inline-block;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 10px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .color-option:hover {
    transform: scale(1.1); /* Increase size on hover */
  }

  /* Custom styles for different colors */
  #color-red {
    background-color: red;
  }

  #color-blue {
    background-color: blue;
  }

  #color-green {
    background-color: green;
  }

  /* Hide radio button label */
  input[type="radio"] + label {
    font-size: 16px;
    color: #333;
    cursor: pointer;

  }
  .products_btn {
    padding: 8px;
    border: 2px solid #500b0b;
    text-decoration: none;
    color:#000;
    position: relative;
    top:  -5px ;
    background:#993232;
    margin-right: 30px;
}
</style>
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
  <div class="page-center">
    <div class="container">
      <div class="main-image">
        <img src="img/b2.jpg" alt="Main Image" id="slideshow" onclick="displayDetails('img/b2.jpg', 'Bed', 'Description: This is a beautiful and comfortable bed that will enhance the ambiance of your bedroom. It is made of high-quality materials and designed for both style and durability.', 'Price: $1000', 'Ratings: 4.5', 'Add to Wishlist')">
        <div class="thumbnails">
          <img src="img/b3.jpg" alt="Thumbnail 1" onclick="changeMainImage('img/b3.jpg', 'Blue Bed', 'Description: This is a beautiful and comfortable blue bed that will enhance the ambiance of your bedroom. It is made of high-quality materials and designed for both style and durability.', 'Price: $1000', 'Ratings: 4.5', 'Add to Wishlist')" class="thumbnail">
          <img src="img/b4.jpg" alt="Thumbnail 2" onclick="changeMainImage('img/b4.jpg', 'Red Bed', 'Description: This is a beautiful and comfortable red bed that will enhance the ambiance of your bedroom. It is made of high-quality materials and designed for both style and durability.', 'Price: $1000', 'Ratings: 4.5', 'Add to Wishlist')" class="thumbnail">
          <img src="img/b7.jpg" alt="Thumbnail 3" onclick="changeMainImage('img/b7.jpg', 'Green Bed', 'Description: This is a beautiful and comfortable green bed that will enhance the ambiance of your bedroom. It is made of high-quality materials and designed for both style and durability.', 'Price: $1000', 'Ratings: 4.5', 'Add to Wishlist')" class="thumbnail">
        </div>
      </div>
      <div class="details">
        <h2 id="product-name">Bed</h2>
        <p id="description">Description: This is a beautiful and comfortable bed that will enhance the ambiance of your bedroom. It is made of high-quality materials and designed for both style and durability.</p>
        <p id="price">Price: 45,000</p>
        <p id="ratings">Ratings: 4.5</p>
        <!-- Color options -->
        <div>
          <label for="color-options">Color Options:</label><br>
          <a href="#" id="color-red-link" onclick="changeColor('red')">
            <span class="color-option" id="color-red"></span> 
          </a>
          <a href="#" id="color-blue-link" onclick="changeColor('blue')">
            <span class="color-option" id="color-blue"></span> 
          </a>
          <a href="#" id="color-green-link" onclick="changeColor('green')">
            <span class="color-option" id="color-green"></span>
          </a>
        </div>
        <a href="#" class="products_btn" onclick="checkLoginStatus('payment')">Buy now</a>
              <button onclick="addToCart('Wood Sofa Cum Bed',45800)">Add Cart</button>
     
      </div>
    </div>
  </div>
<script>
  // JavaScript functions
  let currentSlide = 0;
  const images = ['img/b2.jpg', 'img/b3.jpg', 'img/b4.jpg', 'img/b7.jpg'];
  const slideshow = document.getElementById('slideshow');

  function displayDetails(imageSrc, productName, description, price, ratings, wishlist) {
    document.getElementById('product-name').innerText = productName;
    document.getElementById('description').innerText = description;
    document.getElementById('price').innerText = price;
    document.getElementById('ratings').innerText = ratings;
    slideshow.src = imageSrc;
  }
  
  function changeMainImage(imageSrc, productName, description, price, ratings, wishlist) {
    slideshow.src = imageSrc;
    displayDetails(imageSrc, productName, description, price, ratings, wishlist);
  }

  function addToCart() {
    // Add your code to add the product to the cart
    alert('Product added to cart!');
  }

  function buyNow() {
    // Add your code for buy now functionality
    alert('Redirecting to checkout page...');
  }

  
  function changeColor(color) {
    switch (color) {
      case 'red':
        changeMainImage('img/b3.jpg', 'Red Bed', 'Description: This is a beautiful and comfortable red bed that will enhance the ambiance of your bedroom. It is made of high-quality materials and designed for both style and durability.', 'Price: 50,000', 'Ratings: 4.5', 'Add to Wishlist');
        break;
      case 'blue':
        changeMainImage('img/b4.jpg', 'Blue Bed', 'Description: This is a beautiful and comfortable blue bed that will enhance the ambiance of your bedroom. It is made of high-quality materials and designed for both style and durability.', 'Price: 45,000', 'Ratings: 4.5', 'Add to Wishlist');
        break;
      case 'green':
        changeMainImage('img/b7.jpg', 'Green Bed', 'Description: This is a beautiful and comfortable green bed that will enhance the ambiance of your bedroom. It is made of high-quality materials and designed for both style and durability.', 'Price: $55,000', 'Ratings: 4.5', 'Add to Wishlist');
        break;
      default:
        break;
    }
  }
</script>
</body>
</html>
