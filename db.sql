-- USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255),
    role ENUM('aluno','funcionario','gestor')
);

-- CURSOS
CREATE TABLE cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    ativo TINYINT DEFAULT 1
);

-- UCs
CREATE TABLE ucs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100)
);

-- PLANO DE ESTUDOS
CREATE TABLE plano_estudos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT,
    uc_id INT,
    ano INT,
    semestre INT,
    UNIQUE(curso_id, uc_id, ano, semestre)
);

-- FICHA ALUNO
CREATE TABLE fichas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    curso_id INT,
    foto VARCHAR(255),
    estado ENUM('rascunho','submetida','aprovada','rejeitada') DEFAULT 'rascunho',
    observacoes TEXT,
    aprovado_por INT,
    data_decisao DATETIME
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    curso_id INT,
    estado ENUM('pendente','aprovado','rejeitado') DEFAULT 'pendente',
    observacoes TEXT,
    aprovado_por INT,
    data_decisao DATETIME
);

-- PAUTAS
CREATE TABLE pautas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uc_id INT,
    ano INT,
    epoca VARCHAR(50)
);

-- NOTAS
CREATE TABLE notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pauta_id INT,
    aluno_id INT,
    nota DECIMAL(5,2)
);