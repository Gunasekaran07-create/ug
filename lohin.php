<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>User Login</title> 
    <style>         body {             background: #141414;             font-family: 'Arial', sans-serif;             margin: 0;             padding: 0;             display: flex;             align-items: center;             justify-content: center;             height: 100vh;             overflow: hidden;             position: relative; 
        } 
 
        form {             background-color: #fff; padding: 30px; 
border-radius: 10px;             box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);             width: 400px;             text-align: center;             z-index: 2; 
        } 
 
        h2 {             color: #333;             text-align: center;             margin-bottom: 20px;             font-size: 24px; 
        } 
 
        label {             display: block;             margin-bottom: 8px;             color: #555;             font-size: 14px;             text-align: left; 
        } 
 
        input { 
            width: calc(100% - 16px);             padding: 12px; margin-bottom: 20px; 
border: 1px solid #ff9999; 
            border-radius: 4px;             font-size: 14px; 
        } 
 
        button { 
            background: linear-gradient(135deg, #ff3366, #ffcc66); 
            color: #fff; 
            padding: 12px 20px;             border: none;             border-radius: 4px;             cursor: pointer;             font-size: 16px;             transition: background 0.3s; 
        } 
 
        button:hover {             background: linear-gradient(135deg, #ffcc66, #ff3366); 
        } 
 
        #login-particles {             position: absolute;             width: 100%;             height: 100%; 
            top: 0; 
left: 0; 
z-index: 1; 
        } 
 
        #notification {             position: fixed;             top: 50px;             left: 50%; 
            transform: translateX(-50%);             background: #4caf50; 
            color: #fff;             padding: 15px;             border-radius: 10px;             display: none;             z-index: 3; 
        } 
    </style> 
</head> 
<body> 
    <div id="login-particles"></div> 
    <form id="loginForm" action="login_process.php" method="post"> 
        <h2>User Login</h2> 
        <label for="username">Username:</label> 
        <input type="text" id="username" name="username" required> 
 
        <label for="password">Password:</label> 
        <input type="password" id="password" name="password" required> 
 
        <button type="submit">Login</button> 
    </form> 
 
    <div id="notification"></div> 
 
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script> 
    <script>         function loginUser() { 
            // For simplicity, let's assume login is successful 
            var username = document.getElementById("username").value;             showWelcomeNotification(username); 
        } 
 
        function showWelcomeNotification(username) {             var notification = document.getElementById("notification");             notification.innerText = "Welcome " + username + "!";             notification.style.display = "block"; 
 
            // Hide the notification after 3 seconds (adjust as needed)             setTimeout(function() {                 notification.style.display = "none"; 
            }, 3000); 
        } 
 
        particlesJS("login-particles", { 
            particles: { 
                number: { value: 80, density: { enable: true, value_area: 800 } },                 color: { value: "#4caf50" },                 shape: { type: "circle", stroke: { width: 0, color: "#000000" }, polygon: { nb_sides: 
5 } },                 opacity: { value: 0.7, random: false },                 size: { value: 5, random: true },                 line_linked: { enable: true, distance: 150, color: "#4caf50", opacity: 0.4, width: 1 
}, 
                move: { enable: true, speed: 6, direction: "none", random: false, straight: false, out_mode: "out", bounce: false, attract: { enable: false } } 
            }, 
            interactivity: {                 detect_on: "canvas",                 events: { onhover: { enable: true, mode: "repulse" }, onclick: { enable: true, mode: 
"push" }, resize: true },                 modes: { grab: { distance: 400, line_linked: { opacity: 1 } }, bubble: { distance: 400, size: 40, duration: 2, opacity: 8, speed: 3 }, repulse: { distance: 200, duration: 0.4 }, push: { particles_nb: 4 }, remove: { particles_nb: 2 } } 
            } 
        }); 
    </script> 
</body> 
</html> 
