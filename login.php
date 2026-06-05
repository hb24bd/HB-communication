<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HB Communication - Login</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #0d0d0d; 
            margin: 0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            overflow: hidden;
        }
        #matrix {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: #000;
        }
        .login-container { 
            background-color: rgba(26, 26, 26, 0.9); 
            padding: 40px; 
            border-radius: 8px; 
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.3); 
            width: 320px; 
            border: 1px solid #00ff00;
            text-align: center;
        }
        .login-container h2 { 
            margin-bottom: 5px; 
            color: #00ff00; 
            font-size: 28px;
            letter-spacing: 2px;
            text-shadow: 0 0 10px rgba(0, 255, 0, 0.5);
        }
        .login-container p {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }
        .login-container input { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border: 1px solid #333; 
            border-radius: 4px; 
            box-sizing: border-box; 
            background-color: #000;
            color: #00ff00;
            font-size: 16px;
        }
        .login-container input:focus {
            outline: none;
            border-color: #00ff00;
            box-shadow: 0 0 5px rgba(0, 255, 0, 0.5);
        }
        .login-container button { 
            width: 100%; 
            padding: 12px; 
            background-color: #00ff00; 
            border: none; 
            border-radius: 4px; 
            color: #0d0d0d; 
            font-size: 16px; 
            font-weight: bold;
            cursor: pointer; 
            transition: 0.3s;
        }
        .login-container button:hover { 
            background-color: #00cc00; 
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.8);
        }
        .error {
            color: #ff4444;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<canvas id="matrix"></canvas>

<div class="login-container">
    <h2>HB Communication</h2>
    <p>ISP Management Dashboard</p>
    <?php
    if (isset($_GET['error'])) {
        echo '<div class="error">Invalid credentials. Try again.</div>';
    }
    ?>
    <form action="login_process.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login to Panel</button>
    </form>
</div>

<script>
const canvas = document.getElementById('matrix');
const ctx = canvas.getContext('2d');

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const letters = "01ABCDEFGHIJKLMNOPQRSTUVWXYZ";
const fontSize = 16;
const columns = canvas.width / fontSize;

const drops = [];
for (let x = 0; x < columns; x++) {
    drops[x] = 1;
}

function draw() {
    ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = '#0F0';
    ctx.font = fontSize + 'px monospace';

    for (let i = 0; i < drops.length; i++) {
        const text = letters.charAt(Math.floor(Math.random() * letters.length));
        ctx.fillText(text, i * fontSize, drops[i] * fontSize);

        if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
            drops[i] = 0;
        }
        drops[i]++;
    }
}

window.addEventListener('resize', () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
});

setInterval(draw, 35);
</script>

</body>
</html>