-- phpMyAdmin SQL Dump
-- version 3.4.10.1deb1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 25, 2013 at 11:18 PM
-- Server version: 5.5.28
-- PHP Version: 5.3.10-1ubuntu3.4

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `klinik`
--

-- --------------------------------------------------------

--
-- Table structure for table `counter`
--

CREATE TABLE IF NOT EXISTS `counter` (
  `ip` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `hits` int(10) NOT NULL,
  `online` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `counter`
--

INSERT INTO `counter` (`ip`, `tanggal`, `hits`, `online`) VALUES
('127.0.0.1', '2013-05-13', 76, '1368455965'),
('127.0.0.1', '2013-05-14', 127, '1368542784'),
('127.0.0.1', '2013-05-15', 117, '1368629734'),
('127.0.0.1', '2013-05-16', 118, '1368713996'),
('127.0.0.1', '2013-05-17', 5, '1368766283'),
('127.0.0.1', '2013-05-18', 19, '1368854311'),
('127.0.0.1', '2013-05-20', 4, '1369023835'),
('127.0.0.1', '2013-05-21', 3, '1369113384'),
('127.0.0.1', '2013-05-22', 5, '1369189225'),
('127.0.0.1', '2013-05-23', 6, '1369281049'),
('127.0.0.1', '2013-05-25', 1, '1369497668');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_obat`
--

CREATE TABLE IF NOT EXISTS `tbl_obat` (
  `idobt` varchar(10) NOT NULL,
  `namaobt` varchar(50) NOT NULL,
  `jenisobt` varchar(50) NOT NULL,
  PRIMARY KEY (`idobt`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_obat`
--

INSERT INTO `tbl_obat` (`idobt`, `namaobt`, `jenisobt`) VALUES
('OBT0000001', 'paraset', 'tablet'),
('OBT0000002', 'iyiyuiuy', 'tablet'),
('OBT0000003', 'uygyug', 'cair'),
('OBT0000004', 'kjhk', 'Kapsul'),
('OBT0000005', 'yuyuyuy', 'Kapsul'),
('OBT0000006', 'jhkh', 'Kapsul'),
('OBT0000007', 'jhkh', 'Kapsul'),
('OBT0000008', 'iu', 'Kapsul'),
('OBT0000009', 'ljlkj', 'Kapsul');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pasien`
--

CREATE TABLE IF NOT EXISTS `tbl_pasien` (
  `idpasien` int(11) NOT NULL AUTO_INCREMENT,
  `noreg` varchar(14) NOT NULL,
  `namapasien` varchar(40) NOT NULL,
  `tgllhr` date NOT NULL,
  `alamat` text NOT NULL,
  `jeniskel` enum('laki-laki','perempuan') NOT NULL,
  `pekerjaan` varchar(45) NOT NULL,
  `namakk` varchar(40) NOT NULL,
  `berat` varchar(3) NOT NULL,
  `tinggi` varchar(3) NOT NULL,
  `tgldaftar` varchar(20) NOT NULL,
  PRIMARY KEY (`idpasien`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=20 ;

--
-- Dumping data for table `tbl_pasien`
--

INSERT INTO `tbl_pasien` (`idpasien`, `noreg`, `namapasien`, `tgllhr`, `alamat`, `jeniskel`, `pekerjaan`, `namakk`, `berat`, `tinggi`, `tgldaftar`) VALUES
(15, 'PSN0000001', 'mas ginanjar pratama', '1989-12-05', 'Parung panjang -bogor', 'laki-laki', 'programmer', 'gin pratama', '58', '180', '20-05-2013 08:49:13'),
(16, 'PSN0000002', 'jujuju', '2004-02-12', 'parung panjang - bogor', 'laki-laki', 'mancing', 'jujuju mr', '121', '213', '23-05-2013 10:34:52'),
(17, 'PSN0000003', 'juan angga pras', '1994-01-11', 'lada spdja oidja sd ioj  ', 'perempuan', 'ljlfjds sl;d kfs;', 'lfk s;ldkf ', '34', '232', '23-05-2013 10:35:39'),
(18, 'PSN0000004', 'jamblang', '2013-05-01', 'dlkaskdjlas lkas jas', 'laki-laki', 'prk', 'joas', '23', '232', '23-05-2013 10:37:26'),
(19, 'PSN0000005', 'sadkajsda asdk', '2004-03-23', 'lsakds a;lsdka;sl', 'perempuan', 'laskda;s', ';asldkas', '98', '0-', '23-05-2013 10:37:52');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_riwayat`
--

CREATE TABLE IF NOT EXISTS `tbl_riwayat` (
  `idpasien` int(11) NOT NULL,
  `idriwayat` int(11) NOT NULL,
  `riwayat` text NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_riwayat`
--

INSERT INTO `tbl_riwayat` (`idpasien`, `idriwayat`, `riwayat`, `keterangan`) VALUES
(15, 2, 'rtetretretcetrevtrertetretreret', 'tretrertetetr'),
(15, 3, 'trtyrt', 'ewrw'),
(15, 4, 'fdgdgfs', 'fdsfsfd'),
(15, 5, 'kghjfvyt ytryrtyt yytfty', 'yhjg jhgjgjhgjfuy ygjgj'),
(15, 6, 'hg yjg hhdrtd trd tdt', ' jytfy fyut yf yfytf'),
(15, 7, '''''', ''''),
(15, 8, '".', ''),
(16, 2, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', 'lk jalskd jalks jda\r\ns jaks djals dja'),
(16, 3, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(16, 4, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(16, 5, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(16, 6, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(16, 7, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(16, 8, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(16, 9, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(17, 1, 'lj lkajsldka kldjas jlkdaj sklaslk djalk', 'lk skajsfdl sjdfls jdflk sjdflk j'),
(17, 2, 'kjlja lkdjal kjdla isdj lak jalksj d', ' klasdkj alksdj alksd'),
(17, 3, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(17, 4, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(17, 5, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(17, 6, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(18, 1, 'JUJUJUHUA HUSDHASUDHAUDH', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(18, 2, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(18, 3, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(18, 4, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(18, 5, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj'),
(18, 6, ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj', ' lkajlk sdjlak sdal kdalsk as alksd jalksdalk jdalk dalk dlka skldasd ;asld ka;l ka;l daisd jal \r\n aklsda ljds lakj dalj d\r\na kjdak jdalksj dlak js\r\na skldjaksdj lasjd lakjd\r\naj dk ajlsdkj');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE IF NOT EXISTS `tbl_user` (
  `idusr` int(11) NOT NULL,
  `user` varchar(40) NOT NULL,
  `password` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`idusr`, `user`, `password`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3'),
(2, 'gien', '21232f297a57a5a743894a0e4a801fc3'),
(3, 'user', 'ee11cbb19052e40b07aac0ca060c23ee');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
