<?php
$webhook = 'https://discord.com/api/webhooks/1437878336230789301/QLI4x6SsTVPmES-29e6rPhtVERiVFfRJDC9Cj9aeK29_SwUGS2iKl5jS0f5pS9TwzwfK';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $ch = curl_init($webhook);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $input);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}
?>
