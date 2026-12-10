    CREATE TABLE IF NOT EXISTS equipes (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom         VARCHAR(100) NOT NULL,
    abreviation CHAR(3)      NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_equipes_abreviation (abreviation)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)  NOT NULL,
    email         VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('admin', 'moderateur', 'utilisateur') NOT NULL DEFAULT 'utilisateur',
    equipe_id     INT UNSIGNED NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    CONSTRAINT fk_users_equipe
        FOREIGN KEY (equipe_id) REFERENCES equipes (id)
        ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO equipes (nom, abreviation) VALUES
    ('Boston Celtics', 'BOS'),
    ('Los Angeles Lakers', 'LAL'),
    ('Golden State Warriors', 'GSW'),
    ('Chicago Bulls', 'CHI');

INSERT INTO users (username, email, password_hash, role, equipe_id) VALUES
    ('admin', 'admin@cardnba.ch', '$2y$10$pa5BoacT1CZynqrKgZvaPuorOq/jegO4xcATk1bYk7NOsef6Gu6Dy', 'admin', NULL),
    ('modo_lakers', 'modo@cardnba.ch', '$2y$10$pa5BoacT1CZynqrKgZvaPuorOq/jegO4xcATk1bYk7NOsef6Gu6Dy', 'moderateur', 2);
