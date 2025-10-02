<?php 
// Database connection 
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "alert"; 
 
// Create connection 
$conn = new mysqli($servername, $username, $password, $dbname); 
 
// Check connection if ($conn->connect_error) {     die("Connection failed: " . $conn->connect_error); 
} 
 
// Fetch recent incidents from the database 
$sql = "SELECT * FROM incidents ORDER BY created_at DESC LIMIT 5"; // Change the limit as needed 
$result = $conn->query($sql); 
 
$incidents = array(); 
 
if ($result->num_rows > 0) {     while ($row = $result->fetch_assoc()) { 
        $incidents[] = $row; 
} 
} 
 
// Close the database connection 
$conn->close(); 
 
// Output incidents as JSON header('Content-Type: application/json'); echo json_encode($incidents); 
?> 
