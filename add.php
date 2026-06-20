<?php
require_once 'includes/functions.inc';
require_login();

$page_title = 'PetConnect | Add Pet';
include 'includes/header.inc';
include 'includes/nav.inc';
include 'includes/db_connect.inc';
?>

<main>
    <div class="container">
        <h1 class="addPet-heading">
            <span class="material-icons">add_circle</span>
            <span class="gradient-heading">Add a New Pet for Adoption</span>
        </h1>

        <form id="petForm" class="needs-validation" action="process_add.php" method="post" enctype="multipart/form-data"
            novalidate>
            <div class="row gx-3 gy-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label">Pet Name *</label>
                    <input type="text" class="form-control form-control-lg" id="name" name="name"
                        placeholder="Enter pet name" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="species" class="form-label">Species *</label>
                    <select class="form-select form-select-lg" id="species" name="species" required>
                        <option value="" selected disabled>Select species</option>
                        <option value="Dog">Dog</option>
                        <option value="Cat">Cat</option>
                        <option value="Bird">Bird</option>
                        <option value="Rabbit">Rabbit</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="breed" class="form-label">Breed *</label>
                    <input type="text" class="form-control form-control-lg" id="breed" name="breed"
                        placeholder="Enter breed" required>
                </div>

                <div class="col-12 col-md-3">
                    <label for="age_years" class="form-label">Age (Years) *</label>
                    <input type="number" class="form-control form-control-lg" id="age_years" name="age_years"
                        placeholder="Years" min="0" required>
                </div>

                <div class="col-12 col-md-3">
                    <label for="age_months" class="form-label">Age (Months) *</label>
                    <input type="number" class="form-control form-control-lg" id="age_months" name="age_months"
                        placeholder="Months" min="0" max="11" required>
                </div>

                <div class="col-12 col-md-4">
                    <label for="gender" class="form-label">Gender *</label>
                    <select class="form-select form-select-lg" id="gender" name="gender" required>
                        <option value="" selected disabled>Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Unknown">Unknown</option>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="size" class="form-label">Size *</label>
                    <select class="form-select form-select-lg" id="size" name="size" required>
                        <option value="" selected disabled>Select size</option>
                        <option value="Small">Small</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                        <option value="Extra-large">Extra Large</option>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="adoption_fee" class="form-label">Adoption Fee ($) *</label>
                    <input type="number" class="form-control form-control-lg" id="adoption_fee" name="adoption_fee"
                        placeholder="Enter fee" min="0" step="0.01" required>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">Description *</label>
                    <textarea class="form-control" id="description" name="description" rows="4"
                        placeholder="Describe the pet's personality and characteristics" required></textarea>
                </div>

                <div class="col-12">
                    <label for="health_info" class="form-label">Health Information *</label>
                    <textarea class="form-control" id="health_info" name="health_info" rows="4"
                        placeholder="Enter health and vaccination information" required></textarea>
                </div>

                <div class="col-12">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-select form-select-lg" id="status" name="status" required>
                        <option value="" selected disabled>Select status</option>
                        <option value="Available">Available</option>
                        <option value="Pending">Pending</option>
                        <option value="Adopted">Adopted</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="image" class="form-label">
                        <span class="material-icons">add_photo_alternate</span>
                        Pet Photo *
                    </label>
                    <input type="file" id="image" name="image" class="file-input" aria-label="Upload pet image"
                        accept=".jpg,.jpeg,.png,.gif,.webp" required>
                </div>
            </div>

            <div id="errorMsg"></div>
            <div id="successMsg"></div>

            <div id="previewWrapper" class="preview-wrapper" style="display: none;">
                <p class="preview-label">Preview:</p>
                <div class="preview-card">
                    <img id="imagePreview" src="assets/images/favicon.ico" alt="Pet image preview"
                        class="preview-image">
                </div>
            </div>

            <div class="col-12 mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <span class="material-icons">save</span>
                    Add Pet
                </button>

                <button type="reset" class="btn btn-secondary">
                    <span class="material-icons">cancel</span>
                    Cancel
                </button>
            </div>
        </form>
    </div>
</main>

<?php include 'includes/footer.inc'; ?>