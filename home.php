<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Safe Alert Hub - Home</title> 
    <style>         body {             font-family: Arial, sans-serif;             margin: 0;             padding: 0;             background-image: url('bg.jpg');             background-size: cover;             background-repeat: no-repeat;             background-attachment: fixed;             background-position: center; 
        } 
 
        .container {             max-width: 1200px;             margin: 0 auto;             padding: 20px;             background-color: rgba(255, 255, 255, 0.8); /* Change background color of container 
*/             border-radius: 10px;             box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);             animation: fadeIn 2s ease-in-out;             color: black; /* Override text color inside the container */ 
        } 
 
        @keyframes fadeIn { 
            from {                 opacity: 0; 
                transform: translateY(-20px); 
            }             to {                 opacity: 1;                 transform: translateY(0); 
            } 
        } 
 
        header {             background-color: #4caf50; 
            color: #fff;             padding: 20px;             text-align: center; 
        } 
 
        nav { 
            background-color: #333; 
            color: #fff;             padding: 10px;             text-align: center; 
        } 
 
        nav a {             color: #fff;             text-decoration: none;             padding: 10px 20px;             margin: 0 10px;             border-radius: 5px;             transition: background 0.3s; 
        } 
 
        nav a:hover {             background: #4caf50; 
        } 
 
        main {             padding: 20px;             border-radius: 10px;             box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);             animation: slideIn 2s ease-in-out; 
        } 
 
        @keyframes slideIn { 
            from {                 opacity: 0; 
                transform: translateY(-20px); 
            }             to {                 opacity: 1;                 transform: translateY(0);             } 
        } 
 
        .incident-container {             display: flex;             flex-wrap: wrap;             gap: 20px;             justify-content: space-evenly;             margin-top: 20px;             width: 100%; /* Make the container 100% width */ 
        } 
 
        .incident-card {             background-color: #fff;             padding: 20px;             border-radius: 10px;             box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);             width: calc(30% - 40px); /* Adjust width of incident cards */ 
            text-align: center; 
        } 
 
        .incident-card img {             max-width: 100%; 
            height: auto;             border-radius: 5px; 
        } 
 
        .incident-card h3 {             margin-top: 10px;             animation: blink 1s infinite; /* Add blinking animation to incident type name */ 
        } 
 
        @keyframes blink { 
            0% {                 opacity: 1; 
            } 
            50% {                 opacity: 0; 
            } 
            100% {                 opacity: 1; 
            } 
        } 
    </style> 
</head> 
<body> 
    <header> 
        <h1>Safe Alert Hub</h1> 
        </header> 
 
    <nav> 
        <a href="profile_update.php">Profile Update</a> 
        <a href="alert_subscription.php">Alert Subscription</a> 
        <a href="incident_reporting.php">Incident Reporting</a> 
        <a href="feedback.php">Feedback</a> 
        <a href="emergency_resources.php">Emergency Resources</a> 
        <a href="contact_us.php">Contact Us</a> 
        <a href="moderation_verification.php">Moderation/Verification</a> 
        <!-- Add more links as needed --> 
    </nav> 
 
    <main class="container"> 
        <h2>Welcome to Safe Alert Hub!</h2> 
        <p>This platform aims to provide a safe and secure environment by allowing users to report incidents, receive alerts, and access emergency resources.</p> 
 
        <h2>Recent Incidents</h2> 
 
        <div class="incident-container"> 
            <!-- Dynamic content will be loaded here --> 
        </div> 
    </main> 
 
    <script> 
        // Function to fetch and display incidents asynchronously         function fetchIncidents() {             fetch('fetch_incidents.php') // Endpoint to fetch new incidents from your database             .then(response => response.json()) 
            .then(data => { 
                const incidentContainer = document.querySelector('.incident-container');                 incidentContainer.innerHTML = ''; // Clear existing content                 data.forEach(incident => {                     // Create a new incident card                     const incidentCard = document.createElement('div');                     incidentCard.classList.add('incident-card');                     incidentCard.innerHTML = ` 
                        <img src="${incident.image}" alt="Incident Image"> 
                        <h3>${incident.incident_type}</h3> 
                        <p>Description: ${incident.description}</p> 
                        <p>Location: ${incident.location}</p> 
                    `; 
                    incidentContainer.appendChild(incidentCard); 
                }); 
            }) 
            .catch(error => console.error('Error fetching incidents:', error)); 
        } 
 
        // Fetch incidents initially when the page loads         fetchIncidents(); 
 
        // Periodically fetch new incidents every 30 seconds         setInterval(fetchIncidents, 30000); 
    </script> 
</body> 
</html> 
