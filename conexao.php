<?php
session_start();
header('Content-Type: application/json');
$db_file = __DIR__ . '/banco.sqlite';

try {
    $conn = new PDO("sqlite:$db_file");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $input = json_decode(file_get_contents('php://input'), true);
    $acao = $input['acao'] ?? '';

    if ($acao === 'salvar_tema') {
        $tema = $input['tema'];
        $meuId = $_SESSION['id_usuario'];
        
        $stmt = $conn->prepare("UPDATE usuario SET tema = :tema WHERE id = :id");
        $stmt->execute([':tema' => $tema, ':id' => $meuId]);
        
        echo json_encode(['sucesso' => true]);
    }
 
    elseif ($acao === 'validar_adversario') {
        $nome = $input['nome'];
        $senha = $input['senha'];
        $meuId = $_SESSION['id_usuario'];

        $stmt = $conn->prepare("SELECT id, nome, senha FROM usuario WHERE nome = :nome");
        $stmt->bindValue(':nome', $nome);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($senha, $user['senha'])) {
            if ($user['id'] == $meuId) {
                echo json_encode(['sucesso' => false, 'msg' => 'Você não pode jogar contra si mesmo!']);
            } else {
                echo json_encode(['sucesso' => true, 'id' => $user['id'], 'nome' => $user['nome']]);
            }
        } else {
            echo json_encode(['sucesso' => false, 'msg' => 'Credenciais inválidas!']);
        }
    }

    


    elseif ($acao === 'registrar_vitoria') {
        $vencedorLetra = $input['vencedor']; 
        $idAdversario = $input['id_adversario'];
        $meuId = $_SESSION['id_usuario'];


        if ($vencedorLetra === 'O') {
            $idGanhador = $meuId;
            $idPerdedor = $idAdversario;
        } else {
            $idGanhador = $idAdversario;
            $idPerdedor = $meuId;
        }

        function pontuar($conn, $donoDoPlacar, $oponente, $tipo) {

            $sqlInsert = "INSERT OR IGNORE INTO placar (idjogador, idadversario, v, d) VALUES (?, ?, 0, 0)";
            $conn->prepare($sqlInsert)->execute([$donoDoPlacar, $oponente]);


            if ($tipo === 'vitoria') {
                $sqlUpdate = "UPDATE placar SET v = v + 1 WHERE idjogador = ? AND idadversario = ?";
            } else {
                $sqlUpdate = "UPDATE placar SET d = d + 1 WHERE idjogador = ? AND idadversario = ?";
            }
            $conn->prepare($sqlUpdate)->execute([$donoDoPlacar, $oponente]);
        }


        pontuar($conn, $idGanhador, $idPerdedor, 'vitoria');


        pontuar($conn, $idPerdedor, $idGanhador, 'derrota');
        
        echo json_encode(['sucesso' => true]);
    }

} catch (Exception $e) {
    echo json_encode(['sucesso' => false, 'msg' => $e->getMessage()]);
}
?>