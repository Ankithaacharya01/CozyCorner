<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_form";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch categories from the database
$sql = "SELECT * FROM category";
$result = $conn->query($sql);
$categories = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CozyCorner Categories</title>
    <link rel="stylesheet" href="mcat.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="search.js" defer></script>
</head>
<body>
    <header>
        <div class="header-logo">
            <img src="img/logo.png" alt="Your Furniture Store Logo">
        </div>
        <div class="logo">
            <a href="#"><h1 style="font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif">CozyCorner</h1></a>
        </div>
        <div class="heading">
            <ul>
                <li><a class="search-icon" onclick="toggleSearch()"><i class="fas fa-search"></i></a></li>
                <li><a href="index.php" class="under">HOME</a></li>
                <li><a href="mcat.php" class="under">CATEGORY</a></li>
                <li><a href="about.html" class="under">ABOUT US</a></li>
                <li><a href="contact.html" class="under">CONTACT US</a></li>
                <li><a href="login2.php" class="under">LOG IN</a></li>
                <li><a href="registration2.php" class="under">SIGN IN</a></li>
                <li><a href="cart.html" class="cart-icon"><i class="fas fa-shopping-cart"></i></a></li>
                <div class="menu-icon"><i class="fas fa-bars"></i></div>
            </ul>
        </div>
    </header>
    <div class="search-bar" id="searchBar" style="display: none;">
        <input type="text" id="searchInput" placeholder="Search..." onkeyup="searchItems()">
    </div>
    <div id="sidebar">
        <div id="image-container">
            <h3>Categories</h3>
            <?php foreach ($categories as $category): ?>
                <a href="<?php echo $category['url']; ?>" class="category-link" style="display: block;">
                    <div class="category-image">
                        <img src="<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>">
                    </div>
                    <b><?php echo $category['name']; ?></b>
                </a>
            <?php endforeach; ?>
            

           
           
            
            <a href="study.php" class="category-link">
                <div class="category-image">
                    <img src="img/stdtable2.jpg" alt="Study Tables">
                </div>
                <b>Study Tables</b>
            </a>
            
            <a href="mags.php" class="category-link">
                <div class="category-image">
                    <img src="img/mg20.jpg" alt="Magazine Racks">
                </div>
                <b>Magazine Racks</b>
            </a>
            <a href="shoe.php" class="category-link">
                <div class="category-image">
                    <img src="img/she1.jpg" alt="Shoe Racks">
                </div>
                <b>Shoe Racks</b>
            </a>
  
            <a href="wall.php" class="category-link">
  <div class="category-image">
    <img src="img/ws8.webp" alt="Wall Shelves">
  </div>
  <b>Wall Shelves</b>
</a>

<a href="recline.php" class="category-link">
  <div class="category-image">
    <img src="img/re31.jpg" alt="Recliners">
  </div>
  <b>Recliners</b>
</a>

<a href="draw.php" class="category-link">
  <div class="category-image">
    <img src="img/dr19.webp" alt="Chest of Drawers">
  </div>
  <b>Chest of Drawers</b>
</a>

<a href="lap.php" class="category-link">
  <div class="category-image">
    <img src="img/la3.jpg" alt="Laptop Tables">
  </div>
  <b>Laptop Tables</b>
</a>

<a href="cro.php" class="category-link">
  <div class="category-image">
    <img src="img/cr19.jpg" alt="Crockery Units">
  </div>
  <b>Crockery Units</b>
</a>

<a href="kitchen.php" class="category-link">
  <div class="category-image">
    <img src="img/ki20.jpg" alt="Kitchen Racks">
  </div>
  <b>Kitchen Racks</b>
</a>

<a href="pooja.php" class="category-link">
  <div class="category-image">
    <img src="img/ps30.webp" alt="Pooja Shelves">
  </div>
  <b>Pooja Shelves</b>
</a>
      </div>
     </div>
     <br><br><br><br><br>
     <div class="arrivals">
      <h1>All Popular Collections</h1>
      <div class="arrive_box">
          <div class="arrive_card">
              <div class="arrive_image">
                <a href="sale.php"> <!-- Add your link here -->
                  <img src="img/11.jpg">
              </a>
              </div>
              <div class="arrive_tag">
                  <p>Mid-century modern sofa</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                  </div>
          </div>
      </div>
      <div class="arrive_card">
        <div class="arrive_image">
          <a href="sale.php"> <!-- Add your link here -->
            <img src="img/r38.webp">
        </a>
        </div>
        <div class="arrive_tag">
          <p>
            L shape corner fabric sofa
          </p>
          <p style="color:rgb(160, 53, 71);"><mark>Upto 10% OFF</mark>&nbsp;Limited time deal</p>
          <p>Top home picks</p>
            <div class="arrive_icon">
                <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
            </div>
          </div>
        </div>
        <div class="arrive_card">
          <div class="arrive_image">
            <a href="sale.php"> <!-- Add your link here -->
              <img src="img/10.jpg">
              </a>
          </div>
          <div class="arrive_tag">
            <p>Sofa set with 2 arm chairs</p>
            <p style="color:rgb(160, 53, 71);"><mark>Upto 30% OFF</mark>&nbsp;Limited time deal</p>
            <p>Top home picks</p>
              <div class="arrive_icon">
                  <i class="fas fa-star"></i>
  <i class="fas fa-star"></i>
  <i class="fas fa-star"></i>
  <i class="fas fa-star"></i>
  <i class="fas fa-star-half-alt"></i>
              </div>
             
            </div>
          </div>
          <div class="arrive_card">
            <div class="arrive_image">
              <a href="sale.phpl"> <!-- Add your link here -->
                <img src="img/13.jpg">
                </a>
            </div>
            <div class="arrive_tag">
              <p>Sofa cum beds</p>
              <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
              <p>Top home picks</p>
                <div class="arrive_icon">
                    <i class="fas fa-star"></i>
    <i class="fas fa-star"></i>
    <i class="fas fa-star"></i>
    <i class="fas fa-star"></i>
    <i class="fas fa-star-half-alt"></i>
              
              </div>
              </div>
            </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/b1.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                
              </div>
              </div>
            </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/b2.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
            
            </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/b5.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
              
            </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/b7.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/r35.jpg">
                </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/dtable21.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/dtable22.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/dtable26.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/cf10.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/cf27.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/cf20.webp">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/cf29.webp">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/cf20.webp">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
               </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/bkshelf1.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div>
            </div>
            <div class="arrive_card">
              <div class="arrive_image">
                <a href="your_link_here"> <!-- Add your link here -->
                  <img src="img/bkshelf11.jpg">
                  </a>
              </div>
              <div class="arrive_tag">
                <p>Sofa cum beds</p>
                <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                <p>Top home picks</p>
                  <div class="arrive_icon">
                      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star-half-alt"></i>
                
                
                </div>
              </div> </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/bkshelf20.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/j10.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/j17.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/j19.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/j15.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/tv1.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/tv10.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/tv15.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/tv13.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/ward4.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/ward5.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/ward11.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/ward9.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/stdtable12.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/stdtable16.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/stdtable18.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/stdtable13.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/make3.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/make8.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/make6.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/make9.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/she10.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/she15.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/she18.webp">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                  
                  
                  </div>
                </div>
              </div>
              <div class="arrive_card">
                <div class="arrive_image">
                  <a href="your_link_here"> <!-- Add your link here -->
                    <img src="img/she28.jpg">
                    </a>
                </div>
                <div class="arrive_tag">
                  <p>Sofa cum beds</p>
                  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
                  <p>Top home picks</p>
                    <div class="arrive_icon">
                        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
                   
      </div>
    </div>
  </div>
  <div class="arrive_card">
    <div class="arrive_image">
      <a href="your_link_here"> <!-- Add your link here -->
        <img src="img/ws13.jpg">
        </a>
    </div>
    <div class="arrive_tag">
      <p>Sofa cum beds</p>
      <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
      <p>Top home picks</p>
        <div class="arrive_icon">
            <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
       
</div>
</div>
</div>
<div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/ws17.jpg">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
   
</div>
</div>
</div>
<div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/ws10.png">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
   
</div>
</div>
</div>
<div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/ws3.jpg">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                <div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/cr1.jpg">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                <div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/cr10.jpg">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                <div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/cr12.jpg">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                <div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/cr14.webp">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                <div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/ps4.jpg">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                <div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/ps1.jpeg">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                <div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/ps25.jpg">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                <div class="arrive_card">
<div class="arrive_image">
  <a href="your_link_here"> <!-- Add your link here -->
    <img src="img/ps26.webp">
    </a>
</div>
<div class="arrive_tag">
  <p>Sofa cum beds</p>
  <p style="color:rgb(160, 53, 71);"><mark>Upto 20% OFF</mark>&nbsp;Limited time deal</p>
  <p>Top home picks</p>
    <div class="arrive_icon">
        <i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
  
                  
                  </div>
                </div>
                </div>
                </div>
                </div>
                
    <script src="mcat.js"></script>
</body>
</html>