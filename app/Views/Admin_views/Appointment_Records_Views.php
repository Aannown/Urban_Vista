<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment History</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 1000px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #0d47a1;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .btn-back {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 1000;
        }

        .table thead th {
            background-color: #e3f2fd;
            color: #0d47a1;
        }
    </style>
</head>
<body>

<!-- Back Button -->
<a href="<?= base_url('/Triovista/dashboard') ?>" class="btn btn-secondary btn-sm btn-back">
    &larr; Back to Dashboard
</a>

<div class="container mt-5">
    <h2 class="mb-4">Appointment History</h2>

    <?php if (!empty($appointmentHistory)): ?>
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-sm">
            <thead>
                <tr>
                    <th>Client Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Preferred Date</th>
                    <th>Preferred Time</th>
                    <th>Status</th>
                    <th>Building</th>
                    <th>Confirmation Code</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointmentHistory as $item): ?>
                <tr>
                    <td><?= esc($item['client_name']) ?></td>
                    <td><?= esc($item['contact']) ?></td>
                    <td><?= esc($item['email']) ?></td>
                    <td><?= esc($item['preferred_date']) ?></td>
                    <td><?= esc($item['preferred_time']) ?></td>
                    <td class="<?= $item['schedule_status'] === 'confirmed' ? 'text-success' : 'text-danger' ?>">
                        <?= ucfirst(esc($item['schedule_status'])) ?>
                    </td>
                    <td><?= esc($item['building_name']) ?></td>
                    <td><?= esc($item['confirmation_code']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p class="text-muted">You have no confirmed or denied appointments.</p>
    <?php endif; ?>
</div>

</body>
</html>
