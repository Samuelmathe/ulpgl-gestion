
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

/*!40000 DROP DATABASE IF EXISTS `ulpgl_gestion`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ulpgl_gestion` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `ulpgl_gestion`;
DROP TABLE IF EXISTS `cours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cours` (
  `code` varchar(20) NOT NULL,
  `intitule` varchar(200) NOT NULL,
  `credits` int NOT NULL,
  `niveau` enum('L1','L2','L3','M1','M2') NOT NULL,
  `professeur_matricule` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`code`),
  KEY `professeur_matricule` (`professeur_matricule`),
  CONSTRAINT `cours_ibfk_1` FOREIGN KEY (`professeur_matricule`) REFERENCES `professeurs` (`matricule`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cours` WRITE;
/*!40000 ALTER TABLE `cours` DISABLE KEYS */;
INSERT INTO `cours` VALUES ('5555','algo',4,'L3','PROF001','2026-07-14 12:56:36');
/*!40000 ALTER TABLE `cours` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `departements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departements` (
  `code` varchar(10) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `chef_nom` varchar(100) NOT NULL,
  `faculte_code` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`code`),
  KEY `faculte_code` (`faculte_code`),
  CONSTRAINT `departements_ibfk_1` FOREIGN KEY (`faculte_code`) REFERENCES `facultes` (`code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `departements` WRITE;
/*!40000 ALTER TABLE `departements` DISABLE KEYS */;
INSERT INTO `departements` VALUES ('DEP001','Génie Informatique','Dr. Paul KASONGO','FAC001','2026-07-14 09:43:49'),('DEP002','Génie Électrique','Dr. Alice MBUYI','FAC001','2026-07-14 09:43:49'),('DEP003','Génie Civil','Dr. Robert KALALA','FAC001','2026-07-14 09:43:49'),('DEP004','Génie Mécanique','Dr. Emmanuel NGOY','FAC001','2026-07-14 12:38:00');
/*!40000 ALTER TABLE `departements` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `etudiants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `etudiants` (
  `matricule` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `date_naissance` date NOT NULL,
  `sexe` enum('M','F') NOT NULL,
  `adresse` text NOT NULL,
  `departement_code` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`matricule`),
  KEY `departement_code` (`departement_code`),
  CONSTRAINT `etudiants_ibfk_1` FOREIGN KEY (`departement_code`) REFERENCES `departements` (`code`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `etudiants` WRITE;
/*!40000 ALTER TABLE `etudiants` DISABLE KEYS */;
INSERT INTO `etudiants` VALUES ('100','john','cena','2010-07-09','M','himbi','DEP001','2026-07-14 12:55:51');
/*!40000 ALTER TABLE `etudiants` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `facultes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facultes` (
  `code` varchar(10) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `localisation` varchar(255) NOT NULL,
  `doyen_nom` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `facultes` WRITE;
/*!40000 ALTER TABLE `facultes` DISABLE KEYS */;
INSERT INTO `facultes` VALUES ('FAC001','Faculté de Polytechnique','Bâtiment A','Prof. Jean MUTOMBO','2026-07-14 09:43:49'),('FAC002','Faculté de Droit','Bâtiment B','Prof. Marie KABAMBA','2026-07-14 09:43:49'),('FAC003','Faculté d\'Économie','Bâtiment C','Prof. Pierre LUMUMBA','2026-07-14 09:43:49'),('FAC004','Faculté de Médecine','Bâtiment D','Prof. Elisabeth KAHINDO','2026-07-14 12:38:00');
/*!40000 ALTER TABLE `facultes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `inscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inscriptions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `etudiant_matricule` varchar(20) DEFAULT NULL,
  `cours_code` varchar(20) DEFAULT NULL,
  `annee_academique` varchar(9) NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_inscription` (`etudiant_matricule`,`cours_code`,`annee_academique`),
  KEY `cours_code` (`cours_code`),
  CONSTRAINT `inscriptions_ibfk_1` FOREIGN KEY (`etudiant_matricule`) REFERENCES `etudiants` (`matricule`) ON DELETE CASCADE,
  CONSTRAINT `inscriptions_ibfk_2` FOREIGN KEY (`cours_code`) REFERENCES `cours` (`code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `inscriptions` WRITE;
/*!40000 ALTER TABLE `inscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `inscriptions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `inscription_id` int DEFAULT NULL,
  `note_tp` decimal(4,2) DEFAULT NULL,
  `note_examen` decimal(4,2) DEFAULT NULL,
  `note_finale` decimal(4,2) GENERATED ALWAYS AS (((`note_tp` * 0.4) + (`note_examen` * 0.6))) STORED,
  `reussi` tinyint(1) GENERATED ALWAYS AS ((((`note_tp` * 0.4) + (`note_examen` * 0.6)) >= 10)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_note` (`inscription_id`),
  CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`inscription_id`) REFERENCES `inscriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notes` WRITE;
/*!40000 ALTER TABLE `notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `notes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `professeurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `professeurs` (
  `matricule` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `grade` enum('ASSISTANT','CHEF_DE_TRAVAUX','PROFESSEUR_ASSOCIE','PROFESSEUR_ORDINAIRE') NOT NULL,
  `email` varchar(100) NOT NULL,
  `departement_code` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`matricule`),
  UNIQUE KEY `email` (`email`),
  KEY `departement_code` (`departement_code`),
  CONSTRAINT `professeurs_ibfk_1` FOREIGN KEY (`departement_code`) REFERENCES `departements` (`code`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `professeurs` WRITE;
/*!40000 ALTER TABLE `professeurs` DISABLE KEYS */;
INSERT INTO `professeurs` VALUES ('PROF001','KASONGO','Jean','PROFESSEUR_ORDINAIRE','jean.kasongo@ulpgl.cd','DEP001','2026-07-14 09:43:49'),('PROF002','MBUYI','Marie','PROFESSEUR_ASSOCIE','marie.mbuyi@ulpgl.cd','DEP002','2026-07-14 09:43:49'),('PROF003','KALALA','Pierre','CHEF_DE_TRAVAUX','pierre.kalala@ulpgl.cd','DEP003','2026-07-14 09:43:49');
/*!40000 ALTER TABLE `professeurs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

