SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
  usuario VARCHAR(50) NOT NULL,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150) NULL,
  senha VARCHAR(255) NOT NULL,
  permissao ENUM('Super Usuário','Administrador','Somente leitura') NOT NULL DEFAULT 'Somente leitura',
  PRIMARY KEY (usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS tipos_pessoa (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(50) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_tipos_pessoa_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS atividades (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(150) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_atividades_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS pessoas (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(150) NOT NULL,
  filiacao VARCHAR(150) DEFAULT NULL,
  data_nascimento DATE DEFAULT NULL,
  rg VARCHAR(30) DEFAULT NULL,
  orgao_expedidor_rg VARCHAR(30) DEFAULT NULL,
  cpf VARCHAR(20) DEFAULT NULL,
  nacionalidade VARCHAR(80) DEFAULT NULL,
  estado_civil VARCHAR(50) DEFAULT NULL,
  profissao VARCHAR(100) DEFAULT NULL,
  endereco VARCHAR(180) DEFAULT NULL,
  bairro VARCHAR(100) DEFAULT NULL,
  cep VARCHAR(15) DEFAULT NULL,
  cidade VARCHAR(100) DEFAULT NULL,
  uf CHAR(2) DEFAULT NULL,
  telefone VARCHAR(30) DEFAULT NULL,
  celular VARCHAR(30) DEFAULT NULL,
  email VARCHAR(150) DEFAULT NULL,
  assistente_legal_id INT(10) UNSIGNED DEFAULT NULL,
  vinculo VARCHAR(100) DEFAULT NULL,
  tipo_id INT(10) UNSIGNED DEFAULT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY idx_pessoas_nome (nome),
  KEY idx_pessoas_tipo_id (tipo_id),
  KEY idx_pessoas_assistente_legal_id (assistente_legal_id),
  CONSTRAINT fk_pessoas_tipo FOREIGN KEY (tipo_id) REFERENCES tipos_pessoa (id),
  CONSTRAINT fk_pessoas_assistente_legal FOREIGN KEY (assistente_legal_id) REFERENCES pessoas (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS pessoas_atividades (
  pessoa_id INT(10) UNSIGNED NOT NULL,
  atividade_id INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (pessoa_id, atividade_id),
  KEY idx_pessoas_atividades_atividade_id (atividade_id),
  CONSTRAINT fk_pessoas_atividades_pessoa FOREIGN KEY (pessoa_id) REFERENCES pessoas (id) ON DELETE CASCADE,
  CONSTRAINT fk_pessoas_atividades_atividade FOREIGN KEY (atividade_id) REFERENCES atividades (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS recuperacoes_senha (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario VARCHAR(50) NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expira_em DATETIME NOT NULL,
  usado_em DATETIME DEFAULT NULL,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_recuperacoes_senha_token_hash (token_hash),
  KEY idx_recuperacoes_senha_usuario (usuario),
  CONSTRAINT fk_recuperacoes_senha_usuario FOREIGN KEY (usuario) REFERENCES usuarios (usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO usuarios (usuario, nome, email, senha, permissao)
VALUES ('admin', 'Administrador', 'admin@ieb.local', '$2y$10$BfXs4VT4sWCKk2GgeLJpvuDr3ku9oZly737m8n.vwXhJy2ZCWWYui', 'Super Usuário')
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  email = VALUES(email),
  senha = VALUES(senha),
  permissao = VALUES(permissao);

INSERT INTO tipos_pessoa (id, nome)
VALUES
  (1, 'Voluntário'),
  (2, 'Aluno')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);
