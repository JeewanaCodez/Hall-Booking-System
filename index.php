<?php
$config = require __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hall Booking Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Hall Booking System</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="halls.php">Halls</a>
            <a href="bookings.php">Bookings</a>
            <a href="create_booking.php">Create Booking</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <h2>Welcome</h2>
            <p>Use this frontend to work with the existing booking API using your token.</p>
            <div class="info-grid">
                <div><strong>API Base URL</strong><br><?= htmlspecialchars($config['API_BASE_URL']); ?></div>
                <div><strong>Username</strong><br><?= htmlspecialchars($config['USERNAME']); ?></div>
                <div><strong>User ID</strong><br><?= htmlspecialchars($config['USER_ID']); ?></div>
            </div>
            <p>Open <strong>Halls</strong> to view available halls or <strong>Bookings</strong> to review existing reservations.</p>
        </section>

        <section class="card">
            <h2>Quick start</h2>
            <ol>
                <li>Update <code>config.php</code> with your real API base URL.</li>
                <li>Open <code>http://localhost/Hall Booking System/index.php</code> in your browser.</li>
                <li>Use the menu to explore halls, bookings, and make new reservations.</li>
            </ol>
        </section>
    </main>
</body>
</html>
