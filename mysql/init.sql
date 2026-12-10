CREATE TABLE IF NOT EXISTS impostazioni (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nome   VARCHAR(50)  NOT NULL UNIQUE,
    valore VARCHAR(255) NOT NULL
);

INSERT INTO impostazioni (nome, valore) VALUES
    ('messaggio', 'Ciao! Ti scrivo dal DB di test MYSQL del corso');