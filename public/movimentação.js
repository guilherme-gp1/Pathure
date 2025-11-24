const player = document.getElementById("player");
const startBtn = document.getElementById("startBtn");
const resetBtn = document.getElementById("resetBtn");

let posX = 0;
let speed = 50;     // 5px por segundo
let interval = null;
let started = false;

function startMoving() {
    if (started) return; // impede iniciar duas vezes
    started = true;

    interval = setInterval(() => {
        posX += speed;
        player.style.left = posX + "px";
    }, 1000);
}

function resetPlayer() {
    clearInterval(interval);
    started = false; // permite iniciar novamente
    posX = 0;
    player.style.left = "0px";
}

startBtn.addEventListener("click", startMoving);
resetBtn.addEventListener("click", resetPlayer);
