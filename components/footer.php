<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-seedling"></i> SoilGuardian</h3>
                <p>Protecting Earth's living skin for future generations. Join us in restoring soil health worldwide.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="causes.php">Causes</a></li>
                    <li><a href="impact.php">Impact</a></li>
                    <li><a href="solutions.php">Solutions</a></li>
                    <li><a href="checker.php">Soil Checker</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Resources</h4>
                <ul>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Research</a></li>
                    <li><a href="#">Case Studies</a></li>
                    <li><a href="#">Downloads</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Support</h4>
                <ul>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                    <li><a href="#">Accessibility</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Newsletter</h4>
                <p>Subscribe to get updates on soil health</p>
                <form method="POST" action="subscribe.php" class="newsletter-form">
                    <input type="email" name="email" placeholder="Your email" required>
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> SoilGuardian Initiative | Educate, Restore, Sustain</p>
            <p class="footer-tagline">Together we can restore Earth's soils for future generations</p>
        </div>
    </div>
</footer>

<style>
    .main-footer {
        background: linear-gradient(135deg, #1a3c15, #0d2610);
        color: white;
        padding: 3rem 5% 1rem;
        margin-top: 3rem;
    }
    
    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .footer-section h3, 
    .footer-section h4 {
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }
    
    .footer-section h3 i {
        margin-right: 8px;
        color: #c8e6b5;
    }
    
    .footer-section p {
        font-size: 0.85rem;
        line-height: 1.6;
        opacity: 0.9;
    }
    
    .footer-section ul {
        list-style: none;
        padding: 0;
    }
    
    .footer-section ul li {
        margin-bottom: 0.5rem;
    }
    
    .footer-section ul li a {
        color: white;
        text-decoration: none;
        font-size: 0.85rem;
        opacity: 0.8;
        transition: all 0.3s;
    }
    
    .footer-section ul li a:hover {
        opacity: 1;
        padding-left: 5px;
        color: #c8e6b5;
    }
    
    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }
    
    .social-links a {
        color: white;
        background: rgba(255,255,255,0.1);
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .social-links a:hover {
        background: #4caf50;
        transform: translateY(-3px);
    }
    
    .newsletter-form {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }
    
    .newsletter-form input {
        flex: 1;
        padding: 8px 12px;
        border: none;
        border-radius: 25px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.85rem;
    }
    
    .newsletter-form button {
        background: #4caf50;
        color: white;
        border: none;
        border-radius: 25px;
        padding: 8px 15px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .newsletter-form button:hover {
        background: #45a049;
        transform: translateY(-2px);
    }
    
    .footer-bottom {
        text-align: center;
        padding-top: 2rem;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .footer-bottom p {
        margin: 0.5rem 0;
        font-size: 0.85rem;
        opacity: 0.8;
    }
    
    .footer-tagline {
        font-style: italic;
        font-size: 0.8rem !important;
    }
    
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 1.5rem;
        }
        
        .social-links {
            justify-content: center;
        }
        
        .newsletter-form {
            max-width: 300px;
            margin: 0 auto;
        }
        
        .footer-section ul li a:hover {
            padding-left: 0;
        }
    }
</style>

<script>
// Newsletter form submission
document.querySelectorAll('.newsletter-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[name="email"]').value;
        if (email) {
            alert('Thank you for subscribing to our newsletter!');
            this.reset();
        }
    });
});
</script>