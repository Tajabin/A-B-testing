<?php
// --- Database Connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "donation_demo";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// --- Fetch Donation Metrics ---
$result = $conn->query("SELECT COUNT(*) as total_donations, SUM(amount) as total_amount FROM donations");
$row = $result->fetch_assoc();

// --- Fetch A/B Variant Metrics ---
$ab_result = $conn->query("SELECT variant, COUNT(*) as count FROM donations GROUP BY variant");
$ab_metrics = [];
while($r = $ab_result->fetch_assoc()){
    $ab_metrics[$r['variant']] = $r['count'];
}

$conn->close();
?>

<div class="card metrics">
    <h2>Donation Metrics</h2>
    <p>Total Donations: <?php echo $row['total_donations']; ?></p>
    <p>Total Amount Collected: $<?php echo $row['total_amount'] ?? 0; ?></p>
</div>

<div class="card ab-test">
    <h2>A/B Test Simulation</h2>
    <p>Variant A Conversions: <?php echo $ab_metrics['A'] ?? 0; ?></p>
    <p>Variant B Conversions: <?php echo $ab_metrics['B'] ?? 0; ?></p>
</div>
