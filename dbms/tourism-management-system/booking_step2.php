<?php
include 'session_init.php';

// Database connection
include 'db_connection.php';

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve package_id and people_count from session
if (!isset($_SESSION['package_id']) || !isset($_SESSION['people_count'])) {
    header("Location: index.php");
    exit();
}

$package_id = $_SESSION['package_id'];
$people_count = $_SESSION['people_count'];

// Fetch package details
$sql = "SELECT * FROM Packages WHERE package_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $package_id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

if (!$package) {
    die("Package not found.");
}

$total_cost = $package['base_price'] * $people_count;

$booking_success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect personal details
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $travel_date = $_POST['travel_date'];

    // Insert booking into database
    $insert_sql = "INSERT INTO Bookings (package_id, people_count, transport_type, total_cost, first_name, last_name, email, mobile, address, travel_date, booking_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";
    $transport_type = $_SESSION['transport_type'];
    
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("iissssssss", $package_id, $people_count, $transport_type, $total_cost, $first_name, $last_name, $email, $mobile, $address, $travel_date);
    
    if ($insert_stmt->execute()) {
        $booking_success = true;
    } else {
        $error_message = "Error in booking: " . $conn->error;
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
    <title>Traveler Details — Wanderlust</title>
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
        <?php if ($booking_success): ?>
            <div style="max-width: 600px; margin: 6rem auto; text-align: center; background: white; padding: 4rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-xl);">
                <div style="width: 80px; height: 80px; background: #ecfdf5; color: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 2rem;">
                    <i class="fas fa-check"></i>
                </div>
                <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 1rem;">Booking Confirmed!</h2>
                <p style="color: var(--text-muted); margin-bottom: 3rem;">Pack your bags! We've sent the itinerary and details to your email address.</p>
                
                <div style="background: var(--bg-alt); padding: 2rem; border-radius: var(--radius-md); margin-bottom: 3rem; text-align: left;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span style="font-weight: 600; color: var(--text-muted);">Package</span>
                        <span style="font-weight: 700;"><?php echo htmlspecialchars($package['name']); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span style="font-weight: 600; color: var(--text-muted);">Travelers</span>
                        <span style="font-weight: 700;"><?php echo $people_count; ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-top: 1rem; border-top: 1px solid var(--border);">
                        <span style="font-weight: 700;">Total Paid</span>
                        <span style="font-weight: 800; color: var(--brand); font-size: 1.25rem;">₹<?php echo number_format($total_cost, 0); ?></span>
                    </div>
                </div>
                
                <a href="index.php" class="btn-primary" style="width: 100%;">Return to Home</a>
            </div>
        <?php else: ?>
            <div class="booking-steps">
                <div class="step-indicator">
                    <div class="step">
                        <div class="step-num">1</div>
                        <span class="step-label">Transport</span>
                    </div>
                    <div class="step active">
                        <div class="step-num">2</div>
                        <span class="step-label">Details</span>
                    </div>
                </div>

                <div class="booking-card">
                    <h2 class="booking-title">
                        <i class="fas fa-user-pen"></i>
                        Traveler Details
                    </h2>

                    <form method="POST" action="">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name" class="form-input" placeholder="e.g. John" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="form-input" placeholder="e.g. Doe" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="form-input" placeholder="john@example.com" required>
                            </div>
                            <div class="form-group">
                                <label for="mobile">Mobile Number</label>
                                <input type="tel" id="mobile" name="mobile" class="form-input" placeholder="+91 98765 43210" required>
                            </div>
                            <div class="form-group full">
                                <label for="address">Residential Address</label>
                                <textarea id="address" name="address" class="form-input" rows="3" placeholder="Street, City, State, Zip" required></textarea>
                            </div>
                            <div class="form-group full">
                                <label for="travel_date">Preferred Travel Date</label>
                                <input type="date" id="travel_date" name="travel_date" class="form-input" required>
                            </div>
                        </div>

                        <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">Final Amount</div>
                                <div style="font-size: 1.75rem; font-weight: 800; color: var(--primary);">₹<?php echo number_format($total_cost, 0); ?></div>
                            </div>
                            <button type="submit" class="btn-primary" style="padding: 1rem 3rem;">Confirm & Pay</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
