<?php
require_once __DIR__ . '/../includes/auth.php';

// Temporary sample of artisan data.
// Dont forget to replace with database records when the database structure is confirmed.
$artisans = [
    [
        'name' => 'Kwame Mensah',
        'trade' => 'Plumbing',
        'location' => 'Madina',
        'price' => 150,
        'rating' => 4.8,
        'initials' => 'KM',
        'description' => 'Experienced plumber offering repairs and installations.'
    ],
    [
        'name' => 'Kofi Asare',
        'trade' => 'Electrical',
        'location' => 'Tema',
        'price' => 200,
        'rating' => 4.6,
        'initials' => 'KA',
        'description' => 'Electrical wiring, maintenance and household repairs.'
    ],
    [
        'name' => 'Ama Mensima',
        'trade' => 'Painting',
        'location' => 'Accra',
        'price' => 120,
        'rating' => 4.9,
        'initials' => 'AM',
        'description' => 'Interior and exterior painting services.'
    ],
    [
        'name' => 'Yaw Boateng',
        'trade' => 'Carpentry',
        'location' => 'Madina',
        'price' => 250,
        'rating' => 4.7,
        'initials' => 'YB',
        'description' => 'Custom furniture, cabinets and woodwork.'
    ],
    [
        'name' => 'Abena Owusu',
        'trade' => 'Plumbing',
        'location' => 'Tema',
        'price' => 180,
        'rating' => 4.5,
        'initials' => 'AO',
        'description' => 'Residential plumbing and pipe installations.'
    ],
    [
        'name' => 'Kojo Appiah',
        'trade' => 'Electrical',
        'location' => 'Accra',
        'price' => 170,
        'rating' => 4.4,
        'initials' => 'KO',
        'description' => 'Electrical maintenance and troubleshooting.'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Find Artisans | NsaanoDwumaLink</title>

    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/directory.css">
</head>

<body>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<main class="directory-page">

    <section class="directory-heading">
        <span class="eyebrow">FIND THE RIGHT PROFESSIONAL</span>
        <h1>Find Skilled Artisans</h1>
        <p>Discover trusted professionals in your neighbourhood.</p>
    </section>

    <!-- Search and filters -->
    <section class="filter-panel">

        <div class="search-field">
            <label for="searchInput">Search artisans</label>
            <input
                type="search"
                id="searchInput"
                class="form-input"
                placeholder="Search by name or service..."
            >
        </div>

        <div class="filter-grid">

            <div>
                <label for="tradeFilter">Trade</label>
                <select id="tradeFilter" class="form-input">
                    <option value="">All trades</option>
                    <option value="Plumbing">Plumbing</option>
                    <option value="Electrical">Electrical</option>
                    <option value="Carpentry">Carpentry</option>
                    <option value="Painting">Painting</option>
                </select>
            </div>

            <div>
                <label for="locationFilter">Neighbourhood</label>
                <select id="locationFilter" class="form-input">
                    <option value="">All neighbourhoods</option>
                    <option value="Accra">Accra</option>
                    <option value="Madina">Madina</option>
                    <option value="Tema">Tema</option>
                </select>
            </div>

            <div>
                <label for="priceFilter">Maximum price (GHS)</label>
                <input
                    type="number"
                    id="priceFilter"
                    class="form-input"
                    min="0"
                    placeholder="e.g. 200"
                >
            </div>

            <div>
                <label for="sortFilter">Sort by</label>
                <select id="sortFilter" class="form-input">
                    <option value="default">Recommended</option>
                    <option value="low">Price: Low to High</option>
                    <option value="high">Price: High to Low</option>
                    <option value="rating">Highest Rated</option>
                </select>
            </div>

        </div>

        <button type="button" id="resetFilters" class="btn btn-outline">
            Clear Filters
        </button>

    </section>

    <!-- Artisan results -->
    <section class="directory-results">

        <div class="results-heading">
            <h2>Available Artisans</h2>
            <p id="resultsCount">
                Showing <?php echo count($artisans); ?> artisans
            </p>
        </div>

        <div class="artisan-directory-grid" id="artisanGrid">

            <?php foreach ($artisans as $artisan): ?>

                <article
                    class="card directory-card"
                    data-name="<?php echo e(strtolower($artisan['name'])); ?>"
                    data-description="<?php echo e(strtolower($artisan['description'])); ?>"
                    data-trade="<?php echo e($artisan['trade']); ?>"
                    data-location="<?php echo e($artisan['location']); ?>"
                    data-price="<?php echo e($artisan['price']); ?>"
                    data-rating="<?php echo e($artisan['rating']); ?>"
                >

                    <div class="directory-card-top">
                        <div class="artisan-avatar">
                            <?php echo e($artisan['initials']); ?>
                        </div>

                        <span class="rating">
                            ★ <?php echo e($artisan['rating']); ?>
                        </span>
                    </div>

                    <h3 class="card-title">
                        <?php echo e($artisan['name']); ?>
                    </h3>

                    <p class="artisan-trade">
                        <?php echo e($artisan['trade']); ?>
                    </p>

                    <p class="artisan-description">
                        <?php echo e($artisan['description']); ?>
                    </p>

                    <div class="artisan-details">
                        <span>📍 <?php echo e($artisan['location']); ?></span>
                        <strong>
                            GHS <?php echo e($artisan['price']); ?>
                        </strong>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <div id="noResults" class="no-results" hidden>
            <h3>No artisans found</h3>
            <p>Try changing your search or filter selections.</p>
        </div>

    </section>

</main>

<script>
const searchInput = document.getElementById('searchInput');
const tradeFilter = document.getElementById('tradeFilter');
const locationFilter = document.getElementById('locationFilter');
const priceFilter = document.getElementById('priceFilter');
const sortFilter = document.getElementById('sortFilter');
const resetButton = document.getElementById('resetFilters');

const artisanGrid = document.getElementById('artisanGrid');
const resultsCount = document.getElementById('resultsCount');
const noResults = document.getElementById('noResults');

const cards = Array.from(
    artisanGrid.querySelectorAll('.directory-card')
);

function filterArtisans() {
    const search = searchInput.value.trim().toLowerCase();
    const trade = tradeFilter.value;
    const location = locationFilter.value;
    const maxPrice = priceFilter.value;

    let visibleCards = cards.filter(card => {
        const name = card.dataset.name;
        const artisanTrade = card.dataset.trade;
        const description = card.dataset.description;
        const artisanLocation = card.dataset.location;
        const price = Number(card.dataset.price);

        const matchesSearch =
            name.includes(search) ||
            artisanTrade.toLowerCase().includes(search) ||
            description.includes(search);

        const matchesTrade =
            !trade || artisanTrade === trade;

        const matchesLocation =
            !location || artisanLocation === location;

        const matchesPrice =
            maxPrice === '' || price <= Number(maxPrice);

        return matchesSearch &&
               matchesTrade &&
               matchesLocation &&
               matchesPrice;
    });

    const sort = sortFilter.value;

    if (sort === 'low') {
        visibleCards.sort((a, b) =>
            Number(a.dataset.price) - Number(b.dataset.price)
        );
    } else if (sort === 'high') {
        visibleCards.sort((a, b) =>
            Number(b.dataset.price) - Number(a.dataset.price)
        );
    } else if (sort === 'rating') {
        visibleCards.sort((a, b) =>
            Number(b.dataset.rating) - Number(a.dataset.rating)
        );
    }

    artisanGrid.innerHTML = '';

    visibleCards.forEach(card => {
        artisanGrid.appendChild(card);
    });

    cards.forEach(card => {
        card.hidden = !visibleCards.includes(card);
    });

    resultsCount.textContent =
        `Showing ${visibleCards.length} artisans`;

    noResults.hidden = visibleCards.length !== 0;
}

searchInput.addEventListener('input', filterArtisans);
tradeFilter.addEventListener('change', filterArtisans);
locationFilter.addEventListener('change', filterArtisans);
priceFilter.addEventListener('input', filterArtisans);
sortFilter.addEventListener('change', filterArtisans);

resetButton.addEventListener('click', () => {
    searchInput.value = '';
    tradeFilter.value = '';
    locationFilter.value = '';
    priceFilter.value = '';
    sortFilter.value = 'default';

    filterArtisans();
});

</script>

</body>
</html>