<?php
include 'session_init.php';
// Database connection
include 'db_connection.php';

// Fetch packages from the database
$sql = "SELECT package_id, name, location, description, distance_km, base_price FROM Packages";
$result = $conn->query($sql);

if (!$result) {
    die("Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Wanderlust — Discover Your Next Adventure</title>
</head>
<body>
    <header>
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-compass"></i></div>
                Wander<span>lust</span>
            </a>
            <nav class="nav-links">
                <a href="index.php" class="nav-link active">Packages</a>
                <a href="login.php" class="btn-admin">Admin Portal</a>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <span class="hero-badge">Explore the World</span>
            <h1>Discover Your <span>Next Adventure</span></h1>
            <p>Curated travel packages designed for those who seek extraordinary experiences and unforgettable memories.</p>
        </div>
    </section>

    <main class="container">
        <div class="section-header">
            <div class="section-title">
                <h2>Featured Packages</h2>
                <p>Handpicked destinations just for you</p>
            </div>
        </div>

        <div class="card-grid">
            <?php while ($row = $result->fetch_assoc()) { 
                $icon = 'fas fa-mountain-sun';
                if(strpos($row['name'], 'Beach') !== false) $icon = 'fas fa-umbrella-beach';
                if(strpos($row['name'], 'City') !== false) $icon = 'fas fa-city';
                if(strpos($row['name'], 'Wildlife') !== false) $icon = 'fas fa-hippo';
                if(strpos($row['name'], 'Cultural') !== false) $icon = 'fas fa-landmark';
            ?>
                <div class="card">
                    <div class="card-img-placeholder">
                        <i class="<?php echo $icon; ?>"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-meta">
                            <span class="card-location">
                                <i class="fas fa-location-dot"></i>
                                <?php echo htmlspecialchars($row['location']); ?>
                            </span>
                            <span class="card-price-tag">₹<?php echo number_format($row['base_price'], 0); ?></span>
                        </div>
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        
                        <div class="card-footer">
                            <div class="card-stat">
                                <i class="fas fa-route"></i>
                                <?php echo htmlspecialchars($row['distance_km']); ?> km
                            </div>
                            <a href="booking_step1.php?package_id=<?php echo $row['package_id']; ?>" class="btn-book">Book Now</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </main>

    <footer style="background: var(--primary); color: white; padding: 4rem 0; margin-top: 4rem;">
        <div class="container" style="text-align: center;">
            <a href="index.php" class="logo" style="color: white; justify-content: center; margin-bottom: 1.5rem;">
                <div class="logo-icon"><i class="fas fa-compass"></i></div>
                Wander<span>lust</span>
            </a>
            <p style="opacity: 0.6; font-size: 0.9rem;">&copy; 2026 Wanderlust Travel Systems. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
