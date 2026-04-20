<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Soil Health Platform</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, #2d5a27, #1a3c15);
            color: white;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .welcome-card h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
        }
        
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #4caf50;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2d5a27;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #ff9800;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #f57c00;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="dashboard-container">
        <div class="welcome-card">
            <h1>Welcome, <?php echo htmlspecialchars($userName); ?>! 🌱</h1>
            <p>You're now part of the soil conservation movement</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <h3>0</h3>
                <p>Soil Health Checks</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-leaf"></i>
                <h3>0</h3>
                <p>Actions Taken</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-trophy"></i>
                <h3>0</h3>
                <p>Badges Earned</p>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="checker.php" class="btn btn-primary">
                <i class="fas fa-search"></i> Check Soil Health
            </a>
            <a href="solutions.php" class="btn btn-secondary">
                <i class="fas fa-lightbulb"></i> Explore Solutions
            </a>
        </div>
    </div>
    
    <?php include 'components/footer.php'; ?>
</body>
</html>