
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kids Collection - Just 4 You</title>
    <meta name="description" content="Explore our premium kids collection with latest trendy and fashionable clothes for children. Shop online for Indian wear, western wear, and more.">
    
    <style>
        @font-face {
            font-display: swap;
            font-family: Montserrat;
            font-weight: 400;
            font-style: normal;
            src: url("./cdn/fonts/montserrat/montserrat_n4.81949fa0ac9fd2021e16436151e8eaa539321637.woff2") format("woff2");
        }

        @font-face {
            font-display: swap;
            font-family: Montserrat;
            font-weight: 600;
            font-style: normal;
            src: url("./cdn/fonts/montserrat/montserrat_n6.1326b3e84230700ef15b3a29fb520639977513e0.woff2") format("woff2");
        }

        :root {
            --font-family: Montserrat, sans-serif;
            --color-text: #232323;
            --color-background: #ffffff;
            --color-primary: #D4AF37;
            --color-secondary: #e87529;
            --color-accent: #ff6b35;
            --border-global: #e6e6e6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            color: var(--color-text);
            background: var(--color-background);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        .header {
            background: white;
            border-bottom: 1px solid var(--border-global);
            padding: 10px 0;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-text {
            font-size: 28px;
            font-weight: 700;
            color: var(--color-primary);
        }

        .logo-tagline {
            font-size: 10px;
            color: var(--color-secondary);
            display: block;
            margin-top: -3px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-box {
            position: relative;
        }

        .search-input {
            width: 350px;
            padding: 10px 45px 10px 15px;
            border: 1px solid var(--border-global);
            border-radius: 25px;
            font-size: 14px;
        }

        .search-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
        }

        .header-icons {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .icon-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--color-accent);
            color: white;
            font-size: 12px;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Navigation */
        .nav-bar {
            background: var(--color-secondary);
            padding: 15px 0;
        }

        .nav-menu {
            display: flex;
            justify-content: center;
            list-style: none;
            gap: 40px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .nav-menu a:hover {
            color: #ffe5d4;
        }

        /* Promotional Banner */
        .promo-banner {
            background: linear-gradient(90deg, #ff9a56, #ff6b35);
            color: white;
            text-align: center;
            padding: 8px 0;
            font-weight: 600;
            font-size: 14px;
        }

        /* Main Content */
        .main-content {
            display: flex;
            gap: 30px;
            padding: 30px 0;
        }

        /* Sidebar Filters */
        .filters-sidebar {
            width: 250px;
            flex-shrink: 0;
        }

        .filter-section {
            margin-bottom: 25px;
        }

        .filter-title {
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 15px;
            color: var(--color-text);
        }

        .filter-options {
            list-style: none;
        }

        .filter-options li {
            margin-bottom: 8px;
        }

        .filter-options label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .filter-options input[type="checkbox"] {
            accent-color: var(--color-secondary);
        }

        /* Product Area */
        .products-area {
            flex: 1;
        }

        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .sort-dropdown {
            padding: 8px 12px;
            border: 1px solid var(--border-global);
            border-radius: 4px;
            background: white;
            font-size: 14px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--color-accent);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            z-index: 2;
        }

        .product-image {
            width: 100%;
            height: 280px;
            background: linear-gradient(45deg, #ff9a56, #fab1a0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            position: relative;
        }

        .product-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .product-card:hover .product-actions {
            opacity: 1;
        }

        .action-btn {
            background: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: background 0.3s ease;
        }

        .action-btn:hover {
            background: var(--color-secondary);
            color: white;
        }

        .product-info {
            padding: 15px;
        }

        .product-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--color-text);
        }

        .product-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--color-secondary);
            margin-bottom: 10px;
        }

        .original-price {
            text-decoration: line-through;
            color: #999;
            font-size: 12px;
            margin-left: 5px;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 10px;
        }

        .stars {
            color: #ffd700;
            font-size: 14px;
        }

        .rating-count {
            color: #666;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .search-input {
                width: 200px;
            }
            
            .nav-menu {
                gap: 15px;
            }

            .main-content {
                flex-direction: column;
            }

            .filters-sidebar {
                width: 100%;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }
        }
    </style>
</head>

<body>
       <header class="header">
        <div class="container">
            <div class="header-top">
                <a href="#" class="logo">
                          <div>
                              <?php echo '<img src="assets/logo.jpg" alt="Just 4 You" style="width:70px;height:60px;vertical-align:middle;display:inline-block;margin-right:8px;">'; ?>
                    </div>
                </a>
                
                <div class="header-actions">
                    <div class="search-box">
                        <input type="text" class="search-input" placeholder="Search entire store here...">
                        <button class="search-btn">🔍</button>
                    </div>
                    
                    <div class="header-icons">
                        <button class="icon-btn">👤</button>
                        <button class="icon-btn">❤️</button>
                        <button class="icon-btn">
                            🛒
                            <span class="cart-count">0</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="nav-bar">
            <div class="container">
                <nav>
                    <ul class="nav-menu">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="boys.php">Boys</a></li>
                        <li><a href="girls.php">Girls</a></li>
                        <li><a href="new-arrivals.php">New Arrivals</a></li>
                        <li><a href="featured.php">Featured Products</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="about.php">About Us</a></li>
                    </ul>
                </nav>
            </div>
        </div>
        
        <div class="promo-banner">
            BUY 2 & SAVE 5% | BUY 3+ & SAVE 10%
        </div>
    </header>

    <div class="container">
        <div class="main-content">
            <aside class="filters-sidebar">
                <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 20px; text-transform: uppercase;">Filters</h2>
                
                <div class="filter-section">
                    <div class="filter-title">Gender</div>
                    <ul class="filter-options">
                        <li><label><input type="checkbox"> Boys</label></li>
                        <li><label><input type="checkbox"> Girls</label></li>
                        <li><label><input type="checkbox"> Unisex</label></li>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Price</div>
                    <ul class="filter-options">
                        <li><label><input type="checkbox"> Under ₹500</label></li>
                        <li><label><input type="checkbox"> ₹500 - ₹1000</label></li>
                        <li><label><input type="checkbox"> ₹1000 - ₹2000</label></li>
                        <li><label><input type="checkbox"> Above ₹2000</label></li>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Age</div>
                    <ul class="filter-options">
                        <li><label><input type="checkbox"> 0-2 Years</label></li>
                        <li><label><input type="checkbox"> 3-5 Years</label></li>
                        <li><label><input type="checkbox"> 6-10 Years</label></li>
                        <li><label><input type="checkbox"> 11-16 Years</label></li>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Size</div>
                    <ul class="filter-options">
                        <li><label><input type="checkbox"> XS</label></li>
                        <li><label><input type="checkbox"> S</label></li>
                        <li><label><input type="checkbox"> M</label></li>
                        <li><label><input type="checkbox"> L</label></li>
                        <li><label><input type="checkbox"> XL</label></li>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Colour</div>
                    <ul class="filter-options">
                        <li><label><input type="checkbox"> Red</label></li>
                        <li><label><input type="checkbox"> Blue</label></li>
                        <li><label><input type="checkbox"> Yellow</label></li>
                        <li><label><input type="checkbox"> Pink</label></li>
                        <li><label><input type="checkbox"> Green</label></li>
                        <li><label><input type="checkbox"> White</label></li>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Category</div>
                    <ul class="filter-options">
                        <li><label><input type="checkbox"> Ethnic Wear</label></li>
                        <li><label><input type="checkbox"> Casual Wear</label></li>
                        <li><label><input type="checkbox"> Party Wear</label></li>
                        <li><label><input type="checkbox"> Sleep Wear</label></li>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Occasion</div>
                    <ul class="filter-options">
                        <li><label><input type="checkbox"> Festival</label></li>
                        <li><label><input type="checkbox"> Birthday</label></li>
                        <li><label><input type="checkbox"> Wedding</label></li>
                        <li><label><input type="checkbox"> Daily Wear</label></li>
                    </ul>
                </div>
            </aside>

            <main class="products-area">
                <div class="products-header">
                    <h1 style="font-size: 24px; font-weight: 700;">Kids Collection</h1>
                    <select class="sort-dropdown">
                        <option>Sort by: Date, New to Old</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Popularity</option>
                        <option>Best Selling</option>
                    </select>
                </div>

                <div class="products-grid">
                    <div class="product-card">
                        <div class="product-badge">New</div>
                        <div class="product-image">👘</div>
                        <div class="product-actions">
                            <button class="action-btn" title="Add to Wishlist">❤️</button>
                            <button class="action-btn" title="Quick View">👁️</button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Red Striped Krishna Janmashtami Dhoti Set For Boys</h3>
                            <div class="product-price">₹795</div>
                            <div class="product-rating">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <span class="rating-count">(12)</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-card">
                        <div class="product-badge">New</div>
                        <div class="product-image">🥻</div>
                        <div class="product-actions">
                            <button class="action-btn" title="Add to Wishlist">❤️</button>
                            <button class="action-btn" title="Quick View">👁️</button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Multicolor Krishna Janmashtami Kurta With Dhoti Set For Boys</h3>
                            <div class="product-price">₹1,395</div>
                            <div class="product-rating">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <span class="rating-count">(8)</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-card">
                        <div class="product-badge">New</div>
                        <div class="product-image">👑</div>
                        <div class="product-actions">
                            <button class="action-btn" title="Add to Wishlist">❤️</button>
                            <button class="action-btn" title="Quick View">👁️</button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Yellow Krishna Janmashtami Printed Kurta With Dhoti Set For Boys</h3>
                            <div class="product-price">₹1,195</div>
                            <div class="product-rating">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <span class="rating-count">(15)</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-card">
                        <div class="product-badge">New</div>
                        <div class="product-image">🎭</div>
                        <div class="product-actions">
                            <button class="action-btn" title="Add to Wishlist">❤️</button>
                            <button class="action-btn" title="Quick View">👁️</button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Multicolor Printed Krishna Janmashtami Costume Set For Boys</h3>
                            <div class="product-price">₹1,945</div>
                            <div class="product-rating">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <span class="rating-count">(6)</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-card">
                        <div class="product-badge">Featured</div>
                        <div class="product-image">🤍</div>
                        <div class="product-actions">
                            <button class="action-btn" title="Add to Wishlist">❤️</button>
                            <button class="action-btn" title="Quick View">👁️</button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">White Kurta Pajama Set With Subtle Self Design Embroidery For Boys</h3>
                            <div class="product-price">₹795</div>
                            <div class="product-rating">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <span class="rating-count">(22)</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-card">
                        <div class="product-image">👕</div>
                        <div class="product-actions">
                            <button class="action-btn" title="Add to Wishlist">❤️</button>
                            <button class="action-btn" title="Quick View">👁️</button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Boys Casual T-Shirt Collection</h3>
                            <div class="product-price">₹599 <span class="original-price">₹799</span></div>
                            <div class="product-rating">
                                <div class="stars">⭐⭐⭐⭐☆</div>
                                <span class="rating-count">(18)</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-card">
                        <div class="product-image">👗</div>
                        <div class="product-actions">
                            <button class="action-btn" title="Add to Wishlist">❤️</button>
                            <button class="action-btn" title="Quick View">👁️</button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Girls Party Dress Collection</h3>
                            <div class="product-price">₹1,299</div>
                            <div class="product-rating">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <span class="rating-count">(25)</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-card">
                        <div class="product-image">👖</div>
                        <div class="product-actions">
                            <button class="action-btn" title="Add to Wishlist">❤️</button>
                            <button class="action-btn" title="Quick View">👁️</button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Premium Denim Jeans for Kids</h3>
                            <div class="product-price">₹899</div>
                            <div class="product-rating">
                                <div class="stars">⭐⭐⭐⭐☆</div>
                                <span class="rating-count">(14)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Filter functionality
        document.querySelectorAll('.filter-options input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                console.log('Filter changed:', this.parentNode.textContent.trim());
                // Add filter logic here
            });
        });

        // Sort functionality
        document.querySelector('.sort-dropdown').addEventListener('change', function() {
            console.log('Sort changed:', this.value);
            // Add sort logic here
        });

        // Wishlist functionality
        document.querySelectorAll('.action-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const title = btn.getAttribute('title');
                if (title === 'Add to Wishlist') {
                    btn.style.color = '#e87529';
                    console.log('Added to wishlist');
                } else if (title === 'Quick View') {
                    console.log('Quick view opened');
                }
            });
        });
    </script>
</body>
</html>
