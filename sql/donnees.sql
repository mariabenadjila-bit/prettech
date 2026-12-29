-- Données de démonstration PrêtTech
-- À exécuter après les migrations. Le script vide les tables avant de les remplir.
SET NAMES utf8mb4;

DELETE FROM materiel;
DELETE FROM categorie;

INSERT INTO categorie (id, libelle) VALUES
(1, 'Ordinateurs portables'),
(2, 'Caméras'),
(3, 'Vidéoprojecteurs'),
(4, 'Kits réseau');

INSERT INTO materiel (id, reference, nom, description, date_achat, valeur, etat, categorie_id) VALUES
(1, 'PC-001', 'Dell Latitude 5540', 'PC portable 15 pouces', '2025-09-01', 950.00, 'en_service', 1),
(2, 'PC-002', 'MacBook Air M3', 'PC portable 13 pouces', '2025-10-15', 1200.00, 'en_reparation', 1),
(3, 'PC-003', 'Lenovo ThinkPad E14', 'PC portable 14 pouces', '2025-09-01', 870.00, 'en_service', 1),
(4, 'CAM-001', 'Canon EOS R50', 'Appareil hybride photo et vidéo', '2024-03-12', 780.00, 'en_service', 2),
(5, 'CAM-002', 'Sony ZV-E10', NULL, '2024-03-12', 690.00, 'en_service', 2),
(6, 'VID-001', 'Epson EB-FH52', 'Vidéoprojecteur Full HD', '2021-01-20', 640.00, 'hors_service', 3),
(7, 'VID-002', 'BenQ MH560', 'Vidéoprojecteur Full HD', '2023-02-10', 520.00, 'en_service', 3),
(8, 'RES-001', 'Kit réseau Cisco', 'Un routeur, deux switchs et des câbles', '2023-11-05', 430.00, 'en_service', 4);
