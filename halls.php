<?php
require_once __DIR__ . '/api_client.php';
$response = get_halls();
$halls = [];
$errorMessage = null;

if ($response['success']) {
    $halls = $response['data'];
} else {
    $errorMessage = $response['error'] ?? 'Unable to load halls.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Halls</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Halls</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="halls.php">Halls</a>
            <a href="bookings.php">Bookings</a>
            <a href="create_booking.php">Create Booking</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <h2>Available Halls</h2>
            <?php if ($errorMessage): ?>
                <div class="alert error"><?= escape_html($errorMessage); ?></div>
            <?php elseif (empty($halls)): ?>
                <div class="alert info">No halls found.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Capacity</th>
                            <th>Projector</th>
                            <th>AC</th>
                            <th>Whiteboard</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($halls as $hall): ?>
                            <tr>
                                <td><?= escape_html($hall['name'] ?? ''); ?></td>
                                <td><?= escape_html($hall['location'] ?? ''); ?></td>
                                <td><?= escape_html((string)($hall['capacity'] ?? '')); ?></td>
                                <td><?= !empty($hall['hasProjector']) ? 'Yes' : 'No'; ?></td>
                                <td><?= !empty($hall['hasAc']) ? 'Yes' : 'No'; ?></td>
                                <td><?= !empty($hall['hasWhiteboard']) ? 'Yes' : 'No'; ?></td>
                                <td><?= !empty($hall['status']) ? 'Available' : 'Inactive'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
