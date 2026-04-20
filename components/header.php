<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get current page name for active link highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Function to check if link is active
function isActive($pageName) {
    global $currentPage;
    return $currentPage === $pageName ? 'active' : '';
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        
        /* Header Styles */
        .main-header {
            background: linear-gradient(135deg, #1a3c15, #0d2610);
            color: white;
            padding: 1rem 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo a {
            text-decoration: none;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        
        .logo i {
            font-size: 1.8rem;
            color: #c8e6b5;
        }
        
        .logo p {
            font-size: 0.8rem;
            opacity: 0.9;
            margin-top: 5px;
            margin-bottom: 0;
        }
        
        /* Navigation */
        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
            margin: 0;
            padding: 0;
        }
        
        .nav-links li {
            position: relative;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            padding: 0.5rem 0;
            display: inline-block;
        }
        
        .nav-links a:hover {
            color: #c8e6b5;
        }
        
        .nav-links a.active {
            color: #c8e6b5;
            border-bottom: 2px solid #c8e6b5;
        }
        
        /* Signup Button */
        .btn-signup {
            background: #4caf50;
            padding: 8px 20px !important;
            border-radius: 25px;
        }
        
        .btn-signup:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        
        .btn-signup.active {
            background: #45a049;
            border-bottom: none !important;
        }
        
        /* User Menu Dropdown */
        .user-menu {
            position: relative;
        }
        
        .user-dropdown-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.1);
            padding: 8px 15px !important;
            border-radius: 30px;
            cursor: pointer;
        }
        
        .user-dropdown-btn i:first-child {
            font-size: 1.2rem;
        }
        
        .user-dropdown-btn .fa-chevron-down {
            font-size: 0.8rem;
            transition: transform 0.3s;
        }
        
        .user-menu:hover .dropdown-menu {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            color: #333;
            min-width: 200px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            list-style: none;
            padding: 0.5rem 0;
            margin-top: 10px;
            z-index: 1001;
        }
        
        .dropdown-menu li {
            width: 100%;
        }
        
        .dropdown-menu a {
            color: #333 !important;
            padding: 10px 20px !important;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
        }
        
        .dropdown-menu a:hover {
            background: #f5f5f5;
            color: #4caf50 !important;
            transform: none;
        }
        
        .dropdown-divider {
            margin: 0.5rem 0;
            border: none;
            border-top: 1px solid #e0e0e0;
        }
        
        .logout-link {
            color: #f44336 !important;
        }
        
        .logout-link:hover {
            background: #ffebee !important;
        }
        
        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 10px;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .nav-links {
                gap: 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            nav {
                width: 100%;
                display: none;
            }
            
            nav.show {
                display: block;
            }
            
            .nav-links {
                flex-direction: column;
                padding: 1rem 0;
                gap: 0.5rem;
            }
            
            .nav-links li {
                width: 100%;
            }
            
            .nav-links a {
                display: block;
                padding: 10px !important;
                width: 100%;
            }
            
            .btn-signup {
                text-align: center;
            }
            
            .dropdown-menu {
                position: static;
                box-shadow: none;
                background: rgba(255,255,255,0.1);
                margin-top: 0;
                margin-left: 20px;
            }
            
            .dropdown-menu a {
                color: white !important;
            }
            
            .dropdown-menu a:hover {
                background: rgba(255,255,255,0.1);
            }
            
            .user-dropdown-btn .fa-chevron-down {
                display: none;
            }
        }
    </style>
</head>
<body>
<header class="main-header">
    <div class="header-container">
        <div class="logo">
            <a href="index.php">
                <i class="fas fa-seedling"></i>
                <h1>SoilGuardian</h1>
            </a>
            <p>Protecting Earth's Living Skin</p>
        </div>
        
        <div class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </div>
        
        <nav id="mainNav">
            <ul class="nav-links">
                <li><a href="index.php" class="<?php echo isActive('index.php'); ?>">Home</a></li>
                <li><a href="about.php" class="<?php echo isActive('about.php'); ?>">About</a></li>
                <li><a href="causes.php" class="<?php echo isActive('causes.php'); ?>">Causes</a></li>
                <li><a href="impact.php" class="<?php echo isActive('impact.php'); ?>">Impact</a></li>
                <li><a href="solutions.php" class="<?php echo isActive('solutions.php'); ?>">Solutions</a></li>
                <li><a href="checker.php" class="<?php echo isActive('checker.php'); ?>">Soil Checker</a></li>
                <li><a href="contact.php" class="<?php echo isActive('contact.php'); ?>">Contact</a></li>
                
                <?php if ($isLoggedIn): ?>
                    <li class="user-menu">
                        <a href="#" class="user-dropdown-btn">
                            <i class="fas fa-user-circle"></i> 
                            <span><?php echo htmlspecialchars($userName); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                            <li><a href="history.php"><i class="fas fa-history"></i> My History</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="login.php" class="<?php echo isActive('login.php'); ?>">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a></li>
                    <li><a href="signup.php" class="btn-signup <?php echo isActive('signup.php'); ?>">
                        <i class="fas fa-user-plus"></i> Sign Up
                    </a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<script>
// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const nav = document.getElementById('mainNav');
    
    if (mobileBtn) {
        mobileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            nav.classList.toggle('show');
        });
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (nav && nav.classList.contains('show')) {
            if (!nav.contains(event.target) && !mobileBtn.contains(event.target)) {
                nav.classList.remove('show');
            }
        }
    });
    
    // Dropdown toggle for mobile
    const userMenu = document.querySelector('.user-menu');
    if (userMenu && window.innerWidth <= 768) {
        const dropdownBtn = userMenu.querySelector('.user-dropdown-btn');
        const dropdownMenu = userMenu.querySelector('.dropdown-menu');
        
        if (dropdownBtn) {
            dropdownBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (dropdownMenu) {
                    dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
                }
            });
        }
    }
});
</script>