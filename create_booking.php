<?php
require_once __DIR__ . '/api_client.php';
$config = require __DIR__ . '/config.php';
$response = get_halls();
$halls = [];
$errorMessage = null;
$successMessage = null;

if ($response['success']) {
    $halls = $response['data'];
} else {
    $errorMessage = $response['error'] ?? 'Unable to load halls for booking.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservedDate = trim($_POST['reservedDate'] ?? '');
    $startTime = trim($_POST['startTime'] ?? '');
    $endTime = trim($_POST['endTime'] ?? '');
    $bookingFor = trim($_POST['bookingFor'] ?? '');
    $expectedParticipants = trim($_POST['expectedParticipants'] ?? '');
    $specialRequirements = trim($_POST['specialRequirements'] ?? '');
    $hallId = trim($_POST['hallId'] ?? '');

    if ($reservedDate === '' || $startTime === '' || $endTime === '' || $bookingFor === '' || $hallId === '') {
        $errorMessage = 'Please provide all required fields: date, time, hall and purpose.';
    } else {
        $payload = [
            'reservedDate' => $reservedDate,
            'startTime' => $startTime,
            'endTime' => $endTime,
            'bookingFor' => $bookingFor,
            'expectedParticipants' => (int)$expectedParticipants,
            'specialRequirements' => $specialRequirements,
            'hallId' => $hallId,
            'requestedBy' => [
                'userId' => $config['USER_ID'],
                'username' => $config['USERNAME'],
            ],
        ];

        $createResponse = create_booking($payload);
        if ($createResponse['success'] && in_array($createResponse['status'], [200, 201])) {
            $successMessage = 'Booking request submitted successfully.';
        } else {
            $errorMessage = $createResponse['error'] ?? 'Booking creation failed.';
            if (!empty($createResponse['data'])) {
                if (is_array($createResponse['data'])) {
                    $errorMessage .= ' ' . json_encode($createResponse['data']);
                } else {
                    $errorMessage .= ' ' . $createResponse['data'];
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Booking</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Create Booking</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="halls.php">Halls</a>
            <a href="bookings.php">Bookings</a>
            <a href="create_booking.php">Create Booking</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <h2>New Reservation</h2>
            <?php if ($errorMessage): ?>
                <div class="alert error"><?= escape_html($errorMessage); ?></div>
            <?php endif; ?>
            <?php if ($successMessage): ?>
                <div class="alert success"><?= escape_html($successMessage); ?></div>
            <?php endif; ?>

            <form method="post">
                <label for="hallId">Hall</label>
                <select id="hallId" name="hallId" required>
                    <option value="">Select a hall</option>
                    <?php foreach ($halls as $hall): ?>
                        <option value="<?= escape_html($hall['id'] ?? ''); ?>"><?= escape_html($hall['name'] ?? ''); ?> (<?= escape_html($hall['location'] ?? ''); ?>)</option>
                    <?php endforeach; ?>
                </select>

                <label for="reservedDate">Reserved Date</label>
                <input type="date" id="reservedDate" name="reservedDate" required>

                <label for="startTime">Start Time</label>
                <input type="time" id="startTime" name="startTime" required>

                <label for="endTime">End Time</label>
                <input type="time" id="endTime" name="endTime" required>

                <label for="bookingFor">Booking Purpose</label>
                <input type="text" id="bookingFor" name="bookingFor" placeholder="Team Meeting" required>

                <label for="expectedParticipants">Expected Participants</label>
                <input type="number" id="expectedParticipants" name="expectedParticipants" min="1" placeholder="20">

                <label for="specialRequirements">Special Requirements</label>
                <textarea id="specialRequirements" name="specialRequirements" rows="3" placeholder="Extra chairs"></textarea>

                <button type="submit">Submit Booking</button>
            </form>
        </section>
    </main>
</body>
</html>
