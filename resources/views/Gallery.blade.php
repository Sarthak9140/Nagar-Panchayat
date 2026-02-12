<style>
body{
  background: linear-gradient(135deg,#eef4f8,#ffffff);
}

/* ===== SECTION TITLE ===== */
.section-title{
  font-family:'Poppins','Segoe UI',sans-serif;
  font-weight:700;
  font-size:52px;
  text-align:center;
  margin:40px 0 10px;
  color:#0d47a1;
  position:relative;
  display:inline-block;
}

/* Animated underline */
.section-title::after{
  content:'';
  position:absolute;
  left:50%;
  bottom:-8px;
  transform:translateX(-50%);
  width:70px;
  height:4px;
  background:#0d6efd;
  border-radius:10px;
  animation:underlineGrow 1s ease forwards;
}

@keyframes underlineGrow{
  from{width:0;}
  to{width:70px;}
}

/* Subtitle */
.section-subtitle{
  text-align:center;
  font-size:18px;
  color:#6c757d;
  margin-bottom:35px;
}

/* ===== CARD DESIGN ===== */
.card{
  border:none;
  border-radius:16px;
  overflow:hidden;
  background:#ffffff;
  transition:0.35s ease;
  height:100%;
}

/* Image */
.card img{
  height:200px;
  width:100%;
  object-fit:cover;
  transition:0.4s ease;
}

/* Hover – professional */
.card:hover{
  transform:translateY(-8px);
  box-shadow:0 14px 28px rgba(13,71,161,0.18);
}

.card:hover img{
  transform:scale(1.05);
}

/* Card Body */
.card-body{
  padding:16px;
  text-align:center;
}

.card-body h5{
  font-size:18px;
  font-weight:600;
  color:#0d47a1;
  margin-bottom:6px;
}

.card-body p{
  font-size:14px;
  color:#555;
  line-height:1.6;
  margin-bottom:0;
}

/* ===== FADE IN ANIMATION ===== */
.fade-in{
  animation:fadeUp 0.9s ease both;
}

@keyframes fadeUp{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}

/* ===== RESPONSIVE ===== */
@media(max-width:992px){
  .section-title{
    font-size:38px;
  }
}

@media(max-width:576px){
  .section-title{
    font-size:32px;
  }
  .section-subtitle{
    font-size:15px;
  }
  .card img{
    height:180px;
  }
}
</style>
<div class="container my-5 fade-in">

  <div class="text-center">
    <h1 class="section-title"> Gallery</h1>
    
  </div>

  <div class="row g-4">

    @foreach ($galleries as $gallery)
    <div class="col-lg-3 col-md-4 col-sm-6 d-flex">
      <div class="card shadow-sm w-100">

        <img src="{{ asset('upload/gallery/'.$gallery->image) }}"
             alt="{{ $gallery->name }}">

        <div class="card-body">
          <h5>{{ $gallery->name }}</h5>
          <p>{{ $gallery->description }}</p>
        </div>

      </div>
    </div>
    @endforeach

  </div>

</div>
