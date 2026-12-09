CREATE TABLE IF NOT EXISTS tecnicos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(100) NOT NULL,
    ativo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE IF NOT EXISTS chamados (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    prioridade VARCHAR(30) NOT NULL DEFAULT 'Media',
    status VARCHAR(50) NOT NULL DEFAULT 'Aberto',
    tecnico_id INT NULL REFERENCES tecnicos(id) ON DELETE SET NULL
);
ALTER TABLE chamados ADD COLUMN IF NOT EXISTS prioridade VARCHAR(30) NOT NULL DEFAULT 'Media';
UPDATE chamados SET status = 'Aberto' WHERE status = 'aberto';