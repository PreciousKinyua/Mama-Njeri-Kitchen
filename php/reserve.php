<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/index.html#reservation');
    exit;
}

function clean(string $value): string {
    return trim($value);
}

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$date = clean($_POST['booking_date'] ?? '');
$time = clean($_POST['booking_time'] ?? '');
$guests = filter_var($_POST['guests'] ?? null, FILTER_VALIDATE_INT);
$message = clean($_POST['message'] ?? '');

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $errors[] = 'Enter a name between 2 and 120 characters.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (strlen(preg_replace('/\D/', '', $phone)) < 7 || strlen($phone) > 30) $errors[] = 'Enter a valid phone number.';
$dateObject = DateTime::createFromFormat('Y-m-d', $date);
if (!$dateObject || $dateObject->format('Y-m-d') !== $date || $date < date('Y-m-d')) $errors[] = 'Choose a valid date that is not in the past.';
if (!preg_match('/^\d{2}:\d{2}$/', $time)) $errors[] = 'Choose a valid reservation time.';
if ($guests === false || $guests < 1 || $guests > 8) $errors[] = 'Choose between 1 and 8 guests.';
if (mb_strlen($message) > 1000) $errors[] = 'Your additional request is too long.';

function showResult(string $heading, array $messages, bool $success): never {
    $color = $success ? '#24583b' : '#9b2c2c';
    $items = '';
    foreach ($messages as $message) $items .= '<li>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</li>';
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reservation</title><body style="font-family:Arial,sans-serif;max-width:650px;margin:60px auto;padding:20px;line-height:1.6"><h1 style="color:' . $color . '">' . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . '</h1><ul>' . $items . '</ul><p><a href="../html/index.html#reservation">Return to Mama Njeri Kitchen</a></p></body></html>';
    exit;
}

if ($errors) showResult('Please check your reservation details', $errors, false);

require __DIR__ . '/db.php';
try {
    $statement = $pdo->prepare(
        'INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests, message)
         VALUES (:name, :email, :phone, :reservation_date, :reservation_time, :guests, :message)'
    );
    $statement->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':reservation_date' => $date,
        ':reservation_time' => $time,
        ':guests' => $guests,
        ':message' => $message !== '' ? $message : null
    ]);
    showResult('Reservation request received', ['Thank you, ' . $name . '. Your reservation request has been saved. The restaurant will contact you to confirm it.'], true);
} catch (PDOException $exception) {
    showResult('Unable to save your reservation', ['Please make sure the MySQL database has been created and try again.'], false);
}
