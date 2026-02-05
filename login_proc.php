<?php
session_start();
$db_file = __DIR__ . '/banco.sqlite';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['usuario'];
    $senha = $_POST['senha'];

    try {
        $conn = new PDO("sqlite:$db_file");
        $stmt = $conn->prepare("SELECT id, nome, senha, tema FROM usuario WHERE nome = :nome");
        $stmt->bindValue(':nome', $nome);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['id_usuario'] = $user['id'];
            $_SESSION['nome_usuario'] = $user['nome'];
            $_SESSION['logado'] = true;
            $_SESSION['tema'] = $user['tema'];
            header("Location: app.php");
        } else {
            echo "<script>alert('Usuário ou senha incorretos!'); window.location.href='index.php';</script>";
        }
    } catch (PDOException $e) {
        echo "Erro: " . $e->getMessage();
    }
}
?>