<?php
// syncAllUsers.php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Exception\AuthException;

// ——————————————————————
// 1) Initialize Firebase Auth
// ——————————————————————
$service_account_file = getenv('GOOGLE_APPLICATION_CREDENTIALS');
echo "service_account_file = $service_account_file";
$factory = (new Factory)
    ->withServiceAccount($service_account_file);

$auth = $factory->createAuth();

// ——————————————————————
// 2) Connect to Postgres via PDO
// ——————————————————————
$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$db_name = getenv('DB_DATABASE');
$dsn     = "pgsql:host=$host;port=$port;dbname=$db_name";
$dbUser  = getenv('DB_USERNAME');
$dbPass  = getenv('DB_PASSWORD');

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    fwrite(STDERR, "DB Connection failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

// Prepare our UPSERT statement once
$sql = <<<'SQL'
INSERT INTO users (name, email, phone, password, firebase_id)
VALUES (:name, :email, :phone, 'password', :firebase_id)
ON CONFLICT (firebase_id) DO UPDATE
  SET phone = EXCLUDED.phone,
      email        = EXCLUDED.email,
      firebase_id  = EXCLUDED.firebase_id;
SQL;

$stmt = $pdo->prepare($sql);

$importedCount = 0;

try {
    // List up to 1000 users per page
    $users = $auth->listUsers(10000);
} catch (AuthException $e) {
    fwrite(STDERR, "Failed to list users: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

foreach ($users as $key => $userRecord) {
    $uid   = $userRecord->uid;
    $phone = $userRecord->phoneNumber ?? '+923431700215';
    if (is_string($phone) && isset($phone[3]) && $phone[3] === '0') {
        $phone = substr($phone, 0, 3) . substr($phone, 4);
    }
    else if (is_string($phone) && isset($phone[4]) && $phone[4] === '0') {
        $phone = substr($phone, 0, 4) . substr($phone, 5);
    }
    $firebase_id = $uid;
    if (!$phone && $userRecord->email == 'sanaulah.rafique@gmail.com') {
        $phone = "+923431700215";
    } else if (!$phone) {
        $phone = "+923013117649";
    }
    $email = $userRecord->email       ?? $phone;
    echo "\n phone at $key : $phone";
    try {
        $stmt->execute([
            ':name'    => $uid,
            ':phone'  => $phone,
            ':email'  => $email,
            ':firebase_id' => $firebase_id,
        ]);
        $importedCount++;
    } catch (PDOException $e) {
        // Log & continue
        error_log("Failed to upsert user {$uid}: " . $e->getMessage());
    }
}

// —————————————————
// 4) Summary output
// —————————————————
echo json_encode([
    'success'        => true,
    'users_processed' => $importedCount,
    'timestamp'      => (new DateTimeImmutable())->format('c'),
], JSON_PRETTY_PRINT);
