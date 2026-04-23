<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Keahlian | {{ env('PROFILE_NAME') }}</title>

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

body::before{
content:"";
position:fixed;
width:600px;
height:600px;
background:radial-gradient(circle,#6366f1,transparent);
top:-200px;
left:-200px;
opacity:.2;
z-index:-1;
}

body::after{
content:"";
position:fixed;
width:600px;
height:600px;
background:radial-gradient(circle,#38bdf8,transparent);
bottom:-200px;
right:-200px;
opacity:.2;
z-index:-1;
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
margin-bottom:80px;
}

.hero h1{
font-size:70px;
background:linear-gradient(90deg,#38bdf8,#6366f1,#a855f7);
-webkit-background-clip:text;
color:transparent;
}

.hero p{
color:#94a3b8;
margin-top:10px;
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
background:rgba(30,41,59,0.6);
padding:35px;
border-radius:18px;
backdrop-filter:blur(10px);
transition:.3s;
}

.stat-card:hover{
transform:translateY(-6px);
}

.stat-card h2{
font-size:40px;
color:#38bdf8;
}

/* SECTION */

.section{
padding:100px 10%;
}

/* CATEGORY */

.category{
margin-bottom:70px;
}

.category h2{
margin-bottom:25px;
font-size:30px;
}

/* SKILL CARD */

.skills{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
}

.skill-card{
background:rgba(30,41,59,0.7);
padding:30px;
border-radius:18px;
backdrop-filter:blur(12px);
transition:.4s;
}

.skill-card:hover{
transform:translateY(-8px);
box-shadow:0 20px 40px rgba(0,0,0,0.5);
}

.skill-card h3{
margin-bottom:10px;
}

.skill-card p{
color:#94a3b8;
font-size:14px;
}

/* PROGRESS */

.progress{
height:8px;
background:#334155;
border-radius:10px;
margin-top:10px;
}

.bar{
height:8px;
border-radius:10px;
background:linear-gradient(90deg,#38bdf8,#6366f1);
}

/* TECH STACK */

.tech-stack{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(120px,1fr));
gap:20px;
margin-top:40px;
}

.tech{
background:#1e293b;
padding:20px;
text-align:center;
border-radius:12px;
transition:.3s;
}

.tech:hover{
background:#334155;
}

/* CTA */

.cta{
margin:100px 10%;
text-align:center;
padding:70px;
border-radius:25px;
background:linear-gradient(135deg,#1e293b,#020617);
}

.cta h2{
font-size:36px;
margin-bottom:15px;
}

.btn{
display:inline-block;
padding:14px 35px;
border-radius:30px;
background:linear-gradient(135deg,#38bdf8,#6366f1);
color:white;
text-decoration:none;
margin-top:20px;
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

<h1>Keahlian Saya</h1>

<p>Teknologi dan tools yang saya gunakan dalam membangun website modern</p>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat-card">
<h2>20+</h2>
<p>Project</p>
</div>

<div class="stat-card">
<h2>15+</h2>
<p>Teknologi</p>
</div>

<div class="stat-card">
<h2>3+</h2>
<p>Tahun Belajar</p>
</div>

<div class="stat-card">
<h2>10+</h2>
<p>Website Dibuat</p>
</div>

</div>

<!-- FRONTEND -->

<div class="section">

<div class="category">

<h2>Frontend Development</h2>

<div class="skills">

<div class="skill-card">
<h3>HTML</h3>
<p>Membangun struktur website modern</p>
<div class="progress"><div class="bar" style="width:95%"></div></div>
</div>

<div class="skill-card">
<h3>CSS</h3>
<p>Mendesain UI modern dan responsive</p>
<div class="progress"><div class="bar" style="width:90%"></div></div>
</div>

<div class="skill-card">
<h3>JavaScript</h3>
<p>Membuat website interaktif</p>
<div class="progress"><div class="bar" style="width:80%"></div></div>
</div>

</div>

</div>

<!-- BACKEND -->

<div class="category">

<h2>Backend Development</h2>

<div class="skills">

<div class="skill-card">
<h3>Laravel</h3>
<p>Framework PHP modern</p>
<div class="progress"><div class="bar" style="width:85%"></div></div>
</div>

<div class="skill-card">
<h3>MySQL</h3>
<p>Database management</p>
<div class="progress"><div class="bar" style="width:80%"></div></div>
</div>

</div>

</div>

<!-- DESIGN -->

<div class="category">

<h2>Design</h2>

<div class="skills">

<div class="skill-card">
<h3>UI Design</h3>
<p>Mendesain interface modern</p>
<div class="progress"><div class="bar" style="width:75%"></div></div>
</div>

<div class="skill-card">
<h3>UX Design</h3>
<p>Meningkatkan pengalaman pengguna</p>
<div class="progress"><div class="bar" style="width:70%"></div></div>
</div>

</div>

</div>

<!-- TECH STACK -->

<h2 style="text-align:center;margin-top:80px;">Tech Stack</h2>

<div class="tech-stack">

<div class="tech">HTML</div>
<div class="tech">CSS</div>
<div class="tech">JavaScript</div>
<div class="tech">Laravel</div>
<div class="tech">MySQL</div>
<div class="tech">Bootstrap</div>
<div class="tech">Git</div>
<div class="tech">Figma</div>
<div class="tech">VS Code</div>

</div>

</div>

<!-- CTA -->

<div class="cta">

<h2>Tertarik Bekerja Sama?</h2>

<p>Saya siap membantu membuat website modern dan profesional.</p>

<a href="{{ route('kontak') }}" class="btn">Hubungi Saya</a>

</div>

<footer>

<p>© {{ date('Y') }} {{ env('PROFILE_NAME') }}</p>

</footer>

</body>
</html>
