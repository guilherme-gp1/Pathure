// Elementos do DOM
const questionModal = document.getElementById("questionModal");
const resetBtn = document.getElementById("resetBtn");
const startBtn = document.getElementById("startBtn");
const player = document.getElementById("player");
const levelIndicator = document.getElementById("levelIndicator");
const currentLevelDisplay = document.getElementById("currentLevel");
const gameArea = document.getElementById("gameArea");
const submitBtn = document.getElementById("submitAnswer");
const gameOverScreen = document.getElementById("gameOverScreen");
const restartBtn = document.getElementById("restartBtn");
const cityBackground = document.querySelector('.city-background');

// Elementos de estatísticas
const timeValue = document.getElementById("timeValue");
const scoreValue = document.getElementById("scoreValue");
const livesValue = document.getElementById("livesValue");
const questionsValue = document.getElementById("questionsValue");
const finalScore = document.getElementById("finalScore");
const finalQuestions = document.getElementById("finalQuestions");

// Elementos da pergunta
const questionTitle = document.getElementById("questionTitle");
const questionNumber = document.getElementById("questionNumber");
const questionText = document.getElementById("questionText");
const difficultyBadge = document.getElementById("difficultyBadge");
const option1 = document.getElementById("option1");
const option2 = document.getElementById("option2");
const option3 = document.getElementById("option3");
const option4 = document.getElementById("option4");

// Variáveis do jogo
let intervalo = null;
let perguntaAtiva = false;
let gameRunning = false;
let selectedOption = null;
let raceTime = 0;
let timerInterval;
let score = 0;
let lives = 3;
let questionsAnswered = 0;
let playerSpeed = 2;
let boostActive = false;
let boostTime = 0;
let nivelAtual = 1;
let distanciaPercorrida = 0;
let tempoUltimaPergunta = 0;
let perguntasPorNivel = 0;

// Sistema de níveis aleatórios
const niveis = [
    {
        id: 1,
        nome: "Setor Neo-Paulista",
        corFundo: "#0a0a2a",
        velocidade: 2,
        corBorda: "#4a9fff",
        intervaloPerguntas: 3
    },
    {
        id: 2,
        nome: "Avenida Paulista Digital",
        corFundo: "#1a1a4a",
        velocidade: 2.5,
        corBorda: "#52ff8c",
        intervaloPerguntas: 2.5
    },
    {
        id: 3,
        nome: "Vila Madalena Holográfica",
        corFundo: "#2a1a4a",
        velocidade: 3,
        corBorda: "#ff8c52",
        intervaloPerguntas: 2
    },
    {
        id: 4,
        nome: "Centro Expandido",
        corFundo: "#3a1a4a",
        velocidade: 3.5,
        corBorda: "#ff4a4a",
        intervaloPerguntas: 1.5
    },
    {
        id: 5,
        nome: "Metrô Quântico",
        corFundo: "#4a1a4a",
        velocidade: 4,
        corBorda: "#8c52ff",
        intervaloPerguntas: 1
    },
    {
        id: 6,
        nome: "Hiperloop Paulistano",
        corFundo: "#5a1a4a",
        velocidade: 4.5,
        corBorda: "#ffff52",
        intervaloPerguntas: 0.8
    }
];

// Banco de perguntas (mantido igual)
const bancoPerguntas = {
    facil: [
        {
            pergunta: "No Setor Neo-Paulista, um drone tem 85% de eficiência. Qual a probabilidade de falha?",
            opcoes: ["10%", "15%", "20%", "25%"],
            resposta: 1,
            explicacao: "100% - 85% = 15% de chance de falha"
        },
        {
            pergunta: "Se há 4 rotas igualmente prováveis, qual a chance de cada uma?",
            opcoes: ["20%", "25%", "30%", "40%"],
            resposta: 1,
            explicacao: "1/4 = 25% para cada rota"
        },
        {
            pergunta: "Um sensor tem 95% de precisão. Em 100 leituras, quantas devem ser corretas?",
            opcoes: ["85", "90", "95", "99"],
            resposta: 2,
            explicacao: "95% de 100 = 95 leituras corretas"
        }
    ],
    medio: [
        {
            pergunta: "Dois sistemas independentes têm 80% e 90% de eficácia. Qual a probabilidade de ambos funcionarem?",
            opcoes: ["70%", "72%", "85%", "90%"],
            resposta: 1,
            explicacao: "0.8 × 0.9 = 0.72 = 72%"
        },
        {
            pergunta: "Se um sistema falha 5% das vezes, qual a chance de sucesso em 3 tentativas consecutivas?",
            opcoes: ["85.7%", "90%", "95%", "99%"],
            resposta: 0,
            explicacao: "0.95³ = 0.857 = 85.7%"
        }
    ],
    dificil: [
        {
            pergunta: "Se P(chuva) = 30% e P(atraso|chuva) = 60%, P(atraso|sem chuva) = 20%, qual P(atraso)?",
            opcoes: ["26%", "32%", "38%", "44%"],
            resposta: 1,
            explicacao: "0.3×0.6 + 0.7×0.2 = 0.32 = 32%"
        },
        {
            pergunta: "Um sistema com 99.9% de confiabilidade em 10.000 operações terá quantas falhas esperadas?",
            opcoes: ["1", "10", "100", "1000"],
            resposta: 1,
            explicacao: "0.1% de 10.000 = 10 falhas"
        }
    ]
};

// ---------- SISTEMA DE NÍVEL ALEATÓRIO ----------
function selecionarNivelAleatorio() {
    const pesos = [0.35, 0.25, 0.15, 0.12, 0.08, 0.05];
    let random = Math.random();
    let soma = 0;

    for (let i = 0; i < pesos.length; i++) {
        soma += pesos[i];
        if (random <= soma) {
            return niveis[i];
        }
    }
    return niveis[0];
}

// ---------- GERAR PRÓXIMA PERGUNTA ----------
function gerarProximaPergunta() {
    let dificuldade;
    const randomDiff = Math.random();

    if (nivelAtual <= 2) {
        dificuldade = randomDiff < 0.8 ? 'facil' : 'medio';
    } else if (nivelAtual <= 4) {
        dificuldade = randomDiff < 0.3 ? 'facil' : randomDiff < 0.8 ? 'medio' : 'dificil';
    } else {
        dificuldade = randomDiff < 0.2 ? 'medio' : 'dificil';
    }

    const perguntasDisponiveis = bancoPerguntas[dificuldade];
    const perguntaAleatoria = perguntasDisponiveis[Math.floor(Math.random() * perguntasDisponiveis.length)];

    return {
        pergunta: perguntaAleatoria.pergunta,
        op1: perguntaAleatoria.opcoes[0],
        op2: perguntaAleatoria.opcoes[1],
        op3: perguntaAleatoria.opcoes[2],
        op4: perguntaAleatoria.opcoes[3],
        respostaCerta: perguntaAleatoria.resposta + 1,
        dificuldade: dificuldade,
        pontos: dificuldade === 'facil' ? 10 : dificuldade === 'medio' ? 25 : 50,
        nivel: nivelAtual,
        explicacao: perguntaAleatoria.explicacao
    };
}

let perguntaAtual = null;

// ---------- BOTÃO INICIAR ----------
startBtn.addEventListener("click", () => {
    if (!gameRunning) {
        iniciarJogo();
    }
});

// ---------- BOTÃO REINICIAR ----------
resetBtn.addEventListener("click", resetarJogo);
restartBtn.addEventListener("click", resetarJogo);

// ---------- INICIAR JOGO ----------
function iniciarJogo() {
    gameRunning = true;
    startBtn.disabled = true;
    startBtn.textContent = "Correndo...";

    const nivelInicial = selecionarNivelAleatorio();
    nivelAtual = nivelInicial.id;
    atualizarNivel(nivelInicial);

    perguntaAtual = gerarProximaPergunta();
    tempoUltimaPergunta = raceTime;

    raceTime = 0;
    timerInterval = setInterval(() => {
        raceTime += 0.1;
        timeValue.textContent = formatarTempo(raceTime);

        const nivelConfig = niveis.find(n => n.id === nivelAtual);
        const tempoDesdeUltimaPergunta = raceTime - tempoUltimaPergunta;

        if (!perguntaAtiva && tempoDesdeUltimaPergunta >= nivelConfig.intervaloPerguntas) {
            mostrarPergunta();
        }

        if (boostActive) {
            boostTime -= 0.1;
            if (boostTime <= 0) {
                boostActive = false;
                playerSpeed = nivelConfig.velocidade;
                player.classList.remove('boost');
            }
        }

        if (raceTime % 10 < 0.1 && Math.random() < 0.4) {
            mudarNivelAleatorio();
        }

    }, 100);

    moverPersonagem();
}

// ---------- MOVIMENTO DO PERSONAGEM CORRIGIDO ----------
function moverPersonagem() {
    clearInterval(intervalo);

    const gameAreaWidth = gameArea.offsetWidth;
    const playerWidth = player.offsetWidth;
    const maxPosX = gameAreaWidth - playerWidth;

    let currentPos = parseInt(player.style.left) || 50;

    intervalo = setInterval(() => {
        if (!perguntaAtiva && gameRunning) {
            // Calcular nova posição
            currentPos += playerSpeed;

            // Verificar se ultrapassou o limite direito
            if (currentPos > maxPosX) {
                currentPos = 50; // Reiniciar do lado esquerdo
                // Efeito visual de teleporte
                player.style.opacity = '0.5';
                setTimeout(() => {
                    player.style.opacity = '1';
                }, 200);
            }

            // Aplicar a nova posição
            player.style.left = currentPos + "px";
            distanciaPercorrida += playerSpeed;
        }
    }, 50);
}

// ---------- MUDANÇA ALEATÓRIA DE NÍVEL ----------
function mudarNivelAleatorio() {
    const novoNivel = selecionarNivelAleatorio();
    if (novoNivel.id !== nivelAtual) {
        nivelAtual = novoNivel.id;
        atualizarNivel(novoNivel);
        mostrarMensagemNivel(novoNivel);
        perguntaAtual = gerarProximaPergunta();
    }
}

// ---------- ATUALIZAR NÍVEL ----------
function atualizarNivel(nivel) {
    playerSpeed = nivel.velocidade;

    cityBackground.style.transition = "background 0.5s ease";
    cityBackground.style.background = `linear-gradient(to bottom, ${nivel.corFundo}, #1a1a4a)`;

    // Atualizar indicador de nível
    levelIndicator.textContent = nivel.id;
    levelIndicator.style.color = nivel.corBorda;
    levelIndicator.style.borderColor = nivel.corBorda;

    // Atualizar display do nível atual
    currentLevelDisplay.textContent = nivel.nome;
    currentLevelDisplay.style.borderColor = nivel.corBorda;
}

// ---------- MOSTRAR MENSAGEM DE NÍVEL ----------
function mostrarMensagemNivel(nivel) {
    const mensagem = document.createElement('div');
    mensagem.style.position = 'fixed';
    mensagem.style.top = '20%';
    mensagem.style.left = '50%';
    mensagem.style.transform = 'translateX(-50%)';
    mensagem.style.background = 'rgba(0,0,0,0.9)';
    mensagem.style.color = 'white';
    mensagem.style.padding = '10px 20px';
    mensagem.style.borderRadius = '8px';
    mensagem.style.fontSize = '16px';
    mensagem.style.fontWeight = 'bold';
    mensagem.style.zIndex = '1000';
    mensagem.style.border = `2px solid ${nivel.corBorda}`;
    mensagem.textContent = `🏙️ ${nivel.nome}`;

    document.body.appendChild(mensagem);

    setTimeout(() => {
        mensagem.style.transition = 'opacity 0.5s';
        mensagem.style.opacity = '0';
        setTimeout(() => mensagem.remove(), 500);
    }, 1000);
}

// ---------- MOSTRAR PERGUNTA ----------
function mostrarPergunta() {
    if (perguntaAtiva || !perguntaAtual) return;

    perguntaAtiva = true;
    clearInterval(intervalo);

    const p = perguntaAtual;

    questionNumber.textContent = questionsAnswered + 1;
    questionText.textContent = p.pergunta;

    option1.textContent = p.op1;
    option2.textContent = p.op2;
    option3.textContent = p.op3;
    option4.textContent = p.op4;

    difficultyBadge.textContent = `Nível ${p.nivel} - ${p.dificuldade === 'facil' ? 'Fácil' : p.dificuldade === 'medio' ? 'Médio' : 'Difícil'}`;
    difficultyBadge.className = `difficulty-badge ${p.dificuldade}`;

    selectedOption = null;
    [option1, option2, option3, option4].forEach(opt => {
        opt.classList.remove('selected');
    });
    submitBtn.disabled = true;

    questionModal.classList.add('active');

    [option1, option2, option3, option4].forEach((opt, index) => {
        opt.onclick = () => selecionarOpcao(index + 1);
    });

    submitBtn.onclick = responder;
}

// ---------- SELECIONAR OPÇÃO ----------
function selecionarOpcao(opcao) {
    selectedOption = opcao;
    [option1, option2, option3, option4].forEach(opt => {
        opt.classList.remove('selected');
    });
    document.getElementById(`option${opcao}`).classList.add('selected');
    submitBtn.disabled = false;
}

// ---------- ATIVAR BOOST ----------
function ativarBoost() {
    if (!boostActive) {
        boostActive = true;
        boostTime = 4;
        playerSpeed *= 1.8;
        player.classList.add('boost');

        const boostEffect = document.createElement('div');
        boostEffect.style.position = 'absolute';
        boostEffect.style.top = '50%';
        boostEffect.style.left = '50%';
        boostEffect.style.transform = 'translate(-50%, -50%)';
        boostEffect.style.width = '120px';
        boostEffect.style.height = '120px';
        boostEffect.style.background = 'radial-gradient(circle, rgba(255,74,74,0.3) 0%, rgba(255,74,74,0) 70%)';
        boostEffect.style.borderRadius = '50%';
        boostEffect.style.zIndex = '25';
        boostEffect.style.animation = 'pulse 0.8s ease-out';
        gameArea.appendChild(boostEffect);

        setTimeout(() => {
            boostEffect.remove();
        }, 800);
    }
}

// ---------- RESPONDER PERGUNTA ----------
function responder() {
    if (selectedOption === null) return;

    const p = perguntaAtual;
    const acertou = selectedOption === p.respostaCerta;

    if (acertou) {
        score += p.pontos;
        scoreValue.textContent = score;
        questionsAnswered++;
        questionsValue.textContent = questionsAnswered;

        if (p.dificuldade === 'dificil') {
            ativarBoost();
        }

        questionModal.style.boxShadow = '0 0 40px rgba(40, 167, 69, 0.5)';
        questionText.textContent += `\n\n✅ Correto! +${p.pontos} pontos\n${p.explicacao}`;

    } else {
        lives--;
        livesValue.textContent = lives;

        questionModal.style.boxShadow = '0 0 40px rgba(220, 53, 69, 0.5)';
        questionText.textContent += `\n\n❌ Errado! -1 vida\n${p.explicacao}`;

        if (lives <= 0) {
            setTimeout(() => {
                gameOver();
            }, 2500);
            return;
        }
    }

    setTimeout(() => {
        proximaPergunta();
    }, 2500);
}

// ---------- PRÓXIMA PERGUNTA ----------
function proximaPergunta() {
    perguntasPorNivel++;

    if (perguntasPorNivel >= 2 && Math.random() < 0.5) {
        mudarNivelAleatorio();
        perguntasPorNivel = 0;
    }

    perguntaAtual = gerarProximaPergunta();
    tempoUltimaPergunta = raceTime;
    perguntaAtiva = false;
    questionModal.classList.remove('active');
    moverPersonagem();
}


// enviar resultado para o banco de dados 
function enviarResultadoAoServidor() {
    const payload = {
        score: score, // variável do seu jogo
        questions: questionsAnswered,
        time_seconds: Math.floor(raceTime),
        level: currentLevelDisplay.textContent || nivelAtual,
        distance: Math.floor(distanciaPercorrida)
    };


    fetch('/games', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(payload)
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                console.log('Resultado salvo:', data.game);
            } else {
                console.warn('Erro ao salvar resultado', data);
            }
        })
        .catch(err => console.error('Erro de rede:', err));
}


// chame enviarResultadoAoServidor() dentro de gameOver() antes de mostrar a tela final

// ---------- GAME OVER ----------
function gameOver() {
    gameRunning = false;
    clearInterval(intervalo);
    clearInterval(timerInterval);

    enviarResultadoAoServidor(); // <<-- chama aqui

    finalScore.textContent = score;
    finalQuestions.textContent = questionsAnswered;
    gameOverScreen.classList.add('active');
    questionModal.classList.remove('active');
}

// ---------- RESETAR JOGO ----------
function resetarJogo() {
    clearInterval(intervalo);
    clearInterval(timerInterval);

    distanciaPercorrida = 0;
    perguntaAtiva = false;
    gameRunning = false;
    selectedOption = null;
    raceTime = 0;
    score = 0;
    lives = 3;
    questionsAnswered = 0;
    perguntasPorNivel = 0;
    playerSpeed = 2;
    boostActive = false;

    player.style.left = "50px";
    player.style.opacity = "1";
    player.classList.remove('boost');

    timeValue.textContent = "00:00";
    scoreValue.textContent = "0";
    livesValue.textContent = "3";
    questionsValue.textContent = "0";
    startBtn.disabled = false;
    startBtn.textContent = "Iniciar Corrida";

    questionModal.classList.remove('active');
    gameOverScreen.classList.remove('active');
}

// ---------- FORMATAR TEMPO ----------
function formatarTempo(segundos) {
    const mins = Math.floor(segundos / 60);
    const secs = Math.floor(segundos % 60);
    return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
}

// Inicializar
window.addEventListener('load', () => {
    player.style.left = "50px";
});