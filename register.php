<?php
// Start PHP at the top to handle form submission
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food-order";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];  // storing password as plain text (not recommended)

    $sql = "INSERT INTO tbl_accounts (username, user_email, user_password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $user, $email, $pass);

    if ($stmt->execute()) {
        // Redirect to login page after successful registration
        header("Location: /food-order/index.php");
        exit();
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<link rel="stylesheet" href="login/style.css">
</head>
<body>

<div class="container">
    <?php if($message != "") { echo "<p style='color:red;'>$message</p>"; } ?>
    <form action="" method="POST">
        <h2>Register</h2>

        <div class="input-box">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-box">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-box">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Create Account</button>

        <div class="toggle">
            Already have an account? <a href="index.php">Login</a>
        </div>
    </form>
</div>

</body>
</html>
