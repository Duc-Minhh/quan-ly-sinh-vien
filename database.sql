-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for quan_ly_sinh_vien
CREATE DATABASE IF NOT EXISTS `quan_ly_sinh_vien` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `quan_ly_sinh_vien`;

-- Dumping structure for table quan_ly_sinh_vien.sinh_vien
CREATE TABLE IF NOT EXISTS `sinh_vien` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ma_sv` varchar(20) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `lop` varchar(50) NOT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ma_sv` (`ma_sv`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table quan_ly_sinh_vien.sinh_vien: ~15 rows (approximately)
INSERT INTO `sinh_vien` (`id`, `ma_sv`, `ho_ten`, `email`, `lop`, `ngay_sinh`, `ngay_tao`) VALUES
	(3, '24A1001D0003', 'Lê Hoàng Cường', 'cuong.lh@example.com', 'CNTT-K24A', '2006-01-15', '2026-12-06 20:49:44'),
	(4, '24A1001D0004', 'Phạm Minh Dũng', 'dung.pm@example.com', 'CNTT-K24C', '2006-03-22', '2026-12-06 20:49:44'),
	(5, '24A1001D0005', 'Hoàng Thị Dung', 'dung.ht@example.com', 'CNTT-K24B', '2006-11-04', '2026-12-06 20:49:44'),
	(6, '24A1001D0006', 'Vũ Đức Em', 'em.vd@example.com', 'CNTT-K24A', '2006-07-19', '2026-12-06 20:49:44'),
	(7, '24A1001D0007', 'Đặng Thị Giang', 'giang.dt@example.com', 'CNTT-K24C', '2006-09-30', '2026-12-06 20:49:44'),
	(8, '24A1001D0008', 'Bùi Quang Hải', 'hai.bq@example.com', 'CNTT-K24B', '2006-02-14', '2026-12-06 20:49:44'),
	(9, '24A1001D0009', 'Đỗ Thu Hằng', 'hang.dt@example.com', 'CNTT-K24A', '2006-12-01', '2026-12-06 20:49:44'),
	(10, '24A1001D0010', 'Hồ Văn Hùng', 'hung.hv@example.com', 'CNTT-K24C', '2006-04-18', '2026-12-06 20:49:44'),
	(11, '24A1001D0011', 'Ngô Thị Hương', 'huong.nt@example.com', 'CNTT-K24B', '2006-06-25', '2026-12-06 20:49:44'),
	(12, '24A1001D0012', 'Dương Tuấn Kiệt', 'kiet.dt@example.com', 'CNTT-K24A', '2006-10-09', '2026-12-06 20:49:44'),
	(13, '24A1001D0013', 'Lý Ngọc Lan', 'lan.ln@example.com', 'CNTT-K24C', '2006-08-11', '2026-12-06 20:49:44'),
	(14, '24A1001D0014', 'Vương Quốc Minh', 'minh.vq@example.com', 'CNTT-K24B', '2006-03-07', '2026-12-06 20:49:44'),
	(15, '24A1001D0015', 'Trịnh Thị Nga', 'nga.tt@example.com', 'CNTT-K24A', '2006-05-29', '2026-12-06 20:49:44'),
	(16, '24A1001D0016', 'Phan Thanh Phong', 'phong.pt@example.com', 'CNTT-K24C', '2006-11-16', '2026-12-06 20:49:44'),
	(17, '24A1001D0017', 'Tạ Thị Quỳnh', 'quynh.tt@example.com', 'CNTT-K24B', '2006-01-28', '2026-12-06 20:49:44'),
	(18, '24A1001D0001', 'Nguyễn Tài Đức Minh', 'minhnguyen762006@gmail.com', 'CNTT-K24A', '2006-06-07', '2026-12-09 09:12:51');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
