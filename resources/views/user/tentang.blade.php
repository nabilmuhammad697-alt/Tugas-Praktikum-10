<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Portfolio</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
scroll-behavior:smooth;
}

body{
background:#020617;
color:white;
overflow-x:hidden;
}

.background{
position:fixed;
width:100%;
height:100%;
z-index:-1;
background:linear-gradient(130deg,#020617,#020617,#1e3a8a,#0f172a);
background-size:400% 400%;
animation:bgMove 12s ease infinite;
}

@keyframes bgMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* HERO */

.hero{
height:100vh;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
padding:0 10%;
}

.hero h1{
font-size:60px;
font-weight:700;
background:linear-gradient(90deg,#38bdf8,#818cf8);
-webkit-background-clip:text;
color:transparent;
}

.hero h2{
margin-top:10px;
font-size:22px;
font-weight:400;
color:#cbd5f5;
}

.hero p{
margin-top:20px;
color:#94a3b8;
max-width:600px;
margin-left:auto;
margin-right:auto;
}

.hero button{
margin-top:35px;
padding:15px 35px;
border:none;
border-radius:40px;
font-size:16px;
cursor:pointer;

background:linear-gradient(90deg,#6366f1,#38bdf8);
color:white;

box-shadow:0 0 20px rgba(99,102,241,0.7);

transition:0.4s;
}

.hero button:hover{
transform:translateY(-3px);
box-shadow:0 0 30px rgba(99,102,241,1);
}

/* STATS */

.stats{
display:flex;
justify-content:center;
gap:80px;
padding:80px 10%;
}

.stat{
text-align:center;
}

.stat h3{
font-size:40px;
color:#38bdf8;
}

.stat p{
color:#94a3b8;
}

/* SKILLS */

.skills{
padding:100px 10%;
}

.skills h2{
text-align:center;
font-size:40px;
margin-bottom:60px;
}

.skill-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
}

.skill-card{

background:rgba(255,255,255,0.05);
backdrop-filter:blur(10px);

border-radius:20px;
padding:30px;
transition:0.4s;
border:1px solid rgba(255,255,255,0.08);

}

.skill-card:hover{
transform:translateY(-10px);
background:rgba(255,255,255,0.1);
}

.skill-card h3{
margin-bottom:10px;
color:#38bdf8;
}

/* PROJECT */

.projects{
padding:100px 10%;
}

.projects h2{
text-align:center;
font-size:40px;
margin-bottom:60px;
}

.project-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:40px;
}

.project-card{

background:rgba(255,255,255,0.05);
border-radius:20px;
overflow:hidden;

transition:0.4s;
border:1px solid rgba(255,255,255,0.08);

}

.project-card:hover{
transform:scale(1.05);
}

.project-image{
height:200px;
background:linear-gradient(120deg,#6366f1,#38bdf8);
}

.project-content{
padding:25px;
}

.project-content h3{
margin-bottom:10px;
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

<div class="background"></div>

@include('user.navbar')

<section class="hero">

<div>

<h1>{{ env('PROFILE_NAME') }}</h1>

<h2>{{ env('PROFILE_TITLE') }}</h2>

<p>
Saya adalah developer yang fokus pada pembuatan website modern,
UI/UX design, dan teknologi web masa depan.
</p>

<button onclick="location.href='{{ route('proyek') }}'">
Lihat Portfolio
</button>

</div>

</section>

<section class="stats">

<div class="stat">
<h3>10+</h3>
<p>Project</p>
</div>

<div class="stat">
<h3>3+</h3>
<p>Tahun Belajar</p>
</div>

<div class="stat">
<h3>15+</h3>
<p>Skill Teknologi</p>
</div>

</section>

<section class="skills">

<h2>Keahlian</h2>

<div class="skill-grid">

<div class="skill-card">
<h3>Frontend</h3>
<p>HTML, CSS, JavaScript, Tailwind</p>
</div>

<div class="skill-card">
<h3>Backend</h3>
<p>Laravel, PHP, MySQL</p>
</div>

<div class="skill-card">
<h3>UI/UX</h3>
<p>Figma, Design System</p>
</div>

<div class="skill-card">
<h3>Tools</h3>
<p>Git, Github, VSCode</p>
</div>

</div>

</section>

<section class="projects">

<h2>Project Terbaru</h2>

<div class="project-grid">

<div class="project-card">
<div class="project-image"></div>
<div class="project-content">
<h3>Website Portfolio</h3>
<p>Website portfolio modern menggunakan Laravel.</p>
</div>
</div>

<div class="project-card">
<div class="project-image"></div>
<div class="project-content">
<h3>Dashboard Admin</h3>
<p>Dashboard management data berbasis Laravel.</p>
</div>
</div>

<div class="project-card">
<div class="project-image"></div>
<div class="project-content">
<h3>E-Commerce</h3>
<p>Sistem toko online dengan payment gateway.</p>
</div>
</div>

</div>

</section>

<footer>

© {{ date('Y') }} {{ env('PROFILE_NAME') }}
Portfolio Website

</footer>

</body>
</html>
