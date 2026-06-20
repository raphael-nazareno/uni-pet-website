<?php
$page_title = 'PetConnect | Browse Pets';

include 'includes/header.inc';
include 'includes/nav.inc';
include 'includes/db_connect.inc';

$pets = [];

$sql = "SELECT pets.*, users.user_id AS owner_user_id, users.username AS owner_username
        FROM pets
        LEFT JOIN users ON pets.user_id = users.user_id
        ORDER BY pets.created_at DESC";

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
    mysqli_close($conn);
}
?>

<main>
    <div class="container">
        <h1 class="gradient-heading">All Available Pets</h1>

        <div class="row g-4 align-items-start">
            <aside class="col-12 col-lg-4">
                <img src="assets/images/pets_banner.jpg" alt="Pets banner" class="img-fluid rounded-3 w-100">
            </aside>

            <section class="col-12 col-lg-8">
                <div class="table-wrapper">
                    <table class="pets-table">
                        <thead>
                            <tr>
                                <th>NAME</th>
                                <th>SPECIES</th>
                                <th>BREED</th>
                                <th>SIZE</th>
                                <th>FEE ($)</th>
                                <th>OWNER</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pets)): ?>
                                <?php foreach ($pets as $pet): ?>
                                    <tr>
                                        <td>
                                            <a href="details.php?id=<?= urlencode((string) $pet['pet_id']) ?>">
                                                <?= htmlspecialchars($pet['name']) ?>
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($pet['species']) ?></td>
                                        <td><?= htmlspecialchars($pet['breed'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($pet['size']) ?></td>
                                        <td><?= htmlspecialchars(number_format((float) $pet['adoption_fee'], 2)) ?></td>
                                        <td>
                                            <?php if (!empty($pet['owner_user_id']) && !empty($pet['owner_username'])): ?>
                                                <a class="owner-link"
                                                    href="owner.php?id=<?= urlencode((string) $pet['owner_user_id']) ?>">
                                                    <span class="material-icons owner-icon">person</span>
                                                    <?= htmlspecialchars($pet['owner_username']) ?>
                                                </a>
                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">No pets found in the database.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</main>

<?php include 'includes/footer.inc'; ?>