<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ env('PROFILE_NAME') }}</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto;
}

body{
background:#020617;
color:white;
overflow-x:hidden;
}

/* BACKGROUND GLOW */

.bg-blur{
position:fixed;
width:600px;
height:600px;
border-radius:50%;
filter:blur(150px);
opacity:0.5;
z-index:-1;
}

.blur1{
background:#6366f1;
top:-100px;
left:-100px;
}

.blur2{
background:#38bdf8;
bottom:-100px;
right:-100px;
}

/* NAVBAR */

nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 10%;
position:fixed;
width:100%;
top:0;

background:rgba(15,23,42,0.6);
backdrop-filter:blur(15px);

z-index:100;
}

.logo{
font-size:20px;
font-weight:700;
letter-spacing:1px;
}

nav ul{
display:flex;
gap:30px;
list-style:none;
}

nav a{
text-decoration:none;
color:#cbd5f5;
font-size:14px;
transition:0.3s;
}

nav a:hover{
color:#38bdf8;
}

/* HERO */

.hero{
height:100vh;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
padding:0 20px;
}

.hero h1{

font-size:80px;
font-weight:800;

background:linear-gradient(90deg,#38bdf8,#6366f1,#a855f7);

-webkit-background-clip:text;
color:transparent;

margin-bottom:15px;

animation:gradientMove 5s infinite linear;

}

@keyframes gradientMove{
0%{filter:hue-rotate(0deg);}
100%{filter:hue-rotate(360deg);}
}

.hero h2{
font-size:26px;
color:#94a3b8;
margin-bottom:25px;
}

.hero p{
max-width:650px;
margin:auto;
color:#94a3b8;
margin-bottom:35px;
}

/* BUTTON */

.btn{
display:inline-block;
padding:14px 35px;
border-radius:30px;
background:linear-gradient(135deg,#38bdf8,#6366f1);
text-decoration:none;
color:white;
font-weight:600;
transition:0.4s;
}

.btn:hover{
transform:translateY(-3px) scale(1.05);
box-shadow:0 15px 40px rgba(99,102,241,0.5);
}

/* SECTION */

section{
padding:120px 10%;
}

.section-title{
font-size:42px;
text-align:center;
margin-bottom:70px;
}

/* ABOUT */

.about{
display:grid;
grid-template-columns:1fr 1fr;
gap:60px;
align-items:center;
}

.about img{
width:100%;
border-radius:20px;
box-shadow:0 20px 60px rgba(0,0,0,0.5);
}

/* SKILLS */

.skills{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:30px;
}

.skill-card{

background:rgba(30,41,59,0.6);
backdrop-filter:blur(10px);

padding:40px;
border-radius:18px;

transition:0.4s;
border:1px solid rgba(255,255,255,0.05);
}

.skill-card:hover{
transform:translateY(-10px);
background:#1e293b;
box-shadow:0 15px 50px rgba(0,0,0,0.5);
}

/* PROJECT */

.projects{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:35px;
}

.project-card{

background:#1e293b;
border-radius:20px;
overflow:hidden;

transition:0.4s;
}

.project-card img{
width:100%;
}

.project-card div{
padding:25px;
}

.project-card:hover{
transform:scale(1.05);
box-shadow:0 20px 60px rgba(0,0,0,0.6);
}

/* CTA */

.cta{
background:linear-gradient(135deg,#1e293b,#020617);
padding:70px;
border-radius:25px;
text-align:center;
box-shadow:0 20px 80px rgba(0,0,0,0.6);
}

.cta h2{
font-size:35px;
margin-bottom:20px;
}

/* FOOTER */

footer{
text-align:center;
padding:50px;
background:#020617;
color:#94a3b8;
}

</style>

</head>

<body>

<div class="bg-blur blur1"></div>
<div class="bg-blur blur2"></div>

<!-- NAVBAR -->

<nav>

<div class="logo">{{ env('PROFILE_NAME') }}</div>

<ul>
<li><a href="{{ route('beranda') }}">Beranda</a></li>
<li><a href="{{ route('tentang') }}">Tentang</a></li>
<li><a href="{{ route('keahlian') }}">Keahlian</a></li>
<li><a href="{{ route('proyek') }}">Proyek</a></li>
<li><a href="{{ route('kontak') }}">Kontak</a></li>
</ul>

</nav>

<!-- HERO -->

<section class="hero">

<div>

<h1>{{ env('PROFILE_NAME') }}</h1>

<h2>{{ env('PROFILE_TITLE') }}</h2>

<p>
Saya membangun website modern, cepat, dan berkualitas tinggi dengan teknologi terbaru.
Fokus pada desain elegan dan pengalaman pengguna yang luar biasa.
</p>

<a href="{{ route('proyek') }}" class="btn">Lihat Portfolio</a>

</div>

</section>

<!-- ABOUT -->

<section>

<h2 class="section-title">Tentang Saya</h2>

<div class="about">

<div>

<p>
Saya adalah seorang web developer yang memiliki passion dalam membangun website modern
dengan tampilan elegan dan performa tinggi.
</p>

<br>

<a href="{{ route('tentang') }}" class="btn">Selengkapnya</a>

</div>

<div>

<img src="https://picsum.photos/600/400">

</div>

</div>

</section>

<!-- SKILLS -->

<section>

<h2 class="section-title">Keahlian</h2>

<div class="skills">

<div class="skill-card">
<h3>HTML</h3>
<p>Membangun struktur website modern</p>
</div>

<div class="skill-card">
<h3>CSS</h3>
<p>UI design elegan dan responsive</p>
</div>

<div class="skill-card">
<h3>JavaScript</h3>
<p>Website interaktif</p>
</div>

<div class="skill-card">
<h3>Laravel</h3>
<p>Framework backend modern</p>
</div>

</div>

</section>

<!-- PROJECT -->

<section>

<h2 class="section-title">Proyek</h2>

<div class="projects">

<div class="project-card">

<img src="https://picsum.photos/400/250">

<div>
<h3>Website Portfolio</h3>
<p>Website portfolio modern menggunakan Laravel</p>
</div>

</div>

<div class="project-card">

<img src="https://picsum.photos/401/250">

<div>
<h3>Landing Page</h3>
<p>Landing page startup premium</p>
</div>

</div>

<div class="project-card">

<img src="https://picsum.photos/402/250">

<div>
<h3>Dashboard Admin</h3>
<p>Sistem dashboard modern</p>
</div>

</div>

</div>

</section>

<!-- CTA -->

<section>

<div class="cta">

<h2>Ingin bekerja sama?</h2>

<p>Hubungi saya untuk membuat website profesional.</p>

<br>

<a href="{{ route('kontak') }}" class="btn">Hubungi Saya</a>

</div>

</section>

<footer>

<p>© {{ date('Y') }} {{ env('PROFILE_NAME') }}</p>

</footer>

</body>
</html>
