<?php

$dsn = "mysql:host=localhost;dbname=relevesdenotes";
$username = "root"; // Database username
$password = ""; // Database password

try {
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Hash password

    $sql = "INSERT INTO administrateur (Username, Password, Email) VALUES (:username, :password, :email)";
    $stmt = $conn->prepare($sql);
    
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':email', $email);
    
    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Error: Could not register user.";
    }
}
?>