-- Delete if exists cos we will make sample again
DROP DATABASE IF EXISTS jirisan_wildlife;

-- Create database
CREATE DATABASE jirisan_wildlife CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Use the database
USE jirisan_wildlife;

-- Table 1: Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(50) NOT NULL,
    role ENUM('observer', 'admin') DEFAULT 'observer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 2: Species
CREATE TABLE species (
    id INT AUTO_INCREMENT PRIMARY KEY,
    common_name VARCHAR(100) NOT NULL,
    scientific_name VARCHAR(100) NOT NULL,
    status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 3: Observations
CREATE TABLE observations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    species_id INT NOT NULL,
    user_id INT NOT NULL,
    location VARCHAR(200) NOT NULL,
    description TEXT,
    observation_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (species_id) REFERENCES species(id) ON DELETE RESTRICT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Insert Sample Users
INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin'),
('observer1', 'pass123', 'observer'),
('observer2', 'pass123', 'observer');

-- Insert Sample Species 
INSERT INTO species (common_name, scientific_name, status) VALUES
('Korean Black Bear', 'Ursus thibetanus ussuricus', 'Endangered'),
('Asiatic Black Bear', 'Ursus thibetanus', 'Vulnerable'),
('Water Deer', 'Hydropotes inermis', 'Vulnerable'),
('Wild Boar', 'Sus scrofa', 'Least Concern'),
('Siberian Flying Squirrel', 'Pteromys volans', 'Least Concern'),
('Yellow-throated Marten', 'Martes flavigula', 'Least Concern'),
('Korean Goral', 'Naemorhedus caudatus', 'Vulnerable'),
('Eurasian Otter', 'Lutra lutra', 'Near Threatened'),
('Mandarin Duck', 'Aix galericulata', 'Least Concern'),
('Fairy Pitta', 'Pitta nympha', 'Vulnerable');

-- Insert Sample Observations
INSERT INTO observations (species_id, user_id, location, description, observation_date, status) VALUES
(1, 2, 'Cheonwangbong Peak Trail', 'Adult bear spotted near rocky outcrop, appeared healthy', '2024-10-15 08:30:00', 'approved'),
(4, 2, 'Nogodan Trail Section 3', 'Group of 5 wild boars foraging near stream', '2024-10-18 14:20:00', 'approved'),
(6, 3, 'Piagol Valley', 'Single marten crossing trail, moved quickly into forest', '2024-10-19 10:45:00', 'approved'),
(3, 2, 'Baemsagol Valley', 'Two water deer grazing in meadow area', '2024-10-20 07:15:00', 'pending'),
(9, 3, 'Seseokpyeong Stream', 'Pair of mandarin ducks swimming in calm pool', '2024-10-21 16:30:00', 'pending'),
(5, 2, 'Near Yeonhacheon Temple', 'Flying squirrel gliding between trees at dusk', '2024-10-17 18:45:00', 'rejected');

-- Create indexes 
CREATE INDEX idx_observations_status ON observations(status);
CREATE INDEX idx_observations_user ON observations(user_id);
CREATE INDEX idx_observations_species ON observations(species_id);
CREATE INDEX idx_observations_date ON observations(observation_date);

-- logs
SELECT 'Database jirisan_wildlife created successfully!' AS Message;
SELECT 'Tables created: users, species, observations' AS Tables;
SELECT 'Sample data inserted for testing' AS Data;