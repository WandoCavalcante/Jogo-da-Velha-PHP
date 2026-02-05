<?php
header('Content-Type: application/json; charset=utf-8');
$db_file = __DIR__ . '/banco.sqlite';

try {
    $conn = new PDO("sqlite:$db_file");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $conn->exec("CREATE TABLE IF NOT EXISTS usuario (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL UNIQUE,
        senha TEXT,
        tema TEXT DEFAULT 'claro'
    )");
    


    $conn->exec("CREATE TABLE IF NOT EXISTS placar (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        idjogador INTEGER,
        idadversario INTEGER,
        v INTEGER DEFAULT 0, 
        d INTEGER DEFAULT 0,
        FOREIGN KEY(idjogador) REFERENCES usuario(id),
        UNIQUE(idjogador, idadversario)
    )");


    $conn->exec("INSERT OR IGNORE INTO usuario (id, nome, senha) VALUES (1, 'Admin', 'admin')");

    $conn->exec("INSERT OR IGNORE INTO usuario (id, nome, senha) VALUES (2, 'IA', '000')");

    $conn->exec("INSERT OR IGNORE INTO placar (idjogador, idadversario, v, d) VALUES (1, 2, 0, 0)");

    $conn->exec("INSERT OR IGNORE INTO placar (idjogador, idadversario, v, d) VALUES (2, 1, 0, 0)");

    echo json_encode(["status" => "sucesso", "mensagem" => "Banco de dados criado/verificado com sucesso!"]);

} catch(PDOException $e) {
    echo json_encode(["status" => "erro", "mensagem" => $e->getMessage()]);
}
?>