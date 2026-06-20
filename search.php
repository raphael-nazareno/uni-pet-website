<?php
$page_title = 'PetConnect | Search';

include 'includes/header.inc';
include 'includes/nav.inc';
include 'includes/db_connect.inc';

$search_term = trim($_GET['q'] ?? '');
$results = [];
$error_message = '';

if ($search_term !== '') {
    $like_term = '%' . $search_term . '%';

    $sql = "SELECT pet_id, name, species, breed, image_path, status
        FROM pets
        WHERE name LIKE ?
           OR species LIKE ?
           OR breed LIKE ?
           OR description LIKE ?
        ORDER BY created_at DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ssss', $like_term, $like_term, $like_term, $like_term);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $results[] = $row;
            }
        }

        mysqli_stmt_close($stmt);
    } else {
        $error_message = 'Unable to prepare search query.';
    }
}

mysqli_close($conn);
?>

<main class="container py-4">
    <section class="search-page">
        <h1 class="gradient-heading">Search Pets</h1>
        <p>Search by pet name, breed, or description.</p>

        <form action="search.php" method="get" class="mb-4">
            <div class="row g-2">
                <div class="col-12 col-md-9">
                    <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($search_term) ?>"
                        placeholder="Search pets...">
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        Search
                        <span class="material-icons">search</span>
                    </button>
                </div>
            </div>
        </form>

        <?php if ($error_message !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php elseif ($search_term === ''): ?>
            <div class="alert alert-info">Enter a keyword to search for pets.</div>
        <?php elseif (!empty($results)): ?>
            <div class="row gy-4">
                <?php foreach ($results as $pet): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card pet-card h-100">
                            <img src="assets/images/pets/<?= htmlspecialchars($pet['image_path']) ?>" class="card-img-top"
                                alt="<?= htmlspecialchars($pet['name']) ?>">

                            <div class="card-body">
                                <h2 class="card-title">
                                    <a href="details.php?id=<?= urlencode((string) $pet['pet_id']) ?>">
                                        <?= htmlspecialchars($pet['name']) ?>
                                    </a>
                                </h2>

                                <p class="card-description">
                                    <?= htmlspecialchars($pet['breed'] ?? '') ?>
                                </p>

                                <div class="pet-tags">
                                    <span class="tag type">
                                        <?= htmlspecialchars($pet['species']) ?>
                                    </span>
                                    <span class="tag status <?= htmlspecialchars(strtolower($pet['status'])) ?>">
                                        <?= htmlspecialchars($pet['status']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                No pets matched "
                <?= htmlspecialchars($search_term) ?>".
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>