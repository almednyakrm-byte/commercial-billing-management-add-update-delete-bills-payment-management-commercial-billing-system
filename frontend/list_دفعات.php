**list_دفعات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دفعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-slate-900 {
            background-color: #1A1D23;
        }
        .text-indigo-500 {
            color: #6B7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <header class="bg-slate-900 py-4">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-indigo-500 hover:text-white transition-colors duration-200">Back to Index</a>
            <div class="flex items-center">
                <p class="text-indigo-500 mr-4">Logged in as: <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-indigo-500 hover:text-white transition-colors duration-200">Logout</a>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-indigo-500 text-3xl mb-4">دفعات</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_دفعات.php'">Add New Item</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="bg-slate-900 text-indigo-500 p-2 pl-10 text-sm rounded focus:outline-none focus:ring-indigo-500" placeholder="Search...">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">Search</button>
        </div>
        <table class="w-full border-collapse border border-slate-900">
            <thead>
                <tr>
                    <th class="border border-slate-900 p-2">ID</th>
                    <th class="border border-slate-900 p-2">Name</th>
                    <th class="border border-slate-900 p-2">Actions</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </main>
    <script>
        // Fetch records from backend
        fetch('../backend/دفعات.php')
            .then(response => response.json())
            .then(data => {
                const records = document.getElementById('records');
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-slate-900 p-2">${record.id}</td>
                        <td class="border border-slate-900 p-2">${record.name}</td>
                        <td class="border border-slate-900 p-2">
                            <a href="edit_دفعات.php?id=${record.id}" class="text-indigo-500 hover:text-white transition-colors duration-200">Edit</a>
                            <button class="text-red-500 hover:text-white transition-colors duration-200" onclick="deleteRecord(${record.id})">Delete</button>
                        </td>
                    `;
                    records.appendChild(row);
                });
            })
            .catch(error => console.error(error));

        // Search records
        function searchRecords() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/دفعات.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        const records = document.getElementById('records');
                        records.innerHTML = '';
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-slate-900 p-2">${record.id}</td>
                                <td class="border border-slate-900 p-2">${record.name}</td>
                                <td class="border border-slate-900 p-2">
                                    <a href="edit_دفعات.php?id=${record.id}" class="text-indigo-500 hover:text-white transition-colors duration-200">Edit</a>
                                    <button class="text-red-500 hover:text-white transition-colors duration-200" onclick="deleteRecord(${record.id})">Delete</button>
                                </td>
                            `;
                            records.appendChild(row);
                        });
                    })
                    .catch(error => console.error(error));
            } else {
                fetch('../backend/دفعات.php')
                    .then(response => response.json())
                    .then(data => {
                        const records = document.getElementById('records');
                        records.innerHTML = '';
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-slate-900 p-2">${record.id}</td>
                                <td class="border border-slate-900 p-2">${record.name}</td>
                                <td class="border border-slate-900 p-2">
                                    <a href="edit_دفعات.php?id=${record.id}" class="text-indigo-500 hover:text-white transition-colors duration-200">Edit</a>
                                    <button class="text-red-500 hover:text-white transition-colors duration-200" onclick="deleteRecord(${record.id})">Delete</button>
                                </td>
                            `;
                            records.appendChild(row);
                        });
                    })
                    .catch(error => console.error(error));
            }
        }

        // Delete record
        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('../backend/دفعات.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting record!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

Note: This code assumes that the backend API is already implemented and returns the list of records in JSON format. The `delete_دفعات.php` file should handle the DELETE request and return a JSON response with a `success` property indicating whether the deletion was successful.