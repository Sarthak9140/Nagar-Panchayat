<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />

<title>Nagar Palika Navbar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>

<style>
:root{
  --primary:#0d6efd;
  --dark:#003c8f;
}

.top-strip{
  background:linear-gradient(90deg,var(--primary),var(--dark));
  color:#fff;
  font-size:17px;
  padding:6px 0;
}

.top-strip .info{
  display:flex;
  gap:20px;
  align-items:center;
  justify-content:center;
  font-weight:500;
}

.logo-section{
  background:#fff;
  padding:20px 0;
  border-bottom:1px solid #eee;
}

.logo-wrap{
  display:flex;
  align-items:center;
  gap:18px;
}

.logo-wrap img{
  height:130px;
}

.logo-text h1{
  margin:0;
  font-size:40px;
  font-weight:800;
  color:#0b2c5d;
  letter-spacing:0.5px;
}

.logo-text p{
  margin:0;
  font-size:20px;
  color:#666;
  font-weight:500;
}

.navbar{
  background:#fff;
  box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.navbar-nav{
  gap:10px;
}

.nav-link{
  position:relative;
  font-size:20px;
  font-weight:600;
  color:#333 !important;
  padding:10px 22px !important;
  border-radius:50px;
  overflow:hidden;
  transition:0.4s ease;
}

.nav-link::before{
  content:"";
  position:absolute;
  left:50%;
  bottom:0;
  width:0%;
  height:3px;
  background:var(--primary);
  transition:0.4s ease;
  transform:translateX(-50%);
}

.nav-link:hover::before,
.nav-link.active::before{
  width:70%;
}

.nav-link:hover{
  color:var(--primary) !important;
  transform:translateY(-2px);
}

.navbar .btn{
  border-radius:30px;
  font-weight:600;
  padding:8px 22px;
}

@media(max-width:991px){
  .logo-wrap{
    justify-content:center;
    text-align:center;
    flex-direction:column;
  }
  .logo-wrap img{
    height:70px;
  }
  .navbar-nav{
    margin-top:15px;
    text-align:center;
  }
}
</style>
</head>

<body>

<!-- ===== TOP STRIP ===== -->
<div class="top-strip">
  <div class="container">
    <div class="info">
      📧 info@example.com
      <span>|</span>
      📞 +91 XXXXXXXXXX
    </div>
  </div>
</div>

<div class="logo-section">
  <div class="container">
    <div class="logo-wrap">
      <img src="{{ asset('assests/faviconLogo.png') }}" alt="Nagar Palika">
      <div class="logo-text">
        <h1>Nagar Palika Parishad , Chinyalisaur (Uttarakhand)</h1>
      </div>
    </div>
  </div>
</div>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg">
  <div class="container">

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="mainNav">
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item"><a class="nav-link active" href="{{ route('acc.dasboard') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('acc.about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('acc.services') }}">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('acc.officer') }}">Members</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('acc.gallery') }}">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('acc.tender') }}">Tender</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('acc.complaint') }}">Complaint</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('acc.contact') }}">Contact</a></li>
        <li class="nav-item">
          <a class="btn btn-outline-primary ms-lg-3" href="{{ route('adminLogin') }}">Login</a>
        </li>
      </ul>
    </div>

  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">

document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
  link.addEventListener('click', () => {
    const nav = document.getElementById('mainNav');
    if(nav.classList.contains('show')){
      new bootstrap.Collapse(nav).hide();
    }
  });
});


</script>
</body>
</html>
