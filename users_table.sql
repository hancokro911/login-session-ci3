-- ============================================================
-- SQL untuk membuat tabel users di database db_kampus_ci3
-- Jalankan di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE TABLE IF NOT EXISTS `users` (
  `id`       INT(11) NOT NULL AUTO_INCREMENT,
  `nama`     VARCHAR(100) NOT NULL,
  `username` VARCHAR(50)  NOT NULL UNIQUE,
  `password` VARCHAR(32)  NOT NULL COMMENT 'MD5 hash',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- Data dummy: password = admin123 (MD5)
-- MD5('admin123') = 0192023a7bbd73250516f069df18b500
-- ============================================================
INSERT INTO `users` (`nama`, `username`, `password`) VALUES
('Administrator', 'admin', MD5('admin123')),
('Dosen Wali',    'dosen', MD5('dosen123'));
