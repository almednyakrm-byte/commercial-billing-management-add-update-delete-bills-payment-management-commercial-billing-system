**create_فواتير.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include Tailwind CSS
?>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

<?php
// Include navigation
include 'navigation.php';
?>

<div class="container mx-auto p-4 mt-6">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">إضافة فاتورة جديدة</h1>

    <form id="create-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="client_name" class="block text-gray-700 text-sm font-bold mb-2">اسم العميل:</label>
            <input type="text" id="client_name" name="client_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="اسم العميل">
        </div>

        <div class="mb-4">
            <label for="invoice_date" class="block text-gray-700 text-sm font-bold mb-2">تاريخ الفاتورة:</label>
            <input type="date" id="invoice_date" name="invoice_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4">
            <label for="invoice_number" class="block text-gray-700 text-sm font-bold mb-2">رقم الفاتورة:</label>
            <input type="text" id="invoice_number" name="invoice_number" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="رقم الفاتورة">
        </div>

        <div class="mb-4">
            <label for="total_amount" class="block text-gray-700 text-sm font-bold mb-2">المبلغ الإجمالي:</label>
            <input type="number" id="total_amount" name="total_amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="المبلغ الإجمالي">
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">إضافة فاتورة</button>
    </form>
</div>

<?php
// Include footer
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/فواتير.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_فواتير.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

**Note:** This code assumes that you have jQuery and Tailwind CSS installed in your project. Also, make sure to replace `../backend/فواتير.php` with the actual URL of your backend script that handles the form submission.