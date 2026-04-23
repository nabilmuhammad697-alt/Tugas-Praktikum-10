<style>

.navbar{
position:fixed;
top:0;
left:0;
width:100%;
padding:20px 10%;
display:flex;
justify-content:space-between;
align-items:center;

background:rgba(0,0,0,0.4);
backdrop-filter:blur(10px);

z-index:1000;
}

.logo{
font-size:20px;
font-weight:600;
color:white;
}

.menu{
display:flex;
gap:30px;
}

.menu a{
text-decoration:none;
color:#cbd5f5;
font-size:15px;
transition:0.3s;
}

.menu a:hover{
color:#38bdf8;
}

</style>

<nav class="navbar">

<div class="logo">
{{ env('PROFILE_NAME') }}
</div>

<div class="menu">

<a href="{{ route('beranda') }}">Beranda</a>

<a href="{{ route('tentang') }}">Tentang</a>

<a href="{{ route('keahlian') }}">Keahlian</a>

<a href="{{ route('proyek') }}">Proyek</a>

<a href="{{ route('kontak') }}">Kontak</a>

</div>

</nav>
