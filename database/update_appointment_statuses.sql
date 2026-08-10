USE hospital_appointment;

ALTER TABLE appointments
    MODIFY status ENUM('active', 'pending', 'approved', 'cancelled') NOT NULL DEFAULT 'pending';

UPDATE appointments
SET status = 'approved'
WHERE status = 'active';

ALTER TABLE appointments
    MODIFY status ENUM('pending', 'approved', 'cancelled') NOT NULL DEFAULT 'pending';
