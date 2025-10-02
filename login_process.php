<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login</title> 
    <style>         body { 
            background: url('bg.jpg') center/cover no-repeat fixed; /* Replace 'background.jpg' with your background image */ 
            font-family: Arial, sans-serif;             margin: 0;             padding: 0;             display: flex;             align-items: center;             justify-content: center;             height: 100vh; 
        } 
 
        .container {             background-color: rgba(255, 255, 255, 0.8);             padding: 100px;             border-radius: 10px;             text-align: center; 
        } 
 
        .error-message { 
            color: red;             margin-top: 10px;         } 
    </style> 
</head> 
<body> 
    <div class="container"> 
        <h2>Login</h2> 
	        <form 	method="post" 	action="<?php 	echo 
htmlspecialchars($_SERVER["PHP_SELF"]); ?>"> 
            <label for="username">Username:</label><br> 
            <input type="text" id="username" name="username" required><br><br> 
 
            <label for="password">Password:</label><br> 
            <input type="password" id="password" name="password" required><br><br> 
 
            <button type="submit">Login</button> 
        </form> 
 
        <?php 
        // Connect to your MySQL database (replace these values with your database credentials) 
        $servername = "localhost"; 
        $username = "root"; 
        $password = ""; 
        $dbname = "alert"; 
 
        $conn = new mysqli($servername, $username, $password, $dbname); 
 
        // Check the connection         if ($conn->connect_error) {             die("Connection failed: " . $conn->connect_error); 
        } 
 
        // Handle form submission 
        if ($_SERVER["REQUEST_METHOD"] == "POST") { 
            $username = $_POST["username"]; 
            $password = $_POST["password"]; 
 
            // SQL query to check if the provided username and password match a record in the 'users' table 
            $sql = "SELECT * FROM users WHERE username = '$username'";             $result = $conn->query($sql); 
 
            if ($result->num_rows > 0) { 
                $row = $result->fetch_assoc();                 // Verify the password                 if (password_verify($password, $row["password"])) {                     // Password is correct, redirect to home.php                     header("Location: home.php"); 
                    exit(); 
                } else { 
                    // Incorrect password 
                    echo '<div class="error-message">Incorrect password</div>'; 
                } 
            } else { 
                // User not found 
                echo '<div class="error-message">User not found</div>'; 
            } 
        } 
 
        $conn->close(); 
        ?> 
    </div> 
</body> 
</html> 
 
