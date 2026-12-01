DROP DATABASE IF EXISTS petcare;
CREATE DATABASE petcare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE petcare;

CREATE TABLE tutores (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    nome     VARCHAR(100) NOT NULL,
    telefone VARCHAR(20)  NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE pets (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(60)  NOT NULL,
    especie         ENUM('cachorro', 'gato', 'ave', 'roedor', 'outro') NOT NULL,
    raca            VARCHAR(60)  NULL,
    data_nascimento DATE         NOT NULL,
    peso_kg         DECIMAL(5,2) NOT NULL,
    tutor_id        INT          NOT NULL,
    CONSTRAINT fk_pets_tutor FOREIGN KEY (tutor_id) REFERENCES tutores(id)
        ON DELETE RESTRICT
);

CREATE TABLE usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL
);

CREATE TABLE tokens (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT      NOT NULL,
    token      CHAR(64) NOT NULL UNIQUE,
    expira_em  DATETIME NOT NULL,
    CONSTRAINT fk_tokens_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE CASCADE
);

INSERT INTO tutores (nome, telefone, email) VALUES
    ('Ana Souza',     '(11) 91234-5678', 'ana.souza@email.com'),
    ('Bruno Lima',    '(11) 92345-6789', 'bruno.lima@email.com'),
    ('Carla Mendes',  '(11) 93456-7890', 'carla.mendes@email.com'),
    ('Diego Rocha',   '(11) 94567-8901', 'diego.rocha@email.com'),
    ('Elisa Martins', '(11) 95678-9012', 'elisa.martins@email.com');

INSERT INTO pets (nome, especie, raca, data_nascimento, peso_kg, tutor_id) VALUES
    ('Rex',     'cachorro', 'Labrador',        '2019-03-15', 30.50, 1),
    ('Mimi',    'gato',     'Siamês',          '2020-07-22',  4.20, 1),
    ('Piu',     'ave',      'Calopsita',       '2022-01-10',  0.09, 1),
    ('Thor',    'cachorro', 'Pastor Alemão',   '2018-11-05', 35.00, 2),
    ('Luna',    'gato',     NULL,              '2021-05-30',  3.80, 2),
    ('Bolinha', 'roedor',   'Hamster Sírio',   '2023-02-14',  0.15, 3),
    ('Nina',    'cachorro', 'Poodle',          '2017-09-01',  6.50, 3),
    ('Fred',    'gato',     'Persa',           '2019-12-25',  5.10, 4),
    ('Tico',    'outro',    NULL,              '2021-08-18',  1.20, 4),
    ('Mel',     'cachorro', 'Golden Retriever','2020-04-12', 28.00, 5);

INSERT INTO usuarios (nome, email, senha_hash) VALUES
    ('Professor', 'professor@petcare.com', '$2y$10$47ek6LhxChfhazhGcSCTfe0cCfX0rj8kcW76PFfNnGj5/VqClUOUO');
