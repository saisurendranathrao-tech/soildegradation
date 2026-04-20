<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Causes of Soil Degradation | SoilGuardian</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .page-header { text-align: center; margin-bottom: 40px; }
        .page-header h1 { color: #2d5a27; font-size: 2.5rem; margin-bottom: 10px; }
        .causes-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; }
        .cause-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .cause-card:hover { transform: translateY(-5px); }
        .cause-card i { font-size: 3rem; color: #4caf50; margin-bottom: 15px; }
        .cause-card h3 { color: #2d5a27; margin-bottom: 10px; }
        .cause-card p { color: #555; line-height: 1.6; margin-bottom: 15px; }
        .cause-card ul { margin-left: 20px; color: #666; }
        .cause-card li { margin-bottom: 5px; }
        .main-header { background: linear-gradient(135deg, #1a3c15, #0d2610); color: white; padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo h1 { font-size: 1.5rem; }
        .logo i { color: #c8e6b5; }
        .nav-links { display: flex; list-style: none; gap: 1.5rem; }
        .nav-links a { color: white; text-decoration: none; }
        .nav-links a.active { color: #c8e6b5; border-bottom: 2px solid #c8e6b5; }
        .btn-signup { background: #4caf50; padding: 8px 20px; border-radius: 25px; }
        .main-footer { background: #1a3c15; color: white; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .main-header { flex-direction: column; gap: 1rem; } .nav-links { flex-wrap: wrap; justify-content: center; } }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="logo"><h1><i class="fas fa-seedling"></i> SoilGuardian</h1><p>Protecting Earth's Living Skin</p></div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="causes.php" class="active">Causes</a></li>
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
            <h1>Major Causes of Soil Degradation</h1>
            <p>Understanding what damages our soil</p>
        </div>
        
        <div class="causes-grid">
            <div class="cause-card">
                <i class="fas fa-tractor"></i>
                <h3>Intensive Agriculture</h3>
                <p>Over-cultivation, monocropping, and heavy machinery compact soil and deplete nutrients faster than natural regeneration.</p>
                <ul><li>Loss of organic matter</li><li>Soil structure collapse</li><li>Reduced water retention</li></ul>
            </div>
            <div class="cause-card">
                <i class="fas fa-flask"></i>
                <h3>Chemical Overuse</h3>
                <p>Excessive fertilizers, pesticides, and herbicides kill beneficial microorganisms and create toxic buildup.</p>
                <ul><li>Soil acidification</li><li>Salinization</li><li>Groundwater contamination</li></ul>
            </div>
            <div class="cause-card">
                <i class="fas fa-tree"></i>
                <h3>Deforestation</h3>
                <p>Removing trees exposes soil to wind and rain, accelerating erosion by up to 100x natural rates.</p>
                <ul><li>Topsoil loss</li><li>Nutrient leaching</li><li>Desertification risk</li></ul>
            </div>
            <div class="cause-card">
                <i class="fas fa-city"></i>
                <h3>Urbanization</h3>
                <p>Construction, paving, and industrial activities seal soil surfaces and contaminate with pollutants.</p>
                <ul><li>Soil sealing</li><li>Heavy metal contamination</li><li>Hydrological disruption</li></ul>
            </div>
        </div>
    </div>
    
    <footer class="main-footer">
        <p>&copy; <?php echo date('Y'); ?> SoilGuardian Initiative | Educate, Restore, Sustain</p>
    </footer>
</body>
</html>