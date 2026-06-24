<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #0f0f0f, #0f0f0f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        
        .glassmorphic {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)), linear-gradient(0deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            background-blend-mode: overlay, overlay;
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .gradient {
            background: linear-gradient(to bottom, #0f0f0f, #0f0f0f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
    </style>
</head>
<body class="bg-gray-900 h-screen flex justify-center items-center">
    <div class="glassmorphic w-96 p-10 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-emerald-600 mb-5">Login</h1>
        <form id="login-form">
            <div class="mb-4">
                <label for="username" class="block text-gray-200 text-sm font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" class="block w-full p-2 text-gray-200 border border-gray-600 rounded-lg" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-gray-200 text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" class="block w-full p-2 text-gray-200 border border-gray-600 rounded-lg" required>
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Login</button>
            <p class="text-gray-200 text-sm mt-2">Don't have an account? <a href="register.php" class="text-emerald-600 hover:text-teal-500">Register</a></p>
        </form>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    alert('Login successful!');
                    window.location.href = 'dashboard.php';
                } else {
                    alert(data.message);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });
    </script>
</body>
</html>


This code uses Tailwind CSS CDN for styling and includes a beautiful glassmorphic layout with gradients. The form includes input fields for username and password with standard HTML input pattern validator to support Arabic & Latin characters. The form is submitted using AJAX with the fetch API to the backend PHP script `auth.php` with the action `login`. The response is handled dynamically using JavaScript. The code also includes a direct link to the `register.php` page.