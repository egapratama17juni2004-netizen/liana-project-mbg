<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Badan Gizi Nasional</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
scroll-behavior:smooth;
}

body{
background:#f5f8fc;
color:#333;
}

/*================ NAVBAR ================*/

nav{
position:fixed;
top:0;
left:0;
width:100%;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 8%;
background:transparent;
transition:.4s;
z-index:999;
}

nav.active{
background:#0b2d63;
box-shadow:0 5px 15px rgba(0,0,0,.2);
}

.logo{
display:flex;
align-items:center;
gap:10px;
color:white;
font-size:22px;
font-weight:700;
}

.logo img{
width:55px;
}

nav ul{
display:flex;
list-style:none;
gap:35px;
}

nav ul li a{
text-decoration:none;
color:white;
font-weight:500;
transition:.3s;
}

nav ul li a:hover{
color:#ffd54f;
}

/*================ HERO ================*/

.hero{
height:100vh;
display:flex;
align-items:center;
justify-content:center;
padding:0 8%;
background:linear-gradient(rgba(0,30,80,.82),rgba(0,30,80,.82)),
url("https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=80");
background-size:cover;
background-position:center;
}

.hero-content{
display:grid;
grid-template-columns:1fr 1fr;
align-items:center;
gap:40px;
color:white;
}

.hero img{
width:320px;
display:block;
margin:auto;
animation:float 3s ease-in-out infinite;
}

@keyframes float{
0%{transform:translateY(0);}
50%{transform:translateY(-15px);}
100%{transform:translateY(0);}
}

.hero h1{
font-size:52px;
margin-bottom:15px;
}

.hero p{
font-size:18px;
line-height:1.8;
margin-bottom:30px;
}

.btn{
display:inline-block;
padding:14px 35px;
background:#ffc107;
color:#222;
text-decoration:none;
border-radius:40px;
font-weight:600;
transition:.3s;
}

.btn:hover{
transform:translateY(-5px);
background:white;
}

/*================ SECTION ================*/

section{
padding:90px 8%;
}

.title{
text-align:center;
font-size:38px;
color:#0b2d63;
margin-bottom:50px;
}

.about{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:50px;
align-items:center;
}

.about img{
width:100%;
border-radius:15px;
}

.about p{
line-height:1.9;
font-size:17px;
}

/*================ CARD ================*/

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:25px;
}

.card{
background:white;
padding:35px;
border-radius:15px;
text-align:center;
transition:.3s;
box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.card:hover{
transform:translateY(-10px);
}

.card h3{
margin:20px 0;
color:#0b2d63;
}

.card p{
color:#666;
}

/*================ STATS ================*/

.stats{
background:#0b2d63;
color:white;
}

.stat-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
text-align:center;
}

.stat h2{
font-size:48px;
color:#ffc107;
}

/*================ FOOTER ================*/

footer{
background:#082047;
color:white;
text-align:center;
padding:25px;
}

/*================ RESPONSIVE ================*/

@media(max-width:900px){

.hero-content,
.about{
grid-template-columns:1fr;
text-align:center;
}

.hero h1{
font-size:38px;
}

.hero img{
width:220px;
}

nav ul{
display:none;
}

}

</style>

</head>
<body>

<nav id="navbar">

<div class="logo">
<img src="https://www.bgn.go.id/BGN_LOGO.png">
<span>MBG</span>
</div>

<ul>

<li><a href="#">Beranda</a></li>
<li><a href="#tentang">Tentang</a></li>
<li><a href="#program">Program</a></li>
<li><a href="#statistik">Statistik</a></li>

</ul>

</nav>


<section class="hero">

<div class="hero-content">

<div>

<h1>Badan Gizi Nasional</h1>

<p>

Mewujudkan Generasi Indonesia yang Sehat,
Cerdas, dan Berkualitas melalui Program
Makan Bergizi Gratis serta edukasi pola
hidup sehat bagi seluruh masyarakat.

</p>

<a href="#tentang" class="btn">Pelajari Selengkapnya</a>

</div>

<div>

<img src="https://www.bgn.go.id/BGN_LOGO.png">

</div>

</div>

</section>


<section id="tentang">

<h2 class="title">Tentang MBG</h2>

<div class="about">

<img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80">

<div>

<p>

Program Makan Bergizi Gratis merupakan salah satu upaya pemerintah dalam meningkatkan kualitas sumber daya manusia Indonesia melalui penyediaan makanan bergizi bagi peserta didik, ibu hamil, balita, serta kelompok masyarakat yang membutuhkan.

Program ini bertujuan menciptakan generasi yang sehat, produktif, dan siap menghadapi Indonesia Emas 2045.

</p>

</div>

</div>

</section>


<section id="program">

<h2 class="title">Program Unggulan</h2>

<div class="cards">

<div class="card">

<h3>🍱 Makan Bergizi Gratis</h3>

<p>
Penyediaan makanan bergizi seimbang untuk meningkatkan kualitas kesehatan masyarakat.
</p>

</div>

<div class="card">

<h3>🥦 Edukasi Gizi</h3>

<p>
Memberikan edukasi mengenai pola makan sehat dan pentingnya gizi seimbang.
</p>

</div>

<div class="card">

<h3>🏫 Sekolah Sehat</h3>

<p>
Mendukung lingkungan sekolah yang sehat melalui program makanan bergizi setiap hari.
</p>

</div>

</div>

</section>


<section class="stats" id="statistik">

<h2 class="title" style="color:white;">Target Program</h2>

<div class="stat-grid">

<div class="stat">
<h2 class="counter" data-target="82">0</h2>
<p>Juta Penerima</p>
</div>

<div class="stat">
<h2 class="counter" data-target="38">0</h2>
<p>Provinsi</p>
</div>

<div class="stat">
<h2 class="counter" data-target="514">0</h2>
<p>Kabupaten/Kota</p>
</div>

<div class="stat">
<h2 class="counter" data-target="100">0</h2>
<p>% Komitmen</p>
</div>

</div>

</section>


<footer>

© 2026 Badan Gizi Nasional | hak cipta liana

</footer>

<script>

// navbar

window.addEventListener("scroll",function(){

let nav=document.getElementById("navbar");

nav.classList.toggle("active",window.scrollY>50);

});


// counter

const counters=document.querySelectorAll(".counter");

const speed=100;

counters.forEach(counter=>{

const update=()=>{

const target=+counter.getAttribute("data-target");

const count=+counter.innerText;

const inc=target/speed;

if(count<target){

counter.innerText=Math.ceil(count+inc);

setTimeout(update,20);

}else{

counter.innerText=target;

}

}

update();

});

</script>

</body>
</html>