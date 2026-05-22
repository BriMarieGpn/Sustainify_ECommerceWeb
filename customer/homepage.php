<?php
// Database configuration
 $host = 'localhost';
 $username = 'root';
 $password = '';
 $database = 'sustainify';

// Create connection
 $conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get parameters from request
 $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
 $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
 $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Build query based on whether there's a search term
if (!empty($search)) {
    $sql = "SELECT id, name, price, image FROM products WHERE name LIKE '%$search%' OR category LIKE '%$search%' OR brand LIKE '%$search%' ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
} else {
    $sql = "SELECT id, name, price, image FROM products ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
}

 $result = $conn->query($sql);

// Store products in an array
 $products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

 $conn->close();

// Return products as JSON
header('Content-Type: application/json');
echo json_encode(['products' => $products]);
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Sustainify - Home</title>
<style>
  /* Reset and base styles */
  * {
        color: #4a6f12 !important;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #ffffff;
    }

    header {
        background: #e6e7d4;
        padding: 10px 20px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        border-bottom: 1px solid #e6e7d4;
    }

    .header-row1 {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-row1 .start-follow {
        font-size: 14px;
    }

    .header-row1 .username-dawg {
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }

    .header-row2 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .logo-box {
        width: 40px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .logo-box img {
        width: 150%;
        height: 150%;
        object-fit: contain;
    }

    .header-title {
        font-size: 24px;
        font-weight: bold;
        margin-left: 10px;
    }

    .searchbar {
        flex: 1;
        display: flex;
        margin-left: 20px;
        margin-right: 20px;
    }

    .searchbar input {
        flex: 1;
        padding: 8px;
        border: 1px solid #5a7b40;
    }

    .searchbar button {
        padding: 8px 15px;
        border: 1px solid #84a633;
        background: #84a633;
        cursor: pointer;
        color: white;
        font-weight: bold;
    }

    .cart-icon {
        font-size: 24px;
        cursor: pointer;
    }

  /* Banner */
  .banner {
    display: flex;
    gap: 10px;
    margin: 20px 0;
  }
  .banner-main,
  .banner-side > div {
    border-radius: 6px;
    position: relative;
  }
  .banner-main {
    flex: 3;
    height: 180px;
    background-color: #a7b26e; /* placeholder color */
    color: white;
    font-size: 28px;
    font-weight: bold;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .banner-main::after {
    content: "Shop smart, live green.";
    position: absolute;
    color: rgb(210, 223, 214);
    font-size: 80px;
    font-weight: 600;
  }
  .banner-side {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .banner-side > div {
    height: 85px;
    background-color: #a7b26e; /* placeholder color */
    border-radius: 6px;
    position: relative;
  }

  /* Feature navigation */
  .feature-nav {
    display: flex;
    justify-content: space-around;
    background: #e6e7d4;
    padding: 12px 0;
    border-radius: 6px;
    margin-bottom: 20px;
    color: #4a6f12;
  }
  .feature-nav div {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 14px;
    cursor: pointer;
  }
  .feature-nav div img {
    width: 28px;
    height: 28px;
    margin-bottom: 6px;
  }
  .feature-nav div span {
    font-size: 13px;
  }

  /* Daily Discover grid */
  .daily-discover-title {
    font-weight: bold;
    background: #e6e7d4;
    padding: 8px 0;
    text-align: center;
    margin-bottom: 12px;
    border-radius: 6px;
    font-size: 16px;
  }
  .product-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 8px;
  }
  .product-item {
    background: #e9f7c2;
    border-radius: 4px;
    padding: 10px 6px 4px;
    font-size: 12px;
    text-align: center;
    user-select: none;
    cursor: pointer;
  }
  .product-item img {
    background: #98b849;
    aspect-ratio: 1 / 1;
    width: 100%;
    border-radius: 4px;
    margin-bottom: 4px;
    object-fit: cover;
  }
  .product-name {
    font-weight: 600;
    margin-bottom: 2px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .product-price {
    font-weight: 600;
    font-size: 14px;
  }

  /* See More button */
  .see-more-btn {
    display: block;
    margin: 20px auto 40px;
    padding: 8px 18px;
    background: #f2f3e9;
    border: 1px solid #c4e4aa;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 700;
    width: 120px;
    color: #4a6f12;
  }

  /* Loading indicator */
  .loading {
    text-align: center;
    padding: 20px;
    font-weight: bold;
    color: #4a6f12;
  }

  /* Footer copied from you */
  footer {
        background: #ebe8ca;
        padding: 40px 40px 20px 40px;
        margin-top: 40px;
        border-top: none;
        color: #4a6f12;
        font-size: 14px;
        font-weight: 400;
        font-family: Arial, sans-serif;
        display: flex;
        flex-wrap: wrap;
        gap: 20px 10px;
        align-items: flex-start;
    }

    footer > div.footer-section {
        width: 23%;
        display: flex;
        flex-direction: column;
    }
    
    footer > div.footer-section.follow-us {
        margin-left: auto;
    }

    footer h3 {
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    footer ul {
        list-style-type: none;
        padding-left: 0;
        margin: 0;
    }

    footer ul li {
        margin: 5px 0;
        font-weight: 400;
        cursor: pointer;
    }

    .payment-logos {
        display: grid;
        grid-template-columns: repeat(3, auto);
        grid-template-rows: repeat(3, auto);
        gap: 8px 40px;
        justify-content: start;
        align-items: center;
    }

    .payment-logos img {
        height: 115px;
        width: auto;
        object-fit: contain;
        cursor: pointer;
        filter: none;
    }

    .footer-separator {
        border-top: 1px solid #4a6f12;
        margin: 15px 0 10px 0;
        width: 100%;
        opacity: 0.6;
    }

    footer p.copyright {
        text-align: left;
        font-size: 13px;
        margin: 0;
        color: #4a6f12;
        opacity: 0.8;
        font-weight: 400;
        width: 100%;
    }

    /* User dropdown styles */
    .dropdown-wrapper {
        position: relative;
        display: inline-block;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        top: 45px;
        right: 0;
        min-width: 160px;
        background-color: white;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        z-index: 1000;
    }

    .dropdown-menu a {
        display: block;
        padding: 12px 16px;
        text-decoration: none;
        color: #333;
        font-size: 14px;
        transition: background 0.2s;
    }

    .dropdown-menu a:hover {
        background-color: #f0f0f0;
    }

    #profilePic {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 8px;
        border: 2px solid #4CAF50;
        cursor: pointer;
    }
</style>
</head>
<body>

<header>
  <div class="header-row1">
    <div class="start-follow">Start Selling | Follow us on</div>
    <div class="dropdown-wrapper">
      <div class="username-dawg" aria-label="User profile" id="userDropdown">
        <img id="profilePic" src="uploads/profile/default.png" alt="Profile">
        <p id="usernameText">Buyer ▼</p>
      </div>
      <div class="dropdown-menu" id="dropdownMenu">
        <a href="profile.html">My Profile</a>
        <a href="mypurchases.html?tab=pay">My Purchases</a>
        <a href="logout.php">Log Out</a>
      </div>
    </div>
  </div>
  <div class="header-row2">
        <div style="display:flex;align-items:center;">
            <div class="logo-box"  onclick="window.location.href='Homepage.html?tab=ship'" >
                <img src="Logo.png" alt="Sustainify Logo">
            </div>
            <div class="header-title" onclick="window.location.href='Homepage.html?tab=ship'">Sustainify</div>
        </div>
        <div class="searchbar">
            <input type="text" id="searchBox" placeholder="Search...">
            <button onclick="search()">Search</button>
        </div>
    <div class="cart-icon" aria-label="Shopping cart" onclick="window.location.href='cart.php'">🛒 (0)</div>
  </div>
</header>

<main>
  <div class="banner" role="region" aria-label="Promotional banner">
    <div class="banner-main" tabindex="0" aria-label="Shop smart, live green main banner">
      <img src="Grass.jpg" alt="Shop smart, live green" style="width:100%; height:100%; object-fit: fill; border-radius: 6px;"/>
    </div>
    <div class="banner-side">
      <div style="background-color:#a7b26e; border-radius:6px; height:85px; position: relative;">
        <img src="Matcha.jpg" alt="Shop smart, live green" style="width:100%; height:100%; object-fit: none; border-radius: 6px;"/>
      </div>
      <div style="background-color:#a7b26e; border-radius:6px; height:85px; position: relative;">
      <img src="Matcha.jpg" alt="Shop smart, live green" style="width:100%; height:100%; object-fit: cover; border-radius: 6px;"/>
      </div>
    </div>
  </div>

  <nav class="feature-nav" aria-label="Quick access navigation">
    <div role="link" tabindex="0" aria-label="profile">
      <img src="Profile.png" onclick="window.location.href='profile.html?tab=Profile'"/>
      <p onclick="window.location.href='profile.html?tab=Profile'">My Account</p>
    </div>
    <div role="link" tabindex="0" aria-label="My Purchases">
      <img src="Checklist.png" onclick="window.location.href='mypurchases.html?tab=pay'">
      <span onclick="window.location.href='mypurchases.html?tab=pay'">My Purchases</span>
    </div>
    <div role="link" tabindex="0" aria-label="Notifications">
      <img src="Notif.png" alt="" onclick="window.location.href='sustainify updates.html?tab=return'" />
      <p onclick="window.location.href='sustainify updates.html?tab=return'">Sustainify Updates</p>
    </div>
    <div role="link" tabindex="0" aria-label="My Eco Voucher">
      <img src="Voucher.png" alt="" onclick="window.location.href='eco voucher.html'" style="cursor:pointer;" />
      <span onclick="window.location.href='eco voucher.html'" style="cursor:pointer;">My Eco Voucher</span>
    </div>
    <div role="link" tabindex="0" aria-label="Eco Purchases">
      <img src="Purchase.png" alt="" onclick="window.location.href='Eco Purchases.html?tab=return'" />
      <span onclick="window.location.href='Eco Purchases.html?tab=return'"> My Eco Purchases</span>
    </div>
  </nav>

  <section aria-label="Daily Discover products" tabindex="0">
            <div class="daily-discover-title">DAILY DISCOVER</div>
            <div class="product-grid" id="productGrid" role="list" aria-label="Product list">
                <!-- Products will be loaded here via JavaScript -->
                <div class="loading">Loading products...</div>
            </div>
            <button class="see-more-btn" id="seeMoreBtn" aria-label="See more products" style="display:none;">See More</button>
        </section>

</main>

<footer>
  <div class="footer-section">
      <h3>Customer Service</h3>
      <ul>
          <li>Addresses</li>
          <li>Payment Methods</li>
          <li>Sustainify Coins</li>
          <li>Return & Refund</li>
      </ul>
  </div>
  <div class="footer-section">
      <h3>About Sustainify</h3>
      <ul>
          <li>About Us</li>
          <li>Policies</li>
          <li>Flash Deals</li>
          <li>Contact Us</li>
      </ul>
  </div>
  <div class="footer-section">
    <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PAYMENT</strong>
      <div class="payment-logos" aria-label="Payment methods">
        <a href="#" aria-label="GCash"><img src="logo2.webp" alt="GCash" style="width: 200px; height: 100px;"/></a>
      </div>
  </div>
  <div class="footer-section follow-us">
      <h3>Follow Us</h3>
      <ul>
          <li>Facebook</li>
          <li>Instagram</li>
      </ul>
  </div>
  <div class="footer-separator"></div>
  <p class="copyright">© 2025 Sustainify. All Rights Reserved</p>
</footer>

<script>
// Global variables
let offset = 0;
const limit = 12;
let isLoading = false;
let hasMoreProducts = true;

// Dropdown Toggle
const userDropdown = document.getElementById('userDropdown');
const dropdownMenu = document.getElementById('dropdownMenu');
const usernameText = document.getElementById('usernameText');

if (userDropdown && dropdownMenu) {
    userDropdown.addEventListener('click', function(e){
        e.preventDefault();
        dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e){
        const wrapper = document.querySelector('.dropdown-wrapper');
        if (wrapper && !wrapper.contains(e.target)){
            dropdownMenu.style.display = 'none';
        }
    });
}

// Fetch username and profile picture from database
document.addEventListener("DOMContentLoaded", function() {
    // Load user info
    fetch('get_userinfo.php', { 
        credentials: 'include',
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        console.log('User data:', data); // Debug log
        
        // Update username
        if (data.username && data.username !== 'Guest') {
            if (usernameText) {
                usernameText.textContent = data.username + ' ▼';
            }
        }
        
        // Update profile picture
        if (data.profile_pic) {
            const profilePic = document.getElementById('profilePic');
            if (profilePic) {
                profilePic.src = 'uploads/profile/' + data.profile_pic;
                
                // Handle image load error
                profilePic.onerror = function() {
                    this.src = 'uploads/profile/default.png';
                };
            }
        }
    })
    .catch(err => {
        console.error('Error fetching user info:', err);
    });
    
    // Load initial products
    loadProducts();
    
    // Update cart count
    updateCartCount();
});

// Function to load products
function loadProducts(searchTerm = '') {
    if (isLoading || !hasMoreProducts) return;
    
    isLoading = true;
    
    // Show loading indicator
    if (offset === 0) {
        document.getElementById('productGrid').innerHTML = '<div class="loading">Loading products...</div>';
    }
    
    // Build URL with parameters
    let url = `get_products.php?offset=${offset}&limit=${limit}`;
    if (searchTerm) {
        url += `&search=${encodeURIComponent(searchTerm)}`;
    }
    
    fetch(url)
    .then(response => response.json())
    .then(data => {
        const productGrid = document.getElementById('productGrid');
        const seeMoreBtn = document.getElementById('seeMoreBtn');
        
        // Clear loading indicator
        if (offset === 0) {
            productGrid.innerHTML = '';
        }
        
        if (data.products && data.products.length > 0) {
            // Add products to the grid
            data.products.forEach(product => {
                const card = document.createElement("div");
                card.className = "product-item";
                card.setAttribute("role", "listitem");
                card.setAttribute("tabindex", "0");
                card.setAttribute("onclick", `window.location.href='product.php?id=${product.id}'`);
                
                const imagePath = product.image ? `uploads/products/${product.image}` : 'Logo.png';
                card.innerHTML = `
                    <img alt="${product.name}" src="${imagePath}" onerror="this.src='Logo.png'" />
                    <div class="product-name">${product.name}</div>
                    <div class="product-price">₱${product.price}</div>
                `;
                productGrid.appendChild(card);
            });
            
            // Update offset
            offset += data.products.length;
            
            // Check if there might be more products
            if (data.products.length < limit) {
                hasMoreProducts = false;
                seeMoreBtn.style.display = 'none';
            } else {
                seeMoreBtn.style.display = 'block';
            }
        } else {
            // No products found
            if (offset === 0) {
                productGrid.innerHTML = '<div class="loading">No products found</div>';
            }
            hasMoreProducts = false;
            seeMoreBtn.style.display = 'none';
        }
        
        isLoading = false;
    })
    .catch(err => {
        console.error('Error fetching products:', err);
        document.getElementById('productGrid').innerHTML = '<div class="loading">Error loading products</div>';
        isLoading = false;
    });
}

// See More button functionality
document.getElementById("seeMoreBtn").addEventListener("click", function () {
    loadProducts();
});

// Search functionality
function search() {
    const searchTerm = document.getElementById('searchBox').value;
    offset = 0;
    hasMoreProducts = true;
    loadProducts(searchTerm);
}

// Allow search on Enter key
document.getElementById('searchBox').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        search();
    }
});

// Function to update cart count in header
function updateCartCount() {
    fetch('get_cart_count.php')
    .then(response => response.json())
    .then(data => {
        const cartIcon = document.querySelector('.cart-icon');
        if (cartIcon) {
            cartIcon.textContent = `🛒 (${data.count})`;
        }
    })
    .catch(error => {
        console.error('Error updating cart count:', error);
    });
}
</script>

</body>
</html>