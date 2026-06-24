**create_تحليلات.php**

<?php
// Session validation
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

// Include header
include '../includes/header.php';

// Include CSS and JS files
?>
<link href="../css/tailwind.css" rel="stylesheet">
<script src="../js/tailwind.js"></script>
<script src="../js/jquery.min.js"></script>
<script src="../js/ajax.js"></script>

<!-- Create تحليلات form -->
<div class="container mx-auto p-4">
    <div class="bg-white rounded shadow-md p-4">
        <h2 class="text-emerald-600 text-2xl font-bold mb-4">إضافة تحليلات جديدة</h2>
        <form id="create-analysis-form">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="title">العنوان</label>
                <input class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="title" type="text" placeholder="عنوان التحليل">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="description">الوصف</label>
                <textarea class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="description" rows="5" placeholder="وصف التحليل"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="status">الحالة</label>
                <select class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="status">
                    <option value="">اختر الحالة</option>
                    <option value="active">نشط</option>
                    <option value="inactive">غير نشط</option>
                </select>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إضافة تحليلات</button>
        </form>
    </div>
</div>

<!-- Include footer -->
<?php include '../includes/footer.php'; ?>


**ajax.js**
javascript
$(document).ready(function() {
    $('#create-analysis-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/تحليلات.php',
            data: formData,
            success: function(response) {
                if (response == 'success') {
                    window.location.href = '../list_تحليلات.php';
                } else {
                    alert('Error: ' + response);
                }
            }
        });
    });
});


**تحليلات.php (backend)**

<?php
// Include database connection
include '../includes/db.php';

// Check if form data is submitted
if (isset($_POST['title']) && isset($_POST['description']) && isset($_POST['status'])) {
    // Insert data into database
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $sql = "INSERT INTO تحليلات (title, description, status) VALUES ('$title', '$description', '$status')";
    if (mysqli_query($conn, $sql)) {
        echo 'success';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

// Close database connection
mysqli_close($conn);
?>