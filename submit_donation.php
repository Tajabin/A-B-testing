<?php
// --- Database Connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "donation_demo";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Handle Form Submission ---
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $amount = $_POST['amount'] ?? '';

    if ($full_name && $email && $amount) {
        $stmt = $conn->prepare("INSERT INTO donations (full_name, email, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $full_name, $email, $amount);

        if($stmt->execute()){
            $message = "Thank you for your donation!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// --- Fetch Donation Metrics ---
$result = $conn->query("SELECT COUNT(*) as total_donations, SUM(amount) as total_amount FROM donations");
$row = $result->fetch_assoc();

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
        background-color: #f6f9fc;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 30px;
    }
    .donation-form, .metrics {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
        margin-bottom: 20px;
    }
    h2 { text-align: center; color: #0073e6; }
    input, select, button {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    button {
        background-color: #0073e6;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 16px;
    }
    button:hover { background-color: #005bb5; }
    .success { color: green; text-align: center; font-weight: bold; }
</style>
</head>
<body>

<div class="donation-form">
    <h2>Support Our Cause</h2>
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
        <button type="submit">Donate Now</button>
    </form>
</div>

<div class="metrics">
    <h2>Donation Metrics</h2>
    <p>Total Donations: <?php echo $row['total_donations']; ?></p>
    <p>Total Amount Collected: $<?php echo $row['total_amount'] ?? 0; ?></p>
</div>

</body>
</html>
