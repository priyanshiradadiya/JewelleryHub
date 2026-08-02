<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: login.php"); exit;
}
$cname = htmlspecialchars($_SESSION['cname'] ?? 'Player');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
<title>💎 Snake Game</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
html,body{
    width:100%;height:100vh;overflow:hidden;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#1a0010,#3d0030,#1a0010);
    display:flex;flex-direction:column;
    align-items:center;justify-content:center;
}

/* Top bar */
.topbar{
    width:100%;display:flex;align-items:center;justify-content:space-between;
    padding:6px 20px;flex-shrink:0;
    background:rgba(255,255,255,0.05);
    border-bottom:1px solid rgba(255,215,0,0.15);
}
.topbar .logo{color:#ffd700;font-size:16px;font-weight:700;}
.topbar a{color:#ffb3cc;font-size:12px;text-decoration:none;}

/* Main layout */
.main{
    flex:1;display:flex;align-items:center;justify-content:center;
    gap:20px;padding:8px;width:100%;overflow:hidden;
}

/* Left stats */
.side-stats{display:flex;flex-direction:column;gap:8px;flex-shrink:0;}
.stat-box{
    background:rgba(255,255,255,0.07);
    border:1px solid rgba(255,215,0,0.2);
    border-radius:12px;padding:8px 14px;text-align:center;min-width:80px;
}
.stat-box .lbl{font-size:9px;color:#ffb3cc;text-transform:uppercase;letter-spacing:1px;}
.stat-box .val{font-size:20px;font-weight:800;color:#ffd700;}

/* Canvas */
.canvas-wrap{
    position:relative;border-radius:14px;overflow:hidden;
    border:2px solid rgba(255,215,0,0.3);
    box-shadow:0 0 40px rgba(255,215,0,0.15);flex-shrink:0;
}
canvas{display:block;background:#0d0d0d;}

/* Overlay */
.overlay{
    position:absolute;inset:0;background:rgba(0,0,0,0.82);
    display:flex;flex-direction:column;
    align-items:center;justify-content:center;border-radius:12px;
}
.overlay h2{color:#ffd700;font-size:22px;margin-bottom:6px;}
.overlay p{color:#ffb3cc;font-size:12px;margin-bottom:14px;text-align:center;padding:0 16px;}
.overlay .big{font-size:40px;font-weight:800;color:#ffd700;}
.overlay .lbl2{font-size:11px;color:#aaa;margin-bottom:10px;}
.btn-play{
    padding:10px 28px;border:none;border-radius:24px;
    background:linear-gradient(135deg,#e40046,#ff6b9d);
    color:#fff;font-size:14px;font-weight:700;cursor:pointer;
    font-family:'Poppins',sans-serif;
    box-shadow:0 4px 16px rgba(228,0,70,0.4);
}
.btn-play:hover{opacity:0.9;}

/* Arrow pad */
.arrow-pad{
    display:grid;
    grid-template-columns:52px 52px 52px;
    grid-template-rows:52px 52px 52px;
    gap:5px;flex-shrink:0;
}
.arr{
    width:52px;height:52px;border-radius:12px;border:none;
    background:rgba(255,255,255,0.1);color:#fff;font-size:22px;
    cursor:pointer;display:flex;align-items:center;justify-content:center;
    border:1px solid rgba(255,255,255,0.15);transition:.15s;
    -webkit-tap-highlight-color:transparent;
}
.arr:active{background:rgba(228,0,70,0.5);transform:scale(0.92);}
.arr.center{background:rgba(255,215,0,0.15);border-color:rgba(255,215,0,0.3);font-size:14px;color:#ffd700;}

/* Bottom line */
.bottom-line{
    flex-shrink:0;padding:5px 10px;
    color:#ffd700;font-size:16px;font-weight:700;
    text-align:center;letter-spacing:0.3px;
}
</style>
</head>
<body>

<div class="topbar">
    <div class="logo">💎 Jewellery Snake</div>
    <span style="color:#ffb3cc;font-size:12px;">Hi, <?php echo $cname; ?>!</span>
    <a href="home.php">← Home</a>
</div>

<div class="main">

    <!-- Left stats -->
    <div class="side-stats">
        <div class="stat-box"><div class="lbl">Score</div><div class="val" id="score">0</div></div>
        <div class="stat-box"><div class="lbl">Total</div><div class="val" id="total">0</div></div>
        <div class="stat-box"><div class="lbl">Level</div><div class="val" id="level">1</div></div>
        <div class="stat-box"><div class="lbl">Gems</div><div class="val" id="gems">0</div></div>
        <div class="stat-box"><div class="lbl">Best</div><div class="val" id="best">0</div></div>
    </div>

    <!-- Canvas -->
    <div class="canvas-wrap" id="canvasWrap">
        <canvas id="c"></canvas>

        <!-- Start overlay -->
        <div class="overlay" id="startOv">
            <div style="font-size:44px;margin-bottom:8px;">🐍</div>
            <h2>💎 Jewellery Snake</h2>
            <p>Use arrow keys or buttons to move.<br>Collect gems to grow!</p>
            <button class="btn-play" onclick="startGame()">▶ Start</button>
        </div>

        <!-- Game over overlay -->
        <div class="overlay" id="overOv" style="display:none;">
            <div style="font-size:40px;margin-bottom:6px;">💀</div>
            <h2 style="color:#ff6b9d;">Game Over!</h2>
            <div class="big" id="finalScore">0</div>
            <div class="lbl2">Your Score</div>
            <div id="couponArea" style="margin-bottom:10px;"></div>
            <button class="btn-play" onclick="startGame()">🔄 Play Again</button>
        </div>
    </div>

    <!-- Arrow pad -->
    <div class="arrow-pad">
        <div></div>
        <button class="arr" onclick="setDir(0,-1)">▲</button>
        <div></div>
        <button class="arr" onclick="setDir(-1,0)">◀</button>
        <button class="arr center" onclick="togglePause()">⏸</button>
        <button class="arr" onclick="setDir(1,0)">▶</button>
        <div></div>
        <button class="arr" onclick="setDir(0,1)">▼</button>
        <div></div>
    </div>

</div>

<!-- Bottom line -->
<div class="bottom-line">🎁 Score 1000 and get 10% discount coupon</div>

<script>
const canvas = document.getElementById('c');
const ctx    = canvas.getContext('2d');

function sizeCanvas(){
    const wrap  = document.getElementById('canvasWrap');
    const avail = Math.min(window.innerHeight - 130, window.innerWidth - 260);
    const size  = Math.max(200, Math.min(420, avail));
    canvas.width = canvas.height = size;
    wrap.style.width = wrap.style.height = size + 'px';
}
sizeCanvas();
window.addEventListener('resize', () => { sizeCanvas(); if(running) drawFrame(); });

const FOODS = [
    {e:'💎', color:'#ffd700', pts:10},
    {e:'💍', color:'#ff6b9d', pts:20},
    {e:'👑', color:'#00d4ff', pts:30},
];

let snake, dir, nextDir, food, score, totalScore, gems, level, speed, loop, paused, running;
let best         = parseInt(localStorage.getItem('snakeBest2')  || '0');
let allTimeTotal = parseInt(localStorage.getItem('snakeTotal')  || '0');
document.getElementById('best').textContent  = best;
document.getElementById('total').textContent = allTimeTotal;

const CELL = () => Math.floor(canvas.width / 20);
const COLS = () => Math.floor(canvas.width  / CELL());
const ROWS = () => Math.floor(canvas.height / CELL());

function startGame(){
    document.getElementById('startOv').style.display = 'none';
    document.getElementById('overOv').style.display  = 'none';
    const cx = Math.floor(COLS()/2), cy = Math.floor(ROWS()/2);
    snake = [{x:cx,y:cy},{x:cx-1,y:cy},{x:cx-2,y:cy}];
    dir = nextDir = {x:1,y:0};
    score = totalScore = gems = 0; level = 1; speed = 150; paused = false; running = true;
    updateUI(); spawnFood();
    clearInterval(loop);
    loop = setInterval(tick, speed);
}

function setDir(dx, dy){
    if(dir.x===-dx && dir.y===-dy) return;
    nextDir = {x:dx, y:dy};
}

function togglePause(){
    if(!running) return;
    paused = !paused;
    paused ? clearInterval(loop) : (loop = setInterval(tick, speed));
}

function spawnFood(){
    let pos;
    do { pos = {x:Math.floor(Math.random()*COLS()), y:Math.floor(Math.random()*ROWS())}; }
    while(snake.some(s=>s.x===pos.x&&s.y===pos.y));
    food = {...pos, ...FOODS[Math.floor(Math.random()*FOODS.length)]};
}

function tick(){
    dir = {...nextDir};
    const head = {x:snake[0].x+dir.x, y:snake[0].y+dir.y};
    if(head.x<0||head.x>=COLS()||head.y<0||head.y>=ROWS()){ gameOver(); return; }
    if(snake.some(s=>s.x===head.x&&s.y===head.y)){ gameOver(); return; }
    snake.unshift(head);
    if(head.x===food.x && head.y===food.y){
        score += food.pts * level;
        totalScore += food.pts * level;
        gems++;
        if(gems % 5 === 0){
            level++;
            speed = Math.max(60, speed - 18);
            clearInterval(loop);
            loop = setInterval(tick, speed);
        }
        spawnFood();
    } else { snake.pop(); }
    updateUI(); drawFrame();
}

function drawFrame(){
    const cell = CELL(), W = canvas.width, H = canvas.height;
    ctx.fillStyle = '#0d0d0d';
    ctx.fillRect(0,0,W,H);
    // Grid
    ctx.strokeStyle = 'rgba(255,255,255,0.03)'; ctx.lineWidth = 0.5;
    for(let x=0;x<=COLS();x++){ctx.beginPath();ctx.moveTo(x*cell,0);ctx.lineTo(x*cell,H);ctx.stroke();}
    for(let y=0;y<=ROWS();y++){ctx.beginPath();ctx.moveTo(0,y*cell);ctx.lineTo(W,y*cell);ctx.stroke();}
    // Snake
    snake.forEach((seg,i)=>{
        const ratio = 1-(i/snake.length)*0.55;
        ctx.fillStyle = i===0 ? '#e40046' : `rgba(228,0,70,${ratio})`;
        const pad = i===0 ? 1 : 2;
        ctx.beginPath();
        ctx.roundRect(seg.x*cell+pad, seg.y*cell+pad, cell-pad*2, cell-pad*2, 5);
        ctx.fill();
        if(i===0){
            const ex = dir.x===1?cell*0.7:dir.x===-1?cell*0.2:cell*0.45;
            const ey = dir.y===1?cell*0.7:dir.y===-1?cell*0.2:cell*0.45;
            ctx.fillStyle='#fff'; ctx.beginPath(); ctx.arc(seg.x*cell+ex,seg.y*cell+ey,cell*0.13,0,Math.PI*2); ctx.fill();
            ctx.fillStyle='#000'; ctx.beginPath(); ctx.arc(seg.x*cell+ex,seg.y*cell+ey,cell*0.06,0,Math.PI*2); ctx.fill();
        }
    });
    // Food
    ctx.shadowColor=food.color; ctx.shadowBlur=14;
    ctx.font=`${cell-4}px serif`; ctx.textAlign='center'; ctx.textBaseline='middle';
    ctx.fillText(food.e, food.x*cell+cell/2, food.y*cell+cell/2);
    ctx.shadowBlur=0;
    // Pause
    if(paused){
        ctx.fillStyle='rgba(0,0,0,0.5)'; ctx.fillRect(0,0,W,H);
        ctx.fillStyle='#ffd700'; ctx.font='bold 18px Poppins';
        ctx.textAlign='center'; ctx.textBaseline='middle';
        ctx.fillText('⏸ PAUSED',W/2,H/2);
    }
}

function updateUI(){
    document.getElementById('score').textContent = score;
    document.getElementById('total').textContent = allTimeTotal + totalScore;
    document.getElementById('level').textContent = level;
    document.getElementById('gems').textContent  = gems;
    document.getElementById('best').textContent  = Math.max(best, score);
}

function gameOver(){
    clearInterval(loop); running = false;
    if(score > best){ best = score; localStorage.setItem('snakeBest2', best); }
    allTimeTotal += totalScore;
    localStorage.setItem('snakeTotal', allTimeTotal);
    document.getElementById('finalScore').textContent = score;
    let couponHtml = '';
    if(allTimeTotal >= 1000){
        couponHtml = `<div style="background:linear-gradient(135deg,#ffd700,#f0a500);color:#fff;border-radius:12px;padding:10px 16px;font-size:13px;font-weight:700;text-align:center;">
            🎉 You earned 10% OFF!<br>
            <span style="font-size:20px;letter-spacing:3px;background:rgba(255,255,255,0.3);border-radius:6px;padding:3px 10px;display:inline-block;margin-top:4px;">SNAKE10</span>
        </div>`;
    } else {
        const need = 1000 - allTimeTotal;
        couponHtml = `<div style="color:#ffb3cc;font-size:12px;text-align:center;">Score <b style="color:#ffd700;">${need} more</b> to earn 10% OFF coupon!</div>`;
    }
    document.getElementById('couponArea').innerHTML = couponHtml;
    document.getElementById('overOv').style.display = 'flex';
    updateUI();
}

document.addEventListener('keydown', e=>{
    if(['ArrowUp','ArrowDown','ArrowLeft','ArrowRight',' '].includes(e.key)) e.preventDefault();
    if(e.key==='ArrowUp')    setDir(0,-1);
    if(e.key==='ArrowDown')  setDir(0,1);
    if(e.key==='ArrowLeft')  setDir(-1,0);
    if(e.key==='ArrowRight') setDir(1,0);
    if(e.key===' ')          togglePause();
});

// Touch swipe
let tx=0,ty=0;
canvas.addEventListener('touchstart',e=>{tx=e.touches[0].clientX;ty=e.touches[0].clientY;},{passive:true});
canvas.addEventListener('touchend',e=>{
    const dx=e.changedTouches[0].clientX-tx, dy=e.changedTouches[0].clientY-ty;
    if(Math.abs(dx)>Math.abs(dy)) setDir(dx>0?1:-1,0);
    else setDir(0,dy>0?1:-1);
},{passive:true});

ctx.fillStyle='#0d0d0d'; ctx.fillRect(0,0,canvas.width,canvas.height);
</script>
</body>
</html>
