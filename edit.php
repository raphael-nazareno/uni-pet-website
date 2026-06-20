<?php
require_once 'includes/functions.inc';
require_login();

include 'includes/db_connect.inc';

$page_title = 'PetConnect | Edit Pet';

$pet_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$pet = null;
$error_message = '';
$errors = [];

if (!$pet_id) {
    $error_message = 'Invalid pet selected.';
} else {
    $sql = "SELECT pet_id, user_id, name, species, breed, age_years, age_months, gender, size, description, health_info, image_path, adoption_fee, status
            FROM pets
            WHERE pet_id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $pet_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $pet = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if (!$pet) {
            $error_message = 'Pet not found.';
        } elseif ((int) $pet['user_id'] !== current_user_id()) {
            $error_message = 'You are not allowed to edit this pet.';
            $pet = null;
        }
    } else {
        $error_message = 'Unable to prepare edit query.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pet) {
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

    $new_image_path = $pet['image_path'];
    $new_uploaded_file = false;
    $target_path = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was an error uploading the replacement image.';
        } else {
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

            $original_name = $_FILES['image']['name'] ?? '';
            $tmp_name = $_FILES['image']['tmp_name'] ?? '';
            $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

            if (!in_array($extension, $allowed_extensions, true)) {
                $errors[] = 'Replacement image must be jpg, jpeg, png, gif, or webp.';
            }

            $image_info = @getimagesize($tmp_name);
            if ($image_info === false) {
                $errors[] = 'Replacement file is not a valid image.';
            } elseif (!in_array($image_info['mime'], $allowed_mime_types, true)) {
                $errors[] = 'Replacement image type is not allowed.';
            }

            if (empty($errors)) {
                $upload_dir = __DIR__ . '/assets/images/pets/';

                if (!is_dir($upload_dir)) {
                    $errors[] = 'Upload directory does not exist.';
                } else {
                    $new_image_path = uniqid('pet_', true) . '.' . $extension;
                    $target_path = $upload_dir . $new_image_path;
                    $new_uploaded_file = true;
                }
            }
        }
    }

    if (empty($errors) && $new_uploaded_file) {
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $errors[] = 'Unable to upload the replacement image.';
        }
    }

    if (empty($errors)) {
        $age_years_int = (int) $age_years;
        $age_months_int = (int) $age_months;
        $adoption_fee_float = (float) $adoption_fee;
        $current_user_id = current_user_id();

        $update_sql = "UPDATE pets
                       SET name = ?,
                           species = ?,
                           breed = ?,
                           age_years = ?,
                           age_months = ?,
                           gender = ?,
                           size = ?,
                           description = ?,
                           health_info = ?,
                           image_path = ?,
                           adoption_fee = ?,
                           status = ?
                       WHERE pet_id = ?
                         AND user_id = ?";

        $update_stmt = mysqli_prepare($conn, $update_sql);

        if ($update_stmt) {
            mysqli_stmt_bind_param(
                $update_stmt,
                'sssiisssssdsii',
                $name,
                $species,
                $breed,
                $age_years_int,
                $age_months_int,
                $gender,
                $size,
                $description,
                $health_info,
                $new_image_path,
                $adoption_fee_float,
                $status,
                $pet_id,
                $current_user_id
            );

            if (mysqli_stmt_execute($update_stmt)) {
                mysqli_stmt_close($update_stmt);

                if ($new_uploaded_file && !empty($pet['image_path'])) {
                    $old_image_file = __DIR__ . '/assets/images/pets/' . $pet['image_path'];

                    if (is_file($old_image_file)) {
                        unlink($old_image_file);
                    }
                }

                mysqli_close($conn);

                set_flash('flash_success', 'Pet updated successfully.');
                header('Location: details.php?id=' . urlencode((string) $pet_id));
                exit;
            }

            mysqli_stmt_close($update_stmt);
            $errors[] = 'Unable to save pet changes.';
        } else {
            $errors[] = 'Unable to prepare update query.';
        }
    }

    if (!empty($errors) && $new_uploaded_file && $target_path !== '' && file_exists($target_path)) {
        unlink($target_path);
    }

    $pet['name'] = $name;
    $pet['species'] = $species;
    $pet['breed'] = $breed;
    $pet['age_years'] = $age_years;
    $pet['age_months'] = $age_months;
    $pet['gender'] = $gender;
    $pet['size'] = $size;
    $pet['description'] = $description;
    $pet['health_info'] = $health_info;
    $pet['adoption_fee'] = $adoption_fee;
    $pet['status'] = $status;
    $pet['image_path'] = $new_image_path;
}

mysqli_close($conn);

include 'includes/header.inc';
include 'includes/nav.inc';
?>

<main class="container py-4">
    <section class="edit-page">
        <h1 class="gradient-heading">Edit Pet</h1>

        <?php if ($error_message !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
        <?php elseif ($pet): ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="edit.php?id=<?= urlencode((string) $pet['pet_id']) ?>" method="post" enctype="multipart/form-data"
                novalidate>
                <div class="mb-3">
                    <label for="name" class="form-label">Pet Name</label>
                    <input type="text" class="form-control" id="name" name="name"
                        value="<?= htmlspecialchars($pet['name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="species" class="form-label">Species</label>
                    <select class="form-select" id="species" name="species" required>
                        <option value="Dog" <?= $pet['species'] === 'Dog' ? 'selected' : '' ?>>Dog</option>
                        <option value="Cat" <?= $pet['species'] === 'Cat' ? 'selected' : '' ?>>Cat</option>
                        <option value="Bird" <?= $pet['species'] === 'Bird' ? 'selected' : '' ?>>Bird</option>
                        <option value="Rabbit" <?= $pet['species'] === 'Rabbit' ? 'selected' : '' ?>>Rabbit</option>
                        <option value="Other" <?= $pet['species'] === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="breed" class="form-label">Breed</label>
                    <input type="text" class="form-control" id="breed" name="breed"
                        value="<?= htmlspecialchars($pet['breed'] ?? '') ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="age_years" class="form-label">Age (Years)</label>
                        <input type="number" class="form-control" id="age_years" name="age_years"
                            value="<?= htmlspecialchars((string) $pet['age_years']) ?>" min="0" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="age_months" class="form-label">Age (Months)</label>
                        <input type="number" class="form-control" id="age_months" name="age_months"
                            value="<?= htmlspecialchars((string) $pet['age_months']) ?>" min="0" max="11" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" id="gender" name="gender" required>
                        <option value="Male" <?= $pet['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $pet['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                        <option value="Unknown" <?= $pet['gender'] === 'Unknown' ? 'selected' : '' ?>>Unknown</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="size" class="form-label">Size</label>
                    <select class="form-select" id="size" name="size" required>
                        <option value="Small" <?= $pet['size'] === 'Small' ? 'selected' : '' ?>>Small</option>
                        <option value="Medium" <?= $pet['size'] === 'Medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="Large" <?= $pet['size'] === 'Large' ? 'selected' : '' ?>>Large</option>
                        <option value="Extra Large" <?= $pet['size'] === 'Extra Large' ? 'selected' : '' ?>>Extra Large
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description"
                        required><?= htmlspecialchars($pet['description']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="health_info" class="form-label">Health Information</label>
                    <textarea class="form-control" id="health_info"
                        name="health_info"><?= htmlspecialchars($pet['health_info'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="adoption_fee" class="form-label">Adoption Fee</label>
                    <input type="number" step="0.01" class="form-control" id="adoption_fee" name="adoption_fee"
                        value="<?= htmlspecialchars((string) $pet['adoption_fee']) ?>" min="0" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Available" <?= $pet['status'] === 'Available' ? 'selected' : '' ?>>Available</option>
                        <option value="Pending" <?= $pet['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Adopted" <?= $pet['status'] === 'Adopted' ? 'selected' : '' ?>>Adopted</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Replace Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>