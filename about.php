<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'About Us';
$page_description = 'Learn more about LakNews - Sri Lanka\'s trusted news source';

require_once 'includes/header.php';
?>

<section class="page-header-section">
    <div class="container">
        <h1>About LakNews</h1>
        <p>Your Trusted Sri Lankan News Source</p>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-content">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=800" alt="About LakNews">
            </div>
            
            <div class="about-text">
                <h2>Welcome to LakNews</h2>
                <p>LakNews is Sri Lanka's premier online news portal, dedicated to bringing you the latest and most accurate news from across the island nation and around the world. Established with a commitment to journalistic excellence, we strive to be your most trusted source for news and information.</p>
                
                <p>Our team of experienced journalists and editors work tirelessly to deliver comprehensive coverage of politics, business, sports, entertainment, technology, and local news. We believe in the power of informed citizens and the importance of a free press in a democratic society.</p>
                
                <h3>Our Mission</h3>
                <p>To provide accurate, timely, and unbiased news coverage that empowers our readers to make informed decisions. We are committed to upholding the highest standards of journalism while embracing innovation in digital news delivery.</p>
                
                <h3>Our Values</h3>
                <ul class="values-list">
                    <li><strong>Accuracy:</strong> We verify our facts and present news with integrity</li>
                    <li><strong>Independence:</strong> We maintain editorial independence and objectivity</li>
                    <li><strong>Timeliness:</strong> We deliver breaking news as it happens</li>
                    <li><strong>Accountability:</strong> We take responsibility for our reporting</li>
                    <li><strong>Innovation:</strong> We embrace new technologies to better serve our readers</li>
                </ul>
            </div>
        </div>
        
        <div class="team-section">
            <h2>Our Coverage Areas</h2>
            <div class="coverage-grid">
                <div class="coverage-card">
                    <i class="fas fa-landmark"></i>
                    <h3>Politics</h3>
                    <p>Comprehensive coverage of political developments and government affairs in Sri Lanka</p>
                </div>
                <div class="coverage-card">
                    <i class="fas fa-football-ball"></i>
                    <h3>Sports</h3>
                    <p>Latest scores, updates, and analysis from cricket, football, and other sports</p>
                </div>
                <div class="coverage-card">
                    <i class="fas fa-briefcase"></i>
                    <h3>Business</h3>
                    <p>Economic news, market updates, and business insights</p>
                </div>
                <div class="coverage-card">
                    <i class="fas fa-laptop-code"></i>
                    <h3>Technology</h3>
                    <p>Latest technology trends, innovations, and digital developments</p>
                </div>
                <div class="coverage-card">
                    <i class="fas fa-film"></i>
                    <h3>Entertainment</h3>
                    <p>Celebrity news, movie reviews, and entertainment industry updates</p>
                </div>
                <div class="coverage-card">
                    <i class="fas fa-globe-asia"></i>
                    <h3>Local News</h3>
                    <p>News from provinces and districts across Sri Lanka</p>
                </div>
            </div>
        </div>
        
        <div class="contact-cta">
            <h2>Get in Touch</h2>
            <p>Have a news tip or want to learn more about LakNews? We'd love to hear from you.</p>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn-primary">Contact Us</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
