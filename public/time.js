let seconds = 0;
let timerInterval = null;

// Atualiza o cronômetro
function updateTimer() {
    seconds++;

    let min = Math.floor(seconds / 60);
    let sec = seconds % 60;

    min = min.toString().padStart(2, "0");
    sec = sec.toString().padStart(2, "0");

    document.getElementById("timeValue").innerText = `${min}:${sec}`;
}

// Iniciar o jogo (e o cronômetro)
document.getElementById("startBtn").addEventListener("click", function() {
    if (!timerInterval) {
        timerInterval = setInterval(updateTimer, 1000);
    }
});

document.getElementById("resetBtn").addEventListener("click", function() {
    clearInterval(timerInterval);
    timerInterval = null;

    seconds = 0;
    document.getElementById("timeValue").innerText = "00:00";
});