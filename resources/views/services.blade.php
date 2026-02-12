<style>
.services-section{
  padding:90px 0;
  background:#ffffff;
}

/* Heading */
.services-heading{
  text-align:center;
  margin-bottom:50px;
}

.services-heading h1{
  font-family:'Poppins','Segoe UI',sans-serif;
  font-size:50px;
  font-weight:700;
  color:#0d47a1;
  position:relative;
  display:inline-block;
  padding-bottom:14px;
}

.services-heading h1::after{
  content:"";
  position:absolute;
  left:50%;
  bottom:0;
  transform:translateX(-50%);
  width:130px;
  height:4px;
  background:#0d6efd;
  border-radius:8px;
}

.services-heading p{
  font-size:22px;
  font-weight:600;
  color:#546e7a;
  margin-top:10px;
  letter-spacing:0.3px;
}

/* ================= PREMIUM BUTTONS ================= */
.pro-btn{
  position:relative;
  padding:16px 42px;
  border-radius:60px;
  font-weight:600;
  text-decoration:none;
  color:#fff;
  min-width:240px;
  text-align:center;
  letter-spacing:0.6px;
  overflow:hidden;
  transition:all 0.45s ease;
  box-shadow:0 14px 35px rgba(0,0,0,0.25);
}

/* Shine Animation */
.pro-btn::before{
  content:"";
  position:absolute;
  top:0;
  left:-100%;
  width:100%;
  height:100%;
  background:linear-gradient(
    120deg,
    transparent,
    rgba(255,255,255,0.35),
    transparent
  );
  transition:0.6s;
}

.pro-btn:hover::before{
  left:100%;
}

/* Hover */
.pro-btn:hover{
  transform:translateY(-6px) scale(1.03);
  box-shadow:0 24px 60px rgba(0,0,0,0.35);
  color:#fff;
}

/* Active */
.pro-btn:active{
  transform:scale(0.96);
}

/* Button Colors */
.btn-birth{
  background:linear-gradient(135deg,#1e88e5,#0d47a1);
}

.btn-death{
  background:linear-gradient(135deg,#e53935,#b71c1c);
}

.btn-ucc{
  background:linear-gradient(135deg,#2e7d32,#1b5e20);
}

.btn-complaint{
  background:linear-gradient(135deg,#ff9800,#ef6c00);
}
  /* ================= FLOATING SERVICES ================= */
.floating-services{
   margin-top:40px;
  padding-bottom:80px;
  position:relative;
  z-index:10;
}

.service-card{
  background:#ffffff;
  border-radius:22px;
  padding:35px 28px;
  text-align:center;
  height:100%;
  box-shadow:0 20px 45px rgba(13,59,102,0.18);
  transition:0.45s ease;
}

.service-card:hover{
  transform:translateY(-12px);
  box-shadow:0 28px 70px rgba(13,59,102,0.32);
}

/* Icon */
.service-card .icon{
  width:72px;
  height:72px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  font-size:30px;
  margin:0 auto 18px;
  box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

/* Text */
.service-card h5{
  font-size: 20px;
  font-weight:700;
  color:#0d3b66;
  margin-bottom:10px;
}

.service-card p{
  font-size:16px;
  color:#555;
  margin-bottom:16px;
}

/* Link */
.service-card a{
  text-decoration:none;
  font-weight:600;
  color:#0d6efd;
  transition:0.3s;
}

.service-card a:hover{
  color:#083d8c;
  letter-spacing:0.3px;
}

/* Mobile Fix */
@media(max-width:768px){
  .floating-services{
    margin-top:-60px;
  }
}


/* Mobile */
@media(max-width:768px){
  .services-heading h1{
    font-size:36px;
  }
  .services-heading p{
    font-size:18px;
  }
  .pro-btn{
    min-width:100%;
  }
}
</style>
<!-- ===== FLOATING SERVICES DASHBOARD ===== -->
<section class="floating-services">
  <div class="container">
    <div class="row g-4 justify-content-center">

      @foreach($services as $item)

        @php
          $icon = '🔗'; 
          $bg   = 'bg-primary';

          $text = strtolower($item->name.' '.$item->url);

          if(str_contains($text,'birth')){
              $icon = '📜';
              $bg = 'bg-primary';
          }
          elseif(str_contains($text,'death')){
              $icon = '⚰️';
              $bg = 'bg-danger';
          }
          elseif(str_contains($text,'complaint')){
              $icon = '📢';
              $bg = 'bg-warning';
          }
          elseif(str_contains($text,'ucc') || str_contains($text,'civil')){
              $icon = '⚖️';
              $bg = 'bg-success';
          }
          elseif(str_contains($text,'certificate')){
              $icon = '📄';
              $bg = 'bg-info';
          }
        @endphp

        <div class="col-lg-3 col-md-6">
          <div class="service-card">

            <div class="icon {{ $bg }}">
              {{ $icon }}
            </div>

            <h5>{{ $item->name }}</h5>

            <p>
              Online service available
            </p>

            <a href="{{ $item->url }}" target="_blank">
              View Service →
            </a>

          </div>
        </div>

      @endforeach

    </div>
  </div>
</section>
