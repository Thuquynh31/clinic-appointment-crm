INSERT INTO users
(
    name,
    email,
    password_hash,
    role,
    status
)
VALUES
(
    'Admin User',
    'admin@example.com',
    '$2y$12$crYh9MLQxupmJI8fHpLQReDFn/yYyogYhBzq4NKWEZLUiB47nEkja',
    'admin',
    'active'
);

INSERT INTO patients
(
    name,
    email,
    phone,
    gender
)
VALUES
(
    'Nguyen Van A',
    'vana@example.com',
    '0901234567',
    'Male'
),
(
    'Tran Thi B',
    'thib@example.com',
    '0912345678',
    'Female'
),
(
    'Le Van C',
    'vanc@example.com',
    '0923456789',
    'Male'
);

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
    'APT001',
    'Nguyen Van A',
    'vana@example.com',
    '2026-07-01',
    'Pending',
    'First consultation'
),
(
    'APT002',
    'Tran Thi B',
    'thib@example.com',
    '2026-07-03',
    'Confirmed',
    'General health check'
),
(
    'APT003',
    'Le Van C',
    'vanc@example.com',
    '2026-07-05',
    'Completed',
    'Follow-up appointment'
);