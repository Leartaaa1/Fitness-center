CREATE DATABASE IF NOT EXISTS fitness_center CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE fitness_center;

CREATE TABLE members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  emri VARCHAR(100) NOT NULL,
  mbiemri VARCHAR(100) NOT NULL,
  email VARCHAR(150),
  telefoni VARCHAR(20),
  data_regjistrimit DATE,
  statusi ENUM('aktiv','joaktiv') DEFAULT 'aktiv'
);

CREATE TABLE trainers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  emri VARCHAR(100) NOT NULL,
  mbiemri VARCHAR(100) NOT NULL,
  specialiteti VARCHAR(100),
  telefoni VARCHAR(20)
);

CREATE TABLE classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  emri VARCHAR(100) NOT NULL,
  trainer_id INT,
  dita VARCHAR(20),
  ora VARCHAR(20),
  kapaciteti INT DEFAULT 10,
  FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE SET NULL
);

-- Të dhëna shembull
INSERT INTO trainers (emri, mbiemri, specialiteti, telefoni) VALUES
('Arben', 'Krasniqi', 'Bodybuilding', '044111222'),
('Elira', 'Hoxha', 'Yoga', '045333444');

INSERT INTO members (emri, mbiemri, email, telefoni, data_regjistrimit, statusi) VALUES
('Blerim', 'Berisha', 'blerim@mail.com', '044555666', '2025-01-10', 'aktiv'),
('Sara', 'Gashi', 'sara@mail.com', '045777888', '2025-02-15', 'aktiv');

INSERT INTO classes (emri, trainer_id, dita, ora, kapaciteti) VALUES
('Crossfit', 1, 'E Hënë', '18:00', 15),
('Yoga', 2, 'E Mërkurë', '09:00', 10);