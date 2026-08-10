USE hospital_appointment;

SET @phone_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'phone'
);

SET @sql = IF(
    @phone_exists = 0,
    'ALTER TABLE users ADD COLUMN phone VARCHAR(40) NULL AFTER email',
    'SELECT "users.phone already exists" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @birth_date_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'birth_date'
);

SET @sql = IF(
    @birth_date_exists = 0,
    'ALTER TABLE users ADD COLUMN birth_date DATE NULL AFTER phone',
    'SELECT "users.birth_date already exists" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
