# Hall Booking Frontend

This is a PHP frontend for your existing hall booking API. It does not implement backend logic; it uses the API token and endpoints you already have.

## What this includes

- `index.php` - dashboard and quick links
- `halls.php` - list available halls
- `bookings.php` - list current bookings
- `create_booking.php` - submit a new booking request
- `config.php` - configure API base URL, token, and user identity
- `api_client.php` - handles API requests with Bearer token
- `styles.css` - simple interface styling

## Setup

1. Copy the folder into your XAMPP `htdocs` directory.
2. Open `config.php` and update:
   - `API_BASE_URL` with your real API root URL
   - `API_TOKEN` with the token from Postman
   - `USER_ID` and `USERNAME` with your current user values

Example:

```php
return [
    'API_BASE_URL' => 'https://example.com/api',
    'API_TOKEN' => 'your-token-here',
    'USER_ID' => '6d7e8f9a-0b1c-42d3-e4f5-a6b7c8d9e546',
    'USERNAME' => '200120101283',
];
```

## Run locally

1. Start XAMPP Apache and MySQL.
2. Open a browser to:

```
http://localhost/Hall Booking System/index.php
```

3. Use the menu to open:
   - `Halls` to view hall data
   - `Bookings` to view bookings
   - `Create Booking` to request a reservation

## Notes

- If your API uses a different route base (for example `/api/v1`), update `API_BASE_URL` accordingly.
- If booking creation requires a different request structure, adjust `create_booking.php` and `api_client.php`.
- This frontend uses PHP cURL and JSON for API communication.
