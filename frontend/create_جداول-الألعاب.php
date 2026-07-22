**create_جداول-الألعاب.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $image = $_FILES['image'];

    // Validate form data
    if (empty($name) || empty($description)) {
        $error = 'Please fill in all fields';
    } elseif (!is_uploaded_file($image['tmp_name'])) {
        $error = 'Invalid image file';
    } else {
        // Insert data into database
        $sql = "INSERT INTO جداول_الألعاب (name, description, image) VALUES (?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $description, $image['name']]);

        // Redirect to list page
        header('Location: list_جداول-الألعاب.php');
        exit;
    }
}

// Include header
require_once '../backend/header.php';

// Include form
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Create جداول الألعاب</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-900">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter name">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-slate-900">Description:</label>
            <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter description"></textarea>
        </div>
        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-slate-900">Image:</label>
            <input type="file" id="image" name="image" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create</button>
    </form>
</div>

<?php
// Include footer
require_once '../backend/footer.php';
?>


**create_جداول-الألعاب.js**
javascript
$(document).ready(function() {
    $('#create-form').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: '../backend/جداول-الألعاب.php',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                if (data === 'success') {
                    window.location.href = 'list_جداول-الألعاب.php';
                } else {
                    alert('Error creating جداول الألعاب');
                }
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
            }
        });
    });
});


**backend/جداول-الألعاب.php**

<?php
// Include database connection
require_once '../db.php';

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $image = $_FILES['image'];

    // Validate form data
    if (empty($name) || empty($description)) {
        echo 'error';
    } elseif (!is_uploaded_file($image['tmp_name'])) {
        echo 'error';
    } else {
        // Insert data into database
        $sql = "INSERT INTO جداول_الألعاب (name, description, image) VALUES (?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $description, $image['name']]);

        // Redirect to list page
        echo 'success';
    }
}