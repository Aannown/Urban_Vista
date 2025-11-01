<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Unit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 900px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2, h5 {
            color: #0d47a1;
        }

        .btn-primary {
            background-color: #0d47a1;
            border-color: #0d47a1;
        }

        .btn-primary:hover {
            background-color: #093170;
            border-color: #08285e;
        }

        label {
            font-weight: 500;
            color: #333;
        }

        .form-control::placeholder {
            color: #bbb;
        }

        textarea {
            resize: none;
        }


        
    </style>
</head>
<body>
<a href="<?= base_url('/Triovista/dashboard') ?>" class="btn btn-secondary btn-sm btn-back">
    &larr; Back to Dashboard
</a>

<div class="container mt-5">
    <h2 class="mb-4">Edit Unit</h2>
    <form action="<?= base_url('/Triovista/units/update') ?>" method="post">
        <?= csrf_field() ?>

        <!-- Hidden field for the unit's slug -->
        <input type="hidden" name="slug" value="<?= esc($unit['slug']) ?>">

        <div class="row g-3">
            <div class="col-md-6">
                <label for="unit_type" class="form-label">Unit Type</label>
                <input type="text" name="unit_type" class="form-control" value="<?= esc($unit['unit_type']) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="building_name" class="form-label">Building Name</label>
                <input type="text" name="building_name" class="form-control" value="<?= esc($unit['building_name']) ?>" required>
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label for="location" class="form-label">Location</label>
            <textarea name="location" class="form-control" rows="2" required><?= esc($unit['location']) ?></textarea>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= esc($unit['price']) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="monthly_rent" class="form-label">Monthly Rent</label>
                <input type="number" step="0.01" name="monthly_rent" class="form-control" value="<?= esc($unit['monthly_rent']) ?>" required>
            </div>
        </div>

        <h5 class="mt-4">Nearby Landmarks</h5>
        <div class="row g-2">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="col-md-6">
                    <input type="text" name="nearby_<?= $i ?>" class="form-control" value="<?= esc($unit['nearby_' . $i]) ?>" placeholder="Nearby <?= $i ?>">
                </div>
            <?php endfor; ?>
        </div>

        <h5 class="mt-4">Amenities</h5>
        <div class="row g-2">
            <?php for ($i = 1; $i <= 6; $i++): ?>
                <div class="col-md-4">
                    <input type="text" name="amenity_<?= $i ?>" class="form-control" value="<?= esc($unit['amenity_' . $i]) ?>" placeholder="Amenity <?= $i ?>">
                </div>
            <?php endfor; ?>
        </div>

        <div class="mb-3 mt-4">
            <label for="unit_description" class="form-label">Unit Description</label>
            <textarea name="unit_description" class="form-control" rows="4"><?= esc($unit['unit_description']) ?></textarea>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Save Changes</button>
        </div>
    </form>
</div>

</body>
</html>
