document.addEventListener('DOMContentLoaded', function () {
    const wishlistIcons = document.querySelectorAll('.wishlist-icon');
    wishlistIcons.forEach(icon => {
      icon.addEventListener('click', function () {
        this.classList.toggle('active');
      });
    });
  });
  
  function addToCart(productName, productPrice) {
    // Retrieve or initialize the cart data from local storage
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
  
    // Add the selected product to the cart
    cart.push({ name: productName, price: productPrice, quantity: 1 });
  
    // Save the updated cart data to local storage
    localStorage.setItem('cart', JSON.stringify(cart));
  
    // Send an AJAX request to store the item in the database
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'add_to_cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function () {
      if (xhr.readyState === 4 && xhr.status === 200) {
        // Handle response from server if needed
        console.log(xhr.responseText);
      }
    };
    var data = 'name=' + encodeURIComponent(productName) + '&price=' + encodeURIComponent(productPrice);
    xhr.send(data);
  
    // Provide feedback to the user
    alert('Product added to cart!');
  }
  