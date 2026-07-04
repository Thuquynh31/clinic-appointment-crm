<?php

declare(strict_types=1);

$config = require __DIR__ . '/config/database.php';

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    $config['host'],
    $config['database']
);

$pdo = new PDO(
    $dsn,
    $config['username'],
    $config['password'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

$patientSql = "
INSERT INTO patients
(
    name,
    email,
    phone,
    gender,
    status
)
VALUES
(
    :name,
    :email,
    :phone,
    :gender,
    :status
)
";

$appointmentSql = "
INSERT INTO appointments
(
    appointment_code,
    patient_name,
    patient_email,
    appointment_date,
    status,
    note
)
VALUES
(
    :appointment_code,
    :patient_name,
    :patient_email,
    :appointment_date,
    :status,
    :note
)
";

$patientStmt = $pdo->prepare($patientSql);

$appointmentStmt = $pdo->prepare($appointmentSql);

$statuses = [
    'pending',
    'scheduled',
    'completed',
    'cancelled'
];

$genders = [
    'Male',
    'Female'
];

for ($i = 20; $i <= 200; $i++) {

    $patientStmt->execute([
        'name' => "Patient {$i}",
        'email' => "patient{$i}@gmail.com",
        'phone' => '09' . str_pad((string)$i, 8, '0', STR_PAD_LEFT),
        'gender' => $genders[array_rand($genders)],
        'status' => 'new'
    ]);

    $appointmentStmt->execute([
        'appointment_code' => 'APP-' . str_pad((string)$i, 3, '0', STR_PAD_LEFT),
        'patient_name' => "Patient {$i}",
        'patient_email' => "patient{$i}@gmail.com",
        'appointment_date' => date(
            'Y-m-d',
            strtotime("+{$i} days")
        ),
        'status' => $statuses[array_rand($statuses)],
        'note' => 'Seed data'
    ]);
}

echo "Seed completed successfully!";