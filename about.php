<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Soil Degradation | SoilGuardian</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .page-header h1 {
            color: #2d5a27;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .page-header p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .content-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .content-section h2 {
            color: #2d5a27;
            margin-bottom: 15px;
        }
        
        .content-section p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card i {
            font-size: 3rem;
            color: #4caf50;
            margin-bottom: 15px;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            color: #2d5a27;
            margin-bottom: 10px;
        }
        
        .main-header {
            background: linear-gradient(135deg, #1a3c15, #0d2610);
            color: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo h1 {
            font-size: 1.5rem;
        }
        
        .logo i {
            color: #c8e6b5;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #c8e6b5;
        }
        
        .nav-links a.active {
            color: #c8e6b5;
            border-bottom: 2px solid #c8e6b5;
        }
        
        .btn-signup {
            background: #4caf50;
            padding: 8px 20px;
            border-radius: 25px;
        }
        
        .main-footer {
            background: #1a3c15;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
        
        @media (max-width: 768px) {
            .main-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="logo">
            <h1><i class="fas fa-seedling"></i> SoilGuardian</h1>
            <p>Protecting Earth's Living Skin</p>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="causes.php">Causes</a></li>
                <li><a href="impact.php">Impact</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="checker.php">Soil Checker</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php" class="btn-signup">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    
    <div class="container">
        <div class="page-header">
            <h1>About Soil Degradation</h1>
            <p>Understanding the crisis beneath our feet</p>
        </div>
        
        <div class="content-section">
            <h2>What is Soil Degradation?</h2>
            <p>Soil degradation is the decline in soil quality caused by improper use or poor management, usually for agricultural, industrial, or urban purposes. It's a serious environmental issue that affects food production, water quality, and climate regulation.</p>
            <p>Every year, an estimated 24 billion tons of fertile soil are lost due to erosion, chemical pollution, and unsustainable farming practices.</p>
        </div>
        
        <div class="content-section">
            <h2>Our Mission</h2>
            <p>We aim to educate communities about soil health, provide practical solutions for sustainable land management, and create tools for monitoring soil conditions. By 2030, we hope to help restore 100,000 hectares of degraded land through community action.</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-globe"></i>
                <h3>50+</h3>
                <p>Countries Reached</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>10,000+</h3>
                <p>Farmers Trained</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-tree"></i>
                <h3>500K+</h3>
                <p>Trees Planted</p>
            </div>
        </div>
    </div>
    
    <footer class="main-footer">
        <p>&copy; <?php echo date('Y'); ?> SoilGuardian Initiative | Educate, Restore, Sustain</p>
        <p style="margin-top: 0.5rem; font-size: 0.8rem;">Together we can restore Earth's soils for future generations</p>
    </footer>
</body>
</html>