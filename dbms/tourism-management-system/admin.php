<?php
include 'session_init.php';

// Check if the user is logged in
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Database connection
include 'db_connection.php';

// Fetch summary stats
$stats_query = "SELECT 
    COUNT(*) as total_bookings, 
    SUM(total_cost) as total_revenue,
    SUM(people_count) as total_travelers,
    AVG(total_cost) as avg_cost
    FROM Bookings";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Fetch booking records
$sql = "SELECT b.*, p.name as package_name 
        FROM Bookings b 
        LEFT JOIN Packages p ON b.package_id = p.package_id 
        ORDER BY b.booking_date DESC";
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
    <title>Admin Dashboard — Wanderlust</title>
</head>
<body style="background: var(--bg-alt);">
    <header>
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-chart-line"></i></div>
                Admin<span>Panel</span>
            </a>
            <nav class="nav-links">
                <a href="index.php" class="nav-link">View Site</a>
                <a href="logout.php" class="btn-admin" style="background: var(--danger);">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container" style="padding: 3rem 1.5rem;">
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 2rem; font-weight: 800; color: var(--primary);">System Overview</h1>
            <p style="color: var(--text-muted); font-weight: 600;">Real-time performance metrics</p>
        </div>

        <div class="admin-stats">
            <div class="stat-box">
                <span class="stat-val"><?php echo $stats['total_bookings'] ?: 0; ?></span>
                <span class="stat-title">Total Bookings</span>
            </div>
            <div class="stat-box">
                <span class="stat-val">₹<?php echo number_format($stats['total_revenue'] ?: 0, 0); ?></span>
                <span class="stat-title">Gross Revenue</span>
            </div>
            <div class="stat-box">
                <span class="stat-val"><?php echo $stats['total_travelers'] ?: 0; ?></span>
                <span class="stat-title">Total Travelers</span>
            </div>
            <div class="stat-box">
                <span class="stat-val">₹<?php echo number_format($stats['avg_cost'] ?: 0, 0); ?></span>
                <span class="stat-title">Avg. Booking Value</span>
            </div>
        </div>

        <div class="admin-table-card">
            <div class="admin-table-header">
                <h3>Recent Transactions</h3>
                <span style="background: var(--brand-light); color: var(--brand-dark); padding: 0.4rem 0.8rem; border-radius: var(--radius-sm); font-size: 0.8rem; font-weight: 700;">Live Feed</span>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Customer Entity</th>
                            <th>Package</th>
                            <th>Travel Config</th>
                            <th>Amount</th>
                            <th>Travel Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td style="font-family: monospace; font-weight: 700; color: var(--text-muted);">#<?php echo $row['booking_id']; ?></td>
                                    <td>
                                        <div style="font-weight: 700; color: var(--primary);"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($row['email']); ?></div>
                                    </td>
                                    <td style="font-weight: 600;"><?php echo htmlspecialchars($row['package_name']); ?></td>
                                    <td>
                                        <div style="font-size: 0.85rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted);">
                                            <i class="fas fa-users" style="width: 15px;"></i> <?php echo $row['people_count']; ?> pax
                                        </div>
                                        <div style="font-size: 0.85rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted);">
                                            <i class="fas fa-van-shuttle" style="width: 15px;"></i> <?php echo $row['transport_type']; ?>
                                        </div>
                                    </td>
                                    <td style="font-weight: 800; color: var(--success);">₹<?php echo number_format($row['total_cost'], 0); ?></td>
                                    <td style="font-weight: 600; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($row['travel_date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 6rem;">
                                    <i class="fas fa-database" style="font-size: 3rem; color: var(--border); margin-bottom: 1.5rem; display: block;"></i>
                                    <p style="color: var(--text-light); font-weight: 700;">No transaction records found in the database.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>

<?php
$conn->close();
?>
