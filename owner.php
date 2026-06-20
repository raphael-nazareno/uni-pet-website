<?php
$page_title = 'PetConnect | Owner Pets';

include 'includes/header.inc';
include 'includes/nav.inc';
include 'includes/db_connect.inc';

$owner_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$owner_name = '';
$owner_location = '';
$pets = [];
$error_message = '';

if (!$owner_id) {
    $error_message = 'Invalid owner selected.';
} else {
    $owner_sql = "SELECT user_id, username, location FROM users WHERE user_id = ?";
    $owner_stmt = mysqli_prepare($conn, $owner_sql);

    if ($owner_stmt) {
        mysqli_stmt_bind_param($owner_stmt, 'i', $owner_id);
        mysqli_stmt_execute($owner_stmt);
        $owner_result = mysqli_stmt_get_result($owner_stmt);
        $owner = $owner_result ? mysqli_fetch_assoc($owner_result) : null;
        mysqli_stmt_close($owner_stmt);

        if ($owner) {
            $owner_name = $owner['username'];
            $owner_location = $owner['location'] ?? '';

            $pets_sql = "SELECT pet_id, name, species, breed, image_path, status, adoption_fee
                         FROM pets
                         WHERE user_id = ?
                         ORDER BY created_at DESC";
            $pets_stmt = mysqli_prepare($conn, $pets_sql);

            if ($pets_stmt) {
                mysqli_stmt_bind_param($pets_stmt, 'i', $owner_id);
                mysqli_stmt_execute($pets_stmt);
                $pets_result = mysqli_stmt_get_result($pets_stmt);

                if ($pets_result) {
                    while ($row = mysqli_fetch_assoc($pets_result)) {
                        $pets[] = $row;
                    }
                }

                mysqli_stmt_close($pets_stmt);
            } else {
                $error_message = 'Unable to load owner pets.';
            }
        } else {
            $error_message = 'Owner not found.';
        }
    } else {
        $error_message = 'Unable to prepare owner query.';
    }
}

mysqli_close($conn);
?>

<main class="container py-4">
    <section class="owner-page">
        <?php if ($error_message !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
        <?php else: ?>
            <h1 class="gradient-heading">Pets by <?= htmlspecialchars($owner_name) ?></h1>

            <?php if ($owner_location !== ''): ?>
                <p class="owner-location">
                    <span class="material-icons">location_on</span>
                    Location: <?= htmlspecialchars($owner_location) ?>
                </p>
            <?php endif; ?>

            <hr class="owner-divider">

            <?php if (!empty($pets)): ?>
                <div class="row gy-4">
                    <?php foreach ($pets as $pet): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card pet-card h-100">
                                <img src="assets/images/pets/<?= htmlspecialchars($pet['image_path']) ?>" class="card-img-top"
                                    alt="<?= htmlspecialchars($pet['name']) ?>">

                                <div class="card-body">
                                    <h2 class="card-title owner-card-title">
                                        <?= htmlspecialchars($pet['name']) ?>
                                    </h2>

                                    <div class="pet-tags">
                                        <span class="tag type"><?= htmlspecialchars($pet['species']) ?></span>
                                        <span class="tag status <?= htmlspecialchars(strtolower($pet['status'])) ?>">
                                            <?= htmlspecialchars($pet['status']) ?>
                                        </span>
                                    </div>

                                    <p class="card-description"><?= htmlspecialchars($pet['breed'] ?? '') ?></p>

                                    <p class="card-text">
                                        $<?= htmlspecialchars(number_format((float) $pet['adoption_fee'], 2)) ?>
                                    </p>

                                    <a href="details.php?id=<?= urlencode((string) $pet['pet_id']) ?>"
                                        class="btn btn-primary btn-sm gallery-view-details-btn">
                                        <span class="material-icons">visibility</span>
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">This owner has not listed any pets yet.</div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>