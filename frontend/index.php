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
    <title>نظام إدارة الفواتير التجارية</title>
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
<body>
    <div class="flex justify-between items-center p-4 bg-slate-900">
        <h1 class="text-3xl text-white">نظام إدارة الفواتير التجارية</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>

    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism w-1/2 p-4">
            <h2 class="text-2xl text-white">مرحباً <?php echo $_SESSION['username']; ?></h2>
            <div class="flex justify-between items-center p-4">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='invoices.php'">فواتير</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='customers.php'">عملاء</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='payments.php'">دفعات</button>
            </div>
            <div class="flex justify-center items-center p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-slate-900 rounded p-4">
                        <h2 class="text-lg text-white">إجمالي الفواتير</h2>
                        <p id="total-invoices" class="text-2xl text-white"></p>
                    </div>
                    <div class="bg-slate-900 rounded p-4">
                        <h2 class="text-lg text-white">إجمالي دفعات</h2>
                        <p id="total-payments" class="text-2xl text-white"></p>
                    </div>
                    <div class="bg-slate-900 rounded p-4">
                        <h2 class="text-lg text-white">إجمالي المبيعات</h2>
                        <p id="total-sales" class="text-2xl text-white"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-invoices').innerText = data.total_invoices;
                document.getElementById('total-payments').innerText = data.total_payments;
                document.getElementById('total-sales').innerText = data.total_sales;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code creates a premium dashboard layout using Tailwind CSS with a glassmorphism effect. It includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call from the backend files.