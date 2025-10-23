<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ============================
// DATABASE CONNECTION
// ============================
$servername = "sql311.infinityfree.com";
$username = "if0_40226350";
$password = "sGg3Cjd1A6CcJp";
$dbname = "if0_40226350_XXX";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// ============================
// HANDLE FORM SUBMISSION
// ============================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $full_name = $_POST['full-name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
  $checkin = $_POST['checkin'];
  $checkout = $_POST['checkout'];

  $stmt = $conn->prepare("INSERT INTO reservations (full_name, email, phone, address, checkin, checkout) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssss", $full_name, $email, $phone, $address, $checkin, $checkout);

  if ($stmt->execute()) {
    header("Location: receipt.php?name=" . urlencode($full_name) .
      "&email=" . urlencode($email) .
      "&phone=" . urlencode($phone) .
      "&address=" . urlencode($address) .
      "&checkin=" . urlencode($checkin) .
      "&checkout=" . urlencode($checkout));
    exit();
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
}
$conn->close();
?>
