<?php
session_start();
// Se não estiver logado, manda pro login
if (!isset($_SESSION['logado'])) { header("Location: index.php"); exit; }

$db_file = __DIR__ . '/banco.sqlite';
$meusPlacares = [];

$temaUsuario = 'claro'; // Padrão

try {
    $conn = new PDO("sqlite:$db_file");
    
    // Pega o TEMA do usuário atual
    $stmtUser = $conn->prepare("SELECT tema FROM usuario WHERE id = :id");
    $stmtUser->execute([':id' => $_SESSION['id_usuario']]);
    $dadosUser = $stmtUser->fetch(PDO::FETCH_ASSOC);
    if($dadosUser) $temaUsuario = $dadosUser['tema'];

    
    // QUERY MÁGICA: 
    // Busca placar, mas faz JOIN com tabela usuario para pegar o NOME do adversário
    // Traz todos os placares onde EU sou o 'idjogador'
    $sql = "SELECT p.v, p.d, u.nome as nome_adversario 
            FROM placar p 
            JOIN usuario u ON p.idadversario = u.id 
            WHERE p.idjogador = :meu_id";
            
    $stmt = $conn->prepare($sql);
    $stmt->execute([':meu_id' => $_SESSION['id_usuario']]);
    $meusPlacares = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) { 
    echo "Erro ao carregar placares.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogo da Velha</title>
    <link rel="stylesheet" href="/style/menu.css">
    <link rel="stylesheet" href="/style/style.css">
    <link rel="shortcut icon" href="/assets/favicon.ico" type="image/x-icon">

</head>
<body class="<?php echo htmlspecialchars($_SESSION['tema']); ?>">

    <div class="tema-selector">
        <label>Tema: </label>
        <select id="select-tema" onchange="mudarTema(this.value)">
            <option value="claro" <?php echo $temaUsuario=='claro'?'selected':''; ?>>Claro</option>
            <option value="escuro" <?php echo $temaUsuario=='escuro'?'selected':''; ?>>Escuro</option>
            <option value="hacker" <?php echo $temaUsuario=='hacker'?'selected':''; ?>>Hacker</option>
            <option value="mario" <?php echo $temaUsuario=='mario'?'selected':''; ?>>Mario developer 1</option>
            <option value="mario1" <?php echo $temaUsuario=='mario1'?'selected':''; ?>>Mario developer 2</option>
            <option value="gatin" <?php echo $temaUsuario=='gatin'?'selected':''; ?>>Gatos</option>
            <option value="gatin1" <?php echo $temaUsuario=='gatin1'?'selected':''; ?>>Gato blogueiro</option>
        </select>
    </div>


    
        <div class="conteudo">
            <h1>Olá, <?php echo htmlspecialchars($_SESSION['nome_usuario']); ?>!</h1>
            <div class="placares-wrapper">
                <?php if (empty($meusPlacares)): ?>
                    <div class="placar-card">
                        <div class="placar-titulo">Sem Jogos</div>
                        <div>Jogue para pontuar!</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($meusPlacares as $p): ?>
                        <div class="placar-card">
                            <div class="placar-titulo">Contra <?php echo htmlspecialchars($p['nome_adversario']); ?></div>
                            <div>
                                Você: <span class="win"><?php echo $p['v']; ?></span> |
                                <?php echo htmlspecialchars($p['nome_adversario']); ?>: <span class="lose"><?php echo $p['d']; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
                
            
                <div id="tela-menu">
            <p>Escolha o modo de jogo:</p>
            <button onclick="iniciarJogo('ai')">Jogar contra IA</button>
            <button onclick="abrirModalAdversario()">Jogar contra Pessoa</button>
            <br><br>
            <a href="logout.php" class="btn-sair">Sair</a>
                </div>
        </div>

    <div id="tela-jogo" class="hidden">
        <h3 id="info-jogadores"></h3>
        <div id="status"></div>
        <div class="tabuleiro">
            <div id="cell-0-0" class="td-jogo" onclick="playerMove(0,0)"></div>
            <div id="cell-0-1" class="td-jogo" onclick="playerMove(0,1)"></div>
            <div id="cell-0-2" class="td-jogo" onclick="playerMove(0,2)"></div>
            <div id="cell-1-0" class="td-jogo" onclick="playerMove(1,0)"></div>
            <div id="cell-1-1" class="td-jogo" onclick="playerMove(1,1)"></div>
            <div id="cell-1-2" class="td-jogo" onclick="playerMove(1,2)"></div>
            <div id="cell-2-0" class="td-jogo" onclick="playerMove(2,0)"></div>
            <div id="cell-2-1" class="td-jogo" onclick="playerMove(2,1)"></div>
            <div id="cell-2-2" class="td-jogo" onclick="playerMove(2,2)"></div>
        </div>
        <button onclick="voltarAoMenu()">Voltar ao Menu</button>
    </div>

    <div id="modal-adversario" class="hidden modal-overlay">
        <div class="modal-box">
            <h3>Login do Oponente</h3>
            <input type="text" id="adv_user" placeholder="Usuário do Jogador 2">
            <input type="password" id="adv_pass" placeholder="Senha do Jogador 2">
            <button onclick="validarAdversario()">Iniciar Jogo</button>
            <button onclick="fecharModal()" style="background-color: #7f8c8d;">Cancelar</button>
        </div>
    </div>

    <script src="script/velha.js"></script>
    <script src="script/velhaai.js"></script>
    <script src="script/menu.js"></script>
    <script>
        // Script simples para mudar o tema
        function mudarTema(novoTema) {
            // 1. Muda visualmente na hora
            document.body.className = novoTema;
            
            // 2. Salva no banco via AJAX
            fetch('conexao.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ acao: 'salvar_tema', tema: novoTema })
            });
        }
    </script>
</body>
</html>