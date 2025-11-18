CREATE DATABASE bd_estoque;

USE bd_estoque;

CREATE TABLE tb_usuario (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100),
    email VARCHAR(100),
    senha VARCHAR(100)
);

CREATE TABLE tb_produto (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100),
    descricao TEXT,
    data_validade DATE,
    qt_estoque INT,
    qt_minima INT,
    ultimo_preco DECIMAL(10, 2)
);

CREATE TABLE tb_alteracoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produto INT,
    id_usuario INT,
    alteracao_descricao VARCHAR(255),
    data_alteracao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produto) REFERENCES tb_produto(id),
    FOREIGN KEY (id_usuario) REFERENCES tb_usuario(id)
);