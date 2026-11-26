CREATE DATABASE IF NOT EXISTS escola_ocorrencias
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE escola_ocorrencias;

DROP TABLE IF EXISTS ocorrencias;
DROP TABLE IF EXISTS alunos;
DROP TABLE IF EXISTS turmas;

CREATE TABLE turmas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL,
  turno ENUM('Manhã','Tarde','Noite') NOT NULL DEFAULT 'Manhã'
) ENGINE=InnoDB;

CREATE TABLE alunos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  matricula VARCHAR(20) NOT NULL UNIQUE,
  turma_id INT NOT NULL,
  CONSTRAINT fk_aluno_turma FOREIGN KEY (turma_id) REFERENCES turmas(id)
) ENGINE=InnoDB;

CREATE TABLE ocorrencias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  aluno_id INT NOT NULL,
  data_ocorrencia DATE NOT NULL,
  tipo ENUM('Ocorrência','Advertência verbal','Advertência escrita','Suspensão') NOT NULL,
  gravidade ENUM('Leve','Média','Grave') NOT NULL DEFAULT 'Leve',
  descricao TEXT NOT NULL,
  medida_aplicada TEXT NULL,
  responsavel VARCHAR(100) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_oc_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id)
) ENGINE=InnoDB;

INSERT INTO turmas (nome, turno) VALUES
 ('1º A','Manhã'), ('2º B','Tarde'), ('3º C','Noite');

INSERT INTO alunos (nome, matricula, turma_id) VALUES
 ('Ana Souza','2025001',1), ('Bruno Lima','2025002',1),
 ('Carla Mendes','2025003',2), ('Diego Alves','2025004',2),
 ('Elisa Rocha','2025005',3);

INSERT INTO ocorrencias (aluno_id, data_ocorrencia, tipo, gravidade, descricao, medida_aplicada, responsavel) VALUES
 (1,'2026-11-10','Advertência verbal','Leve','Uso de celular durante a aula.','Conversa com o aluno e celular guardado.','Prof. Marcos'),
 (3,'2026-11-12','Advertência escrita','Média','Desrespeito ao professor em sala.','Comunicado enviado aos responsáveis.','Coord. Helena');
