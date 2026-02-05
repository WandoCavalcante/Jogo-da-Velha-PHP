
let board = [['','',''],['','',''],['','','']];
const PLAYER_O = 'O'; 
const PLAYER_X = 'X'; 

let currentPlayer = PLAYER_O; 
let gameActive = true;
let gameMode = 'ai'; 
let adversarioId = 2; 
let adversarioNome = 'IA';


function abrirModalAdversario() {
    document.getElementById('modal-adversario').classList.remove('hidden');
}

function fecharModal() {
    document.getElementById('modal-adversario').classList.add('hidden');
}

async function validarAdversario() {
    const user = document.getElementById('adv_user').value;
    const pass = document.getElementById('adv_pass').value;

    if(!user || !pass) return alert("Preencha tudo!");

    const res = await fetch('conexao.php', {
        method: 'POST',
        body: JSON.stringify({ acao: 'validar_adversario', nome: user, senha: pass })
    });
    const data = await res.json();

    if(data.sucesso) {
        adversarioId = data.id;
        adversarioNome = data.nome;
        iniciarJogo('human');
        fecharModal();
    } else {
        alert(data.msg);
    }
}

function iniciarJogo(modo) {
    gameMode = modo;
    const info = document.getElementById('info-jogadores');
    
    if(gameMode === 'ai') {
        adversarioId = 2;
        adversarioNome = 'IA';
        info.innerHTML = `Você é <b>O</b> | IA é <b>X</b>`;
    } else {
        info.innerHTML = `Você: <b>O</b> | ${adversarioNome}: <b>X</b>`;
    }

    document.getElementById('tela-menu').classList.add('hidden');
    document.getElementById('tela-jogo').classList.remove('hidden');
    resetGame();
}

function voltarAoMenu() {
    document.getElementById('tela-jogo').classList.add('hidden');
    document.getElementById('tela-menu').classList.remove('hidden');

    window.location.reload(); 
}

// --- Lógica de Tabuleiro ---

function checkWin(b, player) {
    for (let i = 0; i < 3; i++) {
        if (b[i][0] === player && b[i][1] === player && b[i][2] === player) return true;
        if (b[0][i] === player && b[1][i] === player && b[2][i] === player) return true;
    }
    if (b[0][0] === player && b[1][1] === player && b[2][2] === player) return true;
    if (b[0][2] === player && b[1][1] === player && b[2][0] === player) return true;
    return false;
}

function hasMoves(b) {
    return b.some(row => row.includes(''));
}

function playerMove(i, j) {
    if (board[i][j] !== '' || !gameActive) return;
    if (gameMode === 'ai' && currentPlayer === PLAYER_X) return;

    realizarJogada(i, j, currentPlayer);

    if (checkGameOver()) return;

    if (currentPlayer === PLAYER_O) {
        currentPlayer = PLAYER_X;
        document.getElementById("status").innerText = `Vez de ${adversarioNome} (X)`;
        if (gameMode === 'ai') setTimeout(bestMove, 400); 
    } else {
        currentPlayer = PLAYER_O;
        document.getElementById("status").innerText = `Sua vez (O)`;
    }
}

function realizarJogada(i, j, player) {
    board[i][j] = player;
    let cell = document.getElementById(`cell-${i}-${j}`);
    cell.innerText = player;
    cell.classList.remove('human', 'ai');
    cell.classList.add(player === PLAYER_O ? 'human' : 'ai');
}

// --- Fim de Jogo e Banco ---

async function registrarVitoria(quemGanhou) {
    try {
        await fetch('conexao.php', {
            method: 'POST',
            body: JSON.stringify({ 
                acao: 'registrar_vitoria', 
                vencedor: quemGanhou, 
                id_adversario: adversarioId 
            })
        });
        

        setTimeout(() => {
            if(gameMode === 'ai') {
                window.location.reload();
            } else {
                alert("Placar salvo! O jogo será reiniciado.");
                resetGame();
            }
        }, 500); 
        
    } catch (erro) {
        console.error("Erro ao salvar:", erro);
    }
}

function checkGameOver() {
    let status = document.getElementById("status");
    
    if (checkWin(board, PLAYER_O)) {
        status.innerText = "Você Venceu!";
        gameActive = false;
        registrarVitoria('O');
        return true;
    }
    if (checkWin(board, PLAYER_X)) {
        status.innerText = `${adversarioNome} Venceu!`;
        gameActive = false;
        registrarVitoria('X');
        return true;
    }
    if (!hasMoves(board)) {
        status.innerText = "Empate!";
        gameActive = false;
        setTimeout(resetGame, 2000);
        return true;
    }
    return false;
}

function resetGame() {
    board = [['','',''],['','',''],['','','']];
    gameActive = true;
    currentPlayer = PLAYER_O;
    document.getElementById("status").innerText = "Sua vez (O)";
    
    let cells = document.querySelectorAll(".td-jogo"); 
    for (let cell of cells) {
        cell.innerText = "";
        cell.classList.remove('human', 'ai');
    }
}