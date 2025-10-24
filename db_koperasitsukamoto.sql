/*
Navicat MySQL Data Transfer

Source Server         : mysql
Source Server Version : 50624
Source Host           : 127.0.0.1:3306
Source Database       : db_koperasitsukamoto

Target Server Type    : MYSQL
Target Server Version : 50624
File Encoding         : 65001

Date: 2019-04-11 19:43:59
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for tbl_alternatif
-- ----------------------------
DROP TABLE IF EXISTS `tbl_alternatif`;
CREATE TABLE `tbl_alternatif` (
  `kode_id` varchar(255) DEFAULT NULL,
  `nama_koperasi` varchar(255) DEFAULT NULL,
  `k1` varchar(255) DEFAULT NULL,
  `k2` varchar(255) DEFAULT NULL,
  `k3` varchar(255) DEFAULT NULL,
  `k4` varchar(255) DEFAULT NULL,
  `k5` varchar(255) DEFAULT NULL,
  `k6` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_alternatif
-- ----------------------------
INSERT INTO `tbl_alternatif` VALUES ('1', 'A', '20', '10', '70', '30', '70', 'medan');
INSERT INTO `tbl_alternatif` VALUES ('2', 'B', '40', '10', '60', '10', '60', 'medan');
INSERT INTO `tbl_alternatif` VALUES ('3', 'C', '10', '10', '10', '10', '10', 'medan');
INSERT INTO `tbl_alternatif` VALUES ('4', 'D', '100', '40', '30', '70', '30', 'medan');
INSERT INTO `tbl_alternatif` VALUES ('5', 'E', '20', '10', '30', '30', '40', 'medan');

-- ----------------------------
-- Table structure for tbl_diagnosa
-- ----------------------------
DROP TABLE IF EXISTS `tbl_diagnosa`;
CREATE TABLE `tbl_diagnosa` (
  `kode_id` varchar(255) NOT NULL,
  `nama_koperasi` varchar(255) DEFAULT NULL,
  `nilai` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_diagnosa
-- ----------------------------
INSERT INTO `tbl_diagnosa` VALUES ('K001', 'A', '72.50');
INSERT INTO `tbl_diagnosa` VALUES ('K002', 'B', '67.50');
INSERT INTO `tbl_diagnosa` VALUES ('K003', 'C', '50.00');
INSERT INTO `tbl_diagnosa` VALUES ('K004', 'D', '71.05');
INSERT INTO `tbl_diagnosa` VALUES ('K005', 'E', '63.75');

-- ----------------------------
-- Table structure for tbl_user
-- ----------------------------
DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user` (
  `username` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_user
-- ----------------------------
INSERT INTO `tbl_user` VALUES ('1234', '1234', 'user');
INSERT INTO `tbl_user` VALUES ('admin', 'admin', 'admin');
SET FOREIGN_KEY_CHECKS=1;
