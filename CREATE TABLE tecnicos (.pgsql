CREATE TABLE tecnicos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(100) NOT NULL,
    ativo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE chamados (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    status VARCHAR(50) NOT NULL DEFAULT 'aberto',
    tecnico_id INT NULL,
    CONSTRAINT fk_chamado_tecnico 
        FOREIGN KEY (tecnico_id) 
        REFERENCES tecnicos(id) 
        ON DELETE SET NULL
);



TIVE QUE FAZER PELO POWER SHELL MAIS FOI
php -r "(new PDO('pgsql:host=127.0.0.1;port=5432;dbname=postgres', 'postgres', 'SUA_SENHA_REAL'))->exec('CREATE DATABASE mvc'); echo 'Banco criado!';"
@'
<?php
$db = new PDO('pgsql:host=127.0.0.1;port=5432;dbname=mvc', 'postgres', 'SUA_SENHA_REAL');
$db->exec("CREATE TABLE IF NOT EXISTS tecnicos (id SERIAL PRIMARY KEY, nome VARCHAR(100) NOT NULL, especialidade VARCHAR(100) NOT NULL, ativo BOOLEAN NOT NULL DEFAULT TRUE);");
$db->exec("CREATE TABLE IF NOT EXISTS chamados (id SERIAL PRIMARY KEY, titulo VARCHAR(150) NOT NULL, descricao TEXT, status VARCHAR(50) NOT NULL DEFAULT 'aberto', tecnico_id INT NULL REFERENCES tecnicos(id) ON DELETE SET NULL);");
$db->exec("INSERT INTO tecnicos (nome, especialidade, ativo) VALUES ('Ana Costa', 'Suporte N1', TRUE);");
$db->exec("INSERT INTO chamados (titulo, descricao, status, tecnico_id) VALUES ('Sem internet', 'Cabo desconectado', 'aberto', 1);");
echo "Tabelas criadas!\n";
'@ | Set-Content -Encoding UTF8 criar_tabelas.php; php criar_tabelas.php; Remove-Item criar_tabelas.php