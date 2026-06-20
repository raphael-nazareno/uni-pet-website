<?php
require_once 'includes/functions.inc';
require_login();

include 'includes/db_connect.inc';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('flash_error', 'Invalid delete request.');
    header('Location: index.php');
    exit;
}

$pet_id = filter_input(INPUT_POST, 'pet_id', FILTER_VALIDATE_INT);
$current_user_id = current_user_id();

if (!$pet_id || !$current_user_id) {
    set_flash('flash_error', 'Invalid pet selected for deletion.');
    header('Location: index.php');
    exit;
}

$select_sql = "SELECT pet_id, user_id, image_path, name
               FROM pets
               WHERE pet_id = ?";
$select_stmt = mysqli_prepare($conn, $select_sql);

if (!$select_stmt) {
    set_flash('flash_error', 'Unable to prepare delete lookup.');
    header('Location: index.php');
    exit;
}

mysqli_stmt_bind_param($select_stmt, 'i', $pet_id);
mysqli_stmt_execute($select_stmt);
$select_result = mysqli_stmt_get_result($select_stmt);
$pet = $select_result ? mysqli_fetch_assoc($select_result) : null;
mysqli_stmt_close($select_stmt);

if (!$pet) {
    mysqli_close($conn);
    set_flash('flash_error', 'Pet not found.');
    header('Location: index.php');
    exit;
}

if ((int) $pet['user_id'] !== $current_user_id) {
    mysqli_close($conn);
    set_flash('flash_error', 'You are not allowed to delete this pet.');
    header('Location: details.php?id=' . urlencode((string) $pet_id));
    exit;
}

$delete_sql = "DELETE FROM pets
               WHERE pet_id = ?
                 AND user_id = ?";
$delete_stmt = mysqli_prepare($conn, $delete_sql);

if (!$delete_stmt) {
    mysqli_close($conn);
    set_flash('flash_error', 'Unable to prepare delete query.');
    header('Location: details.php?id=' . urlencode((string) $pet_id));
    exit;
}

mysqli_stmt_bind_param($delete_stmt, 'ii', $pet_id, $current_user_id);

if (mysqli_stmt_execute($delete_stmt)) {
    mysqli_stmt_close($delete_stmt);
    mysqli_close($conn);

    if (!empty($pet['image_path'])) {
        $image_file = __DIR__ . '/assets/images/pets/' . $pet['image_path'];
        if (is_file($image_file)) {
            unlink($image_file);
        }
    }

    set_flash('flash_success', 'Pet deleted successfully.');
    header('Location: pets.php');
    exit;
}

mysqli_stmt_close($delete_stmt);
mysqli_close($conn);

set_flash('flash_error', 'Unable to delete pet.');
header('Location: details.php?id=' . urlencode((string) $pet_id));
exit;