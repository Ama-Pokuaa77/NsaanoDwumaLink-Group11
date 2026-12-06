<?php
require_once __DIR__ . '/../includes/auth.php';

// Temporary sample profile data
$worker = [
    'name' => 'Kwame Mensah',
    'trade' => 'Professional Plumber',
    'location' => 'Madina, Accra',
    'rating' => '4.8',
    'reviews' => 24,
    'experience' => '6 years',
    'phone' => 'Not yet provided',
    'about' => 'I am an experienced plumber providing reliable residential and commercial plumbing services. I focus on quality workmanship, timely service and customer satisfaction.',
];

$services = [
    ['name' => 'Pipe installation', 'price' => 250],
    ['name' => 'Leak repairs', 'price' => 150],
    ['name' => 'Bathroom plumbing', 'price' => 300],
    ['name' => 'Tap and sink repairs', 'price' => 100],
];

$reviews = [
    ['name' => 'Ama O.', 'rating' => 5, 'comment' => 'Very professional and completed the work on time.'],
    ['name' => 'Kofi B.', 'rating' => 4, 'comment' => 'Good service and reasonable pricing.'],
    ['name' => 'Abena M.', 'rating' => 5, 'comment' => 'Excellent workmanship. I would recommend him.'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($worker['name']); ?> | NsaanoDwumaLink</title>

    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/worker-profile.css">
</head>

<body>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<main class="profile-page">

    <a href="directory.php" class="back-link">← Back to artisans</a>

    <!-- Profile header -->
    <section class="profile-header card">
        <div class="profile-avatar">KM</div>

        <div class="profile-main">
            <span class="eyebrow">ARTISAN PROFILE</span>
            <h1><?php echo e($worker['name']); ?></h1>
            <p class="profile-trade"><?php echo e($worker['trade']); ?></p>
            <p class="profile-location">📍 <?php echo e($worker['location']); ?></p>

            <div class="profile-rating">
                ★ <?php echo e($worker['rating']); ?>
                <span>(<?php echo e($worker['reviews']); ?> reviews)</span>
            </div>
        </div>

        <div class="profile-actions">
            <a href="#services" class="btn btn-primary">View Services</a>
            <a href="#contact" class="btn btn-outline">Contact Artisan</a>
        </div>
    </section>

    <div class="profile-layout">

        <div class="profile-main-content">

            <!-- About -->
            <section class="profile-section card">
                <h2>About Me</h2>
                <p><?php echo e($worker['about']); ?></p>

                <div class="experience">
                    <strong>Experience</strong>
                    <span><?php echo e($worker['experience']); ?></span>
                </div>
            </section>

            <!-- Services -->
            <section class="profile-section card" id="services">
                <h2>Services and Pricing</h2>
                <p class="section-description">
                    Services offered and their indicative starting prices.
                </p>

                <div class="service-list">
                    <?php foreach ($services as $service): ?>
                        <div class="service-item">
                            <span><?php echo e($service['name']); ?></span>
                            <strong>
                                From GHS <?php echo e($service['price']); ?>
                            </strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Portfolio -->
            <section class="profile-section card">
                <h2>Portfolio</h2>
                <p class="section-description">
                    Examples of previous projects will appear here.
                </p>

                <div class="portfolio-grid">
                    <div class="portfolio-placeholder">Project 1</div>
                    <div class="portfolio-placeholder">Project 2</div>
                    <div class="portfolio-placeholder">Project 3</div>
                </div>
            </section>

            <!-- Reviews -->
            <section class="profile-section card" id="reviews">
                <h2>Customer Reviews</h2>

                <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-heading">
                            <strong><?php echo e($review['name']); ?></strong>
                            <span>
                                <?php echo str_repeat('★', $review['rating']); ?>
                            </span>
                        </div>

                        <p><?php echo e($review['comment']); ?></p>
                    </div>
                <?php endforeach; ?>
            </section>

        </div>

        <!-- Sidebar -->
        <aside class="profile-sidebar">

            <section class="card availability-card">
                <h2>Availability</h2>
                <span class="availability-status">Availability to be confirmed</span>
                <p>Contact the artisan to confirm a suitable appointment.</p>
            </section>

            <section class="card contact-card" id="contact">
                <h2>Interested in this artisan?</h2>
                <p>Get in touch to discuss your project and request a quote.</p>
                <button class="btn btn-primary" type="button"
                    onclick="alert('Contact details will be available when connected to the backend.')">
                    Contact Artisan
                </button>
            </section>

        </aside>

    </div>

</main>

<footer class="profile-footer">
    <p>&copy; <?php echo date('Y'); ?> NsaanoDwumaLink. All rights reserved.</p>
</footer>

</body>
</html>