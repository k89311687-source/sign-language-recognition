<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Bridging Voices</title>

<!-- ✅ KEEPING YOUR CSS EXACTLY SAME -->
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
font-family:'Inter',sans-serif;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#0f172a;
}

/* MAIN */
.main-wrapper{
display:flex;
width:1200px;
height:92vh;
gap:20px;
}

/* GIF CENTER */
.gif-center{
text-align:center;
margin-bottom:12px;
}

.gif-center img{
max-width:200px;   /* 🔥 slightly bigger */
display:block;
margin:auto;
border-radius:12px;
}

/* TEXT + AUDIO IN ONE LINE */
.text-audio-row{
display:flex;
justify-content:space-between;
align-items:center;
gap:12px;
font-size:17px;   /* 🔥 bigger text */
}

.text-audio-row span{
flex:1;
}
/* BUTTON STYLE */
.audio-btn{
padding:8px 14px;
font-size:14px;

background:linear-gradient(135deg,#60a5fa,#3b82f6);
color:white;

border:none;
border-radius:10px;
cursor:pointer;
}

/* CHAT WINDOW */
.chat-container{
flex:1;
border-radius:25px;
background:linear-gradient(135deg,#bde0fe,#87ceeb);
box-shadow:0 30px 80px rgba(0,0,0,0.6);
display:flex;
flex-direction:column;
overflow:hidden;
}

/* HEADER */
.chat-header{
padding:20px 30px;
background:linear-gradient(90deg,#1e3a8a,#1e40af);
display:flex;
justify-content:space-between;
align-items:center;
color:white;
}

.brand{
font-size:34px;
font-weight:800;
}

/* BUTTONS */
.header-actions{
display:flex;
gap:12px;
}

.header-actions button,
.header-actions a{
background:rgba(255,255,255,0.15);
color:white;
border:none;
padding:12px 20px;
border-radius:12px;
font-size:16px;
font-weight:600;
cursor:pointer;
}

/* CHAT AREA FIX */
.chat-box{
flex:1;
padding:28px;
overflow-y:auto;

background-image: url('signs/chat-bg.png');
background-size: cover;
background-position: center;
background-repeat: no-repeat;
}

/* MESSAGE */
.message{
display:flex;
width:100%;
margin-bottom:18px;
}

/* BUBBLE */
/* COMMON */
/* PREVENT FULL WIDTH */
.bubble{
max-width:50%;
width:50%;              /* 🔥 force half width */

padding:20px;
border-radius:18px;

font-size:18px;
line-height:1.6;
}

/* USER TAIL (RIGHT) */
/* USER */
.message.user .bubble::after{
content:"";
position:absolute;
right:-6px;
bottom:10px;

border-width:6px;
border-style:solid;
border-color:transparent transparent transparent #2563eb;
}

/* BOT */
.message.bot .bubble::after{
content:"";
position:absolute;
left:-6px;
bottom:10px;

border-width:6px;
border-style:solid;
border-color:transparent rgba(255,255,255,0.2) transparent transparent;
}

/* USER */
.message.user{
justify-content:flex-end;
}

/* BOT → LEFT */
.message.bot{
justify-content:flex-start;
}

.message.user .bubble{
margin-left:auto;
}

.message.bot .bubble{
margin-right:auto;
}


.user .bubble{
background: linear-gradient(135deg, #1e3a8a, #3b82f6, #60a5fa);
/* dark → medium → light blue */

color: white;

border-radius:16px 16px 4px 16px;

box-shadow: 0 8px 20px rgba(59,130,246,0.4);

font-weight:500;
}


.bot .bubble{
background: rgba(255,255,255,0.15);
backdrop-filter: blur(10px);

color:white;

border-radius:16px 16px 16px 4px;
border:1px solid rgba(255,255,255,0.2);
}

/* AUDIO BUTTON */
.audio-btn{
display:block;
margin:10px auto;
padding:8px 14px;
background:#1e40af;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

/* INPUT */
.chat-input{
display:flex;
gap:10px;
padding:15px;

background: rgba(255,255,255,0.15);
backdrop-filter: blur(15px);
-webkit-backdrop-filter: blur(15px);

border-top: 1px solid rgba(255,255,255,0.2);
}

.chat-input input{
flex:1;
padding:16px;

border-radius:14px;
border:1px solid rgba(0,0,0,0.2);

/* FIXED COLORS */
background: rgba(255,255,255,0.9);
color: #111827;   /* 🔥 DARK TEXT */

font-size:16px;
outline:none;
}

.chat-input input::placeholder{
color: #6b7280;   /* soft grey */
}

.user-bubble{
margin-left:auto !important;
}

.bot-bubble{
margin-right:auto !important;
}

/* BUTTONS */
.send-btn{
min-width:110px;   /* 🔥 wider */
padding:14px 20px;

background: linear-gradient(135deg,#60a5fa,#3b82f6);
color:white;

border:none;
border-radius:12px;

font-size:16px;
font-weight:600;

box-shadow:0 6px 15px rgba(59,130,246,0.4);
}
.mic-btn{
min-width:70px;   /* 🔥 wider */
padding:14px;

background: linear-gradient(135deg,#60a5fa,#3b82f6);
color:white;

border:none;
border-radius:12px;

font-size:18px;
}
/* CAMERA */
/* CAMERA */
.camera-panel{
width:0;
height:100%;
display:none;
background:black;
justify-content:center;
align-items:center;
overflow:hidden;
}

.camera-panel.active{
width:50%;
opacity:1;
}

.chat-container.shrink{
width:50%;
}

</style>

</head>

<body>

<div class="main-wrapper">

<div class="chat-container" id="chat-container">

<div class="chat-header">

<div class="brand">Bridging Voices</div>

<div class="header-actions">
<?php if(isset($_SESSION['role']) && strtolower($_SESSION['role'])=='admin'){ ?>
<button onclick="window.location.href='admin.php'">Admin Panel</button>
<?php } ?>
<button onclick="startSignDetection()">Sign-Text</button>
<button onclick="stopCamera()">Stop Camera</button>
<button onclick="clearChat()">Clear</button>
<button onclick="window.location.href='logout.php'">Logout</button>
</div>

</div>

<div class="chat-box" id="chat-box"></div>

<div class="chat-input">
<button class="mic-btn" onclick="startListening()">🎤</button>
<input type="text" id="message" placeholder="Type your message">
<button class="send-btn" onclick="sendMessage()">Send</button>
</div>

</div>

<div class="camera-panel" id="camera-panel">
    <img id="camera-feed" style="width:100%;height:100%;object-fit:contain;">
</div>
</div>

<script>

/* DEFAULT MESSAGE */
/* DEFAULT MESSAGE */
document.getElementById("chat-box").innerHTML = `
<div class="message bot">
<div class="bubble">Hello! Start chatting 👋</div>
</div>`;

/* SPEAK */
function speakText(text){
if(!text) return;
window.speechSynthesis.cancel();
let speech = new SpeechSynthesisUtterance(text);
window.speechSynthesis.speak(speech);
}

/* PREVENT DOUBLE CLICK */
let sending = false;

/* ✅ GLOBAL FUNCTION (IMPORTANT) */
function sendMessage(){

console.log("Send clicked"); // debug

if(sending) return;
sending = true;

let input = document.getElementById("message");
let msg = input.value.trim();

if(msg === ""){
sending = false;
return;
}

let chatBox = document.getElementById("chat-box");

/* ✅ USER MESSAGE */
chatBox.innerHTML += `
<div class="message user">
<div class="bubble">${msg}</div>
</div>
`;

chatBox.scrollTop = chatBox.scrollHeight;

input.value = "";

/* ✅ FETCH BOT RESPONSE */
fetch("chat_response.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:"message="+encodeURIComponent(msg)
})
.then(res => res.text())
.then(data => {

chatBox.innerHTML += data;

/* SPEAK */
let temp = document.createElement("div");
temp.innerHTML = data;

let bubble = temp.querySelector(".bot .bubble");
if(bubble){
speakText(bubble.innerText);
}

chatBox.scrollTop = chatBox.scrollHeight;

sending = false;
})
.catch(err=>{
console.error("Error:", err);
sending = false;
});
}

/* ENTER KEY */
document.getElementById("message").addEventListener("keydown",function(e){
if(e.key === "Enter"){
e.preventDefault();
sendMessage();
}
});

/* MIC */
function startListening(){
const rec = new(window.SpeechRecognition || window.webkitSpeechRecognition)();
rec.start();
rec.onresult = e => {
document.getElementById("message").value = e.results[0][0].transcript;
};
}

/* CLEAR */
function clearChat(){
document.getElementById("chat-box").innerHTML = "";
}

/* CAMERA */
function startSignDetection(){

console.log("Camera button clicked");

let camera = document.getElementById("camera-panel");
let chat = document.querySelector(".chat-container");
let camFeed = document.getElementById("camera-feed");

if(!camera || !camFeed){
    console.error("Camera elements missing");
    return;
}

/* SHOW PANEL */
camera.style.display = "flex";
camera.style.width = "50%";

chat.style.width = "50%";

/* FORCE RELOAD STREAM */
camFeed.src = "";
camFeed.src = "http://127.0.0.1:5000/video?cache=" + new Date().getTime();

/* START READING */
readGesture();
}


function stopCamera(){

let camFeed = document.getElementById("camera-feed");
let camera = document.getElementById("camera-panel");
let chat = document.querySelector(".chat-container");

/* STOP STREAM */
camFeed.src = "";

/* HIDE CAMERA */
camera.style.display = "none";
camera.style.width = "0";

/* RESTORE CHAT */
chat.style.width = "100%";
}

/* GESTURE LOOP */
let lastGesture = "";

function readGesture(){

fetch("get_gesture.php")
.then(res => res.text())
.then(word => {

word = word.trim();

if(word !== "" && word !== lastGesture){

lastGesture = word;

/* SHOW IN CHAT */
document.getElementById("chat-box").innerHTML += `
<div class="message bot">
<div class="bubble">${word}</div>
</div>`;

/* SPEAK */
speakText(word);

/* 🔥 STOP CAMERA FROM FRONTEND */
stopCamera();

return;
}

setTimeout(readGesture, 1000);

});
}

</script>

</body>
</html>