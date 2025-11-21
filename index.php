<?php
// --- Database Connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "donation_demo";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// --- Assign Variant (A/B) ---
$variant = $_GET['variant'] ?? (rand(0,1) ? 'A' : 'B');
$button_text = ($variant === 'A') ? 'Donate Now' : 'Support Now';

// --- Handle Form Submission ---
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $variant_posted = $_POST['variant'] ?? 'A';

    if ($full_name && $email && $amount) {
        $stmt = $conn->prepare("INSERT INTO donations (full_name, email, amount, variant) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $full_name, $email, $amount, $variant_posted);
        if($stmt->execute()) { $message = "Thank you for your donation!"; }
        else { $message = "Error: " . $stmt->error; }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donation Demo</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f6f9fc;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 30px;
}
.container {
    width: 100%;
    max-width: 450px;
}
.card {
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    /* Card background changes by variant */
    background: <?php echo ($variant === 'A') ? '#ffffff' : '#f0f8ff'; ?>;
}
h2 {
    text-align: center;
    color: <?php echo ($variant === 'A') ? '#0073e6' : '#74c4e2ff'; ?>;
}
input, select, button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    color: white;
    border: none;
    cursor: pointer;
    font-size: 16px;
    /* Button color changes by variant */
    background-color: <?php echo ($variant === 'A') ? '#0073e6' : '#748d99ff'; ?>;
}
button:hover { opacity: 0.9; }
.success {
    color: black;
    text-align: center;
    font-weight: bold;
}
.metrics p, .ab-test p {
    font-weight: bold;
    font-size: 1.1em;
    text-align: center;
}
</style>
</head>
<body>

<div class="container">

    <!-- Donation Form -->
    <div class="card">
        <h2><?php echo ($variant === 'A') ? 'Support Our Cause' : 'Make a Difference Today!'; ?></h2>
        <?php if($message != "") { echo "<p class='success'>$message</p>"; } ?>
        <form method="POST" action="">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <select name="amount" required>
                <option value="">Select Donation Amount</option>
                <option value="10">10 USD</option>
                <option value="25">25 USD</option>
                <option value="50">50 USD</option>
                <option value="100">100 USD</option>
            </select>
            <input type="hidden" name="variant" value="<?php echo $variant; ?>">
            <button type="submit">
                <?php echo $button_text; ?> (Variant <?php echo $variant; ?>)
            </button>
        </form>
    </div>

    <!-- Include Metrics -->
    <?php include 'metrics.php'; ?>

</div>

</body>
</html>
