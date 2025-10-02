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
    $newPassword = $_POST["password"]; 
 
    $checkUsernameQuery = "SELECT * FROM users WHERE username = '$username'";     $result = $conn->query($checkUsernameQuery); 
 
    if ($result->num_rows > 0) { 
        // Update the user's email and password (if provided) 
        $updateQuery = "UPDATE users SET email = '$email'"; 
         
        if (!empty($newPassword)) { 
            // Hash the new password before updating 
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);             $updateQuery .= ", password = '$hashedPassword'"; 
        } 
 
        $updateQuery .= " WHERE username = '$username'"; 
 
        if ($conn->query($updateQuery) === TRUE) { 
            // Update successful             echo "Profile updated successfully"; 
        } else { 
            // Error in update             echo "Error updating profile: " . $conn->error; 
        } 
} else { 
        // User not found         echo "User not found"; 
    } 
} 
 
$conn->close(); 
?> 
 
