<?php require_once 'includes/functions.inc';
require_login();

include 'includes/db_connect.inc';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('flash_error', 'Invalid request.');
    header('Location: add.php');
    exit;
}

$current_user_id = current_user_id();
$name = trim($_POST['name'] ?? '');
$species = trim($_POST['species'] ?? '');
$breed = trim($_POST['breed'] ?? '');
$age_years = trim($_POST['age_years'] ?? '');
$age_months = trim($_POST['age_months'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$size = trim($_POST['size'] ?? '');
$description = trim($_POST['description'] ?? '');
$health_info = trim($_POST['health_info'] ?? '');
$adoption_fee = trim($_POST['adoption_fee'] ?? '');
$status = trim($_POST['status'] ?? '');
$errors = [];
if ($current_user_id === null) {
    $errors[] = 'You must be logged in to add a pet.';
}
if ($name === '') {
    $errors[] = 'Pet name is required.';
}
if ($species === '') {
    $errors[] = 'Species is required.';
}
if ($description === '') {
    $errors[] = 'Description is required.';
}
if ($gender === '') {
    $errors[] = 'Gender is required.';
}
if ($size === '') {
    $errors[] = 'Size is required.';
}
if ($status === '') {
    $errors[] = 'Status is required.';
}
if ($age_years === '' || filter_var($age_years, FILTER_VALIDATE_INT) === false || (int) $age_years < 0) {
    $errors[] = 'Age (years) must be a valid non-negative whole number.';
}
if ($age_months === '' || filter_var($age_months, FILTER_VALIDATE_INT) === false || (int) $age_months < 0 || (int) $age_months > 11) {
    $errors[] = 'Age (months) must be a valid whole number between 0 and 11.';
}
if ($adoption_fee === '' || !is_numeric($adoption_fee) || (float) $adoption_fee < 0) {
    $errors[] = 'Adoption fee must be a valid non-negative number.';
}
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$image_path = '';
$target_path = '';
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'A pet image is required.';
} else {
    $original_name = $_FILES['image']['name'] ?? '';
    $tmp_name = $_FILES['image']['tmp_name'] ?? '';
    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed_extensions, true)) {
        $errors[] = 'Image must be jpg, jpeg, png, gif, or webp.';
    }
    $image_info = @getimagesize($tmp_name);
    if ($image_info === false) {
        $errors[] = 'Uploaded file is not a valid image.';
    } elseif (!in_array($image_info['mime'], $allowed_mime_types, true)) {
        $errors[] = 'Uploaded image type is not allowed.';
    }
    if (empty($errors)) {
        $upload_dir = __DIR__ . '/assets/images/pets/';
        if (!is_dir($upload_dir)) {
            $errors[] = 'Upload directory does not exist.';
        } else {
            $unique_filename = uniqid('pet_', true) . '.' . $extension;
            $image_path = $unique_filename;
            $target_path = $upload_dir . $unique_filename;
        }
    }
}
if (!empty($errors)) {
    set_flash('flash_error', implode(' ', $errors));
    header('Location: add.php');
    exit;
}
if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
    set_flash('flash_error', 'Unable to upload the pet image.');
    header('Location: add.php');
    exit;
}
$age_years_int = (int) $age_years;
$age_months_int = (int) $age_months;
$adoption_fee_float = (float) $adoption_fee;
$sql = "INSERT INTO pets ( user_id, name, species, breed, age_years, age_months, gender, size, description, health_info, image_path, adoption_fee, status, created_at ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    if ($image_path !== '' && file_exists($target_path)) {
        unlink($target_path);
    }
    set_flash('flash_error', 'Unable to prepare add-pet query.');
    header('Location: add.php');
    exit;
}
mysqli_stmt_bind_param($stmt, 'isssiisssssds', $current_user_id, $name, $species, $breed, $age_years_int, $age_months_int, $gender, $size, $description, $health_info, $image_path, $adoption_fee_float, $status);
if (mysqli_stmt_execute($stmt)) {
    $new_pet_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    set_flash('flash_success', 'Pet added successfully.');
    header('Location: details.php?id=' . urlencode((string) $new_pet_id));
    exit;
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
if ($image_path !== '' && file_exists($target_path)) {
    unlink($target_path);
}
set_flash('flash_error', 'Unable to save the pet record.');
header('Location: add.php');
exit;