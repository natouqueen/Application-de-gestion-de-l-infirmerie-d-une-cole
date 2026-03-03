-- SQL Dump for infirmerie_scolaire

CREATE DATABASE IF NOT EXISTS infirmerie_scolaire;
USE infirmerie_scolaire;

CREATE TABLE infirmiere (
    idInfirmiere INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    sexe VARCHAR(10),
    contact VARCHAR(20),
    adresse VARCHAR(100),
    mot_de_passe VARCHAR(255)
)ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE etudiant (
    idEtudiant INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(30) NOT NULL UNIQUE,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    dateNaiss DATE NOT NULL,
    sexe VARCHAR(10),
    classe VARCHAR(20),
    contact VARCHAR(20),
    adresse VARCHAR(100),
    idInfirmiere INT,
    FOREIGN KEY (idInfirmiere) REFERENCES infirmiere(idInfirmiere)
)ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE consultation (
    idConsultation INT AUTO_INCREMENT PRIMARY KEY,
    dateConsultation DATE NOT NULL,
    motif VARCHAR(200),
    diagnostic VARCHAR(200),
    traitement VARCHAR(200),
    idEtudiant INT NOT NULL,
    idInfirmiere INT NOT NULL,
    FOREIGN KEY (idEtudiant) REFERENCES etudiant(idEtudiant),
    FOREIGN KEY (idInfirmiere) REFERENCES infirmiere(idInfirmiere)
)ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE medicament (
    idMedicament INT AUTO_INCREMENT PRIMARY KEY,
    nomMedicament VARCHAR(100) NOT NULL,
    nomMolecule VARCHAR(100),
    stockDisponible INT,
    datePeremption DATE,
    idInfirmiere INT,
    FOREIGN KEY (idInfirmiere) REFERENCES infirmiere(idInfirmiere)
)ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE prescription (
    idPrescription INT AUTO_INCREMENT PRIMARY KEY,
    idConsultation INT NOT NULL,
    idMedicament INT NOT NULL,
    quantite INT NOT NULL,
    datePrescription DATE NOT NULL,
    FOREIGN KEY (idConsultation) REFERENCES consultation(idConsultation),
    FOREIGN KEY (idMedicament) REFERENCES medicament(idMedicament)
)ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


CREATE TABLE rapport (
    id_rapport INT AUTO_INCREMENT PRIMARY KEY,

    date_rapport DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    type_rapport VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    conclusion TEXT,

    id_consultation INT NOT NULL,
    id_etudiant INT NOT NULL,
    id_infirmiere INT NOT NULL,

    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_rapport_consultation
        FOREIGN KEY (id_consultation)
        REFERENCES consultation(id_consultation)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_rapport_etudiant
        FOREIGN KEY (id_etudiant)
        REFERENCES etudiant(id_etudiant)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_rapport_infirmiere
        FOREIGN KEY (id_infirmiere)
        REFERENCES infirmiere(id_infirmiere)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Insertion infirmiere avec mot de passe (motdepasse123)
INSERT INTO infirmiere (nom, prenom, sexe, contact, adresse, mot_de_passe) VALUES
('MBOU', 'Clarisse', 'F', '670123456', 'Campus A', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('NANA', 'Paul', 'M', '690987654', 'Campus B', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('KOUAM', 'Estelle', 'F', '680222111', 'Campus B', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO medicament (nomMedicament, nomMolecule, stockDisponible, datePeremption, idInfirmiere) VALUES
('Paracetamol', 'Paracetamol', 200, '2026-12-30', 1),
('Amoxicilline', 'Amoxicilline', 150, '2025-07-20', 2),
('Vitamine C', 'Acide Ascorbique', 300, '2027-03-18', 1),
('Ibuprofene', 'Ibuprofene', 120, '2026-01-10', 3),
('Zinc', 'Zinc', 500, '2027-11-01', 1);

-- Consultations pour TGS3
INSERT INTO consultation (dateConsultation, motif, diagnostic, traitement, idEtudiant, idInfirmiere) VALUES
('2025-11-10', 'Maux de tête', 'Migraine légère', 'Paracétamol', 1, 1),
('2025-11-11', 'Toux persistante', 'Bronchite légère', 'Sirop antitussif', 2, 2),
('2025-11-12', 'Fièvre', 'Grippe', 'Repos et paracétamol', 3, 1),
('2025-11-13', 'Entorse cheville', 'Entorse légère', 'Bandage et repos', 5, 2),
('2025-11-14', 'Mal de ventre', 'Indigestion', 'Régime léger', 6, 1),
('2025-11-15', 'Fatigue', 'Anémie légère', 'Compléments de fer', 7, 2),
('2025-11-16', 'Allergie cutanée', 'Urticaire', 'Crème antihistaminique', 9, 1);

-- Consultations pour TPH3
INSERT INTO consultation (dateConsultation, motif, diagnostic, traitement, idEtudiant, idInfirmiere) VALUES
('2025-11-10', 'Fièvre et frissons', 'Grippe', 'Repos et paracétamol', 1, 2),
('2025-11-11', 'Maux de gorge', 'Angine', 'Gargarismes et antibiotiques', 2, 1),
('2025-11-12', 'Entorse poignet', 'Entorse légère', 'Bandage et repos', 3, 2),
('2025-11-13', 'Fatigue générale', 'Carence en vitamines', 'Compléments vitaminiques', 4, 1),
('2025-11-14', 'Toux persistante', 'Bronchite', 'Sirop antitussif', 5, 2),
('2025-11-15', 'Maux de tête', 'Migraine', 'Paracétamol', 6, 1),
('2025-11-16', 'Douleur abdominale', 'Indigestion', 'Régime léger', 7, 2);

INSERT INTO prescription (idConsultation, idMedicament, quantite, datePrescription) VALUES
(1, 1, 2, '2025-11-03'),
(2, 2, 1, '2025-11-03'),
(3, 4, 3, '2025-11-04'),
(4, 3, 1, '2025-11-05'),
(5, 5, 2, '2025-11-06');

INSERT INTO etudiant (matricule, nom, prenom, dateNaiss, sexe, classe, contact, adresse, idInfirmiere) VALUES
('IDE3-001', 'ANDEME', 'SAFANA', '2005-01-15', 'F', 'IDE3', '690000001', NULL, 1),
('IDE3-002', 'ASOUMAOU', 'BELIDI', '2005-02-20', 'F', 'IDE3', '690000002', NULL, 1),
('IDE3-003', 'AZACBOUE', 'NGNINGAYE', '2005-03-10', 'F', 'IDE3', '690000003', NULL, 1),
('IDE3-004', 'BIKAI', 'BRELLE SONIA', '2005-04-05', 'F', 'IDE3', '690000004', NULL, 1),
('IDE3-005', 'BILOA', 'MARIE MILLEINE', '2005-05-12', 'F', 'IDE3', '690000005', NULL, 1);
