
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="">
    <link rel="canonical" href="https://just4you.com/" canonical-shop-url="https://just4you.com/">
    <link rel="shortcut icon" href="./cdn/shop/files/Lagori_Logo_601b6e6f-3240-45fd-9c16-ec66d39573c6_32x32.png" type="image/png">
    <link rel="preconnect" href="https://cdn.shopify.com" crossorigin>
    <title>Just 4 You - Premium Collection for Kids &amp; Adults | Shop Online Now</title>
    <meta name="description" content="Discover Just 4 You brand for premium clothing for kids and adults. Shop online for the latest fashion trends in Indian wear, western wear, and more. Find the perfect outfit for your family today. COD Available, Easy Returns and Exchange, World wide Shipping">

    <meta property="og:site_name" content="Just 4 You">
    <meta property="og:url" content="https://just4you.com/">
    <meta property="og:title" content="Just 4 You - Premium Collection for Kids &amp; Adults | Shop Online Now">
    <meta property="og:type" content="website">
    <meta property="og:description" content="Discover Just 4 You brand for premium clothing for kids and adults. Shop online for the latest fashion trends in Indian wear, western wear, and more. Find the perfect outfit for your family today. COD Available, Easy Returns and Exchange, World wide Shipping">
    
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
            font-weight: 500;
            font-style: normal;
            src: url("./cdn/fonts/montserrat/montserrat_n5.07ef3781d9c78c8b93c98419da7ad4fbeebb6635.woff2") format("woff2");
        }

        @font-face {
            font-display: swap;
            font-family: Montserrat;
            font-weight: 600;
            font-style: normal;
            src: url("./cdn/fonts/montserrat/montserrat_n6.1326b3e84230700ef15b3a29fb520639977513e0.woff2") format("woff2");
        }

        @font-face {
            font-display: swap;
            font-family: Montserrat;
            font-weight: 700;
            font-style: normal;
            src: url("./cdn/fonts/montserrat/montserrat_n7.3c434e22befd5c18a6b4afadb1e3d77c128c7939.woff2") format("woff2");
        }

        :root {
            --font-family-1: Montserrat, sans-serif;
            --font-body-family: Montserrat, sans-serif;
            --font-body-size: 14px;
            --font-body-weight: 400;
            --body-line-height: 20px;
            --color-text: #232323;
            --color-background: #ffffff;
            --color-link: #232323;
            --color-primary: #D4AF37;
            --color-secondary: #c1902d;
            --color-accent: #c1902d;
            --border-global: #e6e6e6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body-family);
            font-size: var(--font-body-size);
            font-weight: var(--font-body-weight);
            line-height: var(--body-line-height);
            color: var(--color-text);
            background-color: var(--color-background);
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
            background: linear-gradient(90deg, #c19947ff, #c6a666ff);
            color: white;
            text-align: center;
            padding: 8px 0;
            font-weight: 600;
            font-size: 14px;
        }

        /* Category Section */
        .category-section {
            padding: 40px 0;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
            align-items: center;
        }

        .category-item {
            text-align: center;
            text-decoration: none;
            color: var(--color-text);
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .category-item:hover {
            transform: translateY(-5px);
        }

        /* .category-image {
            width: 100%;
            height: 100px;
            background: linear-gradient(135deg, #caa661, #c28e2e);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        } */
        .category-image img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .category-name {
            font-weight: 600;
            font-size: 16px;
        }

        /* Hero Banner */
        .hero-banner {
            background: url('assets/home/janmastami.webp') center center/cover no-repeat;
            min-height: 350px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin: 40px 0;
            border-radius: 15px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 48px;
            font-weight: 700;
            color: white;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .hero-subtitle {
            font-size: 20px;
            color: white;
            margin-bottom: 25px;
        }

        .btn-shop-now {
            background: white;
            color: var(--color-secondary);
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-shop-now:hover {
            transform: scale(1.05);
        }

        /* Features Section */
        .features-section {
            padding: 50px 0;
            background: #f9f9f9;
            border-radius: 15px;
            margin: 40px 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .feature-item {
            text-align: center;
            padding: 20px;
        }

        .feature-icon {
            font-size: 48px;
            color: var(--color-primary);
            margin-bottom: 15px;
        }

        .feature-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .feature-description {
            color: #666;
            font-size: 14px;
        }

        .shop-now-link {
            text-align: center;
            margin-top: 30px;
        }

        .shop-now-btn {
            color: var(--color-secondary);
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 16px;
            border: 2px solid var(--color-secondary);
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .shop-now-btn:hover {
            background: var(--color-secondary);
            color: white;
        }

        /* Product Sections */
        .product-section {
            margin: 60px 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--color-text);
            text-transform: uppercase;
        }

        .view-all-link {
            color: var(--color-secondary);
            text-decoration: none;
            font-weight: 600;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(45deg, #ff9a56, #fab1a0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
        }

        .product-info {
            padding: 15px;
        }

        .product-name {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .product-price {
            color: var(--color-secondary);
            font-weight: 700;
            font-size: 16px;
        }

        /* Testimonial Section */
        .testimonial-section {
            background: linear-gradient(135deg, #fff9e6, #ffecb3);
            padding: 60px 0;
            border-radius: 15px;
            margin: 60px 0;
            text-align: center;
        }

        .testimonial-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--color-secondary);
            margin-bottom: 40px;
            text-transform: uppercase;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .testimonial-stars {
            color: #ffd700;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 15px;
            color: #666;
        }

        .testimonial-author {
            font-weight: 600;
            color: var(--color-text);
        }

        .read-more-btn {
            background: var(--color-secondary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        /* Footer */
        .footer {
            background: var(--color-secondary);
            color: white;
            padding: 50px 0 20px;
            margin-top: 60px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 8px;
        }

        .footer-section a {
            color: #ffecb3;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 20px;
            text-align: center;
            color: #ffecb3;
        }

        @media (max-width: 768px) {
            .search-input {
                width: 200px;
            }
            
            .nav-menu {
                gap: 15px;
            }

            .hero-title {
                font-size: 32px;
            }

            .category-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .features-grid {
                grid-template-columns: 1fr;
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
                        <button class="search-btn" style="padding:0;background:none;border:none;cursor:pointer;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="11" cy="11" r="7" stroke="#c28e2e" stroke-width="2" fill="none"/>
                                <line x1="16.5" y1="16.5" x2="21" y2="21" stroke="#c28e2e" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="header-icons">
                        <button class="icon-btn" aria-label="Account">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="4" stroke="#c28e2e" stroke-width="2" fill="none"/>
                                <path d="M4 20c0-4 4-6 8-6s8 2 8 6" stroke="#c28e2e" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
                        <button class="icon-btn" aria-label="Wishlist">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 21s-7-5.3-7-10.2A4.8 4.8 0 0 1 12 6.5a4.8 4.8 0 0 1 7 4.3C19 15.7 12 21 12 21z" stroke="#c28e2e" stroke-width="2" fill="none"/>
                            </svg>
                        </button>
                        <button class="icon-btn" aria-label="Cart" style="position:relative;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="9" cy="21" r="1" stroke="#c28e2e" stroke-width="2" fill="none"/>
                                <circle cx="17" cy="21" r="1" stroke="#c28e2e" stroke-width="2" fill="none"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h7.72a2 2 0 0 0 2-1.61L23 6H6" stroke="#c28e2e" stroke-width="2" fill="none"/>
                            </svg>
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

    <main>
        <div class="container">
            <!-- Category Section -->
            <section class="category-section">
                <div class="category-grid">
                    <?php
                    $categories = [
                        ["href" => "girls.php", "img" => "assets/home/1.jpg", "alt" => "Girls", "name" => "Girls"],
                        ["href" => "boys.php", "img" => "assets/home/2.png", "alt" => "Boys", "name" => "Boys"],
                        ["href" => "#infant", "img" => "assets/home/3.jpg", "alt" => "Infant", "name" => "Infant"],
                        ["href" => "#casual", "img" => "assets/home/4.jpg", "alt" => "Casual wear", "name" => "Casual wear"],
                        ["href" => "#party", "img" => "assets/home/5.jpg", "alt" => "Party wear", "name" => "Party wear"],
                        ["href" => "#ethnic", "img" => "assets/home/6.jpg", "alt" => "Ethnic wear", "name" => "Ethnic wear"],
                        ["href" => "#luxe", "img" => "assets/home/7.jpg", "alt" => "Luxe", "name" => "Luxe"],
                    ];
                    foreach ($categories as $cat) {
                        echo '<a href="' . $cat["href"] . '" class="category-item">';
                        echo '<div class="category-image">';
                        echo '<img src="' . $cat["img"] . '" alt="' . $cat["alt"] . '" style="width:80px;height:80px;object-fit:cover;border-radius:10px;" />';
                        echo '</div>';
                        echo '<div class="category-name">' . $cat["name"] . '</div>';
                        echo '</a>';
                    }
                    ?>
                </div>
            </section>

            <!-- Hero Banner -->
            <section class="hero-banner">
                <div class="hero-content">
                    
                </div>
            </section>

            <!-- Shop Now Image Section -->
            <section class="shopnow-section" style="text-align:center; margin:40px 0;">
                <?php echo '<img src="assets/home/shopnow.png" alt="Shop Now" style="max-width:100%;height:auto;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.08);">'; ?>
            </section>

            <!-- New Arrivals Section -->
            <section class="product-section">
                <div class="section-header">
                    <h2 class="section-title">New Arrivals</h2>
                    <a href="new-arrivals.html" class="view-all-link">View All</a>
                </div>
                <div class="products-grid">
                    <div class="product-card">
                        <div class="product-image">👘</div>
                        <div class="product-info">
                            <h3 class="product-name">Krishna Janmashtami Dhoti Set</h3>
                            <div class="product-price">₹1,795</div>
                        </div>
                    </div>
                    <div class="product-card">
                        <div class="product-image">👗</div>
                        <div class="product-info">
                            <h3 class="product-name">Princess Krishna Costume</h3>
                            <div class="product-price">₹1,395</div>
                        </div>
                    </div>
                    <div class="product-card">
                        <div class="product-image">🥻</div>
                        <div class="product-info">
                            <h3 class="product-name">Yellow Krishna Kurta</h3>
                            <div class="product-price">₹1,195</div>
                        </div>
                    </div>
                    <div class="product-card">
                        <div class="product-image">👑</div>
                        <div class="product-info">
                            <h3 class="product-name">Multicolor Krishna Set</h3>
                            <div class="product-price">₹1,945</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Shop by Occasion -->
            <section class="product-section">
                <div class="section-header">
                    <h2 class="section-title">Shop by Occasion</h2>
                    <span>New Arrivals, Perfect for Every Occasion.</span>
                </div>
                <div class="products-grid">
                    <div class="product-card">
                        <div class="product-image">🎂</div>
                        <div class="product-info">
                            <h3 class="product-name">Birthday</h3>
                        </div>
                    </div>
                    <div class="product-card">
                        <div class="product-image">🛏️</div>
                        <div class="product-info">
                            <h3 class="product-name">Bed-Time</h3>
                        </div>
                    </div>
                    <div class="product-card">
                        <div class="product-image">🎉</div>
                        <div class="product-info">
                            <h3 class="product-name">Celebration-Starts</h3>
                        </div>
                    </div>
                    <div class="product-card">
                        <div class="product-image">🌅</div>
                        <div class="product-info">
                            <h3 class="product-name">Weekend Vibes</h3>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Testimonials -->
            <section class="testimonial-section">
                <h2 class="testimonial-title">Hear Directly From Our Customers!</h2>
                <div class="testimonials-grid">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
                        <p class="testimonial-text">"Amazing collection, I love all the dress"</p>
                        <div class="testimonial-author">Happy Customer</div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
                        <p class="testimonial-text">"Unique Styles & Good Quality"</p>
                        <div class="testimonial-author">Satisfied Parent</div>
                    </div>
                </div>
                <a href="#reviews" class="read-more-btn">Read More!</a>
            </section>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>My Just4You</h3>
                    <ul>
                        <li><a href="#track">Track Your Order</a></li>
                        <li><a href="#wishlist">Wish List</a></li>
                        <li><a href="#account">Create Us</a></li>
                        <li><a href="#customer">Customer Service</a></li>
                        <li><a href="#rewards">Join With Us</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Helpful Links</h3>
                    <ul>
                        <li><a href="#reviews">Reviews</a></li>
                        <li><a href="#size-chart">Size Chart</a></li>
                        <li><a href="#shipping">Shipping Policy</a></li>
                        <li><a href="#returns">Return Policy</a></li>
                        <li><a href="#privacy">Privacy Policy</a></li>
                        <li><a href="#blog">Blog</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Return & Exchange</h3>
                    <ul>
                        <li><a href="#return-exchange">Return / Exchange</a></li>
                        <li><a href="#refund">Refund Request</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Online Ordering Process Charges</h3>
                    <ul>
                        <li>💳 BUY & EARN PRIZES. DAY RAKSHAN IN GYFTH. BANGALORE, 560017</li>
                        <li>📞 CALL CUSTOMER: +91 9845013776</li>
                        <li>✉️ EMAIL SUPPORT: care@just4you.com</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>COPYRIGHT © 2023 | JUST4YOU. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu')?.addEventListener('click', function() {
            const navMenu = document.querySelector('.nav-menu');
            navMenu.style.display = navMenu.style.display === 'block' ? 'none' : 'block';
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Search functionality
        document.querySelector('.search-btn').addEventListener('click', function() {
            const searchTerm = document.querySelector('.search-input').value;
            if (searchTerm) {
                console.log('Searching for:', searchTerm);
                // Add search logic here
            }
        });
    </script>
</body>

</html>
