<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$requiredEnv = [
    'ADMIN_PROVISION_NAME',
    'ADMIN_PROVISION_USERNAME',
    'ADMIN_PROVISION_EMAIL',
    'ADMIN_PROVISION_PHONE',
    'ADMIN_PROVISION_PASSWORD',
];

$account = [];
foreach ($requiredEnv as $key) {
    $value = getenv($key);
    if ($value === false || ($key !== 'ADMIN_PROVISION_PASSWORD' && trim($value) === '')) {
        fwrite(STDERR, "Missing required account input: {$key}.\n");
        exit(1);
    }
    $account[$key] = $key === 'ADMIN_PROVISION_PASSWORD' ? $value : trim($value);
}

if (!filter_var($account['ADMIN_PROVISION_EMAIL'], FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "A valid email address is required.\n");
    exit(1);
}

if (strlen($account['ADMIN_PROVISION_PASSWORD']) < 12) {
    fwrite(STDERR, "The admin password must be at least 12 characters.\n");
    exit(1);
}

$config = [
    'DB_HOST' => '127.0.0.1',
    'DB_NAME' => 'rwanda_marketplace',
    'DB_USER' => 'root',
    'DB_PASS' => '',
];

foreach ($config as $key => $default) {
    $environmentValue = getenv($key);
    if ($environmentValue !== false && $environmentValue !== '') {
        $config[$key] = $environmentValue;
    }
}

$envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
if (is_file($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        if (!array_key_exists($key, $config)) {
            continue;
        }

        $value = trim($value);
        if (
            strlen($value) > 1
            && (($value[0] === '"' && substr($value, -1) === '"')
                || ($value[0] === "'" && substr($value, -1) === "'"))
        ) {
            $value = substr($value, 1, -1);
        }
        $config[$key] = $value;
    }
}

try {
    $pdo = new PDO(
        "mysql:host={$config['DB_HOST']};dbname={$config['DB_NAME']};charset=utf8mb4",
        $config['DB_USER'],
        $config['DB_PASS'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $pdo->beginTransaction();

    if ($pdo->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1")->fetch()) {
        throw new RuntimeException('An admin account already exists; refusing to create another.');
    }

    $exists = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
    $exists->execute([
        $account['ADMIN_PROVISION_EMAIL'],
        $account['ADMIN_PROVISION_USERNAME'],
    ]);
    if ($exists->fetch()) {
        throw new RuntimeException('That email address or username is already registered.');
    }

    $insert = $pdo->prepare(
        'INSERT INTO users (full_name, username, phone, email, password_hash, role, account_type, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $insert->execute([
        $account['ADMIN_PROVISION_NAME'],
        $account['ADMIN_PROVISION_USERNAME'],
        $account['ADMIN_PROVISION_PHONE'],
        $account['ADMIN_PROVISION_EMAIL'],
        password_hash($account['ADMIN_PROVISION_PASSWORD'], PASSWORD_DEFAULT),
        'admin',
        'admin',
        'active',
    ]);

    $pdo->commit();
    fwrite(STDOUT, "Admin account created. Sign in using the email/username and password you entered.\n");
} catch (Throwable $error) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Admin account was not created: {$error->getMessage()}\n");
    exit(1);
} finally {
    unset($account['ADMIN_PROVISION_PASSWORD']);
}
