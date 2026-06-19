<?php
// index.php – Tamil Homepage
?>
<!DOCTYPE html>
<html lang="ta">
<head>
    <meta charset="UTF-8">
    <title>தேசிய வேளாண் சந்தை (e-NAM)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ================= TOP BAR ================= -->
<div class="top-bar">
    <div>
        📞 உதவி எண் : 1800-270-0224
    </div>
    <div>
        <a href="#">உள்நுழைவு</a>
        <a href="#" class="btn">பதிவு</a>
    </div>
</div>

<!-- ================= HEADER ================= -->
<header>
    <div class="logo-area">
        <img src="images/logo.png" alt="logo">
        <div>
           <CENTER> <h1>தேசிய வேளாண் சந்தை (e-NAM)</h1> </CENTER>
            <CENTER><p>வேளாண்மை & விவசாயிகள் நல அமைச்சகம்</p></CENTER>
        </div>
    </div>
</header>

<!-- ================= NAVIGATION ================= -->
<nav>
    <ul>
        <li><a href="#">முகப்பு</a></li>
        <li><a href="#">e-NAM பற்றி</a></li>
        <li><a href="#">மண்டிகள்</a></li>
        <li><a href="#">பங்குதாரர்கள்</a></li>
        <li><a href="#">டாஷ்போர்டு</a></li>
        <li><a href="#">தொடர்பு</a></li>
    </ul>
</nav>

<!-- ================= SLIDER ================= -->
<section class="slider">
	<img class="slide active" src="images/slide1.jpg">
    <!-- <img class="slide" src="images/slide2.jpg">
	 <img class="slide" src="images/slide3.jpg">
	  <img class="slide" src="images/slide4.jpg"> -->
    <!-- <img src="https://images.unsplash.com/photo-1598514983041-9dbda6fa8b36" class="slide active">
    <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6" class="slide">
    <img src="https://images.unsplash.com/photo-1523741543316-beb7fc7023d8" class="slide"> -->
	
</section>
<section class="login-section">
<h2>🔐 உள்நுழைவு / பதிவு</h2>

<div style="display:flex; justify-content:center; gap:40px; flex-wrap:wrap;">

    <div style="background:white; padding:20px; width:250px;">
        <h3>👨‍🌾 விவசாயி</h3>
        <a href="farmer/register.php">📝 பதிவு</a><br><br>
        <a href="farmer/login.php">🔑 உள்நுழைவு</a>
    </div>

    <div style="background:white; padding:20px; width:250px;">
        <h3>👨‍💼 வியாபாரி</h3>
        <a href="trader/register.php">📝 பதிவு</a><br><br>
        <a href="trader/login.php">🔑 உள்நுழைவு</a>
    </div>

    <div style="background:white; padding:20px; width:250px;">
        <h3>🛡️ நிர்வாகி</h3>
        <a href="admin/login.php">🔐 Admin Login</a><br><br>
        <a href="admin/approve.php">✅ பயனர் அனுமதி</a>
    </div>

</div>

<p style="margin-top:20px; color:red;">
⚠️ பதிவு செய்த பின், நிர்வாகி அனுமதி பெற்ற பிறகே உள்நுழைய முடியும்
</p>

</section>
<!-- ================= ANNOUNCEMENT ================= -->
<section class="announcement">
    <h2>📢 முக்கிய அறிவிப்புகள்</h2>
    <marquee>
        e-NAM விவசாயி பதிவு திறக்கப்பட்டுள்ளது | புதிய மண்டிகள் இணைக்கப்பட்டுள்ளன | மொபைல் ஆப் வெளியிடப்பட்டது
    </marquee>
</section>

<!-- ================= FEATURES ================= -->
<section class="features">

    <div class="card">
        <i class="fa-solid fa-seedling"></i>
        <h3>விவசாயிகள்</h3>
        <p>நியாயமான விலை & வெளிப்படையான வாணிபம்</p>
    </div>

    <div class="card">
        <i class="fa-solid fa-warehouse"></i>
        <h3>மண்டிகள்</h3>
        <p>மின்னணு வணிக தளம்</p>
    </div>

    <div class="card">
        <i class="fa-solid fa-chart-line"></i>
        <h3>விலை தகவல்</h3>
        <p>நேரடி சந்தை விலை விவரங்கள்</p>
    </div>

    <div class="card">
        <i class="fa-solid fa-handshake"></i>
        <h3>வியாபாரிகள்</h3>
        <p>ஆன்லைன் ஏலம் & கட்டண வசதி</p>
    </div>

</section>

<!-- ================= ABOUT ================= -->
<section class="about">
    <h2>e-NAM பற்றி</h2>
    <p>
        தேசிய வேளாண் சந்தை (e-NAM) என்பது இந்தியா முழுவதும்
        வேளாண் பொருட்களுக்கு ஒருங்கிணைந்த ஆன்லைன் சந்தையை
        உருவாக்கும் ஒரு மின்னணு தளம் ஆகும்.
    </p>
</section>

<!-- ================= FOOTER ================= -->
<footer>
    <div>
        <h4>இந்திய அரசு</h4>
        <p>வேளாண்மை & விவசாயிகள் நல அமைச்சகம்</p>
    </div>
    <div>
        <p>© 2026 e-NAM</p>
        <p>அனைத்து உரிமைகளும் பாதுகாக்கப்பட்டவை</p>
    </div>
</footer>

<script src="script.js"></script>
<!-- ================= CHATBOT ================= -->

<style>
#chatIcon {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #1f5c2c;
    color: white;
    padding: 15px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 22px;
}

#chatBox {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 320px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    display: none;
    overflow: hidden;
}

#chatHeader {
    background: #1f5c2c;
    color: white;
    padding: 10px;
    font-weight: bold;
}

#chatMessages {
    height: 250px;
    overflow-y: auto;
    padding: 10px;
    font-size: 14px;
}

#chatInput {
    display: flex;
}

#chatInput input {
    flex: 1;
    border: none;
    padding: 8px;
    border-top: 1px solid #ddd;
}

#chatInput button {
    background: #1f5c2c;
    color: white;
    border: none;
    padding: 8px 12px;
}
</style>

<div id="chatIcon">💬</div>

<div id="chatBox">
    <div id="chatHeader">🌾 Farmer Help Bot</div>
    <div id="chatMessages"></div>
    <div id="chatInput">
        <input type="text" id="userInput" placeholder="உங்கள் கேள்வி...">
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

<script>
document.getElementById("chatIcon").onclick = function(){
    let box = document.getElementById("chatBox");
    box.style.display = box.style.display === "block" ? "none" : "block";
};

function sendMessage(){
    let input = document.getElementById("userInput");
    let message = input.value.trim();
    if(message === "") return;

    let chat = document.getElementById("chatMessages");

    chat.innerHTML += "<div><b>நீங்கள்:</b> " + message + "</div>";

    let response = getBotReply(message);

    chat.innerHTML += "<div style='color:green;'><b>Bot:</b> " + response + "</div><hr>";

    input.value = "";
    chat.scrollTop = chat.scrollHeight;
}

function getBotReply(msg){
    msg = msg.toLowerCase();

    if(msg.includes("பதிவு")){
        return "விவசாயி பதிவு செய்ய farmer/register.php செல்லவும்.";
    }
    else if(msg.includes("பொருள்")){
        return "உள்நுழைந்த பின் Add Product பகுதியில் பொருள் சேர்க்கலாம்.";
    }
    else if(msg.includes("விலை")){
        return "உங்கள் பயிர் தரம் மற்றும் சந்தை நிலையை வைத்து விலை நிர்ணயிக்கலாம்.";
    }
    else if(msg.includes("order")){
        return "My Orders பகுதியில் உங்கள் ஆர்டர் நிலையை பார்க்கலாம்.";
    }
    else if(msg.includes("admin")){
        return "பதிவு செய்த பின் Admin அனுமதி தேவைப்படும்.";
    }
    else{
        return "தயவு செய்து விவசாயம் தொடர்பான கேள்வி கேளுங்கள் 🌾";
    }
}
</script>

</body>
</html>
