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
    <title>نظام إدارة صالة رياضة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="h-screen w-screen bg-slate-900 flex justify-center items-center">
        <div class="glassmorphism-card w-1/2 p-10 bg-slate-900 text-white">
            <h1 class="text-3xl font-bold mb-5">نظام إدارة صالة رياضة</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
            <div class="mt-10">
                <h2 class="text-2xl font-bold mb-5">إحصائيات</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="glassmorphism-card p-5">
                        <h3 class="text-lg font-bold mb-2">إقامة</h3>
                        <p id="stats-accommodation" class="text-lg font-bold mb-5"></p>
                    </div>
                    <div class="glassmorphism-card p-5">
                        <h3 class="text-lg font-bold mb-2">خدمات</h3>
                        <p id="stats-services" class="text-lg font-bold mb-5"></p>
                    </div>
                    <div class="glassmorphism-card p-5">
                        <h3 class="text-lg font-bold mb-2">جدول الألعاب</h3>
                        <p id="stats-schedule" class="text-lg font-bold mb-5"></p>
                    </div>
                </div>
            </div>
            <div class="mt-10">
                <h2 class="text-2xl font-bold mb-5">إدارة</h2>
                <div class="flex justify-between">
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='accommodation.php'">إقامة</button>
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='services.php'">خدمات</button>
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='schedule.php'">جدول الألعاب</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('stats-accommodation').innerText = data.accommodation;
                document.getElementById('stats-services').innerText = data.services;
                document.getElementById('stats-schedule').innerText = data.schedule;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Assuming you have a backend API endpoint `/api/stats` that returns the stats in JSON format, for example:


// stats.php
<?php
header('Content-Type: application/json');

// Fetch stats from database or other source
$stats = array(
    'accommodation' => 10,
    'services' => 20,
    'schedule' => 30
);

echo json_encode($stats);
?>


Make sure to replace the API endpoint URL in the JavaScript code with the actual URL of your backend API endpoint.