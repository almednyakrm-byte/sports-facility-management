**edit_جداول-الألعاب.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/جداول-الألعاب.php?id=' . $id), true);

// Check if record exists
if (!$existingRecord) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title
$pageTitle = 'تعديل جدول الألعاب';

// Include header
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6">
    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $pageTitle ?></h1>

    <form id="edit-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 mb-4">
            <label for="name" class="block text-sm font-medium text-slate-900">اسم الجدول</label>
            <input type="text" id="name" name="name" class="block w-full p-2 text-sm text-slate-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" value="<?= $existingRecord['name'] ?>">
        </div>
        <div class="grid grid-cols-1 gap-4 mb-4">
            <label for="description" class="block text-sm font-medium text-slate-900">وصف الجدول</label>
            <textarea id="description" name="description" class="block w-full p-2 text-sm text-slate-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"><?= $existingRecord['description'] ?></textarea>
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">حفظ التغييرات</button>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/جداول-الألعاب.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX PUT request
    document.getElementById('edit-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        fetch('../backend/جداول-الألعاب.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/جداول-الألعاب.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'ID not set'));
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if record exists
$record = get_record_by_id($id);

if (!$record) {
    echo json_encode(array('error' => 'Record not found'));
    exit;
}

// Update record via PUT request
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents('php://input'), $data);
    update_record($id, $data);
    echo json_encode(array('success' => true));
    exit;
}

// Get record details
function get_record_by_id($id) {
    // Implement database query to get record details
    // For example:
    $db = new PDO('sqlite:database.db');
    $stmt = $db->prepare('SELECT * FROM جداول_الألعاب WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    return $stmt->fetch();
}

// Update record
function update_record($id, $data) {
    // Implement database query to update record
    // For example:
    $db = new PDO('sqlite:database.db');
    $stmt = $db->prepare('UPDATE جداول_الألعاب SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':description', $data['description']);
    $stmt->execute();
}
?>