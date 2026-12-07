-- Jit Pay: default admin (import AFTER schema.sql in phpMyAdmin)
-- Username: jitadmin
-- Password: JitPay@Admin#2026  (login ke baad turant badal lena)
INSERT INTO admins (username, password_hash)
VALUES ('jitadmin', '$2b$12$VRThFQE6PjLw8kFqL8NYmeWn8HaRUd4LEFM26uc/WwhsaWK0LwrCi')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);
