-- Table types_activite
CREATE TABLE IF NOT EXISTS types_activite (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
);

-- Table seances
CREATE TABLE IF NOT EXISTS seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visuel VARCHAR(255) NOT NULL,
    titre VARCHAR(100) NOT NULL,
    date_seance DATE NOT NULL,
    heure TIME NOT NULL,
    prix DECIMAL(8,2) NOT NULL,
    description TEXT,
    duree INT,
    niveau VARCHAR(20) NOT NULL DEFAULT 'debutant',
    age_minimum INT DEFAULT 18,
    equipement_fourni VARCHAR(200),
    places_restantes INT,
    type_activite INT,
    CONSTRAINT fk_type_activite
        FOREIGN KEY (type_activite)
        REFERENCES types_activite(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Table tags
CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

-- Table seances_tags
CREATE TABLE IF NOT EXISTS seances_tags (
    seance_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (seance_id, tag_id),
    CONSTRAINT fk_seance
        FOREIGN KEY (seance_id)
        REFERENCES seances(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_tag
        FOREIGN KEY (tag_id)
        REFERENCES tags(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Insertion des activites
INSERT INTO types_activite (nom, description) VALUES
('Astronomie', 'Découverte de l’univers et des planètes.'),
('Observation des étoiles', 'Observer les étoiles et les constellations.'),
('Photographie astronomique', 'Photographier le ciel et les astres.'),
('Atelier scientifique', 'Activités pratiques et expériences scientifiques.'),
('Exploration spatiale', 'Découvrir les missions et les voyages spatiaux.');

-- Insertion des seances
INSERT INTO seances (
    visuel, titre, date_seance, heure, prix,
    description, duree, niveau, age_minimum,
    equipement_fourni, places_restantes, type_activite
) VALUES
(
    'images/astronomie.jpg',
    'Initiation à l astronom ie',
    '2027-01-10', '20:00:00', 150.00,
    'Découverte des bases de l astronomie.',
    120, 'debutant', 16,
    'Télescope, carte du ciel', 20, 1
),
(
    'images/observation.jpg',
    'Observation de la Lune',
    '2027-01-12', '21:00:00', 100.00,
    'Observation des cratères lunaires au télescope.',
    90, 'debutant', 12,
    'Télescope, lunettes', 15, 2
),
(
    'images/photo.jpg',
    'Photographie des étoiles',
    '2027-01-15', '22:00:00', 200.00,
    'Apprendre les bases de la photographie nocturne.',
    180, 'intermediaire', 18,
    'Appareil photo, trépied', 10, 3
),
(
    'images/science.jpg',
    'Atelier système solaire',
    '2027-01-18', '16:00:00', 80.00,
    'Découverte interactive des planètes.',
    60, 'debutant', 10,
    'Matériel pédagogique', 25, 4
),
(
    'images/espace.jpg',
    'Voyage dans l espace',
    '2027-01-20', '19:30:00', 180.00,
    'Découverte des missions spatiales.',
    120, 'intermediaire', 16,
    'Écran de projection', 12, 5
);

-- Insertion des tags
INSERT INTO tags (nom) VALUES
('Débutant'),
('Avancé'),
('Famille'),
('Soirée'),
('Télescope'),
('Planètes'),
('Photographie'),
('Science');

-- Insertion des seances_tags
INSERT INTO seances_tags (seance_id, tag_id) VALUES
(1, 1),
(1, 4),
(1, 5),
(2, 1),
(2, 3),
(2, 4),
(2, 5),
(3, 2),
(3, 4),
(3, 7),
(4, 1),
(4, 3),
(4, 8),
(5, 2),
(5, 6),
(5, 8);