
<!doctype html>
<html lang="en">
<head>
  <title>Dashboard</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
  --gov-main:#0d3b66;     
  --gov-accent:#1cb5bd;  
  --gov-soft:#f1f6fb;    
  --gov-hover:#0a2e4f;
  --text-dark:#1f2933;
}

/* Body */
body{
  background: linear-gradient(135deg,#eef3f8,#e6edf5);
  font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color:var(--text-dark);
}

/* Slider Height */
.carousel-item img{
  height:72vh;
  object-fit:cover;
}

/* Slider Overlay */
.carousel-item::after{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(
    to right,
    rgba(13,59,102,0.55),
    rgba(28,181,189,0.35)
  );
}

/* Slider Controls */
.carousel-control-prev-icon,
.carousel-control-next-icon{
  background-color:rgba(13,59,102,0.9);
  border-radius:50%;
  padding:22px;
}

.carousel-indicators [data-bs-target]{
  width:12px;
  height:12px;
  border-radius:50%;
  background-color:#fff;
  opacity:0.6;
}
.carousel-indicators .active{
  background-color:var(--gov-accent);
  opacity:1;
}

/* Section layout */
.section{
  padding:80px 30px;
}

/* Section Containers */
.container-about,
.container-service,
.container-company,
.container-contact{
  background:#ffffff;
  border-radius:26px;
  margin:50px auto;
  box-shadow:0 20px 45px rgba(13,59,102,0.12);
}

/* Headings */
section h1,
section h2{
  color:var(--gov-main);
  font-weight:800;
  letter-spacing:0.8px;
  margin-bottom:25px;
}

/* Cards */
.card{
  border:none;
  border-radius:22px;
  box-shadow:0 14px 35px rgba(13,59,102,0.18);
  transition:0.4s ease;
}
.card:hover{
  transform:translateY(-8px);
  box-shadow:0 22px 55px rgba(13,59,102,0.30);
}

/* Buttons */
.btn-gov{
  background:linear-gradient(135deg,var(--gov-main),var(--gov-accent));
  color:#fff;
  padding:12px 30px;
  border-radius:50px;
  font-weight:600;
  border:none;
  transition:0.3s;
}
.btn-gov:hover{
  background:linear-gradient(135deg,var(--gov-hover),var(--gov-main));
  color:#fff;
}

/* Mobile */
@media(max-width:768px){
  .carousel-item img{height:50vh;}
  .section{padding:60px 18px;}
}

</style>

</head>

<body>

@include('layout.header')

<!-- ===== Slider Start ===== -->
<div id="mainSlider"
     class="carousel slide carousel-fade"
     data-bs-ride="carousel"
     data-bs-touch="true"
     data-bs-interval="4000">

    <!-- Indicators -->
    <div class="carousel-indicators">
        @foreach($sliders as $key => $slider)
            <button type="button"
                    data-bs-target="#mainSlider"
                    data-bs-slide-to="{{ $key }}"
                    class="{{ $key == 0 ? 'active' : '' }}">
            </button>
        @endforeach
    </div>

    <!-- Slider Images -->
    <div class="carousel-inner">
        @foreach($sliders as $key => $slider)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset($slider->image) }}"
                 class="d-block w-100"
                 alt="Slider Image">
        </div>
        @endforeach

        <!-- Default Image -->
        @if($sliders->count() == 0)
        <div class="carousel-item active">
            <img src="{{ asset('assests/banner1.jpg') }}"
                 class="d-block w-100"
                 alt="Default Slider">
        </div>
        @endif
    </div>
 

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
   <section class="container-service section">
  @include('services')
</section>


<section class="container-about section">
  @include('about')
</section>

<section class="container-service section">
  @include('officer')
</section>



<section class="container-company section">
  @include('Gallery')
</section>

<section class="container-company section">
  @include('Tendor')
</section>

<section class="container-contact section">
  @include('contact')
</section>

@include('layout.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
