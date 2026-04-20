<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impact of Soil Degradation | SoilGuardian</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .page-header { text-align: center; margin-bottom: 40px; }
        .page-header h1 { color: #2d5a27; font-size: 2.5rem; }
        .impact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .impact-card { background: white; padding: 30px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .impact-card:hover { transform: translateY(-5px); }
        .impact-card i { font-size: 3rem; color: #4caf50; margin-bottom: 15px; }
        .impact-card h3 { color: #2d5a27; margin-bottom: 10px; }
        .impact-card p { color: #555; line-height: 1.6; }
        .stats-banner { background: linear-gradient(135deg, #2d5a27, #1a3c15); color: white; padding: 40px; border-radius: 15px; text-align: center; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-top: 30px; }
        .stat { text-align: center; }
        .stat .number { font-size: 2.5rem; font-weight: 700; }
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
                <li><a href="causes.php">Causes</a></li>
                <li><a href="impact.php" class="active">Impact</a></li>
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
            <h1>The Far-Reaching Impact</h1>
            <p>How soil degradation affects our world</p>
        </div>
        
        <div class="impact-grid">
            <div class="impact-card">
                <i class="fas fa-utensils"></i>
                <h3>Food Insecurity</h3>
                <p>Degraded soil produces up to 50% less food, threatening 2+ billion people with malnutrition.</p>
            </div>
            <div class="impact-card">
                <i class="fas fa-hand-holding-usd"></i>
                <h3>Economic Losses</h3>
                <p>Global GDP could fall by $23 trillion by 2050 if degradation continues unchecked.</p>
            </div>
            <div class="impact-card">
                <i class="fas fa-dove"></i>
                <h3>Biodiversity Collapse</h3>
                <p>25% of Earth's species live in soil. Degradation threatens their survival.</p>
            </div>
            <div class="impact-card">
                <i class="fas fa-water"></i>
                <h3>Water Scarcity</h3>
                <p>Degraded soil absorbs 30% less water, increasing flood and drought risks.</p>
            </div>
        </div>
        
        <div class="stats-banner">
            <h2>Global Impact by the Numbers</h2>
            <div class="stats-grid">
                <div class="stat"><div class="number">52%</div><p>Agricultural land degraded</p></div>
                <div class="stat"><div class="number">75B</div><p>Tons of soil carbon lost</p></div>
                <div class="stat"><div class="number">500M</div><p>People affected</p></div>
            </div>
        </div>
    </div>
    
    <footer class="main-footer">
        <p>&copy; <?php echo date('Y'); ?> SoilGuardian Initiative | Educate, Restore, Sustain</p>
    </footer>
</body>
</html>