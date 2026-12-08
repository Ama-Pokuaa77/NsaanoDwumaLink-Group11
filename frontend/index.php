<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NsaanoDwumaLink | Find Skilled Artisans</title>

    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/home.css">
</head>

<body>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<main>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">YOUR TRUSTED SKILLS MARKETPLACE</span>

            <h1>Find the right artisan for your next project.</h1>

            <p>
                Connect with skilled and trusted professionals in your
                neighbourhood. From plumbing to carpentry, find the help
                you need.
            </p>

            <form class="hero-search" action="customer/directory.php" method="GET">
                <input
                    type="text"
                    name="search"
                    placeholder="What service are you looking for?"
                    aria-label="Search for a service"
                >
                <button type="submit" class="btn btn-primary">
                    Find an Artisan
                </button>
            </form>

            <p class="hero-note">
                Discover skilled professionals around you.
            </p>
        </div>
    </section>

    <!-- Popular Trades -->
    <section class="section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">EXPLORE SERVICES</span>
                <h2>Popular Trades</h2>
                <p>Find professionals for your everyday needs.</p>
            </div>
        </div>

        <div class="trade-grid">
            <div class="trade-card">
                <span class="trade-icon">🔧</span>
                <h3>Plumbing</h3>
                <p>Repairs and installations</p>
            </div>

            <div class="trade-card">
                <span class="trade-icon">⚡</span>
                <h3>Electrical</h3>
                <p>Electrical repairs and wiring</p>
            </div>

            <div class="trade-card">
                <span class="trade-icon">🪚</span>
                <h3>Carpentry</h3>
                <p>Furniture and woodwork</p>
            </div>

            <div class="trade-card">
                <span class="trade-icon">🎨</span>
                <h3>Painting</h3>
                <p>Interior and exterior painting</p>
            </div>
        </div>
    </section>

    <!-- Featured Artisans -->
    <section class="section featured-section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">MEET OUR PROFESSIONALS</span>
                <h2>Featured Artisans</h2>
                <p>Discover some of the skilled professionals on our platform.</p>
            </div>

            <a href="customer/directory.php" class="text-link">
                View all artisans →
            </a>
        </div>

        <div class="artisan-grid">

            <article class="card artisan-card">
                <div class="artisan-placeholder">KM</div>
                <h3 class="card-title">Kwame Mensah</h3>
                <p class="artisan-trade">Professional Plumber</p>
                <p class="artisan-location">Accra, Ghana</p>
                <a href="customer/directory.php" class="btn btn-outline">
                    View Profile
                </a>
            </article>

            <article class="card artisan-card">
                <div class="artisan-placeholder">KA</div>
                <h3 class="card-title">Kofi Asare</h3>
                <p class="artisan-trade">Electrician</p>
                <p class="artisan-location">Tema, Ghana</p>
                <a href="customer/directory.php" class="btn btn-outline">
                    View Profile
                </a>
            </article>

            <article class="card artisan-card">
                <div class="artisan-placeholder">AM</div>
                <h3 class="card-title">Ama Mensima</h3>
                <p class="artisan-trade">Professional Painter</p>
                <p class="artisan-location">Madina, Ghana</p>
                <a href="customer/directory.php" class="btn btn-outline">
                    View Profile
                </a>
            </article>

        </div>
    </section>

    <!-- How It Works -->
    <section class="section how-section">
        <div class="section-heading centered">
            <span class="eyebrow">SIMPLE AND CONVENIENT</span>
            <h2>How It Works</h2>
            <p>Getting the help you need is just a few steps away.</p>
        </div>

        <div class="steps-grid">
            <div class="step">
                <span class="step-number">01</span>
                <h3>Search</h3>
                <p>Search for the service or artisan you need.</p>
            </div>

            <div class="step">
                <span class="step-number">02</span>
                <h3>Compare</h3>
                <p>Explore profiles and compare available professionals.</p>
            </div>

            <div class="step">
                <span class="step-number">03</span>
                <h3>Connect</h3>
                <p>Choose an artisan and get in touch.</p>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <h2>Are you a skilled artisan?</h2>
        <p>Join NsaanoDwumaLink and connect with customers looking for your skills.</p>
        <a href="register.php" class="btn btn-secondary">Join as an Artisan</a>
    </section>

</main>

<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> NsaanoDwumaLink. All rights reserved.</p>
    <p>Connecting skilled artisans with the people who need them.</p>
</footer>

</body>
</html>
