-- MySQL dump 10.13  Distrib 8.0.44, for macos12.7 (arm64)
--
-- Host: 127.0.0.1    Database: aripi_romanesti
-- ------------------------------------------------------
-- Server version	8.0.44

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

--
-- Table structure for table `categorii`
--

DROP TABLE IF EXISTS `categorii`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorii` (
  `id_categorie` int unsigned NOT NULL AUTO_INCREMENT,
  `nume` varchar(80) COLLATE utf8mb4_romanian_ci NOT NULL,
  `slug` varchar(80) COLLATE utf8mb4_romanian_ci NOT NULL,
  `descriere` text COLLATE utf8mb4_romanian_ci,
  `ordine` tinyint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_categorie`),
  UNIQUE KEY `uq_categorii_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorii`
--

LOCK TABLES `categorii` WRITE;
/*!40000 ALTER TABLE `categorii` DISABLE KEYS */;
INSERT INTO `categorii` VALUES (1,'Pionierii zborului','pionierii-zborului','Primele aparate de zbor create de români.',1),(2,'Rachete și cosmos','rachete-si-cosmos','De la teoria rachetei la primul român în spațiu.',2),(3,'Aviație militară','aviatie-militara','Avioane proiectate și construite în România.',3),(4,'Transport aerian','transport-aerian','Elicoptere și avioane de pasageri produse sub licență.',4);
/*!40000 ALTER TABLE `categorii` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exponat_persoana`
--

DROP TABLE IF EXISTS `exponat_persoana`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exponat_persoana` (
  `id_exponat` int unsigned NOT NULL,
  `id_persoana` int unsigned NOT NULL,
  `rol` varchar(60) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  PRIMARY KEY (`id_exponat`,`id_persoana`),
  KEY `fk_ep_persoane` (`id_persoana`),
  CONSTRAINT `fk_ep_exponate` FOREIGN KEY (`id_exponat`) REFERENCES `exponate` (`id_exponat`) ON DELETE CASCADE,
  CONSTRAINT `fk_ep_persoane` FOREIGN KEY (`id_persoana`) REFERENCES `persoane` (`id_persoana`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exponat_persoana`
--

LOCK TABLES `exponat_persoana` WRITE;
/*!40000 ALTER TABLE `exponat_persoana` DISABLE KEYS */;
INSERT INTO `exponat_persoana` VALUES (1,1,'autor'),(2,2,'constructor și pilot'),(3,3,'constructor'),(4,4,'constructor și pilot'),(5,5,'autor'),(7,8,'proiectant'),(10,6,'cosmonaut cercetător'),(10,7,'comandant');
/*!40000 ALTER TABLE `exponat_persoana` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exponate`
--

DROP TABLE IF EXISTS `exponate`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exponate` (
  `id_exponat` int unsigned NOT NULL AUTO_INCREMENT,
  `id_categorie` int unsigned NOT NULL,
  `titlu` varchar(150) COLLATE utf8mb4_romanian_ci NOT NULL,
  `slug` varchar(150) COLLATE utf8mb4_romanian_ci NOT NULL,
  `an` smallint NOT NULL,
  `datare` varchar(40) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  `tip` enum('aeronava','document','misiune') COLLATE utf8mb4_romanian_ci NOT NULL,
  `rezumat` varchar(300) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  `descriere` text COLLATE utf8mb4_romanian_ci,
  `imagine_principala` varchar(255) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  `recomandat` tinyint(1) NOT NULL DEFAULT '0',
  `creat_la` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizat_la` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_exponat`),
  UNIQUE KEY `uq_exponate_slug` (`slug`),
  KEY `ix_exponate_an` (`an`),
  KEY `fk_exponate_categorii` (`id_categorie`),
  CONSTRAINT `fk_exponate_categorii` FOREIGN KEY (`id_categorie`) REFERENCES `categorii` (`id_categorie`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exponate`
--

LOCK TABLES `exponate` WRITE;
/*!40000 ALTER TABLE `exponate` DISABLE KEYS */;
INSERT INTO `exponate` VALUES (1,2,'Manuscrisul lui Conrad Haas','manuscrisul-haas',1529,'1529–1556, Sibiu','document','Una dintre cele mai vechi descrieri cunoscute ale rachetei în trepte.','Manuscrisul cunoscut sub numele Varia II 374 a fost scris la Sibiu de Conrad Haas, șeful arsenalului orașului, între anii 1529 și 1556. Pe lângă texte de pirotehnie, conține descrieri ale rachetelor cu două și trei trepte și ale bateriilor de rachete.\n\nRachetele desenate de Haas au stabilizatoare de formă triunghiulară, asemănătoare aripii delta de mai târziu. Manuscrisul a fost descoperit în 1961 în Arhivele Statului din Sibiu și a fost studiat de istoricul Doru Todericiu.','img/exponate/manuscrisul-haas.svg',0,'2026-12-18 13:48:29',NULL),(2,1,'Vuia I','vuia-i',1906,'18 martie 1906','aeronava','Aparat care a decolat de pe sol prin mijloace proprii, la Montesson.','Vuia I, poreclit „Liliacul”, a fost proiectat și construit de Traian Vuia în Franța și terminat în decembrie 1905. Pe 18 martie 1906, la Montesson, aparatul s-a desprins de sol fără catapultă sau alt ajutor exterior și a zburat aproximativ 12 metri, la circa un metru înălțime.\n\nMotorul era un Serpollet modificat de Vuia, care funcționa cu dioxid de carbon. Zborul s-a încheiat când motorul s-a oprit, iar aparatul a lovit un copac la coborâre.','img/exponate/vuia-i.svg',1,'2026-12-18 13:48:29',NULL),(3,1,'Coandă-1910','coanda-1910',1910,'noiembrie–decembrie 1910','aeronava','Aparat cu propulsie fără elice, prezentat la Salonul de la Paris.','Coandă-1910 a fost un biplan cu două locuri proiectat și construit de Henri Coandă la 24 de ani. A fost expus la al II-lea Salon Aeronautic de la Paris, în noiembrie–decembrie 1910.\n\nÎn locul elicei, aparatul avea o suflantă centrifugă montată într-un carenaj și antrenată de un motor cu piston Clerget de 50 CP. Coandă a declarat mai târziu că a zburat cu el în decembrie 1910, dar presa vremii nu confirmă zborul, iar sursele consideră că avionul nu a putut decola.','img/exponate/coanda-1910.svg',0,'2026-12-18 13:48:29',NULL),(4,1,'Vlaicu I','vlaicu-i',1910,'17 iunie 1910','aeronava','Primul avion cu motor construit de Aurel Vlaicu, încercat la Cotroceni.','Aurel Vlaicu a început construcția avionului pe 1 noiembrie 1909, la Arsenalul Armatei din București, cu o subvenție de la Ministerul de Război. Vlaicu I a zburat prima dată pe 17 iunie 1910, deasupra aerodromului Cotroceni.\n\nPe 28 septembrie 1910, în timpul manevrelor militare de toamnă, Vlaicu a zburat de la Slatina la Piatra Olt ducând un mesaj, una dintre primele folosiri ale avionului în scop militar.','img/exponate/vlaicu-i.svg',0,'2026-12-18 13:48:29',NULL),(5,2,'„Die Rakete zu den Planetenräumen”','die-rakete-oberth',1923,'1923','document','Prima carte a lui Hermann Oberth despre zborul rachetei în spațiu.','„Die Rakete zu den Planetenräumen” (Racheta spre spațiile planetare) este prima carte a lui Hermann Oberth, apărută în 1923. Oberth, născut la Sibiu în 1894, este considerat unul dintre părinții fondatori ai rachetei și ai astronauticii.\n\nCartea a stârnit discuții aprinse la apariție. A treia ediție, revizuită complet, a apărut sub titlul „Wege zur Raumschiffahrt”.','img/exponate/die-rakete-oberth.svg',0,'2026-12-18 13:48:29',NULL),(6,3,'IAR-37','iar-37',1937,'primăvara 1937','aeronava','Biplan de recunoaștere și bombardament ușor, construit la IAR Brașov.','IAR-37 este un biplan cu trei locuri pentru recunoaștere și bombardament ușor, construit de Industria Aeronautică Română (IAR) la Brașov. Prototipul a fost încercat în primăvara anului 1937, iar până la sfârșitul anului fuseseră livrate 50 de avioane.\n\nAvionul a fost echipat inițial cu motorul IAR 14K, un Gnome-Rhône Mistral Major produs sub licență. Din el au derivat variantele IAR-38 și IAR-39.','img/exponate/iar-37.svg',0,'2026-12-18 13:48:29',NULL),(7,3,'IAR-80','iar-80',1939,'aprilie 1939','aeronava','Avion de vânătoare proiectat și construit în România.','IAR 80 este un avion monoplan de vânătoare proiectat și construit la IAR Brașov de o echipă din care au făcut parte Ion Grosu, Ion Coșereanu și Gheorghe Zotta. A zburat prima dată în aprilie 1939 și era comparabil cu Hawker Hurricane și Bf 109E.\n\nAvionul a intrat în serviciu în 1941 și a rămas în prima linie până la sfârșitul celui de-al Doilea Război Mondial. În 1955 aparatele rămase au fost dezmembrate, iar niciunul nu s-a păstrat întreg.','img/exponate/iar-80.svg',1,'2026-12-18 13:48:29',NULL),(8,3,'IAR-93 Vultur','iar-93-vultur',1974,'31 octombrie 1974','aeronava','Primul avion militar cu reacție fabricat în România, program româno-iugoslav.','IAR-93 Vultur este primul avion militar cu reacție fabricat în România, dezvoltat împreună cu Iugoslavia în programul YuRom. În Iugoslavia același avion s-a produs sub numele Soko J-22 Orao.\n\nPrototipul românesc a zburat prima dată pe 31 octombrie 1974, pe aerodromul Bacău, în aceeași zi cu prototipul iugoslav. Producția de serie s-a făcut la Avioane Craiova.','img/exponate/iar-93-vultur.svg',0,'2026-12-18 13:48:29',NULL),(9,4,'IAR-330 Puma','iar-330-puma',1975,'22 octombrie 1975','aeronava','Elicopter produs la Brașov sub licență Aérospatiale.','IAR 330 este varianta produsă în România a elicopterului Aérospatiale SA 330 Puma, pe baza unei licențe semnate la 30 iulie 1974. Primul Puma construit în România a zburat pe 22 octombrie 1975.\n\nAu fost produse peste 163 de exemplare, dintre care aproximativ 57 au fost exportate. Cel mai mare utilizator al elicopterului sunt Forțele Aeriene Române.','img/exponate/iar-330-puma.svg',0,'2026-12-18 13:48:29',NULL),(10,2,'Soiuz 40','soiuz-40',1981,'14–22 mai 1981','misiune','Misiunea primului român în spațiu, Dumitru Prunariu.','Soiuz 40 a fost misiunea în care Dumitru Prunariu a devenit primul român care a zburat în spațiu. Zborul a avut loc între 14 și 22 mai 1981, în programul Interkosmos, și a durat 7 zile, 20 de ore și 41 de minute.\n\nEchipajul a fost format din Leonid Popov, comandant, și Dumitru Prunariu, cosmonaut cercetător. La rezervă au fost Iuri Romanenko și Dumitru Dediu.','img/exponate/soiuz-40.svg',1,'2026-12-18 13:48:29',NULL),(11,4,'Rombac 1-11','rombac-1-11',1982,'27 august 1982','aeronava','Primul avion de pasageri cu reacție produs în România, sub licență BAC One-Eleven.','ROMBAC 1-11 este primul avion de pasageri cu reacție produs în România, construit la Întreprinderea de Avioane București sub licența britanică BAC One-Eleven. Primul exemplar, YR-BRA, a fost prezentat pe 27 august 1982.\n\nPrimul zbor cu pasageri a avut loc pe 28 ianuarie 1983, pe ruta București–Timișoara. Până în 1989 au fost construite 9 avioane, folosite de Tarom și Romavia.','img/exponate/rombac-1-11.svg',0,'2026-12-18 13:48:29',NULL),(12,3,'IAR-99 Șoim','iar-99-soim',1985,'21 decembrie 1985','aeronava','Avion de antrenament și atac ușor, Avioane Craiova.','IAR 99 Șoim este un avion de antrenament avansat, capabil de misiuni de atac la sol și de recunoaștere, produs de Avioane Craiova. Studiile au început în 1975 la INCREST, pentru a înlocui avionul L-29.\n\nPrimul prototip a zburat pe 21 decembrie 1985, iar producția de serie a început în 1987. Motorul este un Rolls-Royce Viper Mk.632-41M, produs sub licență la Turbomecanica București.','img/exponate/iar-99-soim.svg',0,'2026-12-18 13:48:29',NULL);
/*!40000 ALTER TABLE `exponate` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `imagini`
--

DROP TABLE IF EXISTS `imagini`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `imagini` (
  `id_imagine` int unsigned NOT NULL AUTO_INCREMENT,
  `id_exponat` int unsigned NOT NULL,
  `fisier` varchar(255) COLLATE utf8mb4_romanian_ci NOT NULL,
  `text_alternativ` varchar(255) COLLATE utf8mb4_romanian_ci NOT NULL,
  `credit` varchar(255) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  `ordine` tinyint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_imagine`),
  KEY `fk_imagini_exponate` (`id_exponat`),
  CONSTRAINT `fk_imagini_exponate` FOREIGN KEY (`id_exponat`) REFERENCES `exponate` (`id_exponat`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `imagini`
--

LOCK TABLES `imagini` WRITE;
/*!40000 ALTER TABLE `imagini` DISABLE KEYS */;
INSERT INTO `imagini` VALUES (1,1,'img/exponate/manuscrisul-haas.svg','Planșă grafică: Manuscrisul lui Conrad Haas, 1529–1556, Sibiu','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(2,2,'img/exponate/vuia-i.svg','Planșă grafică: Vuia I, 18 martie 1906','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(3,3,'img/exponate/coanda-1910.svg','Planșă grafică: Coandă-1910, noiembrie–decembrie 1910','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(4,4,'img/exponate/vlaicu-i.svg','Planșă grafică: Vlaicu I, 17 iunie 1910','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(5,5,'img/exponate/die-rakete-oberth.svg','Planșă grafică: „Die Rakete zu den Planetenräumen”, 1923','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(6,6,'img/exponate/iar-37.svg','Planșă grafică: IAR-37, primăvara 1937','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(7,7,'img/exponate/iar-80.svg','Planșă grafică: IAR-80, aprilie 1939','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(8,8,'img/exponate/iar-93-vultur.svg','Planșă grafică: IAR-93 Vultur, 31 octombrie 1974','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(9,9,'img/exponate/iar-330-puma.svg','Planșă grafică: IAR-330 Puma, 22 octombrie 1975','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(10,10,'img/exponate/soiuz-40.svg','Planșă grafică: Soiuz 40, 14–22 mai 1981','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(11,11,'img/exponate/rombac-1-11.svg','Planșă grafică: Rombac 1-11, 27 august 1982','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(12,12,'img/exponate/iar-99-soim.svg','Planșă grafică: IAR-99 Șoim, 21 decembrie 1985','Ilustrație originală de autor, Aripi românești (CC BY 4.0)',1),(16,1,'img/exponate/manuscrisul-haas-plan.svg','Fișă tehnică de detaliu: Manuscrisul lui Conrad Haas, 1529–1556, Sibiu','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(17,2,'img/exponate/vuia-i-plan.svg','Fișă tehnică de detaliu: Vuia I, 18 martie 1906','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(18,3,'img/exponate/coanda-1910-plan.svg','Fișă tehnică de detaliu: Coandă-1910, noiembrie–decembrie 1910','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(19,4,'img/exponate/vlaicu-i-plan.svg','Fișă tehnică de detaliu: Vlaicu I, 17 iunie 1910','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(20,5,'img/exponate/die-rakete-oberth-plan.svg','Fișă tehnică de detaliu: „Die Rakete zu den Planetenräumen”, 1923','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(21,6,'img/exponate/iar-37-plan.svg','Fișă tehnică de detaliu: IAR-37, primăvara 1937','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(22,7,'img/exponate/iar-80-plan.svg','Fișă tehnică de detaliu: IAR-80, aprilie 1939','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(23,8,'img/exponate/iar-93-vultur-plan.svg','Fișă tehnică de detaliu: IAR-93 Vultur, 31 octombrie 1974','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(24,9,'img/exponate/iar-330-puma-plan.svg','Fișă tehnică de detaliu: IAR-330 Puma, 22 octombrie 1975','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(25,10,'img/exponate/soiuz-40-plan.svg','Fișă tehnică de detaliu: Soiuz 40, 14–22 mai 1981','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(26,11,'img/exponate/rombac-1-11-plan.svg','Fișă tehnică de detaliu: Rombac 1-11, 27 august 1982','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2),(27,12,'img/exponate/iar-99-soim-plan.svg','Fișă tehnică de detaliu: IAR-99 Șoim, 21 decembrie 1985','Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)',2);
/*!40000 ALTER TABLE `imagini` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mesaje`
--

DROP TABLE IF EXISTS `mesaje`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mesaje` (
  `id_mesaj` int unsigned NOT NULL AUTO_INCREMENT,
  `nume` varchar(100) COLLATE utf8mb4_romanian_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_romanian_ci NOT NULL,
  `subiect` varchar(150) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  `mesaj` text COLLATE utf8mb4_romanian_ci NOT NULL,
  `trimis_la` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `citit` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_mesaj`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mesaje`
--

LOCK TABLES `mesaje` WRITE;
/*!40000 ALTER TABLE `mesaje` DISABLE KEYS */;
INSERT INTO `mesaje` VALUES (1,'Andrei Popescu','andrei.popescu@exemplu.ro','Felicitări pentru expoziție','Foarte interesantă selecția de exponate, în special secțiunea despre manuscrisul lui Conrad Haas și IAR-80.','2026-12-18 13:48:29',1),(2,'Elena Ionescu','elena.ionescu@exemplu.ro','Sugestie exponat','Mi-ar plăcea să văd pe viitor și o fișă dedicată aparatelor de zbor experimentale ale lui Henri Coandă de după 1910.','2026-12-18 13:48:29',0);
/*!40000 ALTER TABLE `mesaje` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `persoane`
--

DROP TABLE IF EXISTS `persoane`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `persoane` (
  `id_persoana` int unsigned NOT NULL AUTO_INCREMENT,
  `nume` varchar(120) COLLATE utf8mb4_romanian_ci NOT NULL,
  `an_nastere` smallint DEFAULT NULL,
  `an_deces` smallint DEFAULT NULL,
  `biografie` text COLLATE utf8mb4_romanian_ci,
  `imagine` varchar(255) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  PRIMARY KEY (`id_persoana`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `persoane`
--

LOCK TABLES `persoane` WRITE;
/*!40000 ALTER TABLE `persoane` DISABLE KEYS */;
INSERT INTO `persoane` VALUES (1,'Conrad Haas',1509,1576,NULL,NULL),(2,'Traian Vuia',1872,1950,NULL,NULL),(3,'Henri Coandă',1886,1972,NULL,NULL),(4,'Aurel Vlaicu',1882,1913,NULL,NULL),(5,'Hermann Oberth',1894,1989,NULL,NULL),(6,'Dumitru Prunariu',1952,NULL,NULL,NULL),(7,'Leonid Popov',1945,NULL,NULL,NULL),(8,'Ion Grosu',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `persoane` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specificatii`
--

DROP TABLE IF EXISTS `specificatii`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `specificatii` (
  `id_specificatie` int unsigned NOT NULL AUTO_INCREMENT,
  `id_exponat` int unsigned NOT NULL,
  `eticheta` varchar(60) COLLATE utf8mb4_romanian_ci NOT NULL,
  `valoare` varchar(120) COLLATE utf8mb4_romanian_ci NOT NULL,
  `ordine` tinyint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_specificatie`),
  KEY `fk_specificatii_exponate` (`id_exponat`),
  CONSTRAINT `fk_specificatii_exponate` FOREIGN KEY (`id_exponat`) REFERENCES `exponate` (`id_exponat`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specificatii`
--

LOCK TABLES `specificatii` WRITE;
/*!40000 ALTER TABLE `specificatii` DISABLE KEYS */;
INSERT INTO `specificatii` VALUES (1,1,'Autor','Conrad Haas',1),(2,1,'Redactare','1529–1556',2),(3,1,'Loc','Sibiu',3),(4,1,'Cotă de arhivă','Varia II 374',4),(5,1,'Descoperit','1961, Arhivele Statului din Sibiu',5),(6,2,'Constructor','Traian Vuia',1),(7,2,'Primul zbor','18 martie 1906, Montesson (Franța)',2),(8,2,'Distanță','aproximativ 12 m',3),(9,2,'Motor','Serpollet modificat, cu dioxid de carbon, 20 CP',4),(10,2,'Elice','Victor Tatin, diametru 2,20 m',5),(11,3,'Constructor','Henri Coandă',1),(12,3,'Tip','biplan cu două locuri',2),(13,3,'Propulsie','suflantă centrifugă, fără elice',3),(14,3,'Motor','Clerget, 50 CP',4),(15,3,'Expus','al II-lea Salon Aeronautic, Paris, 1910',5),(16,4,'Constructor','Aurel Vlaicu',1),(17,4,'Primul zbor','17 iunie 1910, Cotroceni',2),(18,4,'Motor','Gnome Omega, 50 CP',3),(19,4,'Elice','două, coaxiale, contrarotative',4),(20,4,'Anvergură','10 m',5),(21,5,'Autor','Hermann Oberth',1),(22,5,'Prima ediție','1923',2),(23,5,'Limba','germană',3),(24,5,'Ediția a 3-a','„Wege zur Raumschiffahrt”',4),(25,6,'Constructor','IAR Brașov',1),(26,6,'Prototip','încercat în primăvara 1937',2),(27,6,'Rol','recunoaștere și bombardament ușor',3),(28,6,'Echipaj','3',4),(29,6,'Motor','IAR 14K (licență Gnome-Rhône)',5),(30,7,'Constructor','IAR Brașov',1),(31,7,'Primul zbor','aprilie 1939',2),(32,7,'Rol','avion de vânătoare',3),(33,7,'Motor','IAR K14-III C32, 870 CP',4),(34,7,'Viteză maximă','510 km/h la 4000 m',5),(35,7,'Anvergură','10 m',6),(36,8,'Constructor','Avioane Craiova',1),(37,8,'Primul zbor','31 octombrie 1974, Bacău',2),(38,8,'Rol','atac la sol și recunoaștere',3),(39,8,'Motoare','2 × Rolls-Royce Viper',4),(40,8,'Program','YuRom (România–Iugoslavia)',5),(41,9,'Constructor','IAR Brașov',1),(42,9,'Licență','Aérospatiale SA 330 Puma',2),(43,9,'Primul zbor','22 octombrie 1975',3),(44,9,'Exemplare','peste 163',4),(45,9,'Rol','elicopter de transport',5),(46,10,'Lansare','14 mai 1981',1),(47,10,'Aterizare','22 mai 1981',2),(48,10,'Durată','7 zile, 20 ore, 41 minute',3),(49,10,'Program','Interkosmos',4),(50,10,'Echipaj','Leonid Popov, Dumitru Prunariu',5),(51,11,'Constructor','Întreprinderea de Avioane București',1),(52,11,'Licență','BAC One-Eleven 500',2),(53,11,'Prezentare','27 august 1982',3),(54,11,'Locuri','119',4),(55,11,'Motoare','2 × Rolls-Royce Spey',5),(56,11,'Exemplare','9',6),(57,12,'Constructor','Avioane Craiova',1),(58,12,'Primul zbor','21 decembrie 1985',2),(59,12,'Rol','antrenament avansat și atac ușor',3),(60,12,'Motor','Rolls-Royce Viper Mk.632-41M',4),(61,12,'Producție de serie','din 1987',5);
/*!40000 ALTER TABLE `specificatii` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surse`
--

DROP TABLE IF EXISTS `surse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `surse` (
  `id_sursa` int unsigned NOT NULL AUTO_INCREMENT,
  `id_exponat` int unsigned NOT NULL,
  `titlu` varchar(255) COLLATE utf8mb4_romanian_ci NOT NULL,
  `autor` varchar(150) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  `url` varchar(500) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  `an_publicare` smallint DEFAULT NULL,
  PRIMARY KEY (`id_sursa`),
  KEY `fk_surse_exponate` (`id_exponat`),
  CONSTRAINT `fk_surse_exponate` FOREIGN KEY (`id_exponat`) REFERENCES `exponate` (`id_exponat`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surse`
--

LOCK TABLES `surse` WRITE;
/*!40000 ALTER TABLE `surse` DISABLE KEYS */;
INSERT INTO `surse` VALUES (1,1,'Conrad Haas','Wikipedia în limba română','https://ro.wikipedia.org/wiki/Conrad_Haas',NULL),(2,1,'Preistoria rachetei moderne. Manuscrisul de la Sibiu (1400–1569)','Doru Todericiu',NULL,1969),(3,2,'Vuia 1','Wikipedia în limba engleză','https://en.wikipedia.org/wiki/Vuia_1',NULL),(4,2,'Traian Vuia','Wikipedia în limba română','https://ro.wikipedia.org/wiki/Traian_Vuia',NULL),(5,3,'Coandă-1910','Wikipedia în limba română','https://ro.wikipedia.org/wiki/Coand%C4%83-1910',NULL),(6,4,'Vlaicu I','Wikipedia în limba română','https://ro.wikipedia.org/wiki/Vlaicu_I',NULL),(7,4,'Aurel Vlaicu, un precursor al aviației românești','Constantin C. Gheorghiu',NULL,1960),(8,5,'Hermann Oberth','Wikipedia în limba română','https://ro.wikipedia.org/wiki/Hermann_Oberth',NULL),(9,5,'Wege zur Raumschiffahrt','Wikipedia în limba germană','https://de.wikipedia.org/wiki/Wege_zur_Raumschiffahrt',NULL),(10,6,'IAR-37','Wikipedia în limba română','https://ro.wikipedia.org/wiki/IAR-37',NULL),(11,7,'IAR 80','Wikipedia în limba română','https://ro.wikipedia.org/wiki/IAR_80',NULL),(12,7,'IAR 80','Dan Antoniu',NULL,2008),(13,8,'IAR-93','Wikipedia în limba română','https://ro.wikipedia.org/wiki/IAR-93',NULL),(14,9,'IAR 330','Wikipedia în limba română','https://ro.wikipedia.org/wiki/IAR_330',NULL),(15,9,'IAR 330','Wikipedia în limba engleză','https://en.wikipedia.org/wiki/IAR_330',NULL),(16,10,'Soiuz 40','Wikipedia în limba română','https://ro.wikipedia.org/wiki/Soiuz_40',NULL),(17,10,'Dumitru Prunariu','Wikipedia în limba română','https://ro.wikipedia.org/wiki/Dumitru_Prunariu',NULL),(18,11,'ROMBAC 1-11','Wikipedia în limba română','https://ro.wikipedia.org/wiki/ROMBAC_1-11',NULL),(19,12,'IAR-99','Wikipedia în limba română','https://ro.wikipedia.org/wiki/IAR-99',NULL),(20,12,'IAR 99','Wikipedia în limba engleză','https://en.wikipedia.org/wiki/IAR_99',NULL);
/*!40000 ALTER TABLE `surse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `utilizatori`
--

DROP TABLE IF EXISTS `utilizatori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `utilizatori` (
  `id_utilizator` int unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) COLLATE utf8mb4_romanian_ci NOT NULL,
  `parola_hash` varchar(255) COLLATE utf8mb4_romanian_ci NOT NULL,
  `nume` varchar(100) COLLATE utf8mb4_romanian_ci DEFAULT NULL,
  `rol` enum('admin','editor') COLLATE utf8mb4_romanian_ci NOT NULL DEFAULT 'editor',
  `creat_la` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_utilizator`),
  UNIQUE KEY `uq_utilizatori_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_romanian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `utilizatori`
--

LOCK TABLES `utilizatori` WRITE;
/*!40000 ALTER TABLE `utilizatori` DISABLE KEYS */;
INSERT INTO `utilizatori` VALUES (1,'admin@aripi-romanesti.local','$2y$10$Pjj.PWV601LsHtnnHsF8U.O3Rpj6RxRRYg2ep9x0ZnykMYV2lbpb.','Marius Gabriel Ion','admin','2026-12-18 13:48:29');
/*!40000 ALTER TABLE `utilizatori` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18 13:48:29
