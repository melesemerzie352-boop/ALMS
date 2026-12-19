<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALMS | Agricultural Linkage and Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7faf7;
            color: #26352a;
            line-height: 1.6;
        }

        header {
            background: #ffffff;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #218838;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        nav a {
            text-decoration: none;
            color: #344638;
            font-weight: 600;
        }

        .btn {
            display: inline-block;
            padding: 11px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary {
            background: #218838;
            color: white;
        }

        .btn-primary:hover {
            background: #176b2b;
        }

        .btn-outline {
            border: 2px solid #218838;
            color: #218838;
        }

        .hero {
            min-height: 510px;
            display: flex;
            align-items: center;
            padding: 70px 7%;
            background:
                linear-gradient(
                    90deg,
                    rgba(12, 45, 20, 0.90),
                    rgba(12, 45, 20, 0.58)
                ),
                url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1800&q=85')
                center/cover no-repeat;
            color: white;
        }

        .hero-content {
            max-width: 700px;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 52px);
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #edf5ed;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .features {
            padding: 65px 7%;
            text-align: center;
        }

        .features h2 {
            font-size: 32px;
            margin-bottom: 12px;
            color: #205d30;
        }

        .section-description {
            color: #68766b;
            margin-bottom: 40px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .feature-card {
            background: white;
            padding: 30px 22px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
            border-bottom: 4px solid #218838;
        }

        .feature-card .icon {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #205d30;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #68766b;
        }

        .cta {
            background: #e7f3e9;
            padding: 55px 7%;
            text-align: center;
        }

        .cta h2 {
            color: #205d30;
            font-size: 30px;
            margin-bottom: 15px;
        }

        .cta p {
            margin-bottom: 25px;
            color: #526457;
        }

        footer {
            background: #173d22;
            color: white;
            text-align: center;
            padding: 25px 7%;
        }

        footer p {
            font-size: 14px;
        }

        @media (max-width: 650px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 13px;
            }

            .hero {
                padding: 55px 7%;
            }

            .hero-actions {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">🌱 ALMS</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="#services">Services</a>
        <a href="login.php">Login</a>
        <a href="register.php" class="btn btn-primary">
            Register
        </a>
    </nav>
</header>

<section class="hero">

    <div class="hero-content">

        <h1>
            Connecting Farmers and Buyers
            for a Better Agricultural Future
        </h1>

        <p>
            Agricultural Linkage and Management System (ALMS)
            provides a digital platform to connect farmers and
            agricultural buyers, improve market access, and
            simplify agricultural transactions.
        </p>

        <div class="hero-actions">

            <a href="register.php" class="btn btn-primary">
                Get Started
            </a>

            <a href="login.php" class="btn btn-outline"
               style="background:white;">
                Login to Your Account
            </a>

        </div>

    </div>

</section>

<section class="features" id="services">

    <h2>Our Platform Services</h2>

    <p class="section-description">
        Bringing agricultural market participants together.
    </p>

    <div class="feature-grid">

        <div class="feature-card">
            <div class="icon">👨‍🌾</div>
            <h3>For Farmers</h3>
            <p>
                Manage your agricultural profile, list products,
                set prices, and receive purchase requests.
            </p>
        </div>

        <div class="feature-card">
            <div class="icon">🛒</div>
            <h3>For Buyers</h3>
            <p>
                Discover agricultural products, connect with
                farmers, and submit purchase requests.
            </p>
        </div>

        <div class="feature-card">
            <div class="icon">📦</div>
            <h3>Order Management</h3>
            <p>
                Manage agricultural purchase requests and
                monitor order progress.
            </p>
        </div>

        <div class="feature-card">
            <div class="icon">🤝</div>
            <h3>Direct Linkage</h3>
            <p>
                Establish direct connections between agricultural
                producers and buyers.
            </p>
        </div>

    </div>

</section>

<section class="cta">

    <h2>Join the ALMS Agricultural Community</h2>

    <p>
        Register today and become part of a connected
        agricultural marketplace.
    </p>

    <a href="register.php" class="btn btn-primary">
        Create Your Account
    </a>

</section>

<footer>

    <p>
        &copy; <?php echo date('Y'); ?>
        Agricultural Linkage and Management System (ALMS).
        All Rights Reserved.
    </p>

</footer>

</body>
</html>
