

<?php
session_start();

// Admin credentials
$admin_user = "admin";
$admin_pass = "12345";

// Logout
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Login check
if(isset($_POST['username']) && isset($_POST['password'])){
    if($_POST['username'] == $admin_user && $_POST['password'] == $admin_pass){
        $_SESSION['admin'] = true;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body{
    font-family: Arial;
    background:#f4f4f4;
}

h1{
    text-align:center;
}

.login-box{
    width:300px;
    margin:120px auto;
    background:white;
    padding:30px;
    text-align:center;
    box-shadow:0 0 10px #ccc;
}

input{
    width:90%;
    padding:10px;
    margin:10px;
}

button{
    padding:10px 20px;
    background:#2c3e50;
    color:white;
    border:none;
}

table{
    width:95%;
    margin:auto;
    border-collapse:collapse;
    background:white;
}

th, td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}

th{
    background:#2c3e50;
    color:white;
}

tr:hover{
    background:#f2f2f2;
}

.logout{
    float:right;
    margin:20px;
}
</style>
</head>

<body>

<?php if(!isset($_SESSION['admin'])): ?>

<div class="login-box">
<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
</div>

<?php else: ?>

<?php
// Database connection
$host = "localhost";
$db = "my_app_db";
$user = "root";
$pass = "";
$port = "3307";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8", $user, $pass);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Fetch bookings
$stmt = $pdo->query("SELECT * FROM bookings ORDER BY id DESC");
$bookings = $stmt->fetchAll();
?>

<a class="logout" href="?logout=true">Logout</a>

<h1>Travel Booking Admin Panel</h1>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>From City</th>
<th>Place</th>
<th>Travel Date</th>
<th>Hotel</th>
<th>Checkin</th>
<th>Checkout</th>
<th>Package</th>
<th>Travelers</th>
<th>UPI</th>
</tr>

<?php foreach($bookings as $row): ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['from_city']; ?></td>
<td><?php echo $row['places']; ?></td>
<td><?php echo $row['travel_date']; ?></td>
<td><?php echo $row['hotel_name']; ?></td>
<td><?php echo $row['checkin']; ?></td>
<td><?php echo $row['checkout']; ?></td>
<td><?php echo $row['package']; ?></td>
<td><?php echo $row['travelers']; ?></td>
<td><?php echo $row['upi_transaction']; ?></td>
</tr>

<?php endforeach; ?>

</table>

<?php endif; ?>

</body>
</html>

