**create_عملاء.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded shadow-md p-4">
        <h2 class="text-slate-900 font-bold text-lg mb-4">إضافة عميل جديد</h2>
        <form id="create-client-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="text-slate-900 font-bold">اسم العميل</label>
                    <input type="text" id="name" name="name" class="w-full p-2 text-slate-900 border border-slate-300 rounded" required>
                </div>
                <div>
                    <label for="email" class="text-slate-900 font-bold">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" class="w-full p-2 text-slate-900 border border-slate-300 rounded" required>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="phone" class="text-slate-900 font-bold">رقم الهاتف</label>
                    <input type="tel" id="phone" name="phone" class="w-full p-2 text-slate-900 border border-slate-300 rounded" required>
                </div>
                <div>
                    <label for="address" class="text-slate-900 font-bold">العنوان</label>
                    <textarea id="address" name="address" class="w-full p-2 text-slate-900 border border-slate-300 rounded" required></textarea>
                </div>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-client-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/عملاء.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_عملاء.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/عملاء.php**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['phone']) && isset($_POST['address'])) {
    // Prepare SQL query
    $sql = "INSERT INTO عملاء (name, email, phone, address) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['address']);
    // Execute query
    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'Error: ' . $stmt->error;
    }
    $stmt->close();
} else {
    echo 'Error: No data submitted';
}
?>


Note: This code assumes you have a database connection established in `db.php` and a table named `عملاء` with columns `name`, `email`, `phone`, and `address`. You should replace the placeholders with your actual database credentials and table structure.