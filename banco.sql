CREATE DATABASE crud_perfis;
USE crud_perfis;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    senha VARCHAR(255),
    perfil ENUM('admin', 'usuario') NOT NULL
);

INSERT INTO usuarios (nome, email, senha, perfil)
VALUES
('Administrador', 'admin@email.com', MD5('123'), 'admin'),
('Usuário Comum', 'user@email.com', MD5('123'), 'usuario');
-- --- IGNORE ---