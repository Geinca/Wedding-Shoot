<?php
include 'includes/db_connect.php';
$result = $conn->query("SELECT * FROM wedding_moments ORDER BY number ASC");
$ourWork = $conn->query("SELECT * FROM our_work ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mr & Mrs Moments Capture - Premium Wedding Photography</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- Header -->
    <?php include('includes/header.php') ?>

    <!-- Hero Section with Video Background -->
    <section class="hero" id="home">
        <video class="hero-video" autoplay muted loop>
            <source src="./Assets/background.mp4" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="glass-container">
                    <div class="logo-container">
                        <div class="logo-main-large">Mr & Mrs</div>
                        <div class="logo-sub-large">MomentsCapture</div>
                        <div class="logo-tagline">TWO WILL BECOME ONE</div>
                    </div>
                    <a href="#inquiry" class="cta-button">BEGIN YOUR JOURNEY <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Wedding Moments Section -->
    <section class="wedding-moments section-padding" id="wedding-moments">
        <div class="container">
            <div class="section-title">
                <h2>Wedding <span class="red-accent">Moments</span></h2>
                <p>Capturing the beautiful rituals and ceremonies of Indian weddings</p>
            </div>

            <div class="moments-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="moment-card">
                        <div class="moment-icon">
                            <i class="fas <?php echo $row['icon']; ?>"></i>
                        </div>
                        <div class="moment-img">
                            <img src="./Assets/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
                            <div class="moment-number">
                                <?php echo str_pad($row['number'], 2, '0', STR_PAD_LEFT); ?>
                            </div>
                        </div>
                        <div class="moment-content">
                            <h3><?php echo $row['title']; ?></h3>
                            <p><?php echo $row['description']; ?></p>
                            <ul class="moment-features">
                                <?php
                                $features = explode(',', $row['features']);
                                foreach ($features as $f) {
                                    echo '<li><i class="fas fa-check"></i> ' . trim($f) . '</li>';
                                }
                                ?>
                            </ul>
                            <button class="read-more-btn">READ MORE <i class="fas fa-chevron-down"></i></button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Traditional Elements Section -->
    <section class="traditional-elements section-padding" id="traditional-elements">
        <div class="container">
            <div class="section-title">
                <h2>Traditional <span class="red-accent">Elements</span></h2>
                <p>Capturing the essence of Indian wedding traditions</p>
            </div>
            <div class="elements-grid">
                <div class="element-item">
                    <div class="element-icon">
                        <i class="fas fa-horse-head"></i>
                    </div>
                    <h3>Baraat Procession</h3>
                    <p>The groom's grand arrival on a decorated horse, accompanied by family and friends with music and dancing.</p>
                </div>
                <div class="element-item">
                    <div class="element-icon">
                        <i class="fas fa-drum"></i>
                    </div>
                    <h3>Band Baaja</h3>
                    <p>Traditional Indian wedding band playing lively music that sets the celebratory mood for the ceremonies.</p>
                </div>
                <div class="element-item">
                    <div class="element-icon">
                        <i class="fas fa-fire"></i>
                    </div>
                    <h3>Sacred Fire</h3>
                    <p>The holy fire around which the couple takes their seven vows, witnessed by family and friends.</p>
                </div>
                <div class="element-item">
                    <div class="element-icon">
                        <i class="fas fa-hands"></i>
                    </div>
                    <h3>Kanyadaan</h3>
                    <p>The emotional moment when the bride's family gives her away to the groom, symbolizing trust and new beginnings.</p>
                </div>
                <div class="element-item">
                    <div class="element-icon">
                        <i class="fas fa-ring"></i>
                    </div>
                    <h3>Mangalsutra</h3>
                    <p>The sacred necklace tied by the groom around the bride's neck, symbolizing their eternal bond.</p>
                </div>
                <div class="element-item">
                    <div class="element-icon">
                        <i class="fas fa-om"></i>
                    </div>
                    <h3>Vedic Rituals</h3>
                    <p>Ancient Vedic ceremonies and chants that sanctify the marriage and seek blessings from the divine.</p>
                </div>
                <div class="element-item">
                    <div class="element-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Wedding Feast</h3>
                    <p>The lavish traditional meal served to guests, featuring authentic regional delicacies and sweets.</p>
                </div>
                <div class="element-item">
                    <div class="element-icon">
                        <i class="fas fa-gifts"></i>
                    </div>
                    <h3>Vidaai Ceremony</h3>
                    <p>The emotional farewell as the bride leaves her parental home, showered with blessings and rice.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Work Section -->
    <section class="our-work section-padding" id="our-work">
        <div class="container">
            <div class="section-title">
                <h2>Our <span class="red-accent">Work</span></h2>
                <p>A glimpse into the beautiful weddings we've captured</p>
            </div>
            <div class="work-grid">
                <?php while ($row = $ourWork->fetch_assoc()): ?>
                    <div class="work-item" data-wedding="<?php echo htmlspecialchars($row['slug']); ?>">
                        <img src="./Assets/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                        <div class="work-overlay">
                            <div class="work-info">
                                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                <p><?php echo htmlspecialchars($row['location']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="video-section">
        <div class="video-bg">
            <video autoplay muted loop>
                <source src="https://assets.mixkit.co/videos/preview/mixkit-couple-having-a-wedding-ceremony-41349-large.mp4" type="video/mp4">
            </video>
        </div>
        <div class="container">
            <div class="video-content">
                <h2>Capturing Love Stories</h2>
                <div class="play-button">
                    <i class="fas fa-play"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials section-padding" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>Client <span class="red-accent">Testimonials</span></h2>
                <p>Words from our cherished clients</p>
            </div>
            <div class="testimonial-slider">
                <div class="testimonial-slide">
                    <div class="testimonial-text">
                        Mr & Mrs captured our wedding with such artistry and sensitivity. Every image feels like a painting, yet completely authentic to the emotions of the day. They have an incredible ability to be everywhere yet never intrusive.
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Client">
                        </div>
                        <div class="author-info">
                            <h4>Priya & Rajiv Singh</h4>
                            <p>Udaipur Palace Wedding</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Inquiry Section -->
    <section class="inquiry section-padding" id="inquiry">
        <div class="container">
            <div class="section-title">
                <h2>Wedding Photography <span class="red-accent">Inquiry</span></h2>
                <p>Let us capture your special moments with artistry and elegance</p>
            </div>

            <div class="inquiry-message">
                <h3>Thank you so much for reaching out, and big congratulations on your upcoming wedding! 🎉💍</h3>
                <p>We're truly excited that you're considering Mr & Mrs Moments Capture to document your special celebrations. ✨</p>
                <p>To help us understand your plans better and prepare a personalized quotation for you, could you please share the details below:</p>
                <p class="closing">Once we have these details, we'll share a customized package tailored just for you.<br>
                    We can't wait to be part of your love story and capture timeless memories! ❤📸</p>
            </div>

            <div class="inquiry-form">
                <form id="wedding-inquiry-form" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="couple-names">👩‍❤️‍👨 Full Names of the Couple:</label>
                            <input type="text" id="couple-names" name="couple_names" placeholder="Enter full names" required>
                        </div>
                        <div class="form-group">
                            <label for="email">📧 Email Address:</label>
                            <input type="email" id="email" name="email" placeholder="Enter email address" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">📱 Contact Number:</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter contact number" required>
                        </div>
                        <div class="form-group">
                            <label for="coverage">👫 Coverage Needed:</label>
                            <select id="coverage" name="coverage" required>
                                <option value="">Select coverage</option>
                                <option value="both">Both Sides</option>
                                <option value="single">Single Side Only</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="wedding-date">📅 Wedding Date:</label>
                            <input type="date" id="wedding-date" name="wedding_date" required>
                        </div>
                        <div class="form-group">
                            <label for="venue">📍 Wedding Venue/Location:</label>
                            <input type="text" id="venue" name="venue" placeholder="Enter venue/location" required>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Select the ceremonies you'd like us to cover:</label>
                        <div class="event-checkboxes">
                            <div class="event-checkbox">
                                <input type="checkbox" id="haldi-checkbox" name="events[]" value="haldi">
                                <label for="haldi-checkbox">Haldi Ceremony</label>
                            </div>
                            <div class="event-checkbox">
                                <input type="checkbox" id="mehndi-checkbox" name="events[]" value="mehndi">
                                <label for="mehndi-checkbox">Mehndi Ceremony</label>
                            </div>
                            <div class="event-checkbox">
                                <input type="checkbox" id="baraat-checkbox" name="events[]" value="baraat">
                                <label for="baraat-checkbox">Baraat Procession</label>
                            </div>
                            <div class="event-checkbox">
                                <input type="checkbox" id="prewedding-checkbox" name="events[]" value="prewedding">
                                <label for="prewedding-checkbox">Pre-Wedding Shoot</label>
                            </div>
                            <div class="event-checkbox">
                                <input type="checkbox" id="reception-checkbox" name="events[]" value="reception">
                                <label for="reception-checkbox">Reception</label>
                            </div>
                        </div>
                    </div>

                    <!-- Haldi Details -->
                    <div class="event-details" id="haldi-details">
                        <h4>Haldi Ceremony Details</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="haldi-date">Date:</label>
                                <input type="date" id="haldi-date" name="haldi_date">
                            </div>
                            <div class="form-group">
                                <label for="haldi-time">Time:</label>
                                <input type="time" id="haldi-time" name="haldi_time">
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="haldi-location">Location:</label>
                            <input type="text" id="haldi-location" name="haldi_location" placeholder="Enter Haldi ceremony location">
                        </div>
                    </div>

                    <!-- Mehndi Details -->
                    <div class="event-details" id="mehndi-details">
                        <h4>Mehndi Ceremony Details</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="mehndi-date">Date:</label>
                                <input type="date" id="mehndi-date" name="mehndi_date">
                            </div>
                            <div class="form-group">
                                <label for="mehndi-time">Time:</label>
                                <input type="time" id="mehndi-time" name="mehndi_time">
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="mehndi-location">Location:</label>
                            <input type="text" id="mehndi-location" name="mehndi_location" placeholder="Enter Mehndi ceremony location">
                        </div>
                    </div>

                    <!-- Baraat Details -->
                    <div class="event-details" id="baraat-details">
                        <h4>Baraat Procession Details</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="baraat-date">Date:</label>
                                <input type="date" id="baraat-date" name="baraat_date">
                            </div>
                            <div class="form-group">
                                <label for="baraat-time">Time:</label>
                                <input type="time" id="baraat-time" name="baraat_time">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="baraat-start">Starting Location:</label>
                                <input type="text" id="baraat-start" name="baraat_start" placeholder="Starting location">
                            </div>
                            <div class="form-group">
                                <label for="baraat-end">Ending Location:</label>
                                <input type="text" id="baraat-end" name="baraat_end" placeholder="Ending location">
                            </div>
                        </div>
                    </div>

                    <!-- Pre-Wedding Details -->
                    <div class="event-details" id="prewedding-details">
                        <h4>Pre-Wedding Shoot Details</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="prewedding-date">Date:</label>
                                <input type="date" id="prewedding-date" name="prewedding_date">
                            </div>
                            <div class="form-group">
                                <label for="prewedding-time">Time:</label>
                                <input type="time" id="prewedding-time" name="prewedding_time">
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="prewedding-location">Location:</label>
                            <input type="text" id="prewedding-location" name="prewedding_location" placeholder="Enter pre-wedding shoot location">
                        </div>
                        <div class="form-group full-width">
                            <label for="prewedding-duration">Duration:</label>
                            <select id="prewedding-duration" name="prewedding_duration">
                                <option value="">Select duration</option>
                                <option value="2">2 hours</option>
                                <option value="3">3 hours</option>
                                <option value="4">4 hours</option>
                                <option value="full">Full day</option>
                            </select>
                        </div>
                    </div>

                    <!-- Reception Details -->
                    <div class="event-details" id="reception-details">
                        <h4>Reception Details</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="reception-date">Date:</label>
                                <input type="date" id="reception-date" name="reception_date">
                            </div>
                            <div class="form-group">
                                <label for="reception-time">Time:</label>
                                <input type="time" id="reception-time" name="reception_time">
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="reception-location">Location:</label>
                            <input type="text" id="reception-location" name="reception_location" placeholder="Enter reception location">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="albums">📖 Albums & Videos:</label>
                            <select id="albums" name="albums">
                                <option value="">Select option</option>
                                <option value="combined">Combined</option>
                                <option value="separate">Separate</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="budget">💰 Approx. Budget Range:</label>
                            <input type="text" id="budget" name="budget" placeholder="Approximate budget">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="guests">👪 Estimated Guest Gathering (per function):</label>
                        <input type="text" id="guests" name="guests" placeholder="Estimated number of guests">
                    </div>

                    <div class="form-group full-width">
                        <label for="message">Additional Details:</label>
                        <textarea id="message" name="message" placeholder="Any additional information you'd like to share..." rows="4"></textarea>
                    </div>

                    <div class="form-group checkbox-group full-width">
                        <input type="checkbox" id="consent" name="consent" required>
                        <label for="consent">I consent to Mr & Mrs Moments Capture contacting me regarding my wedding photography inquiry</label>
                    </div>

                    <button type="submit" class="submit-btn">SUBMIT INQUIRY <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include('includes/footer.php') ?>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/919040503367?text=Hi%20Mr%20%26%20Mrs%20Moments%20Capture%2C%20I%20would%20like%20to%20inquire%20about%20your%20wedding%20photography%20services" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Portfolio Gallery Pages -->

    <!-- Radha's Wedding Portfolio -->
    <div class="portfolio-gallery" id="radha-portfolio">
        <button class="portfolio-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="portfolio-container">
            <div class="portfolio-header">
                <h2>Radha's Wedding</h2>
                <p>A beautiful celebration of love in the holy city of Mathura</p>
            </div>

            <div class="portfolio-grid">
                <div class="portfolio-item" data-image="./Assets/engagement.jpg">
                    <img src="./Assets/engagement.jpg" alt="Engagement">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Engagement Ceremony</h4>
                            <p>Traditional ring exchange</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/mehendi.jpg">
                    <img src="./Assets/mehendi.jpg" alt="Mehendi">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Mehendi Ceremony</h4>
                            <p>Intricate henna designs</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/haldi.jpg">
                    <img src="./Assets/haldi.jpg" alt="Haldi">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Haldi Ceremony</h4>
                            <p>Vibrant turmeric celebration</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/wedding.avif">
                    <img src="./Assets/wedding.avif" alt="Wedding">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Wedding Ceremony</h4>
                            <p>Sacred rituals and vows</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/reception2.jpg">
                    <img src="./Assets/reception2.jpg" alt="Reception">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Reception</h4>
                            <p>Grand celebration</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/prewedding2.jpg">
                    <img src="./Assets/prewedding2.jpg" alt="Pre-Wedding">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Pre-Wedding Shoot</h4>
                            <p>Romantic moments</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="portfolio-details">
                <h3>Wedding Details</h3>
                <div class="details-grid">
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4>Date</h4>
                        <p>15th November, 2023</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Venue</h4>
                        <p>Krishna Palace, Mathura</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Guests</h4>
                        <p>500+ attendees</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <h4>Photography</h4>
                        <p>Full wedding coverage</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sita's Wedding Portfolio -->
    <div class="portfolio-gallery" id="sita-portfolio">
        <button class="portfolio-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="portfolio-container">
            <div class="portfolio-header">
                <h2>Sita's Wedding</h2>
                <p>A royal celebration in the pink city of Jaipur</p>
            </div>

            <div class="portfolio-grid">
                <div class="portfolio-item" data-image="./Assets/work1.jpg">
                    <img src="./Assets/work1.jpg" alt="Main Image">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Bridal Portraits</h4>
                            <p>Elegant bridal moments</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/engagement.jpg">
                    <img src="./Assets/engagement.jpg" alt="Engagement">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Engagement</h4>
                            <p>Ring exchange ceremony</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/mehendi.jpg">
                    <img src="./Assets/mehendi.jpg" alt="Mehendi">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Mehendi</h4>
                            <p>Traditional henna art</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/haldi.jpg">
                    <img src="./Assets/haldi.jpg" alt="Haldi">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Haldi</h4>
                            <p>Vibrant celebrations</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/wedding.avif">
                    <img src="./Assets/wedding.avif" alt="Wedding">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Wedding</h4>
                            <p>Sacred ceremonies</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/reception2.jpg">
                    <img src="./Assets/reception2.jpg" alt="Reception">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Reception</h4>
                            <p>Grand celebration</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="portfolio-details">
                <h3>Wedding Details</h3>
                <div class="details-grid">
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4>Date</h4>
                        <p>22nd December, 2023</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Venue</h4>
                        <p>Rajwada Palace, Jaipur</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Guests</h4>
                        <p>700+ attendees</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <h4>Photography</h4>
                        <p>Complete wedding story</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Parvati's Wedding Portfolio -->
    <div class="portfolio-gallery" id="parvati-portfolio">
        <button class="portfolio-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="portfolio-container">
            <div class="portfolio-header">
                <h2>Parvati's Wedding</h2>
                <p>A grand celebration in the city of dreams, Mumbai</p>
            </div>

            <div class="portfolio-grid">
                <div class="portfolio-item" data-image="./Assets/work2.png">
                    <img src="./Assets/work2.png" alt="Main Image">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Bridal Portraits</h4>
                            <p>Elegant bridal moments</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/engagement.jpg">
                    <img src="./Assets/engagement.jpg" alt="Engagement">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Engagement</h4>
                            <p>Ring exchange ceremony</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/mehendi.jpg">
                    <img src="./Assets/mehendi.jpg" alt="Mehendi">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Mehendi</h4>
                            <p>Traditional henna art</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/haldi.jpg">
                    <img src="./Assets/haldi.jpg" alt="Haldi">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Haldi</h4>
                            <p>Vibrant celebrations</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/wedding.avif">
                    <img src="./Assets/wedding.avif" alt="Wedding">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Wedding</h4>
                            <p>Sacred ceremonies</p>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-image="./Assets/reception2.jpg">
                    <img src="./Assets/reception2.jpg" alt="Reception">
                    <div class="portfolio-overlay">
                        <div class="portfolio-info">
                            <h4>Reception</h4>
                            <p>Grand celebration</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="portfolio-details">
                <h3>Wedding Details</h3>
                <div class="details-grid">
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4>Date</h4>
                        <p>5th January, 2024</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Venue</h4>
                        <p>Grand Hyatt, Mumbai</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Guests</h4>
                        <p>1000+ attendees</p>
                    </div>
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <h4>Photography</h4>
                        <p>Luxury wedding coverage</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox for individual images -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close">
            <i class="fas fa-times"></i>
        </button>
        <div class="lightbox-content">
            <img src="" alt="" id="lightbox-image">
        </div>
        <div class="lightbox-nav">
            <button class="lightbox-prev">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="lightbox-next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

    <script>
        // ===== HEADER & NAVIGATION =====

        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile Menu Functionality
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        const mobileNav = document.getElementById('mobileNav');
        const mobileNavClose = document.querySelector('.mobile-nav-close');

        if (mobileMenuBtn && mobileNav) {
            mobileMenuBtn.addEventListener('click', function() {
                mobileNav.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            mobileNavClose.addEventListener('click', function() {
                mobileNav.classList.remove('active');
                document.querySelectorAll('.portfolio-gallery').forEach(gallery => {
                    gallery.classList.remove('active');
                });
                document.body.style.overflow = 'auto';
            });

            // Close mobile menu when clicking on a link
            document.querySelectorAll('.mobile-nav-links a').forEach(link => {
                link.addEventListener('click', function() {
                    mobileNav.classList.remove('active');
                    document.querySelectorAll('.portfolio-gallery').forEach(gallery => {
                        gallery.classList.remove('active');
                    });
                    document.body.style.overflow = 'auto';
                });
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });

                    // Close mobile menu if open
                    if (mobileNav && mobileNav.classList.contains('active')) {
                        mobileNav.classList.remove('active');
                        document.body.style.overflow = 'auto';
                    }
                }
            });
        });

        // ===== ANIMATIONS & INTERACTIONS =====

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (entry.target.classList.contains('moment-card')) {
                        entry.target.classList.add('animate');
                    } else if (entry.target.classList.contains('element-item')) {
                        entry.target.classList.add('animate');
                    } else if (entry.target.classList.contains('work-item')) {
                        entry.target.classList.add('animate');
                    } else if (entry.target.classList.contains('testimonial-slide')) {
                        entry.target.classList.add('animate');
                    } else if (entry.target.classList.contains('inquiry-message')) {
                        entry.target.classList.add('animate');
                    }
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.moment-card, .element-item, .work-item, .testimonial-slide, .inquiry-message').forEach(el => {
            observer.observe(el);
        });

        // Read More functionality for cards
        document.querySelectorAll('.read-more-btn').forEach(button => {
            button.addEventListener('click', function() {
                const features = this.previousElementSibling;
                features.classList.toggle('expanded');
                this.classList.toggle('expanded');

                if (this.classList.contains('expanded')) {
                    this.innerHTML = 'READ LESS <i class="fas fa-chevron-up"></i>';
                } else {
                    this.innerHTML = 'READ MORE <i class="fas fa-chevron-down"></i>';
                }
            });
        });

        // Enhanced hover effects for cards
        document.querySelectorAll('.moment-card, .element-item, .work-item').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = this.classList.contains('moment-card') ?
                    'translateY(-15px) scale(1.02)' :
                    'translateY(-10px) scale(1.03)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = this.classList.contains('moment-card') ?
                    'translateY(0) scale(1)' :
                    'translateY(0) scale(1)';
            });
        });

        // ===== FORM HANDLING =====

        // Event selection functionality
        document.querySelectorAll('input[name="events"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const eventId = this.value;
                const detailsSection = document.getElementById(`${eventId}-details`);

                if (this.checked) {
                    detailsSection.classList.add('active');
                } else {
                    detailsSection.classList.remove('active');
                }
            });
        });

        // Form validation enhancements
        document.querySelectorAll('.form-group input, .form-group select, .form-group textarea').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() !== '') {
                    this.classList.add('has-value');
                } else {
                    this.classList.remove('has-value');
                }
            });
        });

        // Form submission handling - WhatsApp Integration
        const inquiryForm = document.getElementById('wedding-inquiry-form');
        if (inquiryForm) {
            inquiryForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // send form data to PHP first
                const formData = new FormData(this);
                fetch('handler/submit_inquiry.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.text())
                    .then(result => {
                        console.log(result); // optional: check PHP output in console

                        // after saving, open WhatsApp
                        const whatsappMessage = createWhatsAppMessage(); // (we’ll reuse your existing message builder)
                        window.open(`https://wa.me/919040503367?text=${whatsappMessage}`, '_blank');

                        alert('Inquiry submitted successfully!');
                        this.reset();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Something went wrong. Please try again.');
                    });
            });
        }

        // ===== MEDIA CONTROLS =====

        // Video play button functionality
        const playButton = document.querySelector('.play-button');
        if (playButton) {
            playButton.addEventListener('click', function() {
                const video = document.querySelector('.video-bg video');
                if (video) {
                    if (video.paused) {
                        video.play();
                        this.innerHTML = '<i class="fas fa-pause"></i>';
                    } else {
                        video.pause();
                        this.innerHTML = '<i class="fas fa-play"></i>';
                    }
                }
            });
        }

        // Auto-play hero video
        document.addEventListener('DOMContentLoaded', function() {
            const heroVideo = document.querySelector('.hero-video');
            if (heroVideo) {
                heroVideo.play().catch(error => {
                    console.log('Auto-play prevented:', error);
                });
            }
        });

        // ===== PORTFOLIO GALLERY FUNCTIONALITY =====

        // Portfolio Gallery Functionality
        document.querySelectorAll('.work-item').forEach(item => {
            item.addEventListener('click', function() {
                const weddingId = this.getAttribute('data-wedding');
                const portfolio = document.getElementById(`${weddingId}-portfolio`);
                if (portfolio) {
                    portfolio.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }
            });
        });

        // Close portfolio galleries
        document.querySelectorAll('.portfolio-close').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.portfolio-gallery').classList.remove('active');
                document.body.style.overflow = 'auto';
            });
        });

        // Close portfolio when clicking outside content
        document.querySelectorAll('.portfolio-gallery').forEach(gallery => {
            gallery.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
        });

        // Lightbox functionality
        let currentImages = [];
        let currentIndex = 0;

        document.querySelectorAll('.portfolio-item').forEach(item => {
            item.addEventListener('click', function() {
                const portfolio = this.closest('.portfolio-gallery');
                if (portfolio) {
                    const images = Array.from(portfolio.querySelectorAll('.portfolio-item'));
                    currentImages = images.map(img => img.getAttribute('data-image'));
                    currentIndex = images.indexOf(this);

                    openLightbox(currentImages[currentIndex]);
                }
            });
        });

        function openLightbox(src) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImage = document.getElementById('lightbox-image');

            if (lightbox && lightboxImage) {
                lightboxImage.src = src;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            if (lightbox) {
                lightbox.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        }

        function navigateLightbox(direction) {
            if (direction === 'next') {
                currentIndex = (currentIndex + 1) % currentImages.length;
            } else {
                currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
            }

            const lightboxImage = document.getElementById('lightbox-image');
            if (lightboxImage) {
                lightboxImage.src = currentImages[currentIndex];
            }
        }

        // Lightbox event listeners
        const lightboxClose = document.querySelector('.lightbox-close');
        const lightboxPrev = document.querySelector('.lightbox-prev');
        const lightboxNext = document.querySelector('.lightbox-next');

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }
        if (lightboxPrev) {
            lightboxPrev.addEventListener('click', () => navigateLightbox('prev'));
        }
        if (lightboxNext) {
            lightboxNext.addEventListener('click', () => navigateLightbox('next'));
        }

        // Close lightbox when clicking outside image
        const lightbox = document.getElementById('lightbox');
        if (lightbox) {
            lightbox.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeLightbox();
                }
            });
        }

        // Keyboard navigation for lightbox
        document.addEventListener('keydown', function(e) {
            const lightbox = document.getElementById('lightbox');
            if (lightbox && lightbox.classList.contains('active')) {
                if (e.key === 'Escape') {
                    closeLightbox();
                } else if (e.key === 'ArrowRight') {
                    navigateLightbox('next');
                } else if (e.key === 'ArrowLeft') {
                    navigateLightbox('prev');
                }
            }
        });

        // ===== SWIPER SLIDER =====

        // Initialize Swiper for mobile slider
        const initSwiper = () => {
            const swiperElement = document.querySelector('.swiper');
            if (!swiperElement) return;

            if (window.innerWidth <= 768) {
                // Check if Swiper is already initialized
                if (swiperElement.swiper) {
                    return;
                }

                const swiper = new Swiper('.swiper', {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 1,
                            spaceBetween: 20,
                        },
                        768: {
                            slidesPerView: 2,
                            spaceBetween: 30,
                        },
                    },
                });
            } else {
                // Destroy Swiper if it exists and we're on desktop
                if (swiperElement.swiper) {
                    swiperElement.swiper.destroy(true, true);
                }
            }
        };

        // Initialize Swiper on load and resize
        window.addEventListener('load', initSwiper);
        window.addEventListener('resize', initSwiper);

        // ===== PERFORMANCE OPTIMIZATIONS =====

        // Performance optimization: Debounce resize events
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(initSwiper, 250);
        });

        // Preload important images
        function preloadImages() {
            const images = [
                './Assets/engagement.jpg',
                './Assets/prewedding2.jpg',
                './Assets/mehendi.jpg',
                './Assets/haldi.jpg',
                './Assets/wedding.avif',
                './Assets/reception2.jpg',
                './Assets/mehendi2.png',
                './Assets/work1.jpg',
                './Assets/work2.png'
            ];

            images.forEach(src => {
                const img = new Image();
                img.src = src;
            });
        }

        // Call preload on load
        window.addEventListener('load', preloadImages);

        // Image lazy loading
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        // Observe lazy images
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });

        // Enhanced error handling for images
        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('error', function() {
                this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgdmlld0JveD0iMCAwIDQwMCA0MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjMkEyQTJBIi8+CjxwYXRoIGQ9Ik0yMDAgMTIwQzE2Mi44MTkgMTIwIDEzMiAxNTAuODE5IDEzMiAxODhDMTMyIDIyNS4xODEgMTYyLjgxOSAyNTYgMjAwIDI1NkMyMzcuMTgxIDI1NiAyNjggMjI1LjE4MSAyNjggMTg4QzI2OCAxNTAuODE5IDIzNy4xODEgMTIwIDIwMCAxMjBaTTI0MCAyODBIMTYwVjM2MEgyNDBWMjgwWiIgZmlsbD0iI0Q0QUYzNyIvPgo8L3N2Zz4K';
                this.alt = 'Image not available';
            });
        });

        // ===== UX ENHANCEMENTS =====

        // Back to top button functionality
        const backToTop = document.createElement('button');
        backToTop.innerHTML = '<i class="fas fa-chevron-up"></i>';
        backToTop.className = 'back-to-top';
        backToTop.style.cssText = `
    position: fixed;
    bottom: 80px;
    right: 25px;
    width: 50px;
    height: 50px;
    background: var(--gold);
    color: var(--primary);
    border: none;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 99;
    box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
`;

        document.body.appendChild(backToTop);

        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTop.style.opacity = '1';
                backToTop.style.visibility = 'visible';
            } else {
                backToTop.style.opacity = '0';
                backToTop.style.visibility = 'hidden';
            }
        });

        // Parallax effect for hero section
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero');
            const heroContent = document.querySelector('.hero-content');

            if (hero && heroContent) {
                hero.style.transform = `translateY(${scrolled * 0.5}px)`;
                heroContent.style.transform = `translateY(${scrolled * 0.3}px)`;
            }
        });

        // ===== INITIALIZATION =====

        // Initialize all functionality when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Mr & Mrs Moments Capture - Website initialized');

            // Initialize any additional functionality here
            initSwiper();
        });

        // Counter animation for statistics (if added later)
        function animateCounter(element, target, duration = 2000) {
            let start = 0;
            const increment = target / (duration / 16);
            const timer = setInterval(() => {
                start += increment;
                if (start >= target) {
                    element.textContent = target + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(start) + '+';
                }
            }, 16);
        }

        // Intersection Observer for counters (if counters are added)
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = entry.target.querySelectorAll('[data-count]');
                    counters.forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-count'));
                        animateCounter(counter, target);
                    });
                    counterObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        });

        // Observe counter section if it exists
        const counterSection = document.querySelector('.counters-section');
        if (counterSection) {
            counterObserver.observe(counterSection);
        }
    </script>
</body>

</html>