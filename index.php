<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoilGuardian | Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; }
        .main-header { background: linear-gradient(135deg, #1a3c15, #0d2610); color: white; padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo h1 { font-size: 1.5rem; }
        .logo i { color: #c8e6b5; }
        .nav-links { display: flex; list-style: none; gap: 1.5rem; }
        .nav-links a { color: white; text-decoration: none; }
        .nav-links a.active { color: #c8e6b5; border-bottom: 2px solid #c8e6b5; }
        .btn-signup { background: #4caf50; padding: 8px 20px; border-radius: 25px; }
        .hero { background: linear-gradient(135deg, #e8f5e9, #c8e6c9); padding: 4rem 5%; text-align: center; }
        .hero h1 { font-size: 3rem; color: #2d5a27; margin-bottom: 1rem; }
        .hero .highlight { color: #4caf50; }
        .hero p { max-width: 700px; margin: 1rem auto; font-size: 1.1rem; }
        .btn { display: inline-block; padding: 12px 30px; border-radius: 30px; text-decoration: none; font-weight: 600; margin: 0.5rem; }
        .btn-primary { background: #4caf50; color: white; }
        .btn-primary:hover { background: #2d5a27; }
        .user-welcome { background: #e8f5e9; padding: 1rem; text-align: center; margin: 1rem 5%; border-radius: 10px; }
        .features { padding: 4rem 5%; text-align: center; }
        .features h2 { font-size: 2rem; color: #2d5a27; margin-bottom: 2rem; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto; }
        .feature-card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .feature-card:hover { transform: translateY(-5px); }
        .feature-card i { font-size: 3rem; color: #4caf50; margin-bottom: 1rem; }
        .feature-card h3 { color: #2d5a27; margin-bottom: 1rem; }
        .main-footer { background: #1a3c15; color: white; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .main-header { flex-direction: column; gap: 1rem; } .nav-links { flex-wrap: wrap; justify-content: center; } .hero h1 { font-size: 2rem; } }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="logo"><h1><i class="fas fa-seedling"></i> SoilGuardian</h1><p>Protecting Earth's Living Skin</p></div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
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
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="user-welcome"><i class="fas fa-user-circle"></i> Welcome back, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>! <a href="checker.php">Check your soil health</a></div>
    <?php endif; ?>
    
    <section class="hero"><h1>Protect Our <span class="highlight">Living Soil</span></h1>
        <p>Soil degradation threatens global food security, biodiversity, and climate stability. Join us in raising awareness and taking action to restore Earth's vital resource.</p>
        <div><a href="checker.php" class="btn btn-primary">Check Soil Health</a>
        <?php if (!isset($_SESSION['user_id'])): ?><a href="signup.php" class="btn btn-primary" style="background: #ff9800;">Join the Movement</a><?php endif; ?></div>
    </section>
    
    <section class="features"><h2>Why Soil Matters</h2>
        <div class="feature-grid">
            <div class="feature-card"><i class="fas fa-apple-alt"></i><h3>Food Security</h3><p>95% of our food comes from soil. Healthy soil = healthy food.</p></div>
            <div class="feature-card"><i class="fas fa-tint"></i><h3>Water Filtration</h3><p>Healthy soil filters and stores clean water for communities.</p></div>
            <div class="feature-card"><i class="fas fa-seedling"></i><h3>Biodiversity</h3><p>One teaspoon of healthy soil contains billions of microorganisms.</p></div>
            <div class="feature-card"><i class="fas fa-cloud-sun"></i><h3>Climate Action</h3><p>Soil stores more carbon than all plants and atmosphere combined.</p></div>
        </div>
    </section>
    
    <footer class="main-footer"><p>&copy; <?php echo date('Y'); ?> SoilGuardian Initiative | Educate, Restore, Sustain</p></footer>
</body>
</html>