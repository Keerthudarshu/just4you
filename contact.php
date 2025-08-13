
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Contact Us - Just 4 You</title>
    <meta name="description" content="Get in touch with Just 4 You. Contact us for any queries, support, or feedback. We're here to help you with your fashion needs.">
    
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

        /* Page Header */
        .page-header {
            text-align: center;
            padding: 40px 0;
            margin-bottom: 40px;
        }

        .page-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--color-text);
            margin-bottom: 15px;
        }

        /* Contact Section */
        .contact-section {
            padding: 40px 0;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }

        /* Contact Form */
        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .form-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--color-text);
        }

        .form-subtitle {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--color-text);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-global);
            border-radius: 8px;
            font-family: var(--font-family);
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--color-secondary);
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .btn-submit {
            background: var(--color-secondary);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.3s ease;
            width: 100%;
        }

        .btn-submit:hover {
            background: #d5691e;
        }

        /* Contact Info */
        .contact-info {
            background: #f9f9f9;
            padding: 40px;
            border-radius: 15px;
        }

        .info-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--color-text);
        }

        .info-section {
            margin-bottom: 30px;
        }

        .info-section h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--color-secondary);
        }

        .info-section p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 5px;
        }

        .message-button {
            background: var(--color-primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .contact-details {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 15px;
        }

        .contact-icon {
            font-size: 16px;
            color: var(--color-secondary);
            margin-top: 2px;
        }

        .contact-item strong {
            color: var(--color-text);
            font-weight: 600;
        }

        .working-hours {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        .working-hours h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--color-text);
        }

        .hours-info {
            color: #666;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .search-input {
                width: 200px;
            }
            
            .nav-menu {
                gap: 15px;
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .contact-form,
            .contact-info {
                padding: 20px;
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
        <div class="page-header">
            <p class="page-subtitle">We'd love to hear your feedback on our service, products, or website. Your suggestions are always welcome!</p>
            <h1 class="page-title">GET IN TOUCH</h1>
        </div>

        <section class="contact-section">
            <div class="contact-grid">
                <div class="contact-form">
                    <h2 class="form-title">Send us an email</h2>
                    <p class="form-subtitle">Ask us anything. We're here to help.</p>
                    
                    <form id="contactForm">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" placeholder="something@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="comments">Comments *</label>
                            <textarea id="comments" name="comments" required></textarea>
                        </div>

                        <button type="submit" class="btn-submit">Submit Contact</button>
                    </form>
                </div>

                <div class="contact-info">
                    <h2 class="info-title">Live Help</h2>
                    <p style="color: #666; margin-bottom: 20px;">Need help right away? Click the button below for live chat with our Customer Service team. If we're unavailable, feel free to email us—we'll get back to you as soon as we can.</p>
                    
                    <button class="message-button">MESSAGE US</button>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <span class="contact-icon">📞</span>
                            <div>
                                <strong>Call/text:</strong><br>
                                <span>+91 98608 37798</span>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <span class="contact-icon">✉️</span>
                            <div>
                                <strong>Email:</strong><br>
                                <span>care@just4you.com</span>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <span class="contact-icon">📍</span>
                            <div>
                                <strong>Address:</strong><br>
                                <span>Sts No.1 Mars Road, Aganagar 6th block,<br>Bangalore - 560076, India</span>
                            </div>
                        </div>
                    </div>

                    <div class="working-hours">
                        <h3>Working Hours:</h3>
                        <div class="hours-info">
                            <strong>Mon - Sat:</strong> 10:00 AM to 7:00 PM<br>
                            <strong>Sun:</strong> Closed
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const comments = document.getElementById('comments').value;
            
            // Basic validation
            if (!name || !email || !comments) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address.');
                return;
            }
            
            // Simulate form submission
            const submitBtn = document.querySelector('.btn-submit');
            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                alert('Thank you for your message! We will get back to you within 24 hours.');
                this.reset();
                submitBtn.textContent = 'Submit Contact';
                submitBtn.disabled = false;
            }, 2000);
            
            console.log('Form submitted:', { name, email, phone, comments });
        });

        // Message button functionality
        document.querySelector('.message-button').addEventListener('click', function() {
            alert('Live chat feature will be available soon!');
        });
    </script>
</body>
</html>
