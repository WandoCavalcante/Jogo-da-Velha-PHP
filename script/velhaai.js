
const AI_PLAYER = 'X';
const HUMAN_PLAYER = 'O';

function evaluate(b) {
  if (checkWin(b, AI_PLAYER)) return 10;
  if (checkWin(b, HUMAN_PLAYER)) return -10;
  return 0;
}

function minimax(b, depth, isMax) {
  let score = evaluate(b);

  if (score === 10) return score - depth;
  if (score === -10) return score + depth;
  if (!hasMoves(b)) return 0;

  if (isMax) {
    let best = -1000;
    for (let i = 0; i < 3; i++) {
      for (let j = 0; j < 3; j++) {
        if (b[i][j] === '') {
          b[i][j] = AI_PLAYER;
          best = Math.max(best, minimax(b, depth + 1, false));
          b[i][j] = '';
        }
      }
    }
    return best;
  } else {
    let best = 1000;
    for (let i = 0; i < 3; i++) {
      for (let j = 0; j < 3; j++) {
        if (b[i][j] === '') {
          b[i][j] = HUMAN_PLAYER;
          best = Math.min(best, minimax(b, depth + 1, true));
          b[i][j] = '';
        }
      }
    }
    return best;
  }
}

function bestMove() {
  if (!gameActive) return;

  let bestVal = -1000;
  let move = { i: -1, j: -1 };

  for (let i = 0; i < 3; i++) {
    for (let j = 0; j < 3; j++) {
      if (board[i][j] === '') {
        board[i][j] = AI_PLAYER;
        let moveVal = minimax(board, 0, false);
        board[i][j] = '';
        
        if (moveVal > bestVal) {
          move = { i, j };
          bestVal = moveVal;
        }
      }
    }
  }

  if (move.i !== -1) {

    realizarJogada(move.i, move.j, AI_PLAYER);

    if (!checkGameOver()) {

        currentPlayer = PLAYER_O; 
    }
  }
}