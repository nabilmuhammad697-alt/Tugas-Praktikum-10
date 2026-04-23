<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Proyek | {{ env('PROFILE_NAME') }}</title>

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
}

/* NAVBAR */

nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 10%;
position:fixed;
top:0;
width:100%;
background:rgba(0,0,0,0.4);
backdrop-filter:blur(12px);
z-index:100;
}

.logo{
font-size:20px;
font-weight:700;
}

nav ul{
display:flex;
gap:30px;
list-style:none;
}

nav a{
text-decoration:none;
color:#cbd5f5;
transition:.3s;
}

nav a:hover{
color:#38bdf8;
}

/* HERO */

.hero{
padding-top:140px;
text-align:center;
margin-bottom:60px;
}

.hero h1{
font-size:60px;
background:linear-gradient(90deg,#38bdf8,#6366f1,#a855f7);
-webkit-background-clip:text;
color:transparent;
margin-bottom:10px;
}

.hero p{
color:#94a3b8;
}

/* STATS */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:30px;
padding:40px 10%;
text-align:center;
}

.stat-card{
background:#1e293b;
padding:30px;
border-radius:15px;
}

.stat-card h2{
font-size:40px;
color:#38bdf8;
}

.stat-card p{
color:#94a3b8;
}

/* FILTER */

.filter{
text-align:center;
margin:40px 0;
}

.filter button{
padding:10px 25px;
border:none;
margin:5px;
border-radius:20px;
background:#1e293b;
color:white;
cursor:pointer;
}

.filter button:hover{
background:#38bdf8;
}

/* PROJECT GRID */

.container{
padding:0 10% 100px 10%;
}

.projects{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:35px;
}

.card{
background:#1e293b;
border-radius:18px;
overflow:hidden;
transition:.4s;
}

.card img{
width:100%;
height:200px;
object-fit:cover;
}

.card-content{
padding:20px;
}

.card h3{
margin-bottom:10px;
}

.card p{
color:#94a3b8;
font-size:14px;
margin-bottom:15px;
}

.card:hover{
transform:translateY(-8px);
box-shadow:0 20px 50px rgba(0,0,0,0.6);
}

/* TECH BADGE */

.badges{
margin-bottom:15px;
}

.badge{
display:inline-block;
padding:5px 10px;
font-size:12px;
border-radius:10px;
background:#334155;
margin-right:5px;
}

/* BUTTON */

.btn{
display:inline-block;
padding:8px 16px;
border-radius:20px;
background:linear-gradient(135deg,#38bdf8,#6366f1);
color:white;
text-decoration:none;
font-size:13px;
margin-right:10px;
}

/* CTA */

.cta{
margin:80px 10%;
background:linear-gradient(135deg,#1e293b,#020617);
padding:60px;
border-radius:20px;
text-align:center;
}

.cta h2{
margin-bottom:20px;
}

/* FOOTER */

footer{
text-align:center;
padding:40px;
color:#94a3b8;
}

</style>

</head>

<body>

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

<div class="hero">

<h1>Proyek Saya</h1>

<p>Beberapa karya dan project yang pernah saya kerjakan</p>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat-card">
<h2>20+</h2>
<p>Total Project</p>
</div>

<div class="stat-card">
<h2>10+</h2>
<p>Website Dibuat</p>
</div>

<div class="stat-card">
<h2>5+</h2>
<p>Client Project</p>
</div>

<div class="stat-card">
<h2>3+</h2>
<p>Tahun Belajar Coding</p>
</div>

</div>

<!-- FILTER -->

<div class="filter">

<button>All</button>
<button>Website</button>
<button>Laravel</button>
<button>UI Design</button>

</div>

<!-- PROJECT GRID -->

<div class="container">

<div class="projects">

<!-- CARD 1 -->
<div class="card">
<img src="https://picsum.photos/500/300?1">
<div class="card-content">
<h3>Website Portfolio</h3>
<div class="badges">
<span class="badge">Laravel</span>
<span class="badge">HTML</span>
</div>
<p>Website portfolio modern dengan desain premium.</p>
<a href="#" class="btn">Demo</a>
<a href="#" class="btn">Github</a>
</div>
</div>

<!-- CARD 2 -->
<div class="card">
<img src="https://picsum.photos/500/300?2">
<div class="card-content">
<h3>Sistem Informasi Akademik</h3>
<div class="badges">
<span class="badge">Laravel</span>
<span class="badge">MySQL</span>
</div>
<p>Sistem manajemen data mahasiswa dan nilai.</p>
<a href="#" class="btn">Demo</a>
<a href="#" class="btn">Github</a>
</div>
</div>

<!-- CARD 3 -->
<div class="card">
<img src="https://picsum.photos/500/300?3">
<div class="card-content">
<h3>Landing Page Produk</h3>
<div class="badges">
<span class="badge">HTML</span>
<span class="badge">CSS</span>
</div>
<p>Landing page modern untuk meningkatkan penjualan.</p>
<a href="#" class="btn">Demo</a>
<a href="#" class="btn">Github</a>
</div>
</div>

<!-- CARD 4 -->
<div class="card">
<img src="https://picsum.photos/500/300?4">
<div class="card-content">
<h3>Dashboard Admin</h3>
<div class="badges">
<span class="badge">Laravel</span>
<span class="badge">Bootstrap</span>
</div>
<p>Dashboard admin modern untuk manajemen data.</p>
<a href="#" class="btn">Demo</a>
<a href="#" class="btn">Github</a>
</div>
</div>

<!-- CARD 5 -->
<div class="card">
<img src="https://picsum.photos/500/300?5">
<div class="card-content">
<h3>Website Company Profile</h3>
<div class="badges">
<span class="badge">HTML</span>
<span class="badge">CSS</span>
</div>
<p>Website profil perusahaan dengan UI elegan.</p>
<a href="#" class="btn">Demo</a>
<a href="#" class="btn">Github</a>
</div>
</div>

<!-- CARD 6 -->
<div class="card">
<img src="https://picsum.photos/500/300?6">
<div class="card-content">
<h3>E-Commerce Website</h3>
<div class="badges">
<span class="badge">Laravel</span>
<span class="badge">Payment</span>
</div>
<p>Website toko online dengan sistem pembayaran.</p>
<a href="#" class="btn">Demo</a>
<a href="#" class="btn">Github</a>
</div>
</div>

</div>

</div>

<!-- CTA -->

<div class="cta">

<h2>Tertarik bekerja sama?</h2>

<p>Saya siap membantu membuat website modern dan profesional.</p>

<br>

<a href="{{ route('kontak') }}" class="btn">Hubungi Saya</a>

</div>

<!-- FOOTER -->

<footer>

<p>© {{ date('Y') }} {{ env('PROFILE_NAME') }}</p>

</footer>

</body>
</html>
