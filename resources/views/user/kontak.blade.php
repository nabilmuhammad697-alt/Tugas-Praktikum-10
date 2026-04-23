<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kontak | {{ env('PROFILE_NAME') }}</title>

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

/* CONTACT CARDS */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
padding:40px 10%;
}

.card{
background:#1e293b;
padding:30px;
border-radius:18px;
transition:.4s;
}

.card:hover{
transform:translateY(-8px);
box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

.card h3{
margin-bottom:10px;
color:#38bdf8;
}

.card p{
color:#94a3b8;
}

/* CONTACT FORM */

.form-section{
padding:60px 10%;
}

.form-container{
background:#1e293b;
padding:40px;
border-radius:20px;
max-width:800px;
margin:auto;
}

.form-container h2{
margin-bottom:20px;
text-align:center;
}

input, textarea{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:10px;
border:none;
background:#020617;
color:white;
}

textarea{
height:120px;
}

button{
padding:12px 25px;
border:none;
border-radius:25px;
background:linear-gradient(135deg,#38bdf8,#6366f1);
color:white;
cursor:pointer;
}

/* SOCIAL */

.social{
padding:60px 10%;
text-align:center;
}

.social-icons{
display:flex;
justify-content:center;
gap:20px;
margin-top:20px;
}

.icon{
background:#1e293b;
padding:15px 25px;
border-radius:12px;
transition:.3s;
}

.icon:hover{
background:#334155;
}

/* MAP */

.map{
padding:60px 10%;
text-align:center;
}

.map-box{
height:300px;
background:#1e293b;
border-radius:20px;
display:flex;
align-items:center;
justify-content:center;
color:#94a3b8;
}

/* CTA */

.cta{
margin:80px 10%;
background:linear-gradient(135deg,#1e293b,#020617);
padding:60px;
border-radius:20px;
text-align:center;
}

.btn{
display:inline-block;
padding:12px 25px;
border-radius:25px;
background:linear-gradient(135deg,#38bdf8,#6366f1);
color:white;
text-decoration:none;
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

<h1>Kontak Saya</h1>

<p>Hubungi saya untuk kolaborasi, project, atau pekerjaan</p>

</div>

<!-- CONTACT CARDS -->

<div class="cards">

<div class="card">
<h3>Email</h3>
<p>{{ env('PROFILE_EMAIL') }}</p>
</div>

<div class="card">
<h3>Phone</h3>
<p>{{ env('PROFILE_PHONE') }}</p>
</div>

<div class="card">
<h3>Location</h3>
<p>{{ env('PROFILE_LOCATION') }}</p>
</div>

<div class="card">
<h3>Availability</h3>
<p>Open for freelance & collaboration</p>
</div>

</div>

<!-- CONTACT FORM -->

<div class="form-section">

<div class="form-container">

<h2>Kirim Pesan</h2>

<form>

<input type="text" placeholder="Nama Anda">

<input type="email" placeholder="Email Anda">

<textarea placeholder="Pesan Anda"></textarea>

<button type="submit">Kirim Pesan</button>

</form>

</div>

</div>

<!-- SOCIAL -->

<div class="social">

<h2>Social Media</h2>

<div class="social-icons">

<div class="icon">GitHub</div>
<div class="icon">LinkedIn</div>
<div class="icon">Instagram</div>
<div class="icon">Twitter</div>

</div>

</div>

<!-- MAP -->

<div class="map">

<h2>Lokasi</h2>

<br>

<div class="map-box">
Map Location Placeholder
</div>

</div>

<!-- CTA -->

<div class="cta">

<h2>Let's Build Something Amazing</h2>

<p>Saya siap membantu membuat website modern dan profesional</p>

<br>

<a href="{{ route('beranda') }}" class="btn">Kembali ke Beranda</a>

</div>

<footer>

<p>© {{ date('Y') }} {{ env('PROFILE_NAME') }}</p>

</footer>

</body>
</html>
