<?php
// booking_step1.php
include 'session_init.php';

// Include database connection
include 'db_connection.php';

// Fetch package_id from URL
$package_id = isset($_GET['package_id']) ? intval($_GET['package_id']) : 0;

// Fetch package details from the database
$query = "SELECT * FROM Packages WHERE package_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $package_id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

if (!$package) {
    die("Package not found.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $people_count = intval($_POST['people_count']);
    $transport_type = $_POST['transport_type'];
    $distance = $package['distance_km'];

    // Validate transport rules
    $error_message = '';
    if ($transport_type == 'Bike' && ($people_count < 1 || $people_count > 2 || $distance > 300)) {
        $error_message = "Invalid selection for Bike.";
    } elseif ($transport_type == 'Car' && ($people_count < 1 || $people_count > 4 || $distance > 300)) {
        $error_message = "Invalid selection for Car.";
    } elseif ($transport_type == 'Bus' && ($people_count <= 5 || $distance > 300)) {
        $error_message = "Invalid selection for Bus.";
    } elseif ($transport_type == 'Airplane' && $people_count < 1) {
        $error_message = "Invalid selection for Airplane.";
    } elseif ($distance > 300 && $transport_type != 'Airplane') {
        $error_message = "Only Airplane is allowed for distances greater than 300 km.";
    }

    // If validation passes, redirect to booking_step2.php
    if (empty($error_message)) {
        $_SESSION['package_id'] = $package_id;
        $_SESSION['people_count'] = $people_count;
        $_SESSION['transport_type'] = $transport_type;
        header("Location: booking_step2.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Configure Your Trip — Wanderlust</title>
</head>
<body>
    <header>
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-compass"></i></div>
                Wander<span>lust</span>
            </a>
            <nav class="nav-links">
                <a href="index.php" class="nav-link">Cancel Booking</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="booking-steps">
            <div class="step-indicator">
                <div class="step active">
                    <div class="step-num">1</div>
                    <span class="step-label">Transport</span>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <span class="step-label">Details</span>
                </div>
            </div>

            <div class="booking-card">
                <h2 class="booking-title">
                    <i class="fas fa-sliders"></i>
                    Configure Your Trip
                </h2>

                <div style="background: var(--bg-alt); padding: 1.5rem; border-radius: var(--radius-md); margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: var(--brand); text-transform: uppercase;"><?php echo htmlspecialchars($package['location']); ?></div>
                        <div style="font-size: 1.25rem; font-weight: 800;"><?php echo htmlspecialchars($package['name']); ?></div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">Base Price</div>
                        <div style="font-size: 1.25rem; font-weight: 800; color: var(--primary);">₹<?php echo number_format($package['base_price'], 0); ?></div>
                    </div>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div style="background: #fef2f2; border: 1px solid #fee2e2; color: var(--danger); padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem; font-weight: 600; font-size: 0.9rem;">
                        <i class="fas fa-circle-exclamation" style="margin-right: 0.5rem;"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="people_count">Number of Travelers</label>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <input type="range" id="people_range" min="1" max="10" value="1" style="flex-grow: 1; accent-color: var(--brand);">
                            <input type="number" id="people_count" name="people_count" value="1" min="1" max="50" class="form-input" style="width: 80px; text-align: center; font-weight: 800;">
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 2.5rem;">
                        <label>Select Transport Mode</label>
                        <div class="transport-grid">
                            <label class="transport-option">
                                <input type="radio" name="transport_type" value="Bike" required style="display:none;">
                                <div class="transport-card">
                                    <span class="transport-icon">🏍️</span>
                                    <span class="transport-name">Bike</span>
                                </div>
                            </label>
                            <label class="transport-option">
                                <input type="radio" name="transport_type" value="Car" style="display:none;">
                                <div class="transport-card">
                                    <span class="transport-icon">🚗</span>
                                    <span class="transport-name">Car</span>
                                </div>
                            </label>
                            <label class="transport-option">
                                <input type="radio" name="transport_type" value="Bus" style="display:none;">
                                <div class="transport-card">
                                    <span class="transport-icon">🚌</span>
                                    <span class="transport-name">Bus</span>
                                </div>
                            </label>
                            <label class="transport-option">
                                <input type="radio" name="transport_type" value="Airplane" style="display:none;">
                                <div class="transport-card">
                                    <span class="transport-icon">✈️</span>
                                    <span class="transport-name">Flight</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div style="margin-top: 4rem; display: flex; gap: 1rem;">
                        <a href="index.php" class="btn-ghost" style="flex: 1; text-align: center;">Back</a>
                        <button type="submit" class="btn-primary" style="flex: 2;">Continue to Details</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const range = document.getElementById('people_range');
        const input = document.getElementById('people_count');
        
        range.addEventListener('input', () => {
            input.value = range.value;
        });
        
        input.addEventListener('input', () => {
            range.value = input.value;
        });

        // Transport selection visual
        const cards = document.querySelectorAll('.transport-card');
        const radios = document.querySelectorAll('input[name="transport_type"]');
        
        radios.forEach((radio, idx) => {
            radio.addEventListener('change', () => {
                cards.forEach(c => c.classList.remove('selected'));
                if(radio.checked) cards[idx].classList.add('selected');
            });
        });
    </script>
</body>
</html>
