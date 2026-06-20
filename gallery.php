<?php
$page_title = 'PetConnect | Gallery';

include 'includes/header.inc';
include 'includes/nav.inc';
include 'includes/db_connect.inc';

$pets = [];

$sql = "SELECT pet_id, name, species, breed, adoption_fee, image_path, status
        FROM pets
        ORDER BY pet_id ASC";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $pets[] = $row;
        }
    }

    mysqli_stmt_close($stmt);
}
?>

<main>
    <section class="gallery-section">
        <div class="container">
            <div class="gallery-header">
                <h1 class="gradient-heading">Pet Gallery</h1>

                <div class="gallery-filter">
                    <label for="statusFilter">
                        <span class="material-icons">filter_list</span>
                        Filter by Status:
                    </label>
                    <select id="statusFilter">
                        <option value="all">Show All</option>
                        <option value="available">Available</option>
                        <option value="pending">Pending</option>
                        <option value="adopted">Adopted</option>
                    </select>
                </div>
            </div>

            <div class="row gy-4">
                <?php if (!empty($pets)): ?>
                    <?php foreach ($pets as $pet): ?>
                        <?php
                        $status_class = strtolower($pet['status']);
                        ?>
                        <div class="col-12 col-md-4 col-lg-3 gallery-item" data-status="<?= htmlspecialchars($status_class) ?>">
                            <div class="card pet-card">
                                <img src="assets/images/pets/<?= htmlspecialchars($pet['image_path']) ?>"
                                    class="card-img-top thumb" alt="<?= htmlspecialchars($pet['name']) ?>"
                                    data-bs-toggle="modal" data-bs-target="#imageModal"
                                    data-title="<?= htmlspecialchars($pet['name']) ?>">
                                <div class="card-body">
                                    <h2 class="card-title">
                                        <a class="gallery-title-link"
                                            href="details.php?id=<?= urlencode((string) $pet['pet_id']) ?>">
                                            <?= htmlspecialchars($pet['name']) ?>
                                        </a>
                                    </h2>
                                    <div class="pet-tags">
                                        <span class="tag type"><?= htmlspecialchars($pet['species']) ?></span>
                                        <span class="tag status <?= htmlspecialchars($status_class) ?>">
                                            <?= htmlspecialchars($pet['status']) ?>
                                        </span>
                                    </div>
                                    <p class="card-description"><?= htmlspecialchars($pet['breed'] ?? '') ?></p>
                                    <p class="card-text">
                                        $<?= htmlspecialchars(number_format((float) $pet['adoption_fee'], 2)) ?></p>
                                    <a href="details.php?id=<?= urlencode((string) $pet['pet_id']) ?>"
                                        class="btn btn-primary btn-sm gallery-view-details-btn">
                                        <span class="material-icons">visibility</span>
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-warning">
                            No pets found in the database.
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 id="modalTitle" class="modal-title"></h2>
                            <span class="material-icons">photo</span>
                            <span id="modalTitleText">Pet name</span>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close image preview"></button>
                        </div>

                        <div class="modal-body">
                            <img id="modalImage" src="assets/images/favicon.ico" class="img-fluid" alt="Preview">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>