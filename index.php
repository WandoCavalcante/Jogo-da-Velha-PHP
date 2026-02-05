<?php
session_start();
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header("Location: app.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/assets/favicon.ico" type="image/x-icon">
    <title>Login - Jogo da Velha</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; background-repeat: no-repeat; background-attachment: fixed;  
  background-size: 100% 100%; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        input[type="submit"] { background-color: #27ae60; color: white; cursor: pointer; border: none; font-weight: bold; }
        input[type="submit"]:hover { background-color: #2ecc71; }
        a { color: #3498db; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="box">
        <form action="login_proc.php" method="POST">
            <h2>Login</h2>
            <input type="text" name="usuario" placeholder="Usuário" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <input type="submit" value="Entrar">
            <br><br>
            <a href="cadastro.php">Não tem conta? Cadastre-se</a>
        </form>
    </div>
</body>
</html>