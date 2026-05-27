<?php
require_once __DIR__ . '/api_client.php';
$response = get_bookings();
$bookings = [];
$errorMessage = null;

if ($response['success']) {
    $bookings = $response['data'];
} else {
    $errorMessage = $response['error'] ?? 'Unable to load bookings.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookings</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Bookings</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="halls.php">Halls</a>
            <a href="bookings.php">Bookings</a>
            <a href="create_booking.php">Create Booking</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <h2>My Bookings</h2>
            <?php if ($errorMessage): ?>
                <div class="alert error"><?= escape_html($errorMessage); ?></div>
            <?php elseif (empty($bookings)): ?>
                <div class="alert info">No bookings found.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Hall</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Booking For</th>
                            <th>Participants</th>
                            <th>Requested By</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= escape_html($booking['hall']['name'] ?? ''); ?></td>
                                <td><?= escape_html($booking['reservedDate'] ?? ''); ?></td>
                                <td><?= escape_html(($booking['startTime'] ?? '') . ' - ' . ($booking['endTime'] ?? '')); ?></td>
                                <td><?= escape_html($booking['bookingFor'] ?? ''); ?></td>
                                <td><?= escape_html((string)($booking['expectedParticipants'] ?? '')); ?></td>
                                <td><?= escape_html($booking['requestedBy']['username'] ?? $booking['requestedBy']['userId'] ?? ''); ?></td>
                                <td><?= !empty($booking['status']) ? 'Confirmed' : 'Pending'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
