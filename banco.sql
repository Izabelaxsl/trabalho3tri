CREATE SCHEMA IF NOT EXISTS banco
  DEFAULT CHARACTER SET utf8mb4;

USE banco;

CREATE TABLE IF NOT EXISTS animal (
  idanimal INT NOT NULL AUTO_INCREMENT,
  nome VARCHAR(50) NOT NULL,
  especie VARCHAR(30) NOT NULL,
  raca VARCHAR(50) NOT NULL,
  idade INT NOT NULL,
  sexo VARCHAR(15) NOT NULL,
  porte VARCHAR(20) NOT NULL,
  PRIMARY KEY (idanimal)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS tutor (
  idtutor INT NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) NOT NULL,
  senha VARCHAR(200) NOT NULL,
  cpf VARCHAR(14) NOT NULL,
  telefone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  endereco VARCHAR(150) NOT NULL,
  foto VARCHAR(200),
  PRIMARY KEY (idtutor),
  UNIQUE INDEX CPF_UNIQUE (cpf),
  UNIQUE INDEX email_UNIQUE (email),
  UNIQUE INDEX telefone_UNIQUE (telefone)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS adocao (
  idadocao INT NOT NULL AUTO_INCREMENT,
  tutor_idtutor INT NOT NULL,
  animal_idanimal INT NOT NULL,
  data_adocao DATETIME NOT NULL,
  PRIMARY KEY (idadocao),
  INDEX fk_adocao_tutor_idx (tutor_idtutor),
  INDEX fk_adocao_animal_idx (animal_idanimal),
  CONSTRAINT fk_adocao_tutor
    FOREIGN KEY (tutor_idtutor)
    REFERENCES tutor (idtutor)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT fk_adocao_animal
    FOREIGN KEY (animal_idanimal)
    REFERENCES animal (idanimal)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION
) ENGINE = InnoDB;

INSERT INTO animal (idanimal, nome, especie, raca, idade, sexo, porte)
VALUES
  (1, 'Rex', 'Cachorro', 'Labrador', 3, 'Macho', 'Grande'),
  (2, 'Mel', 'Cachorro', 'Poodle', 2, 'Fêmea', 'Pequeno'),
  (3, 'Luna', 'Gato', 'Siamês', 1, 'Fêmea', 'Pequeno'),
  (4, 'Thor', 'Cachorro', 'Pastor Alemão', 5, 'Macho', 'Grande'),
  (5, 'Mimi', 'Gato', 'Persa', 4, 'Fêmea', 'Pequeno'),
  (6, 'Bob', 'Cachorro', 'Vira-lata', 2, 'Macho', 'Médio'),
  (7, 'Nina', 'Gato', 'Angorá', 3, 'Fêmea', 'Pequeno'),
  (8, 'Max', 'Cachorro', 'Golden Retriever', 4, 'Macho', 'Grande'),
  (9, 'Pipoca', 'Coelho', 'Mini Lop', 1, 'Fêmea', 'Pequeno'),
  (10, 'Toby', 'Cachorro', 'Beagle', 6, 'Macho', 'Médio');