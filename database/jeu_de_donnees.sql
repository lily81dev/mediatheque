-- Les données de départ : 25 documents, 5 adhérents, 3 emprunts.
-- À exécuter APRÈS schema.sql.

SET NAMES utf8mb4;

USE mediatheque;

INSERT INTO documents (id, reference, type, titre, createur, isbn, duree_minutes, numero, statut) VALUES
(1, 'LIV-000001', 'livre', 'Dune', 'Frank Herbert', 'ISBN-001', NULL, NULL, 'disponible'),
(2, 'LIV-000002', 'livre', 'Les Misérables', 'Victor Hugo', 'ISBN-002', NULL, NULL, 'disponible'),
(3, 'LIV-000003', 'livre', 'Germinal', 'Émile Zola', 'ISBN-003', NULL, NULL, 'emprunté'),
(4, 'LIV-000004', 'livre', 'Nana', 'Émile Zola', 'ISBN-004', NULL, NULL, 'disponible'),
(5, 'DVD-000001', 'dvd', 'Le Voyage de Chihiro', 'Hayao Miyazaki', NULL, 125, NULL, 'emprunté'),
(6, 'DVD-000002', 'dvd', 'Les Choristes', 'Christophe Barratier', NULL, 97, NULL, 'disponible'),
(7, 'MAG-000001', 'magazine', 'Revue Horizons', NULL, NULL, NULL, 12, 'disponible'),
(8, 'LIV-000005', 'livre_numerique', 'Initiation à PHP', 'A. Chariete', 'ISBN-005', NULL, NULL, 'disponible'),
(9, 'LIV-000006', 'livre', 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'ISBN-006', NULL, NULL, 'disponible'),
(10, 'LIV-000007', 'livre', 'L’Étranger', 'Albert Camus', 'ISBN-007', NULL, NULL, 'disponible'),
(11, 'LIV-000008', 'livre', 'Madame Bovary', 'Gustave Flaubert', 'ISBN-008', NULL, NULL, 'disponible'),
(12, 'LIV-000009', 'livre', 'Candide', 'Voltaire', 'ISBN-009', NULL, NULL, 'disponible'),
(13, 'LIV-000010', 'livre', 'Le Rouge et le Noir', 'Stendhal', 'ISBN-010', NULL, NULL, 'disponible'),
(14, 'LIV-000011', 'livre', 'Notre-Dame de Paris', 'Victor Hugo', 'ISBN-011', NULL, NULL, 'disponible'),
(15, 'LIV-000012', 'livre', 'Fahrenheit 451', 'Ray Bradbury', 'ISBN-012', NULL, NULL, 'disponible'),
(16, 'LIV-000013', 'livre', 'Le Comte de Monte-Cristo', 'Alexandre Dumas', 'ISBN-013', NULL, NULL, 'disponible'),
(17, 'LIV-000014', 'livre', 'L’Assommoir', 'Émile Zola', 'ISBN-014', NULL, NULL, 'disponible'),
(18, 'LIV-000015', 'livre', 'Les Fleurs du mal', 'Charles Baudelaire', 'ISBN-015', NULL, NULL, 'disponible'),
(19, 'DVD-000003', 'dvd', 'Amélie Poulain', 'Jean-Pierre Jeunet', NULL, 122, NULL, 'disponible'),
(20, 'DVD-000004', 'dvd', 'Intouchables', 'Olivier Nakache', NULL, 112, NULL, 'disponible'),
(21, 'DVD-000005', 'dvd', 'La Haine', 'Mathieu Kassovitz', NULL, 98, NULL, 'disponible'),
(22, 'DVD-000006', 'dvd', 'Persepolis', 'Marjane Satrapi', NULL, 96, NULL, 'disponible'),
(23, 'MAG-000002', 'magazine', 'Science Express', NULL, NULL, NULL, 45, 'disponible'),
(24, 'MAG-000003', 'magazine', 'Cuisine du Monde', NULL, NULL, NULL, 8, 'disponible'),
(25, 'LIV-000016', 'livre', 'Guide du <b>HTML</b> & du CSS', 'A. Auteur', 'ISBN-016', NULL, NULL, 'disponible');

INSERT INTO membres (id, numero_carte, nom, email) VALUES
(1, 'MQV-00001', 'Awa Diallo', 'awa@example.com'),
(2, 'MQV-00002', 'Bilal Haddad', 'bilal@example.com'),
(3, 'MQV-00003', 'Chloé Martin', 'chloe@example.com'),
(4, 'MQV-00004', 'David Nguyen', 'david@example.com'),
(5, 'MQV-00005', 'Emma Petit', 'emma@example.com');

-- Germinal est en retard, Le Voyage de Chihiro est sorti, Dune a été rendu.
INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le, rendu_le) VALUES
(3, 1, '2026-11-02', '2026-11-23', NULL),
(5, 2, '2026-12-10', '2026-12-17', NULL),
(1, 3, '2026-10-01', '2026-10-22', '2026-10-20');