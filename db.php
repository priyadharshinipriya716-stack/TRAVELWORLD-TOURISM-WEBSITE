
<?php

// Display errors (development only)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1) Database connection
$host = 'localhost';
$db   = 'my_app_db';
$user = 'root';
$pass = '';   // your MySQL password
$port = '3307';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// 2) Get POST data safely
$name            = $_POST['name'] ?? '';
$email           = $_POST['email'] ?? '';
$phone           = $_POST['phone'] ?? '';
$from_city       = $_POST['from_city'] ?? '';
$place           = $_POST['places'] ?? '';
$travel_date     = $_POST['travel_date'] ?? '';
$hotel_name      = $_POST['hotel_name'] ?? '';
$checkin         = $_POST['checkin'] ?? '';
$checkout        = $_POST['checkout'] ?? '';
$package         = $_POST['package'] ?? '';
$travelers       = $_POST['travelers'] ?? 1;
$upi_transaction = $_POST['upi_transaction'] ?? '';

// 3) Basic validation
if (empty($name) || empty($email)) {
    echo "Name and Email are required.";
    exit;
}

// 4) Insert data into bookings table
try {
    $stmt = $pdo->prepare("
        INSERT INTO bookings
        (name, email, phone, from_city, places, travel_date, hotel_name, checkin, checkout, package, travelers, upi_transaction)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $email,
        $phone,
        $from_city,
        $place,
        $travel_date,
        $hotel_name,
        $checkin,
        $checkout,
        $package,
        $travelers,
        $upi_transaction
    ]);

    echo "Booking submitted successfully!";
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}

?>
```
