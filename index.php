<?php
$page_title = 'PetConnect | Home';

include 'includes/header.inc';
include 'includes/nav.inc';
include 'includes/db_connect.inc';

$latest_pets = [];

$sql = "SELECT pets.pet_id,
               pets.name,
               pets.species,
               pets.breed,
               pets.adoption_fee,
               pets.image_path,
               users.username AS owner_username
        FROM pets
        LEFT JOIN users ON pets.user_id = users.user_id
        ORDER BY pets.created_at DESC, pets.pet_id DESC
        LIMIT 4";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $latest_pets[] = $row;
        }
    }

    mysqli_stmt_close($stmt);
}
?>

<main>
    <section class="carousel-section">
        <div id="pet-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/images/pets/1.jpg" alt="Buddy" class="d-block w-100 carousel-img">
                    <div class="carousel-caption">
                        <div class="carousel-pet-name">Buddy</div>
                        <a href="details.php?id=1" class="btn btn-light btn-sm carousel-details-btn">
                            <span class="material-icons">visibility</span>
                            View Details
                        </a>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="assets/images/pets/2.jpg" alt="Whiskers" class="d-block w-100 carousel-img">
                    <div class="carousel-caption">
                        <div class="carousel-pet-name">Whiskers</div>
                        <a href="details.php?id=2" class="btn btn-light btn-sm carousel-details-btn">
                            <span class="material-icons">visibility</span>
                            View Details
                        </a>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="assets/images/pets/3.jpg" alt="Max" class="d-block w-100 carousel-img">
                    <div class="carousel-caption">
                        <div class="carousel-pet-name">Max</div>
                        <a href="details.php?id=3" class="btn btn-light btn-sm carousel-details-btn">
                            <span class="material-icons">visibility</span>
                            View Details
                        </a>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="assets/images/pets/5.jpg" alt="Charlie" class="d-block w-100 carousel-img">
                    <div class="carousel-caption">
                        <div class="carousel-pet-name">Charlie</div>
                        <a href="details.php?id=5" class="btn btn-light btn-sm carousel-details-btn">
                            <span class="material-icons">visibility</span>
                            View Details
                        </a>
                    </div>
                </div>

                <button class="carousel-control-prev custom-carousel-btn" type="button" data-bs-target="#pet-carousel"
                    data-bs-slide="prev" aria-label="Previous slide">
                    <span class="material-icons">arrow_back_ios_new</span>
                </button>

                <button class="carousel-control-next custom-carousel-btn" type="button" data-bs-target="#pet-carousel"
                    data-bs-slide="next" aria-label="Next slide">
                    <span class="material-icons">arrow_forward_ios</span>
                </button>
            </div>
    </section>

    <section class="recent-pets-section">
        <div class="container">
            <h2>
                <span class="material-icons">favorite</span>
                Recently Added Pets
            </h2>

            <div class="row gy-4">
                <?php if (!empty($latest_pets)): ?>
                    <?php foreach ($latest_pets as $pet): ?>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card pet-card">
                                <img src="assets/images/pets/<?= htmlspecialchars($pet['image_path']) ?>" class="card-img-top"
                                    alt="<?= htmlspecialchars($pet['name']) ?>">
                                <div class="card-body">
                                    <h3 class="card-title"><?= htmlspecialchars($pet['name']) ?></h3>
                                    <p class="card-description">
                                        <?= htmlspecialchars($pet['species']) ?> · <?= htmlspecialchars($pet['breed'] ?? '') ?>
                                    </p>
                                    <p class="card-text">
                                        $<?= htmlspecialchars(number_format((float) $pet['adoption_fee'], 2)) ?></p>
                                    <?php if (!empty($pet['owner_username'])): ?>
                                        <p class="pet-owner">
                                            <?= htmlspecialchars($pet['owner_username']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <a href="details.php?id=<?= urlencode((string) $pet['pet_id']) ?>"
                                        class="btn btn-primary btn-sm home-details-btn">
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
                            No pets found in the database yet.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>