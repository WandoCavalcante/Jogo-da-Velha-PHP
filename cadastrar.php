<?php
session_start();
$db_file = __DIR__ . '/banco.sqlite';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nomedeusuario'] ?? null; 
    $senha = $_POST['senha'] ?? null;

    if ($nome && $senha) {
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


            $check = $conn->prepare("SELECT id FROM usuario WHERE nome = :nome");
            $check->bindValue(':nome', $nome);
            $check->execute();

            if ($check->fetchColumn()) {
                echo "<script>alert('Usuário já existe! Escolha outro nome.'); window.history.back();</script>";
                exit;
            } 


            $stmt = $conn->prepare("INSERT INTO usuario (nome, senha, tema) VALUES (:nome, :senha, :tema)");
            $stmt->bindValue(':nome', $nome);
            $stmt->bindValue(':senha', password_hash($senha, PASSWORD_DEFAULT));
            $stmt->bindValue(':tema', 'claro'); 
            $stmt->execute();
            
            $novoId = $conn->lastInsertId();
            $conn->exec("INSERT OR IGNORE INTO usuario (id, nome, senha) VALUES (2, 'IA', '000')");

            $stmtPlacar = $conn->prepare("INSERT OR IGNORE INTO placar (idjogador, idadversario, v, d) VALUES (:id, 2, 0, 0)");
            $stmtPlacar->bindValue(':id', $novoId);
            $stmtPlacar->execute();


            $_SESSION['id_usuario'] = $novoId;
            $_SESSION['nome_usuario'] = $nome;
            $_SESSION['logado'] = true;
            $_SESSION['tema'] = 'claro';

            header("Location: app.php");
            exit;

        } catch (PDOException $e) {
            echo "Erro no banco: " . $e->getMessage();
        }
    } else {
        echo "<script>alert('Preencha todos os campos!'); window.history.back();</script>";
    }
} else {
    header("Location: cadastro.php"); 
}
?>