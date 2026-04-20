<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solutions | SoilGuardian</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .page-header { text-align: center; margin-bottom: 40px; }
        .page-header h1 { color: #2d5a27; font-size: 2.5rem; }
        .solutions-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .solution-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .solution-card:hover { transform: translateY(-5px); }
        .solution-card i { font-size: 3rem; color: #4caf50; margin-bottom: 15px; }
        .solution-card h3 { color: #2d5a27; margin-bottom: 10px; }
        .solution-card p { color: #555; line-height: 1.6; margin-bottom: 15px; }
        .solution-card ul { margin-left: 20px; color: #666; }
        .checklist { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .checklist h2 { color: #2d5a27; margin-bottom: 20px; }
        .checklist label { display: flex; align-items: center; gap: 10px; padding: 10px; cursor: pointer; transition: background 0.3s; }
        .checklist label:hover { background: #f5f5f5; }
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
                <li><a href="impact.php">Impact</a></li>
                <li><a href="solutions.php" class="active">Solutions</a></li>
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
            <h1>Proven Solutions & Best Practices</h1>
            <p>Take action to restore soil health</p>
        </div>
        
        <div class="solutions-grid">
            <div class="solution-card">
                <i class="fas fa-leaf"></i>
                <h3>Organic Farming</h3>
                <p>Eliminate synthetic chemicals, use natural fertilizers, and rotate crops to maintain soil fertility.</p>
                <ul><li>Start composting kitchen waste</li><li>Plant cover crops like clover</li><li>Use crop rotation schedules</li></ul>
            </div>
            <div class="solution-card">
                <i class="fas fa-tree"></i>
                <h3>Agroforestry</h3>
                <p>Integrate trees with crops to prevent erosion, improve water retention, and increase biodiversity.</p>
                <ul><li>Plant native trees on field edges</li><li>Use alley cropping systems</li><li>Establish windbreaks</li></ul>
            </div>
            <div class="solution-card">
                <i class="fas fa-tint"></i>
                <h3>Water Management</h3>
                <p>Efficient irrigation and water harvesting prevent salinization and erosion.</p>
                <ul><li>Install drip irrigation</li><li>Build swales and terraces</li><li>Collect rainwater</li></ul>
            </div>
        </div>
        
        <div class="checklist">
            <h2>Personal Action Checklist</h2>
            <label><input type="checkbox"> Reduce food waste</label>
            <label><input type="checkbox"> Eat seasonal, local, organic produce</label>
            <label><input type="checkbox"> Start a home compost bin</label>
            <label><input type="checkbox"> Support reforestation projects</label>
            <label><input type="checkbox"> Reduce plastic use</label>
        </div>
    </div>
    
    <footer class="main-footer">
        <p>&copy; <?php echo date('Y'); ?> SoilGuardian Initiative | Educate, Restore, Sustain</p>
    </footer>
</body>
</html>