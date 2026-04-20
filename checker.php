<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soil Health Checker | SoilGuardian</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .checker-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #2d5a27; margin-bottom: 10px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 30px; }
        .question { margin-bottom: 25px; }
        .question label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .question select { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-family: 'Poppins', sans-serif; font-size: 1rem; }
        .btn-check { width: 100%; padding: 14px; background: #4caf50; color: white; border: none; border-radius: 10px; font-size: 1rem; font-weight: 600; cursor: pointer; margin-top: 20px; }
        .btn-check:hover { background: #2d5a27; }
        .result { margin-top: 30px; padding: 20px; border-radius: 10px; display: none; }
        .result.excellent { background: #e8f5e9; border-left: 4px solid #4caf50; }
        .result.good { background: #e8f5e9; border-left: 4px solid #8bc34a; }
        .result.fair { background: #fff3e0; border-left: 4px solid #ff9800; }
        .result.poor { background: #ffebee; border-left: 4px solid #f44336; }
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
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="checker.php" class="active">Soil Checker</a></li>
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
        <div class="checker-card">
            <h1>Soil Health Checker</h1>
            <p class="subtitle">Answer these questions to assess your soil's condition</p>
            
            <form id="soilForm">
                <div class="question"><label>1. Soil Color?</label>
                    <select id="color" required>
                        <option value="">Select...</option>
                        <option value="good">Dark brown/black (high organic matter)</option>
                        <option value="moderate">Brown (moderate organic matter)</option>
                        <option value="bad">Light brown/gray/red (low organic matter)</option>
                    </select>
                </div>
                <div class="question"><label>2. Soil Texture?</label>
                    <select id="texture" required>
                        <option value="">Select...</option>
                        <option value="good">Crumbly, granular (ideal structure)</option>
                        <option value="moderate">Some clods, but breaks apart</option>
                        <option value="bad">Hard, compacted, or sandy/dusty</option>
                    </select>
                </div>
                <div class="question"><label>3. Earthworms per cubic foot?</label>
                    <select id="worms" required>
                        <option value="">Select...</option>
                        <option value="good">10+ (very healthy)</option>
                        <option value="moderate">5-9 (moderately healthy)</option>
                        <option value="bad">0-4 (degraded)</option>
                    </select>
                </div>
                <div class="question"><label>4. Water Absorption?</label>
                    <select id="water" required>
                        <option value="">Select...</option>
                        <option value="good">Soaks in quickly, little runoff</option>
                        <option value="moderate">Moderate absorption, some runoff</option>
                        <option value="bad">Forms puddles or runs off immediately</option>
                    </select>
                </div>
                <div class="question"><label>5. Land Use?</label>
                    <select id="landuse" required>
                        <option value="">Select...</option>
                        <option value="good">Forest/natural vegetation</option>
                        <option value="moderate">Mixed farming with rotations</option>
                        <option value="bad">Intensive monoculture or overgrazed</option>
                    </select>
                </div>
                <button type="submit" class="btn-check">Check Soil Health</button>
            </form>
            
            <div id="result" class="result"></div>
        </div>
    </div>
    
    <footer class="main-footer">
        <p>&copy; <?php echo date('Y'); ?> SoilGuardian Initiative | Educate, Restore, Sustain</p>
    </footer>
    
    <script>
        document.getElementById('soilForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const color = document.getElementById('color').value;
            const texture = document.getElementById('texture').value;
            const worms = document.getElementById('worms').value;
            const water = document.getElementById('water').value;
            const landuse = document.getElementById('landuse').value;
            
            let score = 0;
            score += color === 'good' ? 20 : (color === 'moderate' ? 10 : 0);
            score += texture === 'good' ? 20 : (texture === 'moderate' ? 10 : 0);
            score += worms === 'good' ? 20 : (worms === 'moderate' ? 10 : 0);
            score += water === 'good' ? 20 : (water === 'moderate' ? 10 : 0);
            score += landuse === 'good' ? 20 : (landuse === 'moderate' ? 10 : 0);
            
            let rating, recommendation, resultClass;
            if (score >= 80) { rating = 'Excellent! 🌟'; recommendation = 'Your soil is very healthy! Keep up the good practices.'; resultClass = 'excellent'; }
            else if (score >= 60) { rating = 'Good! 👍'; recommendation = 'Your soil is moderately healthy. Add more organic matter.'; resultClass = 'good'; }
            else if (score >= 40) { rating = 'Fair ⚠️'; recommendation = 'Your soil shows signs of degradation. Start composting.'; resultClass = 'fair'; }
            else { rating = 'Poor 🚨'; recommendation = 'Your soil is degraded. Consider professional consultation.'; resultClass = 'poor'; }
            
            const resultDiv = document.getElementById('result');
            resultDiv.className = 'result ' + resultClass;
            resultDiv.innerHTML = `<h3>Your Score: ${score}/100</h3><h2>${rating}</h2><p>${recommendation}</p><button onclick="location.reload()" style="margin-top:15px;padding:10px 20px;background:#4caf50;color:white;border:none;border-radius:5px;cursor:pointer;">Check Another</button>`;
            resultDiv.style.display = 'block';
            resultDiv.scrollIntoView({ behavior: 'smooth' });
        });
    </script>
</body>
</html>