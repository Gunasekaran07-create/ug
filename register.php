<?php 
$servername ="localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "alert"; 
 
$conn = new mysqli($servername, $username, $password, $dbname); 
 
// Check the connection if ($conn->connect_error) {     die("Connection failed: " . $conn->connect_error); 
} 
 
// Handle form submission 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $username = $_POST["username"]; 
    $email = $_POST["email"]; 
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Hash the password for security 
 
    // SQL query to insert user data into the 'users' table 
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')"; 
 
    if ($conn->query($sql) === TRUE) { 
        // Registration successful         header("Location: login.php"); // Redirect to the login page 
        exit(); 
    } else { 
        // Error in registration         echo "Error: " . $sql . "<br>" . $conn->error; 
    } 
} 
 
$conn->close(); 
?> 
