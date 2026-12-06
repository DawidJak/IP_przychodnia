-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 06, 2026 at 06:00 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Caduceus`
--

-- --------------------------------------------------------

--
-- Table structure for table `Pacjent`
--

CREATE TABLE `Pacjent` (
  `idPacjent` int(11) NOT NULL,
  `Imie` varchar(45) DEFAULT NULL,
  `Nazwisko` varchar(45) DEFAULT NULL,
  `PESEL` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `Pacjent`
--

INSERT INTO `Pacjent` (`idPacjent`, `Imie`, `Nazwisko`, `PESEL`) VALUES
(48, 'daswa', 'dass', 421),
(50, '', '', 0),
(51, 'dasq', 'rqw', 43212);

-- --------------------------------------------------------

--
-- Table structure for table `Pracownik`
--

CREATE TABLE `Pracownik` (
  `nrIdentyfikacji` int(11) NOT NULL,
  `rodzajPracownika` enum('Lekarz','Technik','Administracyjny') DEFAULT NULL,
  `imie` varchar(45) DEFAULT NULL,
  `nazwisko` varchar(45) DEFAULT NULL,
  `PESEL` varchar(15) DEFAULT NULL,
  `nrPomieszczenia` varchar(3) DEFAULT NULL,
  `specjalizacja` varchar(45) DEFAULT NULL,
  `numerPWZ` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `Pracownik`
--

INSERT INTO `Pracownik` (`nrIdentyfikacji`, `rodzajPracownika`, `imie`, `nazwisko`, `PESEL`, `nrPomieszczenia`, `specjalizacja`, `numerPWZ`) VALUES
(1, 'Lekarz', 'Jan', 'Kowalski', '31231', 'A21', 'Orto', '1231');

-- --------------------------------------------------------

--
-- Table structure for table `Producent`
--

CREATE TABLE `Producent` (
  `idProducent` int(11) NOT NULL,
  `nazwa` varchar(45) DEFAULT NULL,
  `nrTelefonu` varchar(12) DEFAULT NULL,
  `stronaInternetowa` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `Producent`
--

INSERT INTO `Producent` (`idProducent`, `nazwa`, `nrTelefonu`, `stronaInternetowa`) VALUES
(1, 'House', '568', 'House.md');

-- --------------------------------------------------------

--
-- Table structure for table `Raport Naprawy`
--

CREATE TABLE `Raport Naprawy` (
  `idRaport Naprawy` int(11) NOT NULL,
  `dataNaprawy` date DEFAULT NULL,
  `rodzajUsterki` varchar(45) DEFAULT NULL,
  `koszt` float DEFAULT NULL,
  `Pracownik_nrIdentyfikacji` int(11) NOT NULL,
  `Wyposażenie_idWyposażenie` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Recepta`
--

CREATE TABLE `Recepta` (
  `nrRecepty` int(11) NOT NULL,
  `Zawartosc` varchar(45) DEFAULT NULL,
  `Pracownik_nrIdentyfikacji` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Rezerwacja Wyposażenia`
--

CREATE TABLE `Rezerwacja Wyposażenia` (
  `idRezerwacja Wyposażenia` int(11) NOT NULL,
  `dataRezerwacji` datetime DEFAULT NULL,
  `dataZakończeniaRezerwacji` datetime DEFAULT NULL,
  `Pracownik_nrIdentyfikacji` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Rezerwacja Wyposażenia_has_Wyposażenie`
--

CREATE TABLE `Rezerwacja Wyposażenia_has_Wyposażenie` (
  `Wyposażenie_idWyposażenie` int(11) NOT NULL,
  `Rezerwacja Wyposażenia_idRezerwacja Wyposażenia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Skierowanie`
--

CREATE TABLE `Skierowanie` (
  `nrSkierowania` int(11) NOT NULL,
  `rodzajSkierowania` varchar(45) DEFAULT NULL,
  `Pracownik_nrIdentyfikacji` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Wizyta`
--

CREATE TABLE `Wizyta` (
  `Pracownik_nrIdentyfikacji` int(11) NOT NULL,
  `poczatekWizyty` datetime DEFAULT NULL,
  `koniecWizyty` timestamp NULL DEFAULT NULL,
  `Pacjent_idPacjent` int(11) NOT NULL,
  `idWizyty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `Wizyta`
--

INSERT INTO `Wizyta` (`Pracownik_nrIdentyfikacji`, `poczatekWizyty`, `koniecWizyty`, `Pacjent_idPacjent`, `idWizyty`) VALUES
(1, '2026-12-22 12:59:00', NULL, 48, 6),
(1, '2026-12-22 12:59:00', NULL, 48, 7),
(1, '2026-12-15 14:56:00', NULL, 51, 8),
(1, '2026-12-23 14:56:00', NULL, 51, 9);

-- --------------------------------------------------------

--
-- Table structure for table `Wyposazenie`
--

CREATE TABLE `Wyposazenie` (
  `idWyposazenie` int(11) NOT NULL,
  `typ` varchar(45) DEFAULT NULL,
  `nazwa` varchar(45) DEFAULT NULL,
  `status` enum('dostępne','niedostępne') DEFAULT NULL,
  `dataOstatniegoPrzegladu` date DEFAULT NULL,
  `dataOstatniejNaprawy` date DEFAULT NULL,
  `Producent_idProducent` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `Wyposazenie`
--

INSERT INTO `Wyposazenie` (`idWyposazenie`, `typ`, `nazwa`, `status`, `dataOstatniegoPrzegladu`, `dataOstatniejNaprawy`, `Producent_idProducent`) VALUES
(2, 'Lab', 'Swirly', 'dostępne', '2026-12-01', NULL, 1),
(3, 'Med', 'Swoopy', 'niedostępne', '2026-12-08', NULL, 1),
(4, 'Med', 'Alfons', 'dostępne', '2026-12-01', '2026-12-16', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Pacjent`
--
ALTER TABLE `Pacjent`
  ADD PRIMARY KEY (`idPacjent`),
  ADD UNIQUE KEY `PESEL` (`PESEL`);

--
-- Indexes for table `Pracownik`
--
ALTER TABLE `Pracownik`
  ADD PRIMARY KEY (`nrIdentyfikacji`),
  ADD UNIQUE KEY `PESEL_UNIQUE` (`PESEL`);

--
-- Indexes for table `Producent`
--
ALTER TABLE `Producent`
  ADD PRIMARY KEY (`idProducent`);

--
-- Indexes for table `Raport Naprawy`
--
ALTER TABLE `Raport Naprawy`
  ADD PRIMARY KEY (`idRaport Naprawy`,`Pracownik_nrIdentyfikacji`,`Wyposażenie_idWyposażenie`),
  ADD KEY `fk_Raport Naprawy_Pracownik1_idx` (`Pracownik_nrIdentyfikacji`),
  ADD KEY `fk_Raport Naprawy_Wyposażenie1_idx` (`Wyposażenie_idWyposażenie`);

--
-- Indexes for table `Recepta`
--
ALTER TABLE `Recepta`
  ADD PRIMARY KEY (`nrRecepty`,`Pracownik_nrIdentyfikacji`),
  ADD KEY `fk_Recepta_Pracownik1_idx` (`Pracownik_nrIdentyfikacji`);

--
-- Indexes for table `Rezerwacja Wyposażenia`
--
ALTER TABLE `Rezerwacja Wyposażenia`
  ADD PRIMARY KEY (`idRezerwacja Wyposażenia`,`Pracownik_nrIdentyfikacji`),
  ADD KEY `fk_Rezerwacja Wyposażenia_Pracownik1_idx` (`Pracownik_nrIdentyfikacji`);

--
-- Indexes for table `Rezerwacja Wyposażenia_has_Wyposażenie`
--
ALTER TABLE `Rezerwacja Wyposażenia_has_Wyposażenie`
  ADD PRIMARY KEY (`Wyposażenie_idWyposażenie`,`Rezerwacja Wyposażenia_idRezerwacja Wyposażenia`),
  ADD KEY `fk_Wyposażenie_has_Rezerwacja Wyposażenia_Rezerwacja Wypo_idx` (`Rezerwacja Wyposażenia_idRezerwacja Wyposażenia`),
  ADD KEY `fk_Wyposażenie_has_Rezerwacja Wyposażenia_Wyposażenie_idx` (`Wyposażenie_idWyposażenie`);

--
-- Indexes for table `Skierowanie`
--
ALTER TABLE `Skierowanie`
  ADD PRIMARY KEY (`nrSkierowania`,`Pracownik_nrIdentyfikacji`),
  ADD KEY `fk_Skierowanie_Pracownik1_idx` (`Pracownik_nrIdentyfikacji`);

--
-- Indexes for table `Wizyta`
--
ALTER TABLE `Wizyta`
  ADD PRIMARY KEY (`idWizyty`) USING BTREE,
  ADD KEY `fk_Wizyta_Pracownik1_idx` (`Pracownik_nrIdentyfikacji`),
  ADD KEY `fk_Wizyta_Pacjent1_idx` (`Pacjent_idPacjent`);

--
-- Indexes for table `Wyposazenie`
--
ALTER TABLE `Wyposazenie`
  ADD PRIMARY KEY (`idWyposazenie`,`Producent_idProducent`),
  ADD KEY `fk_Wyposażenie_Producent1_idx` (`Producent_idProducent`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Pacjent`
--
ALTER TABLE `Pacjent`
  MODIFY `idPacjent` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `Pracownik`
--
ALTER TABLE `Pracownik`
  MODIFY `nrIdentyfikacji` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Wizyta`
--
ALTER TABLE `Wizyta`
  MODIFY `idWizyty` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `Wyposazenie`
--
ALTER TABLE `Wyposazenie`
  MODIFY `idWyposazenie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Raport Naprawy`
--
ALTER TABLE `Raport Naprawy`
  ADD CONSTRAINT `fk_Raport Naprawy_Pracownik1` FOREIGN KEY (`Pracownik_nrIdentyfikacji`) REFERENCES `Pracownik` (`nrIdentyfikacji`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_Raport Naprawy_Wyposażenie1` FOREIGN KEY (`Wyposażenie_idWyposażenie`) REFERENCES `Wyposazenie` (`idWyposazenie`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Recepta`
--
ALTER TABLE `Recepta`
  ADD CONSTRAINT `fk_Recepta_Pracownik1` FOREIGN KEY (`Pracownik_nrIdentyfikacji`) REFERENCES `Pracownik` (`nrIdentyfikacji`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Rezerwacja Wyposażenia`
--
ALTER TABLE `Rezerwacja Wyposażenia`
  ADD CONSTRAINT `fk_Rezerwacja Wyposażenia_Pracownik1` FOREIGN KEY (`Pracownik_nrIdentyfikacji`) REFERENCES `Pracownik` (`nrIdentyfikacji`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Rezerwacja Wyposażenia_has_Wyposażenie`
--
ALTER TABLE `Rezerwacja Wyposażenia_has_Wyposażenie`
  ADD CONSTRAINT `fk_Wyposażenie_has_Rezerwacja Wyposażenia_Rezerwacja Wyposa1` FOREIGN KEY (`Rezerwacja Wyposażenia_idRezerwacja Wyposażenia`) REFERENCES `Rezerwacja Wyposażenia` (`idRezerwacja Wyposażenia`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_Wyposażenie_has_Rezerwacja Wyposażenia_Wyposażenie` FOREIGN KEY (`Wyposażenie_idWyposażenie`) REFERENCES `Wyposazenie` (`idWyposazenie`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Skierowanie`
--
ALTER TABLE `Skierowanie`
  ADD CONSTRAINT `fk_Skierowanie_Pracownik1` FOREIGN KEY (`Pracownik_nrIdentyfikacji`) REFERENCES `Pracownik` (`nrIdentyfikacji`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Wizyta`
--
ALTER TABLE `Wizyta`
  ADD CONSTRAINT `fk_Wizyta_Pacjent1` FOREIGN KEY (`Pacjent_idPacjent`) REFERENCES `Pacjent` (`idPacjent`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_Wizyta_Pracownik1` FOREIGN KEY (`Pracownik_nrIdentyfikacji`) REFERENCES `Pracownik` (`nrIdentyfikacji`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Wyposazenie`
--
ALTER TABLE `Wyposazenie`
  ADD CONSTRAINT `fk_Wyposażenie_Producent1` FOREIGN KEY (`Producent_idProducent`) REFERENCES `Producent` (`idProducent`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
