const questionBox = document.getElementById("questionBox");
const resetBtn = document.getElementById("resetBtn");
const startBtn = document.getElementById("startBtn");
const player = document.getElementById("player");

// Lista de perguntas dinâmicas (10 perguntas futuristas)
const perguntas = [
    { 
        ponto: 120, 
        pergunta: "Durante um congestionamento no Setor Neo-Paulista, dois sistemas de desvio preveem rotas alternativas. A Rota A tem 62% de chance de manter o fluxo estável, enquanto a Rota B tem 45% de chance de liberar uma brecha temporal que acelera o trajeto. Qual opção oferece maior probabilidade de chegada mais rápida?",
        op1: "Rota A — 62% fluxo estável",
        op2: "Rota B — 45% brecha temporal",
        respostaCerta: 1
    },

    { 
        ponto: 220, 
        pergunta: "O Metrô Quântico anuncia duas possibilidades para o próximo salto: a Linha Prisma tem 48% de chance de falhar no salto, enquanto a Linha Horizonte tem 35% de risco de atraso. Qual alternativa tem maior probabilidade de chegar no destino mais cedo?",
        op1: "Linha Prisma — 48% de falha",
        op2: "Linha Horizonte — 35% de atraso",
        respostaCerta: 2
    },

    { 
        ponto: 320, 
        pergunta: "Na região da Vila Madalena Holográfica, dois corredores antigravitacionais estão operando. O Corredor Leste tem 72% de chance de manter a velocidade máxima, enquanto o Corredor Oeste tem apenas 59%, mas com menor interferência magnética. Qual é estatisticamente o mais vantajoso?",
        op1: "Corredor Leste — 72% velocidade máxima",
        op2: "Corredor Oeste — 59% e menor interferência",
        respostaCerta: 1
    },

    { 
        ponto: 420, 
        pergunta: "Drones de transporte disputam prioridade aérea. O Drone Helix-X possui 68% de chance de manter estabilidade, enquanto o Drone AeroFlux tem 74% de chance de evitar zonas turbulentas. Qual oferece maior probabilidade de completar o percurso sem atrasos?",
        op1: "Helix-X — 68% estabilidade",
        op2: "AeroFlux — 74% sem turbulência",
        respostaCerta: 2
    },

    { 
        ponto: 520, 
        pergunta: "A Marginal Tech apresenta dois níveis de pista inteligente: a Pista Alfa tem 57% de chance de ativar aceleração assistida, enquanto a Pista Beta tem 61% de chance de reduzir o tráfego. Qual opção tende a resultar em deslocamento mais rápido?",
        op1: "Pista Alfa — 57% aceleração",
        op2: "Pista Beta — 61% redução de tráfego",
        respostaCerta: 2
    },

    { 
        ponto: 620, 
        pergunta: "Portais de teletransporte abrem no Centro Expandido. O Portal Cobalto estabiliza 70% das vezes, enquanto o Portal Rubi abre com maior potência, porém apenas 52% das ativações são totalmente seguras. Qual portal é mais confiável para chegar mais rápido sem falhas?",
        op1: "Cobalto — 70% estável",
        op2: "Rubi — 52% seguro",
        respostaCerta: 1
    },

    { 
        ponto: 720, 
        pergunta: "Dois hiperloops estão operando ao mesmo tempo. O Hyperloop Alpha tem 64% de chance de atingir velocidade máxima, e o Hyperloop Vortex tem 58% de chance de evitar paradas técnicas. Qual estatisticamente garante maior rapidez média?",
        op1: "Alpha — 64% velocidade máxima",
        op2: "Vortex — 58% sem paradas",
        respostaCerta: 1
    },

    { 
        ponto: 820, 
        pergunta: "No Setor Mooca Sintética, dois túneis magnéticos estão abertos. O Túnel Orion tem 47% de chance de estar completamente livre, enquanto o Túnel Solaris tem 42%, porém com menor risco de colapso magnético. Qual tem a probabilidade superior de ser a rota mais eficiente?",
        op1: "Túnel Orion — 47% livre",
        op2: "Túnel Solaris — 42% mas mais estável",
        respostaCerta: 1
    },

    { 
        ponto: 920, 
        pergunta: "Em meio à chuva ionizada, duas vias inteligentes ajustam suas condições. A Via Acqua tem 68% de chance de secagem automática eficaz; a Via Thunder possui 71% de chance de redirecionar descargas elétricas. Qual é mais segura e rápida sob probabilidade?",
        op1: "Via Acqua — 68% secagem",
        op2: "Via Thunder — 71% redirecionamento elétrico",
        respostaCerta: 2
    },

    { 
        ponto: 1020, 
        pergunta: "Para atingir o destino final, você deve escolher entre dois saltos gravitacionais. O Salto Omega tem 59% de chance de estabilidade, enquanto o Salto Chronos tem 64% de chance de sincronizar corretamente com o fluxo temporal. Qual opção oferece estatisticamente a rota mais rápida?",
        op1: "Salto Omega — 59% estável",
        op2: "Salto Chronos — 64% sincronizado",
        respostaCerta: 2
    }
];
    

let intervalo = null;
let perguntaMostrada = false;
let perguntaAtual = 0;
let posX = 0;

// ---------- BOTÃO INICIAR ----------
startBtn.addEventListener("click", () => {
    posX = 0;
    perguntaAtual = 0;
    perguntaMostrada = false;
    questionBox.style.display = "none";
    moverPersonagem();
});

// ---------- BOTÃO RESET ----------
resetBtn.addEventListener("click", resetPlayer);

// ---------- CARREGAR PERGUNTA ----------
function carregarPergunta() {
    const p = perguntas[perguntaAtual];

    document.getElementById("tituloPergunta").innerText = "Pergunta " + (perguntaAtual + 1);
    document.getElementById("textoPergunta").innerText = p.pergunta;

    const btn1 = document.getElementById("btn1");
    const btn2 = document.getElementById("btn2");

    btn1.innerText = p.op1;
    btn2.innerText = p.op2;

    btn1.onclick = () => responder(1);
    btn2.onclick = () => responder(2);
}

// ---------- MOVIMENTO ----------
function moverPersonagem() {
    clearInterval(intervalo);

    intervalo = setInterval(() => {
        posX += 3;
        player.style.left = posX + "px";

        // Quando chegar no ponto, mostrar pergunta
        if (perguntaAtual < perguntas.length &&
            posX >= perguntas[perguntaAtual].ponto &&
            !perguntaMostrada) {

            perguntaMostrada = true;
            clearInterval(intervalo);

            carregarPergunta();
            questionBox.style.display = "block";
        }

    }, 50);
}

// ---------- RESET ----------
function resetPlayer() {
    clearInterval(intervalo);
    posX = 0;
    perguntaAtual = 0;
    perguntaMostrada = false;

    player.style.left = "0px";
    questionBox.style.display = "none";
}

// ---------- RESPONDER ----------
function responder(resposta) {
    if (resposta === perguntas[perguntaAtual].respostaCerta) {

        alert("Correto!");

        perguntaMostrada = false;
        perguntaAtual++;
        questionBox.style.display = "none";

        moverPersonagem();

    } else {
        alert("Errado!");
        questionBox.style.display = "none";
    }
}
