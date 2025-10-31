<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.',
    ]);
    exit;
}

session_start();

/** @param mixed $value */
function clean_input($value): string
{
    if (is_string($value)) {
        return trim($value);
    }
    if (is_array($value)) {
        return trim(implode(' ', $value));
    }
    return '';
}

$honeypot = clean_input($_POST['company'] ?? '');
if ($honeypot !== '') {
    echo json_encode([
        'success' => true,
        'message' => 'Thanks! I’ll reply within 24 hours.',
    ]);
    exit;
}

$now = time();
$lastSubmission = $_SESSION['last_submission'] ?? 0;
if (is_int($lastSubmission) && ($now - $lastSubmission) < 55) {
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'message' => 'You recently submitted a message. Please wait a minute before trying again.',
    ]);
    exit;
}

$name = clean_input($_POST['name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$message = clean_input($_POST['message'] ?? '');
$token = clean_input($_POST['token'] ?? '');

if ($token === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Security token missing.',
    ]);
    exit;
}

$errors = [];
if ($name === '' || mb_strlen($name) < 2) {
    $errors['name'] = 'Please provide your name.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please provide a valid email address.';
}
if ($message === '' || mb_strlen($message) < 10) {
    $errors['message'] = 'Share a bit more detail so I can help.';
}

if ($errors) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please review the highlighted fields.',
        'errors' => $errors,
    ]);
    exit;
}

$recipient = 'hello@deisgn07.com';
$subject = sprintf('Portfolio contact from %s', $name);

$body = <<<BODY
Name: {$name}
Email: {$email}
Token: {$token}

Message:
{$message}
BODY;

$headers = [
    'From' => sprintf('Portfolio Contact <no-reply@%s>', $_SERVER['HTTP_HOST'] ?? 'portfolio.local'),
    'Reply-To' => $email,
];

$headerLines = '';
foreach ($headers as $key => $value) {
    $headerLines .= sprintf("%s: %s\r\n", $key, $value);
}

$mailSent = @mail($recipient, $subject, $body, $headerLines);

if (!$mailSent) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Message could not be delivered right now. Please use Telegram or email.',
    ]);
    exit;
}

$_SESSION['last_submission'] = $now;

http_response_code(200);

echo json_encode([
    'success' => true,
    'message' => 'Thanks! I’ll reply within 24 hours.',
]);
