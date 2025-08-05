CREATE DATABASE IF NOT EXISTS teste;
USE teste;

-- Tabela Usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    avatar_url VARCHAR(255) DEFAULT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Perguntas de Segurança
CREATE TABLE IF NOT EXISTS questoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuarios_id INT NOT NULL,  
    pergunta1 VARCHAR(255) NOT NULL,
    pergunta2 VARCHAR(255) NOT NULL,
    pergunta3 VARCHAR(255) NOT NULL,
    FOREIGN KEY (usuarios_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela para posts
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,    
    titulo VARCHAR(255) DEFAULT NULL, 
    imagem_url VARCHAR(255) DEFAULT NULL, 
    conteudo TEXT, 
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);


INSERT INTO posts (usuario_id, titulo, imagem_url, conteudo) VALUES
    (1, 'Dieta para ganho de massa', NULL, 'Dieta especial para ganho de massa muscular e recuperação.');
