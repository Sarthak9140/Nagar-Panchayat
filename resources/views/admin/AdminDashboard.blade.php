<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
    --primary:#1e3a8a;
    --primary-dark:#172554;
    --light:#f8fafc;
    --text:#1f2937;
}

/* Global */
body{
    background:#f1f4f9;
    font-family:'Segoe UI', system-ui, sans-serif;
    color:var(--text);
}

/* Navbar */
.navbar{
    background:var(--primary);
    padding:14px 20px;
}

.navbar-brand{
    font-weight:600;
}

/* Section title */
.section-title{
    font-weight:600;
    margin-bottom:20px;
}

/* Stat Cards */
.stat-card{
    border-radius:16px;
    padding:22px;
    color:#fff;
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 8px 22px rgba(0,0,0,0.12);
}

.stat-card h6{
    font-size:0.85rem;
    opacity:0.85;
}

.stat-card h2{
    font-weight:700;
    margin:0;
}

/* Dashboard Cards */
.dashboard-card{
    background:#fff;
    border-radius:18px;
    padding:28px 22px;
    text-align:center;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.dashboard-card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 26px rgba(0,0,0,0.14);
}

/* Icon Box */
.icon-box{
    width:80px;
    height:80px;
    border-radius:50%;
    background:var(--light);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 15px;
}

.icon-box i{
    font-size:36px;
    color:var(--primary);
}

/* Buttons */
.btn-primary{
    background:var(--primary);
    border-color:var(--primary);
}

.btn-primary:hover{
    background:var(--primary-dark);
}

/* Quick Actions */
.quick-actions .btn{
    border-radius:25px;
}

/* Responsive */
@media(max-width:768px){
    .icon-box{
        width:65px;
        height:65px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
<div class="container-fluid">
<span class="navbar-brand">Admin Dashboard</span>

<div class="d-flex gap-2">
    <a class="btn btn-outline-light btn-sm" href="{{ route('admin.profile') }}">
        Profile
    </a>

    <a href="{{ route('adminLogin') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
       class="btn btn-light btn-sm text-dark">
       Logout
    </a>
</div>

<form id="logout-form" action="{{ route('adminLogout') }}" method="POST" class="d-none">
    @csrf
</form>
</div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">

<h3 class="section-title">Welcome Administrator</h3>

<!-- STATS -->
<div class="row g-4 mb-4">

<div class="col-md-3">
<div class="stat-card">
<h6> Galleries</h6>
<h2>{{ $galleryCount }}</h2>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6> Tenders</h6>
<h2>{{ $tenderCount }}</h2>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6>Services</h6>
<h2>{{ $serviceCount }}</h2>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6>Sliders</h6>
<h2>{{ $sliderCount }}</h2>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6>Members</h6>
<h2>{{ $officerCount }}</h2>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6>Complaints</h6>
<h2>{{ $complaintCount }}</h2>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h6>Contact Messages</h6>
<h2>{{ $contactCount }}</h2>
</div>
</div>

</div>

<!-- MODULES -->
<div class="row g-4">

<div class="col-md-3">
<div class="dashboard-card">
    <div class="icon-box"><i class="bi bi-images"></i></div>
    <h5>Manage Gallery</h5>
    <p class="text-muted">Upload and manage images</p>
    <a href="{{ route('adminGallery') }}" class="btn btn-primary w-100">Open Gallery</a>
</div>
</div>

<div class="col-md-3">
<div class="dashboard-card">
    <div class="icon-box"><i class="bi bi-file-earmark-text"></i></div>
    <h5>Manage Tenders</h5>
    <p class="text-muted">View and publish tenders</p>
    <a href="{{ route('adminTender') }}" class="btn btn-primary w-100">Open Tenders</a>
</div>
</div>

<div class="col-md-3">
<div class="dashboard-card">
    <div class="icon-box"><i class="bi bi-file-earmark-text"></i></div>
    <h5>Manage Members</h5>
    <p class="text-muted">View and Add Members</p>
    <a href="{{ route('admin.officer') }}" class="btn btn-primary w-100">Open Member list</a>
</div>
</div>

<div class="col-md-3">
<div class="dashboard-card">
    <div class="icon-box"><i class="bi bi-gear"></i></div>
    <h5>Manage Services</h5>
    <p class="text-muted">Edit your services</p>
    <a href="{{ route('adminService') }}" class="btn btn-primary w-100">Open Services</a>
</div>
</div>

<div class="col-md-3">  
<div class="dashboard-card">
    <div class="icon-box"><i class="bi bi-sliders"></i></div>
    <h5>Manage Slider</h5>
    <p class="text-muted">Homepage slider images</p>
    <a href="{{ route('admin.slider.index') }}" class="btn btn-primary w-100">Open Slider</a>
</div>
</div>

<div class="col-md-3">
<div class="dashboard-card">
    <div class="icon-box"><i class="bi bi-exclamation-circle"></i></div>
    <h5>Manage Complaints</h5>
    <p class="text-muted">View and resolve user complaints</p>
    <a href="{{ route('complaint.show') }}" class="btn btn-primary w-100">Open Complaints</a>
</div>
</div>

<div class="col-md-3">
<div class="dashboard-card">
    <div class="icon-box"><i class="bi bi-envelope"></i></div>
    <h5>Contact Messages</h5>
    <p class="text-muted">View and manage user messages</p>
    <a href="{{ route('admin.contact') }}" class="btn btn-primary w-100">Open Messages</a>
</div>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
