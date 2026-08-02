<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Skin Tone</title>

<style>
body{
    font-family:Poppins, sans-serif;
    background: linear-gradient(135deg, #E8DFC8, #F2E6CC, #E6D8B5);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:20px;
    width:420px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.row{
    display:flex;
    gap:10px;
    margin-top:10px;
}

.option{
    flex:1;
    padding:12px;
    border-radius:12px;
    background:#eee;
    cursor:pointer;
    font-weight:600;
}

.option:hover{
    background:#C9A14A;
    color:#fff;
}

.selected{
    background:#C9A14A;
    color:#fff;
}

video{
    width:100%;
    display:none;
    margin-top:10px;
    border-radius:10px;
}

#file{
    display:none;
    margin-top:10px;
}

.btn{
    margin-top:15px;
    padding:12px;
    width:100%;
    background:#C9A14A;
    color:#fff;
    border:none;
    border-radius:10px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="card">
<h2>Select Options</h2>

<form method="post" action="skin_tone_results.php" enctype="multipart/form-data" onsubmit="return validateForm()">

<!-- CATEGORY -->
<div class="row" id="catRow">
    <div class="option" onclick="selectCategory('men',this)">👨 Men</div>
    <div class="option" onclick="selectCategory('women',this)">👩 Women</div>
    <div class="option" onclick="selectCategory('children',this)">👶 Child</div>
</div>

<input type="hidden" name="category" id="category">

<br>

<!-- MODE -->
<div class="row" id="modeRow">
    <div class="option" onclick="selectMode('camera',this)">📷 Camera</div>
    <div class="option" onclick="selectMode('upload',this)">🖼 Upload</div>
</div>

<input type="hidden" name="mode" id="mode">

<!-- CAMERA -->
<video id="video" autoplay></video>
<canvas id="canvas" style="display:none;"></canvas>

<!-- FILE -->
<input type="file" name="image" id="file">

<input type="hidden" name="tone" id="tone">

<button class="btn">Continue</button>

</form>
</div>

<script>
let started = false;

// CATEGORY SELECT
function selectCategory(val,el){
    document.getElementById("category").value = val;

    let options = document.querySelectorAll("#catRow .option");
    options.forEach(o => o.classList.remove("selected"));

    el.classList.add("selected");
}

// MODE SELECT
function selectMode(val,el){
    document.getElementById("mode").value = val;

    let options = document.querySelectorAll("#modeRow .option");
    options.forEach(o => o.classList.remove("selected"));

    el.classList.add("selected");

    if(val === "camera"){
        startCamera();
    } else {
        document.getElementById("file").style.display = "block";
    }
}

// START CAMERA
function startCamera(){
    if(started) return;

    let video = document.getElementById("video");
    video.style.display = "block";

    navigator.mediaDevices.getUserMedia({video:true})
    .then(stream=>{
        video.srcObject = stream;
        started = true;

        // detect after 2 seconds
        setTimeout(capture, 2000);
    })
    .catch(()=>{
        alert("Camera not allowed");
    });
}

// DETECT SKIN TONE
function capture(){
    let video = document.getElementById("video");

    if(video.videoWidth === 0){
        setTimeout(capture, 500);
        return;
    }

    let canvas = document.getElementById("canvas");
    let ctx = canvas.getContext("2d");

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    ctx.drawImage(video,0,0);

    let data = ctx.getImageData(0,0,canvas.width,canvas.height).data;

    let total = 0, count = 0;

    for(let i=0;i<data.length;i+=4){
        total += (data[i]+data[i+1]+data[i+2])/3;
        count++;
    }

    let avg = total / count;
    let tone = "medium";

    if(avg>200) tone="fair";
    else if(avg>170) tone="light";
    else if(avg>140) tone="medium";
    else if(avg>110) tone="brown";
    else tone="dark";

    document.getElementById("tone").value = tone;

    // POPUP
    alert("Your skin tone is: " + tone.toUpperCase());
}

// VALIDATION
function validateForm(){
    let cat = document.getElementById("category").value;
    let mode = document.getElementById("mode").value;

    if(!cat || !mode){
        alert("Please select all options");
        return false;
    }

    if(mode === "camera" && document.getElementById("tone").value === ""){
        alert("Wait for detection...");
        return false;
    }

    return true;
}
</script>

</body>
</html>