<?php
session_start();
if (!isset($_SESSION["user"])) {
   header("Location: login2.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   
    <link rel="stylesheet" href="style5.css">
   
    <title>User Dashboard</title>
</head>
<body>
<?php include_once 'header.php';
?>
    <video id="fullScreenVideo" autoplay muted loop>
      <source src="img/vid.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    </div>
  
  <div class="header1">
    <h2>
      <span class="main-heading">Top Picks For You</span><br>
      <span class="sub-heading">Impressive Collection For Your Dream Home</span>
    </h2>
  </div>
  <div id="image-container">
    <a href="cat.html" class="category-link">
      <div class="category-image">
        <img src="img/icon1.jpg" alt="Category 1">
      </div>
      <h3>Sofa Set Furniture</h3>
    </a>
    <a href="bed.html" class="category-link">
      <div class="category-image">
        <img src="img/icon2.jpg" alt="Category 2">
      </div>
      <h3>Bed Furniture</h3>
    </a>
    <a href="dtable.html" class="category-link">
      <div class="category-image">
        <img src="img/icon3.jpg" alt="Category 3">
      </div>
      <h3>Dining Furniture</h3>
    </a>
    <a href="study.html" class="category-link">
      <div class="category-image">
        <img src="img/icon4.jpg" alt="Category 4">
      </div>
      <h3>Study Table Furniture</h3>
    </a>
  </div>
  <div id="image-container">
    <a href="book.html" class="category-link">
      <div class="category-image">
        <img src="img/icon5.jpg" alt="Category 1">
      </div>
      <h3>Book Shelf Furniture</h3>
    </a>
    <a href="tv.html" class="category-link">
      <div class="category-image">
        <img src="img/icon6.jpg" alt="Category 2">
      </div>
    <h3>TV Units Furniture</h3>
    </a>
    <a href="coffee.html" class="category-link">
      <div class="category-image">
        <img src="img/icon7.jpg" alt="Category 3">
      </div>
     <h3>Coffee Tables</h3>
    </a>
    <a href="sale.html" class="category-link">
      <div class="category-image">
        <img src="img/icon8.jpg" alt="Category 4">
      </div>
     <h3>Furniture Sale</h3>
    </a>
  </div>
  </div>

  <div class="New_collection">
    <h1>New Collections</h1>
    <div class="New">
      <div class="Collection">
        <div class="New_img">
          <img src="img/15.jpg" >
        </div>
        <div class="New_tag">
          <h4>Feltro Bed Cum Sofa</h4>
          
         <br> <p class="price">Rs.35,000<sub><del>$38,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/chillary2.jpg" >
        </div>
        <div class="New_tag">
          <h4>Rollaway Bed</h4>
          <br>
          <p class="price">Rs.57,000<sub><del>Rs.60,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/chillary3.webp" >
        </div>
        <div class="New_tag">
          <h4>Computer desk Table</h4><br>
         
          <p class="price">Rs.7,500<sub><del>Rs.8,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/chillary4.webp" >
        </div>
        <div class="New_tag">
          <h4>Kitchen Furniture Set</h4>
         <br>
          <p class="price">Rs.80,000<sub><del>Rs.76,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/chillary5.jpg" >
        </div>
        <div class="featured_book_tag">
          <h4>Bedroom Suite Furnitures</h4>
         <br>
          <p class="price">Rs.1,50,000<sub><del>Rs.1,55,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/Wardrobe4.jpg" >
        </div>
        <div class="New_tag">
          <h4>Multi Utility Wardrobe</h4>
         <br>
          <p class="price">Rs.37,800<sub><del>Rs.40,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/Dtable13.jpg" >
        </div>
        <div class="New_tag">
          <h4>Arch Study Table with Shelves</h4>
          <br>
          <p class="price">Rs.5,780<sub><del>Rs.5,999</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/chair18.jpg" >
        </div>
        <div class="New_tag">
          <h4>Sofie Dinning Chairs</h4>
          <br>
          <p class="price">Rs.4999<sub><del>Rs.5500</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/chillary9.webp" >
        </div>
        <div class="New_tag">
          <h4>6 Seater Wood Dinning Set </h4>
          <br>
          <p class="price">Rs.28,500<sub><del>Rs.30,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/chillary10.webp" >
        </div>
        <div class="New_tag">
          <h4>Wood Coffee Table with 4 Tools</h4>
          <br>
          <p class="price">Rs.20,300<sub><del>Rs.22,499</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/chair9.jpg" >
        </div>
        <div class="New_tag">
          <h4>Wooden Chair </h4>
          <br>
          <p class="price">Rs.1,850<sub><del>Rs.2,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/bkshelf12.webp" >
        </div>
        <div class="New_tag">
          <h4>Wood Tree Bookshelves</h4>
         <br>
          <p class="price">Rs.8,455<sub><del>Rs.9,999</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/b3.jpg" >
        </div>
        <div class="New_tag">
          <h4>WoodBed with Full Drawer Storage</h4>
          <br>
          <p class="price">Rs.46,899<sub><del>Rs.48,979</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/Wardrobe7.png" >
        </div>
        <div class="New_tag">
          <h4>Bedroom Suite Furnitures</h4>
          <br>
          <p class="price">Rs.1,68,788<sub><del>Rs.1,70,000</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/tv8.webp" >
        </div>
        <div class="New_tag">
          <h4>Tv Units</h4>
          <br>
          <p class="price">Rs.9,000<sub><del>Rs.9,499</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/Dtable10.jpg" >
        </div>
        <div class="New_tag">
          <h4>Dinning Table Set With 4 Tools</h4>
          
          <br><p class="price">Rs.15,000<sub><del>Rs.16,690</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/stdtable18.jpg" >
        </div>
        <div class="New_tag">
          <h4>Study Table With Drawer </h4>
         <br>
          <p class="price">Rs.14,000<sub><del>Rs.15,690</del></sub></p>
        </div>
      </div>
      <div class="Collection">
        <div class="New_img">
          <img src="img/Dtable7.jpg" >
        </div>
        <div class="New_tag">
          <h4>Rounded Dinning Tables</h4>
          <br>
          <p class="price">Rs.25,490<sub><del>Rs.26,900</del></sub></p>
        </div>
      </div>
    </div>
  </div>
  <br>
  <div class="bed-content">
    <a href="bed.html"> <!-- Link to the category page -->
      <img src="img/front.webp" alt="Image"> <!-- Image -->
    </a>
  </div>
  
  <div class="customer">
    <h2>Customer Stories</h2>
    <h4>They love us because.....</h4>
    <div class="cust">
      <div class="ncust">
        <div class="cust_img">
          <img src="img/7.jpg" >
        </div>
        <div class="cust_tag">
          <br><p>The sofa is just amazing very confortable and soft i loved it thank you cozycorner</p>
          <div class="star_icon">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          
         <hr>
         
         <h6>Rithesh kumar guptha<br>
        Karnataka</h6>
        </div>
      </div>
      <div class="ncust">
        <div class="cust_img">
          <img src="img/make4.jpg" >
        </div>
        <div class="cust_tag">
          <br><p>I loved it! Amazing Stylishly simple, effortlessly chic. Love it Thank you CozyCorner</p>
          <br>
          <div class="star_icon">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          
         <hr>
         
         <h6>Ankitha Acharya<br>
        Mumbai</h6>
        </div>
      </div>
      <div class="ncust">
        <div class="cust_img">
          <img src="img/Wardrobe2.jpg" >
        </div>
        <div class="cust_tag">
          <br><p>My space, elevated to new heights. Grate!A masterpiece in every sense. Pure perfection</p>
          <br>
         
          <div class="star_icon">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          
         <hr>
         
         <h6>Shradha Kapur<br>
        Hariyana</h6>
        </div>
      </div>
     
      <div class="ncust">
        <div class="cust_img">
          <img src="img/Dtable13.jpg" >
        </div>
        <div class="cust_tag">
         
          <br><p>Aesthetic appeal, unmatched quality. Thrilled! A touch of luxury for everyday living. Delighted</p>
         <br>
        
         <div class="star_icon">
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
         </div>
         
        <hr>
        
        <h6>Anushka Sharma<br>
       Karnataka</h6>
          
        </div>
      </div>
    </div>
  </div>
  <a href="view.html" class="link">View More</a>

  <p>Shop with confidence and ease for all your furniture needs</p> </div>
  <div class="additional-content">
    <a href="cat.html"> <!-- Link to the category page -->
      <img src="img/sofa2.avif" alt="Image"> <!-- Image -->
    </a>
  </div>
  <h5>More For You</h5>
  <div class="slider">
    <img src="img/slide1.webp" class="slide" alt="Slide 1">
    <img src="img/slide2.webp" class="slide" alt="Slide 2">
    <img src="img/slide3.webp" class="slide" alt="Slide 3">
    <img src="img/slide4.webp" class="slide" alt="Slide 4">
  </div>
<div class="text">
  <h7>Top collections</h7><br><br>
</div>
  <div class="my-ig">
    <img src="img/slm1.jpg" alt="Furniture Image">
    <div class="my-slider">
      
      <img src="img/sl.jpg" alt="Slider Image 1">
      <img src="img/sl2.jpg" alt="Slider Image 2">
      <img src="img/sl3.jpg" alt="Slider Image 3">
      <img src="img/sl4.webp" alt="Slider Image 4">
      <img src="img/sl5.webp" alt="Slider Image 5">
      <img src="img/sl6.webp" alt="Slider Image 6">
      <!-- Add more slider images here -->
    </div>
  </div>
  
 
   <!---service-->

   <div class="services">
    <div class="services_box">
    <div class="services_card">
      <i class="fas fa-truck"></i>
      <h2>Fast delivery</h2>
    
    </div>
    
      <div class="services_card">
        <i class="fas fa-thumbs-up"></i>
        <h2>10 Lakh+ Satisfied Customres</h2>
        
      </div>
     
        <div class="services_card">
          <i class="fas fa-tag"></i>
          <h2>Best deal</h2>
         
        </div>
        
          <div class="services_card">
            <i class="fas fa-lock"></i>
            <h2>secure payment</h2>
            
          </div>
  </div>
  </div>
  <br><br><br>
 
  
 

    <footer>
      <div class="footer0">
        <h1>COZYCORNER</h1>
      </div>
      <div class="footer1 ">
        Connect with us at<div class="social-media">
          <a href="https://www.facebook.com/Vogue/">
            <ion-icon name="logo-facebook"></ion-icon>
          </a>
          <a href="https://www.linkedin.com/company/vogue">
            <ion-icon name="logo-linkedin"></ion-icon>
          </a>
          <a href="https://www.youtube.com/@Vogue">
            <ion-icon name="logo-youtube"></ion-icon>
          </a>
          <a href="https://www.instagram.com/vogueindia/?hl=en">
            <ion-icon name="logo-instagram"></ion-icon>
          </a>
          <a href="https://twitter.com/VOGUEIndia">
            <ion-icon name="logo-twitter"></ion-icon>
          </a>
        </div>
      </div>
      <div class="footer2">
        <div class="product">
          <div class="heading">Products</div>
          <div class="div">Sell your Products</div>
          <div class="div">Advertise</div>
          <div class="div">Pricing</div>
          <div class="div">Product Buisness</div>
    
        </div>
        <div class="serv">
          <div class="heading">Services</div>
          <div class="div">Return</div>
          <div class="div">Cash Back</div>
          <div class="div">Affiliate Marketing</div>
          <div class="div">Others</div>
        </div>
        <div class="Company">
          <div class="heading">Company</div>
          <div class="div">Complaint</div>
          <div class="div">Careers</div>
          <div class="div">Affiliate Marketing</div>
          <div class="div">Support</div>
        </div>
        <div class="Get Help">
          <div class="heading">Get Help</div>
          <div class="div">Help Center</div>
          <div class="div">Privacy Policy</div>
          <div class="div">Terms</div>
          <div class="div">Login</div>
        </div>
      </div>
      <div class="tag">
      <div class="icons">
      <a href="indx.php"><i class="fas fa-user"></i></a>
</div>
</div>
   </div>
      <div class="footer3">Copyright © <h4>COZYCORNER</h4>2021-2028</div>
    </footer>
    <script type="module" src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule="" src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons/ionicons.js"></script>
    <script src="./ecommerce.js"></script>
</section>               <!-- Add your footer content here -->
  
  <script src="a.js"></script>
</body>
</html>

    </div>
</body>
</html>