-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Mar 11, 2016 at 11:40 AM
-- Server version: 5.5.27
-- PHP Version: 5.4.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `db_absensiapp`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_absensi`
--

CREATE TABLE IF NOT EXISTS `tb_absensi` (
`id` int(11) NOT NULL,
  `kode` varchar(100) NOT NULL COMMENT 'gabungan string tanggal+id_karyawan',
  `tanggal` date NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `checkin` datetime DEFAULT NULL,
  `checkout` datetime DEFAULT NULL,
  `status` tinyint(1) NOT NULL COMMENT 'status hadir atau tidak',
  `jam_masuk` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `durasi_jamkerja` decimal(10,2) NOT NULL COMMENT 'hitungan total jam kerja si karyawan dalam hari kerja tsb',
  `durasi_harikerja` decimal(10,2) NOT NULL COMMENT 'hitungan total hari kerja si karyawan dalam hari kerja tsb, di sebut satu hari atau setengah hari',
  `spantime_masuk_awal` time NOT NULL,
  `spantime_masuk_akhir` time NOT NULL,
  `spantime_pulang_awal` time NOT NULL,
  `spantime_pulang_akhir` time NOT NULL,
  `shift_gantihari` tinyint(1) NOT NULL,
  `durasi_lembur` decimal(10,2) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `is_izin` tinyint(1) NOT NULL,
  `is_sakit` tinyint(1) NOT NULL,
  `is_cuti` tinyint(1) NOT NULL,
  `is_by_manual` tinyint(1) NOT NULL,
  `manual_info` varchar(200) DEFAULT NULL,
  `device_info` varchar(200) DEFAULT NULL,
  `image_checkin` varchar(250) DEFAULT NULL,
  `image_checkout` varchar(250) DEFAULT NULL,
  `is_lembur` tinyint(1) NOT NULL,
  `execute_info` varchar(100) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_absensi`
--

INSERT INTO `tb_absensi` (`id`, `kode`, `tanggal`, `id_karyawan`, `checkin`, `checkout`, `status`, `jam_masuk`, `jam_pulang`, `durasi_jamkerja`, `durasi_harikerja`, `spantime_masuk_awal`, `spantime_masuk_akhir`, `spantime_pulang_awal`, `spantime_pulang_akhir`, `shift_gantihari`, `durasi_lembur`, `keterangan`, `is_izin`, `is_sakit`, `is_cuti`, `is_by_manual`, `manual_info`, `device_info`, `image_checkin`, `image_checkout`, `is_lembur`, `execute_info`) VALUES
(1, '2015-12-01_4', '2015-12-01', 4, '2015-12-01 08:15:00', '2015-12-01 18:59:00', 1, '08:00:00', '17:00:00', '584.00', '1.00', '07:30:00', '08:45:00', '16:45:00', '18:00:00', 0, '104.00', '', 0, 0, 0, 1, '{"by":"admin","on":"2015-12-01 14:32:29"}', '[]', '', '', 0, '{"by":"admin","on":"2015-12-01 15:02:23"}');

-- --------------------------------------------------------

--
-- Table structure for table `tb_absensi_device`
--

CREATE TABLE IF NOT EXISTS `tb_absensi_device` (
`id` int(11) NOT NULL,
  `id_device` varchar(50) NOT NULL,
  `id_company` int(11) NOT NULL,
  `device_info` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_absensi_libur`
--

CREATE TABLE IF NOT EXISTS `tb_absensi_libur` (
`id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_absensi_log`
--

CREATE TABLE IF NOT EXISTS `tb_absensi_log` (
`id` int(11) NOT NULL,
  `kode` varchar(50) NOT NULL COMMENT 'Gabung string idkaryawan+tanggal+jenis_log(checkin/checkout)',
  `id_karyawan` int(11) NOT NULL COMMENT 'lihat id tb_karyawan',
  `id_jabatan` int(11) NOT NULL,
  `id_divisi` int(11) NOT NULL,
  `id_company` int(11) NOT NULL,
  `id_shift` int(11) NOT NULL,
  `log_tanggal` date NOT NULL,
  `log_waktu` datetime NOT NULL,
  `log_tipe` varchar(10) NOT NULL COMMENT 'checkin atau checkout',
  `image` varchar(500) NOT NULL,
  `is_by_device` tinyint(1) NOT NULL COMMENT 'device / manual',
  `device_info` varchar(100) NOT NULL,
  `manual_info` varchar(100) NOT NULL,
  `is_ontime` tinyint(1) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_absensi_log`
--

INSERT INTO `tb_absensi_log` (`id`, `kode`, `id_karyawan`, `id_jabatan`, `id_divisi`, `id_company`, `id_shift`, `log_tanggal`, `log_waktu`, `log_tipe`, `image`, `is_by_device`, `device_info`, `manual_info`, `is_ontime`) VALUES
(6, '4_2015-11-28_checkout', 4, 2, 2, 3, 5, '2015-11-28', '2015-11-28 18:33:00', 'checkout', '', 0, '[]', '{"by":"admin","on":"2015-11-28 18:33:17"}', 0),
(7, '4_2015-11-28_checkin', 4, 2, 2, 3, 5, '2015-11-28', '2015-11-28 07:58:00', 'checkin', '', 0, '[]', '{"by":"admin","on":"2015-11-28 18:44:22"}', 1),
(8, '4_2015-11-30_checkin', 4, 2, 2, 3, 5, '2015-11-30', '2015-11-30 08:20:00', 'checkin', '', 0, '[]', '{"by":"admin","on":"2015-11-30 12:20:24"}', 0),
(10, '4_2015-11-30_checkout', 4, 2, 2, 3, 5, '2015-11-30', '2015-11-30 18:05:00', 'checkout', '', 0, '[]', '{"by":"admin","on":"2015-12-01 11:20:48"}', 1),
(13, '4_2015-12-01_checkin', 4, 2, 2, 3, 5, '2015-12-01', '2015-12-01 08:15:00', 'checkin', '', 0, '[]', '{"by":"admin","on":"2015-12-01 14:31:55"}', 0),
(14, '4_2015-12-01_checkout', 4, 2, 2, 3, 5, '2015-12-01', '2015-12-01 18:59:00', 'checkout', '', 0, '[]', '{"by":"admin","on":"2015-12-01 14:32:29"}', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_absensi_shift`
--

CREATE TABLE IF NOT EXISTS `tb_absensi_shift` (
`id` int(11) NOT NULL,
  `id_company` int(11) NOT NULL,
  `id_divisi` int(11) NOT NULL,
  `namashift` varchar(50) NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `spantime_masuk_awal` time NOT NULL,
  `spantime_masuk_akhir` time NOT NULL,
  `spantime_pulang_awal` time NOT NULL,
  `spantime_pulang_akhir` time NOT NULL,
  `jumlah_jamkerja` decimal(10,2) NOT NULL,
  `shift_gantihari` tinyint(1) NOT NULL,
  `min_jamkerja_perhari` decimal(10,2) NOT NULL,
  `hari_kerja` varchar(100) NOT NULL,
  `insertby` varchar(100) NOT NULL,
  `updateby` varchar(100) NOT NULL,
  `total_istirahat` decimal(10,2) NOT NULL,
  `spantime_istirahat_awal` time NOT NULL,
  `spantime_istirahat_akhir` time NOT NULL,
  `is_lembur` tinyint(1) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_absensi_shift`
--

INSERT INTO `tb_absensi_shift` (`id`, `id_company`, `id_divisi`, `namashift`, `jam_masuk`, `jam_pulang`, `spantime_masuk_awal`, `spantime_masuk_akhir`, `spantime_pulang_awal`, `spantime_pulang_akhir`, `jumlah_jamkerja`, `shift_gantihari`, `min_jamkerja_perhari`, `hari_kerja`, `insertby`, `updateby`, `total_istirahat`, `spantime_istirahat_awal`, `spantime_istirahat_akhir`, `is_lembur`) VALUES
(5, 0, 0, 'Senin-Sabtu(Pagi-Sore)', '08:00:00', '17:00:00', '07:30:00', '08:45:00', '16:45:00', '18:00:00', '480.00', 0, '480.00', '["monday","tuesday","wednesday","thursday","friday","saturday"]', '{"by":"admin","on":"2015-11-27 14:33:20"}', '{"by":"admin","on":"2015-12-01 15:56:47"}', '60.00', '12:00:00', '14:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_company`
--

CREATE TABLE IF NOT EXISTS `tb_company` (
`id` int(11) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `alamat` varchar(500) NOT NULL,
  `telp` varchar(50) NOT NULL,
  `insertby` varchar(200) NOT NULL,
  `updateby` varchar(200) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_company`
--

INSERT INTO `tb_company` (`id`, `kode`, `nama`, `alamat`, `telp`, `insertby`, `updateby`) VALUES
(3, 'GPT', 'Givency One (Gaperta)', '', '', '{"by":"admin","on":"2015-11-25 14:58:22"}', '{"by":"admin","on":"2015-11-25 14:58:22"}'),
(4, 'AMB', 'Arta Mega Bizpark', '', '', '{"by":"admin","on":"2015-11-25 14:58:39"}', '{"by":"admin","on":"2015-11-25 14:58:39"}');

-- --------------------------------------------------------

--
-- Table structure for table `tb_company_divisi`
--

CREATE TABLE IF NOT EXISTS `tb_company_divisi` (
`id` int(11) NOT NULL,
  `id_company` int(11) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(250) NOT NULL,
  `keterangan` varchar(250) NOT NULL,
  `insertby` varchar(100) NOT NULL,
  `updateby` varchar(100) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_company_divisi`
--

INSERT INTO `tb_company_divisi` (`id`, `id_company`, `kode`, `nama`, `keterangan`, `insertby`, `updateby`) VALUES
(1, 4, 'AMB/DBL', 'Dinding Batas Lahan', 'INFRASTRUKTUR, Teknis - Bangunan & Infrastruktur, Dinding Batas Lahan', '{"by":"admin","on":"2015-11-25 15:13:31"}', '{"by":"admin","on":"2015-11-25 15:13:31"}'),
(2, 3, 'GPT/KJM', 'Kanstin Jalan Masuk', 'INFRASTRUKTUR, Teknis - Bangunan & Infrastruktur, Kanstin Jalan Masuk', '{"by":"admin","on":"2015-11-25 15:33:07"}', '{"by":"admin","on":"2015-11-25 16:03:16"}');

-- --------------------------------------------------------

--
-- Table structure for table `tb_company_jabatan`
--

CREATE TABLE IF NOT EXISTS `tb_company_jabatan` (
`id` int(11) NOT NULL,
  `id_company` int(11) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `insertby` varchar(100) NOT NULL,
  `updateby` varchar(100) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_company_jabatan`
--

INSERT INTO `tb_company_jabatan` (`id`, `id_company`, `kode`, `nama`, `insertby`, `updateby`) VALUES
(1, 4, 'BRG-AMB', 'Pekerjaan Borongan ', '{"by":"admin","on":"2015-11-25 17:39:33"}', '{"by":"admin","on":"2015-11-25 17:39:33"}'),
(2, 3, 'BRG-GPT', 'Pekerjaan Borongan', '{"by":"admin","on":"2015-11-25 17:40:34"}', '{"by":"admin","on":"2015-11-25 17:45:32"}');

-- --------------------------------------------------------

--
-- Table structure for table `tb_company_karyawan`
--

CREATE TABLE IF NOT EXISTS `tb_company_karyawan` (
`id` int(11) NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `id_company` int(11) NOT NULL,
  `id_jabatan` int(11) NOT NULL,
  `id_divisi` int(11) NOT NULL,
  `id_shift` int(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_company_karyawan`
--

INSERT INTO `tb_company_karyawan` (`id`, `id_karyawan`, `id_company`, `id_jabatan`, `id_divisi`, `id_shift`) VALUES
(4, 4, 3, 2, 2, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tb_grupuser`
--

CREATE TABLE IF NOT EXISTS `tb_grupuser` (
`id` int(11) NOT NULL,
  `grupuser` varchar(25) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_grupuser`
--

INSERT INTO `tb_grupuser` (`id`, `grupuser`) VALUES
(3, 'developer'),
(4, 'Office'),
(5, 'Proyek');

-- --------------------------------------------------------

--
-- Table structure for table `tb_karyawan`
--

CREATE TABLE IF NOT EXISTS `tb_karyawan` (
`id` int(11) NOT NULL,
  `kodekaryawan` varchar(10) NOT NULL,
  `nama` varchar(250) NOT NULL,
  `telp` varchar(50) NOT NULL,
  `alamat` varchar(250) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `blacklist` tinyint(1) NOT NULL,
  `images` text NOT NULL,
  `status` tinyint(1) NOT NULL,
  `tgl_berhenti` date DEFAULT NULL,
  `tgl_masuk` date NOT NULL,
  `keterangan` text NOT NULL,
  `insertby` varchar(100) NOT NULL,
  `updateby` varchar(100) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_karyawan`
--

INSERT INTO `tb_karyawan` (`id`, `kodekaryawan`, `nama`, `telp`, `alamat`, `tgl_lahir`, `blacklist`, `images`, `status`, `tgl_berhenti`, `tgl_masuk`, `keterangan`, `insertby`, `updateby`) VALUES
(4, 'E-001', 'Ali Bangun Gea', '081397867124', 'Tembung', '1992-01-12', 0, '[baseurlroot]/images/Karyawan/10.jpg', 1, NULL, '2015-11-03', '', '{"by":"admin","on":"2015-11-28 15:41:14"}', '{"by":"admin","on":"2015-11-28 15:48:24"}');

-- --------------------------------------------------------

--
-- Table structure for table `tb_log_device`
--

CREATE TABLE IF NOT EXISTS `tb_log_device` (
`id` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `device_id` int(11) NOT NULL,
  `remote_info` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_log_user`
--

CREATE TABLE IF NOT EXISTS `tb_log_user` (
`id` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `username` varchar(50) NOT NULL,
  `remote_info` text NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_log_user`
--

INSERT INTO `tb_log_user` (`id`, `tanggal`, `username`, `remote_info`, `status`) VALUES
(2, '2015-11-25 12:29:55', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=550u2ejrsr6bo9rmi07mpt2sm3","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"57636","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448429393.519,"REQUEST_TIME":1448429393}', 'login'),
(3, '2015-11-25 12:34:43', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/setting","HTTP_COOKIE":"PHPSESSID=550u2ejrsr6bo9rmi07mpt2sm3","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"57898","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448429682.706,"REQUEST_TIME":1448429682}', 'logout'),
(4, '2015-11-25 12:37:45', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=0pds34otc0g2cj60sc853pjuh7","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"57989","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448429863.443,"REQUEST_TIME":1448429863}', 'login'),
(5, '2015-11-25 14:33:43', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/company","HTTP_COOKIE":"PHPSESSID=0pds34otc0g2cj60sc853pjuh7","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"61291","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448436822.325,"REQUEST_TIME":1448436822}', 'logout'),
(6, '2015-11-25 14:33:52', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=q3tlsojrchof08nkj0555btsk4","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"61296","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448436830.235,"REQUEST_TIME":1448436830}', 'login'),
(7, '2015-11-25 16:04:13', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/moduleitem\\/add","HTTP_COOKIE":"PHPSESSID=q3tlsojrchof08nkj0555btsk4","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"63835","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448442252.057,"REQUEST_TIME":1448442252}', 'logout'),
(8, '2015-11-25 16:05:48', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=715pbmn3bh917uiuplvc3gttj3","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"63873","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448442346.71,"REQUEST_TIME":1448442346}', 'login'),
(9, '2015-11-25 17:08:07', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/karyawan\\/add","HTTP_COOKIE":"PHPSESSID=715pbmn3bh917uiuplvc3gttj3","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"65532","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448446086.124,"REQUEST_TIME":1448446086}', 'logout'),
(10, '2015-11-25 17:11:15', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=u8bj5be04gpufjav7ub6vu6c76","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"49257","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448446273.167,"REQUEST_TIME":1448446273}', 'login'),
(11, '2015-11-25 17:46:26', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/auth","HTTP_COOKIE":"PHPSESSID=u8bj5be04gpufjav7ub6vu6c76","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"50494","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448448385.217,"REQUEST_TIME":1448448385}', 'logout'),
(12, '2015-11-25 17:46:37', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=gh3g9no2ak8uful9t8e08qjd21","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"50501","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448448395.758,"REQUEST_TIME":1448448395}', 'login'),
(13, '2015-11-25 17:50:04', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/dashboard","HTTP_COOKIE":"PHPSESSID=gh3g9no2ak8uful9t8e08qjd21","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"50628","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448448603.874,"REQUEST_TIME":1448448603}', 'logout'),
(14, '2015-11-25 17:50:15', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=k80579n3c3i7oe8eca4eaeoe75","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"50651","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448448613.625,"REQUEST_TIME":1448448613}', 'login'),
(15, '2015-11-25 18:06:33', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/user","HTTP_COOKIE":"PHPSESSID=k80579n3c3i7oe8eca4eaeoe75","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"51186","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448449592.094,"REQUEST_TIME":1448449592}', 'logout'),
(16, '2015-11-25 18:06:41', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=79lj0ojt6uhaofg6ackihmdp27","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"51193","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448449599.577,"REQUEST_TIME":1448449599}', 'login'),
(17, '2015-11-26 12:43:12', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=43lak3me77kp5svht4d7vrk8q1","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"55911","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448516582.442,"REQUEST_TIME":1448516582}', 'login'),
(18, '2015-11-27 10:23:24', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=5u0av1lk5o77qptcpukv8816o5","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"61736","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448594602.648,"REQUEST_TIME":1448594602}', 'login');
INSERT INTO `tb_log_user` (`id`, `tanggal`, `username`, `remote_info`, `status`) VALUES
(19, '2015-11-27 13:02:05', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=5u0av1lk5o77qptcpukv8816o5","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"50486","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448604123.496,"REQUEST_TIME":1448604123}', 'login'),
(20, '2015-11-27 15:07:20', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=mj0mr2s89r7r99n74qbqrk9bj5","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"55252","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448611638.794,"REQUEST_TIME":1448611638}', 'login'),
(21, '2015-11-27 17:12:45', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/moduleitem","HTTP_COOKIE":"PHPSESSID=mj0mr2s89r7r99n74qbqrk9bj5; __utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmc=111872281; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none)","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"60494","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448619164.401,"REQUEST_TIME":1448619164}', 'logout'),
(22, '2015-11-27 17:12:55', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"PHPSESSID=om4l3sh3iak4s6583jle87vct1; __utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmc=111872281; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none)","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"60508","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448619173.066,"REQUEST_TIME":1448619173}', 'login'),
(23, '2015-11-28 13:53:48', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"__utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none); PHPSESSID=gcr1e7hlq59tp5fj446j56m574","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"50304","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448693626.164,"REQUEST_TIME":1448693626}', 'login'),
(24, '2015-11-30 12:17:33', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"__utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none); PHPSESSID=jh0kb13gkp3p7pabceqb80tno0","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"59552","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448860651.15,"REQUEST_TIME":1448860651}', 'login'),
(25, '2015-11-30 17:58:23', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"__utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none); PHPSESSID=jh0kb13gkp3p7pabceqb80tno0","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"64166","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448881101.745,"REQUEST_TIME":1448881101}', 'login'),
(26, '2015-11-30 18:00:05', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"text\\/html,application\\/xhtml+xml,application\\/xml;q=0.9,*\\/*;q=0.8","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/auth","HTTP_COOKIE":"__utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none); PHPSESSID=jh0kb13gkp3p7pabceqb80tno0","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"64293","REDIRECT_URL":"\\/absensi-app\\/logout","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"GET","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/logout","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448881204.816,"REQUEST_TIME":1448881204}', 'logout'),
(27, '2015-11-30 18:00:15', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"__utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none); PHPSESSID=89dhldehp9bmovm56orkpr5fa0","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"64299","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448881213.731,"REQUEST_TIME":1448881213}', 'login'),
(28, '2015-12-01 11:01:33', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"__utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none); PHPSESSID=i6u6kic58m50u6irkrui9vm973","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"55171","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1448942491.138,"REQUEST_TIME":1448942491}', 'login'),
(29, '2015-12-10 14:20:29', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:42.0) Gecko\\/20100101 Firefox\\/42.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"__utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none); _ga=GA1.1.1126616354.1448615395; __atuvc=1%7C48; PHPSESSID=u9529hrk20o4n5pj40djitl953","HTTP_CONNECTION":"keep-alive","HTTP_PRAGMA":"no-cache","HTTP_CACHE_CONTROL":"no-cache","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"65401","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1449732027.749,"REQUEST_TIME":1449732027}', 'login'),
(30, '2016-01-08 16:08:45', 'admin', '{"REDIRECT_MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","REDIRECT_MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","REDIRECT_OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","REDIRECT_PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","REDIRECT_PHPRC":"\\\\xampp\\\\php","REDIRECT_TMP":"\\\\xampp\\\\tmp","REDIRECT_STATUS":"200","MIBDIRS":"E:\\/xampp-php5.4\\/php\\/extras\\/mibs","MYSQL_HOME":"\\\\xampp\\\\mysql\\\\bin","OPENSSL_CONF":"E:\\/xampp-php5.4\\/apache\\/bin\\/openssl.cnf","PHP_PEAR_SYSCONF_DIR":"\\\\xampp\\\\php","PHPRC":"\\\\xampp\\\\php","TMP":"\\\\xampp\\\\tmp","HTTP_HOST":"localhost","HTTP_USER_AGENT":"Mozilla\\/5.0 (Windows NT 6.3; WOW64; rv:43.0) Gecko\\/20100101 Firefox\\/43.0","HTTP_ACCEPT":"*\\/*","HTTP_ACCEPT_LANGUAGE":"en-US,en;q=0.5","HTTP_ACCEPT_ENCODING":"gzip, deflate","CONTENT_TYPE":"application\\/x-www-form-urlencoded; charset=UTF-8","HTTP_X_REQUESTED_WITH":"XMLHttpRequest","HTTP_REFERER":"http:\\/\\/localhost\\/absensi-app\\/login","CONTENT_LENGTH":"65","HTTP_COOKIE":"__utma=111872281.1126616354.1448615395.1448615395.1448615395.1; __utmz=111872281.1448615395.1.1.utmcsr=(direct)|utmccn=(direct)|utmcmd=(none); _ga=GA1.1.1126616354.1448615395; __atuvc=1%7C48; __lc.visitor_id.5817461=S1451460023.82872fc154; PHPSESSID=akk7ipi8njpcknnkdslkbu51a6","HTTP_CONNECTION":"keep-alive","PATH":"C:\\\\ProgramData\\\\Oracle\\\\Java\\\\javapath;C:\\\\Windows\\\\system32;C:\\\\Windows;C:\\\\Windows\\\\System32\\\\Wbem;C:\\\\Windows\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\Program Files (x86)\\\\ATI Technologies\\\\ATI.ACE\\\\Core-Static;C:\\\\Program Files (x86)\\\\nodejs\\\\;C:\\\\Users\\\\Tanti\\\\AppData\\\\Roaming\\\\npm;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\platform-tools;E:\\\\adt-bundle-windows-x86-20131030\\\\sdk\\\\tools;C:\\\\apache-ant-1.9.3\\\\bin;E:\\\\apache-ant-1.9.3\\\\bin;C:\\\\Program Files\\\\Java\\\\jdk1.8.0_65\\\\bin","SystemRoot":"C:\\\\Windows","COMSPEC":"C:\\\\Windows\\\\system32\\\\cmd.exe","PATHEXT":".COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC","WINDIR":"C:\\\\Windows","SERVER_SIGNATURE":"<address>Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7 Server at localhost Port 80<\\/address>\\n","SERVER_SOFTWARE":"Apache\\/2.4.3 (Win32) OpenSSL\\/1.0.1c PHP\\/5.4.7","SERVER_NAME":"localhost","SERVER_ADDR":"::1","SERVER_PORT":"80","REMOTE_ADDR":"::1","DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","REQUEST_SCHEME":"http","CONTEXT_PREFIX":"","CONTEXT_DOCUMENT_ROOT":"E:\\/xampp-php5.4\\/htdocs","SERVER_ADMIN":"postmaster@localhost","SCRIPT_FILENAME":"E:\\/xampp-php5.4\\/htdocs\\/absensi-app\\/index.php","REMOTE_PORT":"53720","REDIRECT_URL":"\\/absensi-app\\/login\\/submit","GATEWAY_INTERFACE":"CGI\\/1.1","SERVER_PROTOCOL":"HTTP\\/1.1","REQUEST_METHOD":"POST","QUERY_STRING":"","REQUEST_URI":"\\/absensi-app\\/login\\/submit","SCRIPT_NAME":"\\/absensi-app\\/index.php","PHP_SELF":"\\/absensi-app\\/index.php","REQUEST_TIME_FLOAT":1452244122.797,"REQUEST_TIME":1452244122}', 'login');

-- --------------------------------------------------------

--
-- Table structure for table `tb_otorisasi_admin`
--

CREATE TABLE IF NOT EXISTS `tb_otorisasi_admin` (
`id` int(11) NOT NULL,
  `idgrupuser` int(11) NOT NULL,
  `idmodul` int(11) NOT NULL,
  `is_can_view` tinyint(1) NOT NULL,
  `is_can_insert` tinyint(1) NOT NULL,
  `is_can_update` tinyint(1) NOT NULL,
  `is_can_delete` tinyint(1) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=976 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_otorisasi_admin`
--

INSERT INTO `tb_otorisasi_admin` (`id`, `idgrupuser`, `idmodul`, `is_can_view`, `is_can_insert`, `is_can_update`, `is_can_delete`) VALUES
(744, 1, 79, 1, 0, 0, 0),
(745, 1, 82, 1, 0, 0, 0),
(746, 1, 83, 1, 0, 0, 0),
(747, 1, 101, 1, 1, 1, 1),
(748, 1, 102, 1, 1, 1, 1),
(749, 1, 107, 1, 1, 1, 1),
(750, 1, 108, 1, 1, 1, 1),
(751, 1, 106, 1, 1, 1, 1),
(752, 1, 103, 1, 1, 1, 1),
(753, 1, 85, 1, 1, 1, 1),
(754, 1, 86, 1, 1, 1, 1),
(755, 1, 89, 1, 1, 1, 1),
(756, 1, 90, 1, 1, 1, 1),
(757, 1, 91, 1, 1, 1, 1),
(758, 1, 104, 1, 0, 0, 0),
(759, 1, 105, 1, 0, 0, 0),
(760, 1, 95, 1, 1, 1, 1),
(761, 1, 88, 1, 1, 1, 1),
(762, 1, 96, 1, 0, 0, 0),
(763, 1, 97, 1, 1, 1, 1),
(764, 2, 79, 1, 0, 0, 0),
(765, 2, 82, 1, 0, 0, 0),
(766, 2, 83, 1, 0, 0, 0),
(767, 2, 101, 1, 1, 1, 1),
(768, 2, 102, 1, 1, 1, 1),
(769, 2, 107, 1, 1, 1, 1),
(770, 2, 108, 1, 1, 1, 1),
(771, 2, 106, 1, 1, 1, 1),
(772, 2, 103, 1, 1, 1, 1),
(773, 2, 85, 1, 1, 1, 1),
(774, 2, 86, 1, 1, 1, 1),
(775, 2, 89, 1, 1, 1, 1),
(776, 2, 90, 1, 1, 1, 1),
(777, 2, 91, 1, 1, 1, 1),
(778, 2, 104, 1, 0, 0, 0),
(779, 2, 105, 1, 0, 0, 0),
(780, 2, 95, 1, 1, 1, 1),
(781, 2, 88, 1, 1, 1, 1),
(782, 2, 96, 1, 0, 0, 0),
(783, 2, 97, 1, 1, 1, 1),
(931, 3, 79, 1, 0, 0, 0),
(932, 3, 82, 1, 0, 0, 0),
(933, 3, 83, 1, 0, 0, 0),
(934, 3, 101, 1, 1, 1, 1),
(935, 3, 102, 1, 1, 1, 1),
(936, 3, 107, 1, 1, 1, 1),
(937, 3, 108, 1, 1, 1, 1),
(938, 3, 106, 1, 1, 1, 1),
(939, 3, 109, 1, 1, 1, 1),
(940, 3, 110, 1, 1, 1, 1),
(941, 3, 111, 1, 1, 1, 1),
(942, 3, 95, 1, 1, 1, 1),
(943, 3, 96, 1, 0, 0, 0),
(944, 3, 88, 1, 1, 1, 1),
(945, 3, 97, 1, 1, 1, 1),
(946, 4, 79, 1, 0, 0, 0),
(947, 4, 82, 1, 0, 0, 0),
(948, 4, 83, 1, 0, 0, 0),
(949, 4, 101, 1, 1, 1, 1),
(950, 4, 102, 1, 1, 1, 1),
(951, 4, 107, 1, 1, 1, 1),
(952, 4, 108, 1, 1, 1, 1),
(953, 4, 106, 1, 1, 1, 1),
(954, 4, 109, 1, 1, 1, 1),
(955, 4, 110, 1, 1, 1, 1),
(956, 4, 111, 1, 1, 1, 1),
(957, 4, 95, 1, 1, 1, 1),
(958, 4, 96, 1, 0, 0, 0),
(959, 4, 88, 1, 1, 1, 1),
(960, 4, 97, 1, 1, 1, 1),
(961, 5, 79, 1, 0, 0, 0),
(962, 5, 82, 1, 0, 0, 0),
(963, 5, 83, 1, 0, 0, 0),
(964, 5, 101, 1, 1, 1, 1),
(965, 5, 102, 1, 1, 1, 1),
(966, 5, 107, 1, 1, 1, 1),
(967, 5, 108, 1, 1, 1, 1),
(968, 5, 106, 1, 1, 1, 1),
(969, 5, 109, 1, 1, 1, 1),
(970, 5, 110, 1, 1, 1, 1),
(971, 5, 111, 1, 1, 1, 1),
(972, 5, 95, 1, 1, 1, 1),
(973, 5, 96, 1, 0, 0, 0),
(974, 5, 88, 1, 1, 1, 1),
(975, 5, 97, 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_otorisasi_groupmenu`
--

CREATE TABLE IF NOT EXISTS `tb_otorisasi_groupmenu` (
`id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `icon` varchar(200) NOT NULL,
  `urut` int(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_otorisasi_groupmenu`
--

INSERT INTO `tb_otorisasi_groupmenu` (`id`, `nama`, `icon`, `urut`) VALUES
(1, 'Settings', 'icon-cog', 1),
(2, 'Master Data', 'icon-list', 2),
(3, 'Transaksi', 'fa-briefcase', 3),
(4, 'Laporan', 'fa-newspaper-o', 4),
(5, 'Otorisasi', 'icon-user', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tb_otorisasi_module_item`
--

CREATE TABLE IF NOT EXISTS `tb_otorisasi_module_item` (
`id` int(11) NOT NULL,
  `groupmenu` varchar(50) NOT NULL,
  `menu` varchar(80) NOT NULL,
  `module` varchar(50) DEFAULT NULL,
  `deskripsi` varchar(200) DEFAULT NULL,
  `parent` int(1) NOT NULL,
  `is_menu` tinyint(1) NOT NULL,
  `single_module` tinyint(1) NOT NULL,
  `urut` int(11) NOT NULL DEFAULT '1'
) ENGINE=InnoDB AUTO_INCREMENT=112 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_otorisasi_module_item`
--

INSERT INTO `tb_otorisasi_module_item` (`id`, `groupmenu`, `menu`, `module`, `deskripsi`, `parent`, `is_menu`, `single_module`, `urut`) VALUES
(78, 'Produk', 'Data Kategori Produk', 'catproduct', 'Data Kategori Produk', 0, 1, 0, 1),
(79, 'Settings', 'Dashboard', 'dashboard', 'Halaman utama program backend', 0, 1, 1, 1),
(82, 'Settings', 'Account Setting', 'profile', 'Untuk mengubah password akun', 0, 1, 1, 2),
(83, 'Settings', 'Setting Perusahaan', 'setting', 'Untuk melihat dan mengubah pengaturan website', 0, 1, 1, 3),
(84, 'Produk', 'Data Produk', 'product', 'Untuk manajemen data produk', 0, 1, 0, 2),
(87, 'Halaman', 'Data Banner', 'banner', '', 0, 1, 0, 1),
(88, 'Otorisasi', 'Data User', 'user', 'Data user', 0, 1, 0, 2),
(92, 'Halaman', 'Data Page', 'page', 'Manipulasi data page/halaman', 0, 1, 0, 2),
(93, 'Halaman', 'Data Artikel', 'article', 'Manipulasi data artikel', 0, 1, 0, 3),
(94, 'Halaman', 'Data FAQ', 'faq', 'Manipulasi data faq', 0, 1, 0, 4),
(95, 'Otorisasi', 'Data Group User', 'groupuser', 'Manipulasi data grup user', 0, 1, 0, 1),
(96, 'Otorisasi', 'Pengaturan Otorisasi', 'auth', 'Untuk mengubah otorisasi pengguna terhadap modul program yang disediakan', 0, 1, 1, 2),
(97, 'Otorisasi', 'Data Modul', 'moduleitem', 'Manipulasi data modul item program', 0, 1, 0, 4),
(98, 'Halaman', 'Data Kategori Konten', 'catcontent', 'modul kategori artikel', 0, 1, 0, 4),
(99, 'Halaman', 'Data Kategori Galeri', 'catgallery', 'Manipulasi data kategori gallery', 0, 1, 0, 7),
(100, 'Halaman', 'Data Galeri', 'gallery', 'Manipulasi data gallery', 0, 1, 0, 8),
(101, 'Master Data', 'Data Company', 'company', 'Data Proyek', 0, 1, 0, 1),
(102, 'Master Data', 'Data Divisi', 'divisi', 'Data Sub Proyek / Divisi', 0, 1, 0, 2),
(106, 'Master Data', 'Data Karyawan', 'karyawan', 'Data karywan', 0, 1, 0, 5),
(107, 'Master Data', 'Data Jabatan', 'jabatan', 'Data jabatan / kelompok karyawan', 0, 1, 0, 3),
(108, 'Master Data', 'Data Shift Kerja', 'shiftkerja', 'Data Shift Kerja karyawan', 0, 1, 0, 4),
(109, 'Transaksi', 'Log Absensi', 'logabsensi', 'Data mentah / log absensi (checkin-checkout)', 0, 1, 0, 1),
(110, 'Transaksi', 'Data Absensi', 'absensi', '', 0, 1, 0, 2),
(111, 'Laporan', 'Lap. Absensi', 'lapabsensi', 'Laporan absensi karyawan', 0, 1, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_setting`
--

CREATE TABLE IF NOT EXISTS `tb_setting` (
`id` int(5) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `under` varchar(8) NOT NULL,
  `password` varchar(20) NOT NULL,
  `alamat` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `kota` varchar(120) NOT NULL,
  `telpon` varchar(20) NOT NULL,
  `fax` varchar(20) NOT NULL,
  `nomor` int(5) NOT NULL,
  `format` varchar(120) NOT NULL,
  `digit` int(2) NOT NULL,
  `facebook` varchar(255) NOT NULL,
  `twitter` varchar(50) NOT NULL,
  `pengumuman` text NOT NULL,
  `quotes` text NOT NULL,
  `favico` varchar(120) NOT NULL,
  `logo` varchar(120) NOT NULL,
  `thumb_width` float(10,2) NOT NULL,
  `thumb_height` float(10,2) NOT NULL,
  `thumb_column` float(10,2) NOT NULL,
  `thumb_total` float(10,2) NOT NULL,
  `thumb_margin` float(10,2) NOT NULL,
  `maintenance` varchar(30) NOT NULL,
  `metakey` varchar(250) NOT NULL,
  `metadesc` varchar(250) NOT NULL,
  `metatitle` varchar(250) NOT NULL,
  `setadd` int(1) NOT NULL,
  `path_user` varchar(50) NOT NULL,
  `google_analytics` text,
  `shippingfee` int(11) NOT NULL,
  `contact` text NOT NULL,
  `allsettings` longtext NOT NULL,
  `saldo` double NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_setting`
--

INSERT INTO `tb_setting` (`id`, `nama`, `under`, `password`, `alamat`, `email`, `kota`, `telpon`, `fax`, `nomor`, `format`, `digit`, `facebook`, `twitter`, `pengumuman`, `quotes`, `favico`, `logo`, `thumb_width`, `thumb_height`, `thumb_column`, `thumb_total`, `thumb_margin`, `maintenance`, `metakey`, `metadesc`, `metatitle`, `setadd`, `path_user`, `google_analytics`, `shippingfee`, `contact`, `allsettings`, `saldo`) VALUES
(1, 'ABSP', 'online', '1234', 'Jl. Sejati/Pukat II, No. 51A', 'ozonhydroponics@gmail.com', 'Medan', '+62617352575', '', 191, 'undefined', 0, 'http://www.facebook.com/facebook', 'http://www.twitter.com/twitter', 'Welcome to our website ...', '', '[baseurlroot]/images/logoizy.png', '[baseurlroot]/images/logoizy.png', 235.00, 250.00, 4.00, 20.00, 10.00, 'online', '', '', 'Absensi-Payroll App', 0, '', '', 0, '', '{"id":"1","nama":"ABSP","under":"online","password":"1234","alamat":"Jl. Sejati\\/Pukat II, No. 51A","email":"ozonhydroponics@gmail.com","kota":"Medan","telpon":"+62617352575","fax":"","nomor":"191","format":"undefined","digit":"0","facebook":"http:\\/\\/www.facebook.com\\/facebook","twitter":"http:\\/\\/www.twitter.com\\/twitter","pengumuman":"Welcome to our website ...","quotes":"","favico":"[baseurlroot]\\/images\\/logoizy.png","logo":"[baseurlroot]\\/images\\/logoizy.png","thumb_width":"235.00","thumb_height":"250.00","thumb_column":"4.00","thumb_total":"20.00","thumb_margin":"10.00","maintenance":"online","metakey":"","metadesc":"","metatitle":"Absensi-Payroll App","setadd":"0","path_user":null,"google_analytics":"","shippingfee":"0","contact":"","allsettings":"","saldo":"2200000","image_product_width":"250","image_product_height":"150","image_banner_width":"1135","image_banner_height":"400","script_head":"","script_body":""}', 2200000);

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi_penggajian`
--

CREATE TABLE IF NOT EXISTS `tb_transaksi_penggajian` (
`id` int(11) NOT NULL,
  `id_company` int(11) NOT NULL,
  `kode` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `total` double NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi_penggajian_detail`
--

CREATE TABLE IF NOT EXISTS `tb_transaksi_penggajian_detail` (
`id` int(11) NOT NULL,
  `tanggal` int(11) NOT NULL,
  `id_penggajian` int(11) NOT NULL,
  `kode` varchar(50) NOT NULL,
  `kode_alias` varchar(60) NOT NULL,
  `id_company` int(11) NOT NULL,
  `id_divisi` int(11) NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `upah_perhari` double NOT NULL,
  `total_harikerja` decimal(10,1) NOT NULL,
  `pembulatan` double NOT NULL,
  `bonus` double NOT NULL,
  `denda` double NOT NULL,
  `upah_lembur` double NOT NULL,
  `total_lembur` double NOT NULL,
  `total_upah` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi_penggajian_detail_absensi`
--

CREATE TABLE IF NOT EXISTS `tb_transaksi_penggajian_detail_absensi` (
`id` int(11) NOT NULL,
  `id_penggajian_detail` int(11) NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `id_absensi` int(11) NOT NULL,
  `id_company` int(11) NOT NULL,
  `id_divisi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi_rekapitulasi`
--

CREATE TABLE IF NOT EXISTS `tb_transaksi_rekapitulasi` (
`id` int(11) NOT NULL,
  `bulan` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi_upah`
--

CREATE TABLE IF NOT EXISTS `tb_transaksi_upah` (
`id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `idkaryawan` int(11) NOT NULL,
  `upahperhari` double NOT NULL,
  `total_hari` decimal(10,1) NOT NULL COMMENT 'jumlah hari kerja, satu atau setegah hari',
  `total` double NOT NULL,
  `status` tinyint(1) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_transaksi_upah`
--

INSERT INTO `tb_transaksi_upah` (`id`, `tanggal`, `idkaryawan`, `upahperhari`, `total_hari`, `total`, `status`, `keterangan`) VALUES
(1, '2015-11-23', 1, 150000, '5.2', 2000000, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi_upah_detail`
--

CREATE TABLE IF NOT EXISTS `tb_transaksi_upah_detail` (
`id` int(11) NOT NULL,
  `id_transaksi_upah` int(11) NOT NULL,
  `id_absensi` int(11) NOT NULL,
  `jumlahhari` decimal(10,1) NOT NULL COMMENT 'isi nya 0.5 atau 1 hari'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_trash`
--

CREATE TABLE IF NOT EXISTS `tb_trash` (
`id` int(11) NOT NULL,
  `by_user` varchar(20) NOT NULL,
  `log_datetime` datetime NOT NULL,
  `table_name` varchar(50) NOT NULL,
  `row_value` longtext NOT NULL,
  `action_type` varchar(10) NOT NULL COMMENT 'delete / edit'
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_trash`
--

INSERT INTO `tb_trash` (`id`, `by_user`, `log_datetime`, `table_name`, `row_value`, `action_type`) VALUES
(1, 'admin', '2015-12-01 14:28:40', 'tb_absensi_log', '{"id":"12","kode":"4_2015-12-01_checkout","id_karyawan":"4","id_jabatan":"2","id_divisi":"2","id_company":"3","id_shift":"5","log_tanggal":"2015-12-01","log_waktu":"2015-12-01 17:45:00","log_tipe":"checkout","image":"","is_by_device":"0","device_info":"[]","manual_info":"{\\"by\\":\\"admin\\",\\"on\\":\\"2015-12-01 12:07:00\\"}","is_ontime":"1"}', 'delete'),
(2, 'admin', '2015-12-01 14:28:40', 'tb_absensi_log', '{"id":"11","kode":"4_2015-12-01_checkin","id_karyawan":"4","id_jabatan":"2","id_divisi":"2","id_company":"3","id_shift":"5","log_tanggal":"2015-12-01","log_waktu":"2015-12-01 07:56:00","log_tipe":"checkin","image":"","is_by_device":"0","device_info":"[]","manual_info":"{\\"by\\":\\"admin\\",\\"on\\":\\"2015-12-01 11:55:34\\"}","is_ontime":"1"}', 'delete');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE IF NOT EXISTS `tb_user` (
`id` int(5) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `tgllogin` date NOT NULL,
  `grupuser` varchar(25) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `ym` varchar(120) NOT NULL,
  `password` varchar(120) NOT NULL,
  `alamat` varchar(180) NOT NULL,
  `telp` varchar(120) NOT NULL,
  `hp` varchar(25) NOT NULL,
  `kecamatan` int(5) NOT NULL,
  `kelurahan` int(5) NOT NULL,
  `kodepos` varchar(15) NOT NULL,
  `tempatlahir` varchar(120) NOT NULL,
  `tgllahir` varchar(12) NOT NULL,
  `sex` varchar(8) NOT NULL,
  `ktp` varchar(120) NOT NULL,
  `tgldaftar` date NOT NULL,
  `tglaktivasi` date NOT NULL,
  `tglvalidasi` date NOT NULL,
  `verifikasi` varchar(120) NOT NULL,
  `status` int(1) NOT NULL,
  `validasi` int(1) NOT NULL,
  `launch_time` varchar(120) NOT NULL,
  `sessid` varchar(120) NOT NULL,
  `profile` int(1) NOT NULL,
  `aktivasi` int(1) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id`, `username`, `email`, `tgllogin`, `grupuser`, `nama`, `ym`, `password`, `alamat`, `telp`, `hp`, `kecamatan`, `kelurahan`, `kodepos`, `tempatlahir`, `tgllahir`, `sex`, `ktp`, `tgldaftar`, `tglaktivasi`, `tglvalidasi`, `verifikasi`, `status`, `validasi`, `launch_time`, `sessid`, `profile`, `aktivasi`) VALUES
(10, 'admin', 'admin', '2014-03-05', 'developer', 'Administrator', '--', '123456', '--', '--', '', 0, 0, '', '', '', 'M', '', '0000-00-00', '0000-00-00', '0000-00-00', '', 0, 0, '0', 'akk7ipi8njpcknnkdslkbu51a6', 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_absensi`
--
ALTER TABLE `tb_absensi`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_absensi_device`
--
ALTER TABLE `tb_absensi_device`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_absensi_libur`
--
ALTER TABLE `tb_absensi_libur`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_absensi_log`
--
ALTER TABLE `tb_absensi_log`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_absensi_shift`
--
ALTER TABLE `tb_absensi_shift`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_company`
--
ALTER TABLE `tb_company`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `tb_company_divisi`
--
ALTER TABLE `tb_company_divisi`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `tb_company_jabatan`
--
ALTER TABLE `tb_company_jabatan`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `tb_company_karyawan`
--
ALTER TABLE `tb_company_karyawan`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_grupuser`
--
ALTER TABLE `tb_grupuser`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_karyawan`
--
ALTER TABLE `tb_karyawan`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `kodekaryawan` (`kodekaryawan`);

--
-- Indexes for table `tb_log_device`
--
ALTER TABLE `tb_log_device`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_log_user`
--
ALTER TABLE `tb_log_user`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_otorisasi_admin`
--
ALTER TABLE `tb_otorisasi_admin`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_otorisasi_groupmenu`
--
ALTER TABLE `tb_otorisasi_groupmenu`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_otorisasi_module_item`
--
ALTER TABLE `tb_otorisasi_module_item`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_setting`
--
ALTER TABLE `tb_setting`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi_penggajian`
--
ALTER TABLE `tb_transaksi_penggajian`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `tb_transaksi_penggajian_detail`
--
ALTER TABLE `tb_transaksi_penggajian_detail`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi_penggajian_detail_absensi`
--
ALTER TABLE `tb_transaksi_penggajian_detail_absensi`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi_rekapitulasi`
--
ALTER TABLE `tb_transaksi_rekapitulasi`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi_upah`
--
ALTER TABLE `tb_transaksi_upah`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi_upah_detail`
--
ALTER TABLE `tb_transaksi_upah_detail`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_trash`
--
ALTER TABLE `tb_trash`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
 ADD PRIMARY KEY (`id`), ADD KEY `email` (`email`), ADD KEY `nama` (`nama`), ADD KEY `email_2` (`email`), ADD KEY `email_3` (`email`), ADD KEY `nama_2` (`nama`), ADD KEY `email_4` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_absensi`
--
ALTER TABLE `tb_absensi`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tb_absensi_device`
--
ALTER TABLE `tb_absensi_device`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_absensi_libur`
--
ALTER TABLE `tb_absensi_libur`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_absensi_log`
--
ALTER TABLE `tb_absensi_log`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=15;
--
-- AUTO_INCREMENT for table `tb_absensi_shift`
--
ALTER TABLE `tb_absensi_shift`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `tb_company`
--
ALTER TABLE `tb_company`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tb_company_divisi`
--
ALTER TABLE `tb_company_divisi`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tb_company_jabatan`
--
ALTER TABLE `tb_company_jabatan`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tb_company_karyawan`
--
ALTER TABLE `tb_company_karyawan`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tb_grupuser`
--
ALTER TABLE `tb_grupuser`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `tb_karyawan`
--
ALTER TABLE `tb_karyawan`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tb_log_device`
--
ALTER TABLE `tb_log_device`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_log_user`
--
ALTER TABLE `tb_log_user`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=31;
--
-- AUTO_INCREMENT for table `tb_otorisasi_admin`
--
ALTER TABLE `tb_otorisasi_admin`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=976;
--
-- AUTO_INCREMENT for table `tb_otorisasi_groupmenu`
--
ALTER TABLE `tb_otorisasi_groupmenu`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `tb_otorisasi_module_item`
--
ALTER TABLE `tb_otorisasi_module_item`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=112;
--
-- AUTO_INCREMENT for table `tb_setting`
--
ALTER TABLE `tb_setting`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tb_transaksi_penggajian`
--
ALTER TABLE `tb_transaksi_penggajian`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_transaksi_penggajian_detail`
--
ALTER TABLE `tb_transaksi_penggajian_detail`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_transaksi_penggajian_detail_absensi`
--
ALTER TABLE `tb_transaksi_penggajian_detail_absensi`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_transaksi_rekapitulasi`
--
ALTER TABLE `tb_transaksi_rekapitulasi`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_transaksi_upah`
--
ALTER TABLE `tb_transaksi_upah`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tb_transaksi_upah_detail`
--
ALTER TABLE `tb_transaksi_upah_detail`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_trash`
--
ALTER TABLE `tb_trash`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
