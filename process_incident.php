<?php 
// Database connection 
$servername ="localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "alert"; 
 
// Create connection 
$conn = new mysqli($servername, $username, $password, $dbname); 
 
// Check connection if ($conn->connect_error) {     die("Connection failed: " . $conn->connect_error); 
} 
 
// Process form submission 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $incident_type = $_POST['incident_type']; 
    $description = $_POST['description']; 
    $location = $_POST['location']; 
 
    // Upload image 
    $target_dir = "uploads/"; 
    $target_file = $target_dir . basename($_FILES["incident_image"]["name"]);     move_uploaded_file($_FILES["incident_image"]["tmp_name"], $target_file); 
 
    // Insert data into database 
    $sql = "INSERT INTO incidents (incident_type, description, location, image) VALUES ('$incident_type', '$description', '$location', '$target_file')"; 
 
    if ($conn->query($sql) === TRUE) {         header("Location: home.php?success=1"); 
        exit();     } else { 
        header("Location: home.php?error=" . urlencode($conn->error)); 
        exit(); 
    } 
} 
 
$conn->close(); 
?> 
 
Feedback.php 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Feedback</title> 
    <style>         body { 
	            background: 	url('bg.jpg') 	center/cover 	no-repeat 	fixed; 	/* 	Replace 
'your_background_image.jpg' with the actual path to your background image */ 
            font-family: 'Arial', sans-serif;             margin: 0;             padding: 0;             color: #fff; 
        } 
 
        header {             background-color: #4caf50;             padding: 20px;             text-align: center; 
        } 
 
        main {             padding: 20px;             text-align: center; 
        } 
 
        form {             background-color: rgba(255, 255, 255, 0.8);             padding: 30px;             border-radius: 10px;             box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);             width: 400px;             text-align: center;             margin: 20px auto; 
        } 
 
        h2 {             color: #4caf50;             text-align: center;             margin-bottom: 20px;             font-size: 24px; 
        } 
 
        label {             display: block;             margin-bottom: 8px;             color: #333;             font-size: 14px;             text-align: left; 
        } 
 
        textarea {             width: calc(100% - 16px);             padding: 12px;             margin-bottom: 20px;             border: 1px solid #4caf50;             border-radius: 4px;             font-size: 14px; 
        } 
 
        button { 
            background: linear-gradient(135deg, #4caf50, #1f1f1f); 
            color: #fff; 
            padding: 12px 20px;             border: none;             border-radius: 4px;             cursor: pointer;             font-size: 16px;             transition: background 0.3s; 
        } 
 
        button:hover { 
            background: linear-gradient(135deg, #1f1f1f, #4caf50); 
        } 
 
        #feedback-particles {             position: absolute;             width: 100%;             height: 100%; 
            top: 0;             left: 0;             z-index: 1; 
        } 
 
        #thank-you-message { 
            display: none;             background-color: #4caf50; 
            color: #fff;             padding: 20px;             border-radius: 10px;             margin-top: 20px; 
        } 
    </style> 
</head> 
<body> 
    <header> 
        <h1>Safe Alert Hub</h1> 
        <p>Welcome, User123!</p> <!-- You can dynamically display the logged-in user's name --> 
    </header> 
 
    <main> 
        <section id="feedback-section"> 
            <h2>Feedback</h2> 
            <form id="feedbackForm" action="submit_feedback.php" method="post"> 
                <label for="feedback">Your Feedback:</label> 
                <textarea id="feedback" name="feedback" rows="4" required></textarea> 
 
                <!-- Changed button type to "submit" --> 
                <button type="submit">Submit Feedback</button>             </form> 
 
            <div id="thank-you-message"> 
                <p>Thank you for your feedback!</p> 
            </div> 
 
            <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script> 
            <script>                 particlesJS("feedback-particles", { 
                    // Particle configuration 
                    // ... 
                }); 
 
                function submitFeedback() { 
                    // AJAX or form submission logic here 
                    // For simplicity, we'll just show the thank you message                     document.getElementById("thank-you-message").style.display = "block";                     document.getElementById("feedback-section").style.display = "none"; 
                } 
            </script> 
        </section> 
    </main> 
</body> 
</html> 
 
