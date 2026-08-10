USE hospital_appointment;

SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'doctors'
      AND COLUMN_NAME = 'photo'
);

SET @sql = IF(
    @column_exists = 0,
    'ALTER TABLE doctors ADD COLUMN photo VARCHAR(255) NULL AFTER phone',
    'SELECT "doctors.photo already exists" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
