<?php
$config = require __DIR__ . '/config.php';

function api_request(string $method, string $endpoint, array $data = null)
{
    global $config;
    $url = rtrim($config['API_BASE_URL'], '/') . '/' . ltrim($endpoint, '/');

    $ch = curl_init($url);
    $headers = [
        'Accept: application/json',
        'Content-Type: application/json',
        'Authorization: Bearer ' . $config['API_TOKEN'],
    ];

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    if ($method === 'POST' || $method === 'PUT' || $method === 'PATCH' || $method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }

    $response = curl_exec($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        return ['success' => false, 'error' => 'Failed to connect to API: ' . $error];
    }

    $decoded = json_decode($response, true);
    if ($decoded === null) {
        return ['success' => false, 'error' => 'Invalid JSON response from API.', 'raw' => $response, 'status' => $statusCode];
    }

    return ['success' => true, 'status' => $statusCode, 'data' => $decoded];
}

function get_halls()
{
    return api_request('GET', 'halls');
}

function get_bookings()
{
    return api_request('GET', 'bookings');
}

function create_booking(array $payload)
{
    return api_request('POST', 'bookings', $payload);
}

function format_date(string $input): string
{
    $timestamp = strtotime($input);
    return $timestamp ? date('Y-m-d', $timestamp) : $input;
}

function format_time(string $input): string
{
    $timestamp = strtotime($input);
    return $timestamp ? date('H:i', $timestamp) : $input;
}

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
