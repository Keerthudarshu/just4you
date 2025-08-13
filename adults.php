
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Adults Collection - Just 4 You</title>
    <meta name="description" content="Discover premium adult fashion collection. Shop online for latest trends in men's and women's clothing, ethnic wear, western wear and more.">
    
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
            --color-link-hover: #e87529;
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

        .header {
            background: white;
            border-bottom: 1px solid var(--border-global);
            padding: 15px 0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--color-text);
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-menu a {
            color: var(--color-text);
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
        }

        .nav-menu a:hover {
            color: var(--color-link-hover);
        }

        .breadcrumb {
            padding: 20px 0;
            background: #f5f5f5;
        }

        .breadcrumb-list {
            display: flex;
            list-style: none;
            gap: 10px;
        }

        .breadcrumb-list li::after {
            content: " / ";
            margin-left: 10px;
            color: #999;
        }

        .breadcrumb-list li:last-child::after {
            display: none;
        }

        .page-header {
            text-align: center;
            padding: 40px 0;
        }

        .page-title {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .page-description {
            font-size: 16px;
            color: #666;
        }

        .products-section {
            padding: 40px 0;
        }

        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .filter-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid var(--border-global);
            border-radius: 4px;
            background: white;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: white;
            border: 1px solid var(--border-global);
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .product-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #ccc;
        }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--color-text);
        }

        .product-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--color-link-hover);
            margin-bottom: 10px;
        }

        .product-description {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }

        .btn-add-to-cart {
            width: 100%;
            background: var(--color-link-hover);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-add-to-cart:hover {
            background: #d5691e;
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .filter-bar {
                flex-direction: column;
                gap: 15px;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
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

    <div class="breadcrumb">
        <div class="container">
            <ul class="breadcrumb-list">
                <li><a href="index.html">Home</a></li>
                <li>Adults Collection</li>
            </ul>
        </div>
    </div>

    <div class="page-header">
        <div class="container">
            <h1 class="page-title">Adults Collection</h1>
            <p class="page-description">Sophisticated fashion for modern adults. Discover premium quality clothing for men and women.</p>
        </div>
    </div>

    <section class="products-section">
        <div class="container">
            <div class="filter-bar">
                <div class="filter-group">
                    <label>Category:</label>
                    <select class="filter-select">
                        <option>All Categories</option>
                        <option>Men's Wear</option>
                        <option>Women's Wear</option>
                        <option>Unisex</option>
                    </select>

                    <label>Type:</label>
                    <select class="filter-select">
                        <option>All Types</option>
                        <option>Casual</option>
                        <option>Formal</option>
                        <option>Ethnic</option>
                        <option>Party Wear</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Sort by:</label>
                    <select class="filter-select">
                        <option>Featured</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Newest</option>
                        <option>Best Selling</option>
                    </select>
                </div>
            </div>

            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">🦺</div>
                    <div class="product-info">
                        <h3 class="product-title">Men's Formal Shirt</h3>
                        <div class="product-price">₹1,299</div>
                        <p class="product-description">Premium cotton formal shirt perfect for office wear</p>
                        <button class="btn-add-to-cart">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">👗</div>
                    <div class="product-info">
                        <h3 class="product-title">Women's Elegant Dress</h3>
                        <div class="product-price">₹2,199</div>
                        <p class="product-description">Stylish dress perfect for formal and casual occasions</p>
                        <button class="btn-add-to-cart">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">👖</div>
                    <div class="product-info">
                        <h3 class="product-title">Premium Jeans</h3>
                        <div class="product-price">₹1,599</div>
                        <p class="product-description">High-quality denim jeans with perfect fit</p>
                        <button class="btn-add-to-cart">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">🥻</div>
                    <div class="product-info">
                        <h3 class="product-title">Traditional Saree</h3>
                        <div class="product-price">₹3,499</div>
                        <p class="product-description">Beautiful traditional saree for special occasions</p>
                        <button class="btn-add-to-cart">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">🧥</div>
                    <div class="product-info">
                        <h3 class="product-title">Business Blazer</h3>
                        <div class="product-price">₹3,999</div>
                        <p class="product-description">Professional blazer for corporate meetings</p>
                        <button class="btn-add-to-cart">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">👚</div>
                    <div class="product-info">
                        <h3 class="product-title">Casual Top</h3>
                        <div class="product-price">₹899</div>
                        <p class="product-description">Comfortable casual top for everyday wear</p>
                        <button class="btn-add-to-cart">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">👔</div>
                    <div class="product-info">
                        <h3 class="product-title">Designer Kurta</h3>
                        <div class="product-price">₹1,899</div>
                        <p class="product-description">Elegant designer kurta for festivals and celebrations</p>
                        <button class="btn-add-to-cart">Add to Cart</button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">🧣</div>
                    <div class="product-info">
                        <h3 class="product-title">Winter Collection</h3>
                        <div class="product-price">₹2,499</div>
                        <p class="product-description">Warm and stylish winter wear collection</p>
                        <button class="btn-add-to-cart">Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Add to cart functionality
        document.querySelectorAll('.btn-add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productCard = this.closest('.product-card');
                const productTitle = productCard.querySelector('.product-title').textContent;
                
                // Simple add to cart animation
                this.textContent = 'Added!';
                this.style.background = '#4CAF50';
                
                setTimeout(() => {
                    this.textContent = 'Add to Cart';
                    this.style.background = '';
                }, 2000);
                
                console.log(`Added "${productTitle}" to cart`);
            });
        });
    </script>
</body>
</html>
