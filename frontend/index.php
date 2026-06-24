<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة تحليل البيانات للأعمال</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة تحليل البيانات للأعمال</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="glassmorphism bg-white p-4 shadow-md">
            <h2 class="text-2xl font-bold text-emerald-600 mb-4">مرحباً <?= $_SESSION['username'] ?></h2>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/3 xl:w-1/3 p-4">
                    <div class="glassmorphism bg-white p-4 shadow-md">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">إحصائيات</h3>
                        <div id="stats-grid" class="flex flex-wrap justify-center mb-4"></div>
                    </div>
                </div>
                <div class="w-full md:w-1/3 xl:w-1/3 p-4">
                    <div class="glassmorphism bg-white p-4 shadow-md">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">روابط سريعة</h3>
                        <ul class="list-none mb-0">
                            <li class="mb-2"><a href="#" class="text-teal-500 hover:text-teal-700">شركات</a></li>
                            <li class="mb-2"><a href="#" class="text-teal-500 hover:text-teal-700">مستخدمين</a></li>
                            <li class="mb-2"><a href="#" class="text-teal-500 hover:text-teal-700">تحليلات</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        axios.get('/api/stats')
            .then(response => {
                const statsGrid = document.getElementById('stats-grid');
                response.data.forEach(stat => {
                    const statElement = document.createElement('div');
                    statElement.classList.add('w-full', 'md:w-1/3', 'xl:w-1/3', 'p-4', 'glassmorphism', 'bg-white', 'shadow-md');
                    statElement.innerHTML = `
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">${stat.title}</h3>
                        <p class="text-lg text-teal-500">${stat.value}</p>
                    `;
                    statsGrid.appendChild(statElement);
                });
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>


This code assumes you have a backend API that returns the stats data in JSON format. You'll need to replace `/api/stats` with the actual URL of your API endpoint.

Also, make sure to create a `logout.php` file that handles the logout logic and redirects the user to the login page.

Note: This is a basic implementation and you may need to customize it to fit your specific requirements. Additionally, you should ensure that your backend API is secure and handles authentication and authorization correctly.