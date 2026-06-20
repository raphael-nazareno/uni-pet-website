<?php
$pet_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$pet = null;

include 'includes/db_connect.inc';

require_once 'includes/functions.inc';

$sql = "SELECT pets.*,
               users.user_id AS owner_user_id,
               users.username AS owner_username,
               users.email AS owner_email,
               users.phone AS owner_phone,
               users.location AS owner_location
        FROM pets
        LEFT JOIN users ON pets.user_id = users.user_id
        WHERE pets.pet_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $pet_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result) {
        $pet = mysqli_fetch_assoc($result);
    }

    mysqli_stmt_close($stmt);
}


$page_title = $pet ? 'PetConnect | ' . $pet['name'] : 'PetConnect | Pet Details';

include 'includes/header.inc';
include 'includes/nav.inc';
?>

<main>
    <div class="container details-page">
        <?php if ($pet): ?>
            <?php $status_class = strtolower($pet['status']); ?>

            <div class="row g-4 align-items-start details-layout">
                <div class="col-12 col-lg-5">
                    <div class="details-image-wrap">
                        <img src="assets/images/pets/<?= htmlspecialchars($pet['image_path']) ?>"
                            alt="<?= htmlspecialchars($pet['name']) ?>" class="details-image img-fluid">
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <section class="details-content">
                        <h1 class="gradient-heading details-title"><?= htmlspecialchars($pet['name']) ?></h1>

                        <div class="details-tags">
                            <span class="tag type"><?= htmlspecialchars($pet['species']) ?></span>
                            <span class="tag status <?= htmlspecialchars(strtolower($pet['status'])) ?>">
                                <?= htmlspecialchars($pet['status']) ?>
                            </span>
                        </div>

                        <div class="details-info-table">
                            <div class="details-info-row">
                                <div class="details-label">Breed</div>
                                <div class="details-value"><?= htmlspecialchars($pet['breed'] ?? 'Unknown') ?></div>
                            </div>
                            <div class="details-info-row">
                                <div class="details-label">Age</div>
                                <div class="details-value">
                                    <?= htmlspecialchars((string) $pet['age_years']) ?> years,
                                    <?= htmlspecialchars((string) $pet['age_months']) ?> months
                                </div>
                            </div>
                            <div class="details-info-row">
                                <div class="details-label">Gender</div>
                                <div class="details-value"><?= htmlspecialchars($pet['gender']) ?></div>
                            </div>
                            <div class="details-info-row">
                                <div class="details-label">Size</div>
                                <div class="details-value"><?= htmlspecialchars($pet['size']) ?></div>
                            </div>
                            <div class="details-info-row">
                                <div class="details-label">Adoption Fee</div>
                                <div class="details-value">
                                    $<?= htmlspecialchars(number_format((float) $pet['adoption_fee'], 2)) ?>
                                </div>
                            </div>
                        </div>

                        <section class="details-text-section">
                            <h2 class="details-subheading details-subheading-description">
                                <span class="material-icons">description</span>
                                Description
                            </h2>
                            <p><?= nl2br(htmlspecialchars($pet['description'])) ?></p>
                        </section>

                        <section class="details-text-section">
                            <h2 class="details-subheading details-subheading-health">
                                <span class="material-icons">health_and_safety</span>
                                Health Information
                            </h2>
                            <p><?= nl2br(htmlspecialchars($pet['health_info'] ?? 'No health information provided.')) ?></p>
                        </section>


                        <?php if (!empty($pet['owner_username']) || !empty($pet['owner_email']) || !empty($pet['owner_phone']) || !empty($pet['owner_location'])): ?>
                            <section class="details-text-section contact-owner-section">
                                <h2 class="details-subheading">Contact Owner</h2>

                                <?php if (!empty($pet['owner_username'])): ?>
                                    <p>
                                        <span class="material-icons">person</span>
                                        <span class="contact-label">Name:</span>
                                        <?= htmlspecialchars($pet['owner_username']) ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($pet['owner_email'])): ?>
                                    <p>
                                        <span class="material-icons">email</span>
                                        <span class="contact-label">Email:</span>
                                        <a href="mailto:<?= htmlspecialchars($pet['owner_email']) ?>">
                                            <?= htmlspecialchars($pet['owner_email']) ?>
                                        </a>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($pet['owner_phone'])): ?>
                                    <p>
                                        <span class="material-icons">phone</span>
                                        <span class="contact-label">Phone:</span>
                                        <?= htmlspecialchars($pet['owner_phone']) ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($pet['owner_location'])): ?>
                                    <p>
                                        <span class="material-icons">location_on</span>
                                        <span class="contact-label">Location:</span>
                                        <?= htmlspecialchars($pet['owner_location']) ?>
                                    </p>
                                <?php endif; ?>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($pet['owner_user_id']) && (int) $pet['owner_user_id'] === current_user_id()): ?>
                            <div class="details-owner-actions">
                                <a href="edit.php?id=<?= urlencode((string) $pet['pet_id']) ?>" class="btn details-edit-btn">
                                    <span class="material-icons">edit</span>
                                    Edit
                                </a>

                                <button type="button" class="btn details-delete-btn" data-bs-toggle="modal"
                                    data-bs-target="#deletePetModal">
                                    <span class="material-icons">delete</span>
                                    Delete
                                </button>
                            </div>
                        <?php endif; ?>


                    </section>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning mt-4">
                Pet not found. Please return to the Browse Pets page and choose a valid pet.
            </div>
        <?php endif; ?>
    </div>
</main>

<?php if ($pet && !empty($pet['owner_user_id']) && (int) $pet['owner_user_id'] === current_user_id()): ?>
    <div class="modal fade" id="deletePetModal" tabindex="-1" aria-labelledby="deletePetModalLabel" aria-hidden="true">
        <div class="modal-dialog delete-modal-dialog">
            <div class="modal-content delete-modal-content">
                <div class="modal-header delete-modal-header">
                    <h2 class="modal-title delete-modal-title" id="deletePetModalLabel">
                        <span class="material-icons">warning</span>
                        Confirm Deletion
                    </h2>
                    <button type="button" class="btn-close delete-modal-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body delete-modal-body">
                    <p>Are you sure you want to delete <strong><?= htmlspecialchars($pet['name']) ?></strong> listing?</p>
                    <p class="delete-warning-text">This action cannot be undone.</p>
                </div>

                <div class="modal-footer delete-modal-footer">
                    <button type="button" class="btn delete-cancel-btn" data-bs-dismiss="modal">
                        <span class="material-icons">cancel</span>
                        Cancel
                    </button>

                    <form action="delete_pet.php" method="post" class="d-inline">
                        <input type="hidden" name="pet_id" value="<?= htmlspecialchars((string) $pet['pet_id']) ?>">
                        <button type="submit" class="btn delete-confirm-btn">
                            <span class="material-icons">delete</span>
                            Yes, Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.inc'; ?>