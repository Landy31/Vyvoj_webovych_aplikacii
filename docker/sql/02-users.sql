-- E-Clothing authentication: one test user for every project role.
-- Imported automatically by MariaDB on first database initialization.
-- Passwords are stored only as password_hash() hashes (never as plain text).

CREATE TABLE IF NOT EXISTS `users`
(
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `fullName` VARCHAR(120) NOT NULL,
    `passwordHash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'support', 'customer', 'visitor') NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`username`, `fullName`, `passwordHash`, `role`) VALUES
    ('admin', 'Jana Nováková', '$2y$12$zCrYEXw2aPyWpLHxJ8LJoenTGXjqZm7b0AWWxdAJRZgtBYnI6.zom', 'admin'),
    ('support', 'Peter Kováč', '$2y$12$8YLP5Dqtk9R6.gAZ7qXKBOZln4PubtFylbvHOYku2GaZliigIP.re', 'support'),
    ('customer', 'Martina Horváthová', '$2y$12$2nDUw1MWxETdoYtXETZNb.yLBJQP3WJCOTHwF/3yvnesWbW.Vb3i2', 'customer'),
    ('visitor', 'Tomáš Návštevník', '$2y$12$WoSbTHPDzTnnB7RcZMYnYOaxX5UxmOu0fUkrF/LjYm5k4pYYQwY3e', 'visitor')
ON DUPLICATE KEY UPDATE
    `fullName` = VALUES(`fullName`),
    `passwordHash` = VALUES(`passwordHash`),
    `role` = VALUES(`role`);
