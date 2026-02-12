<style>
body{
  background: linear-gradient(135deg,#eef4f8,#ffffff);
}

/* ===== PAGE TITLE ===== */
.page-title{
  font-family:'Poppins','Segoe UI',sans-serif;
  font-weight:700;
  font-size:52px;
  text-align:center;
  margin:40px 0 12px;
  color:#0d47a1;
  position:relative;
  display:inline-block;
}

/* Animated underline */
.page-title::after{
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

/* Subtitle (optional) */
.page-subtitle{
  text-align:center;
  font-size:17px;
  color:#6c757d;
  margin-bottom:35px;
}

/* ===== TENDER CARD ===== */
.tender-card{
  border:none;
  border-radius:16px;
  overflow:hidden;
  background:#ffffff;
  transition:0.35s ease;
  height:100%;
  box-shadow:0 10px 24px rgba(13,71,161,0.12);

  /* Fade animation */
  opacity:0;
  transform:translateY(20px);
  animation:fadeUp 0.7s ease forwards;
}

.tender-card:hover{
  transform:translateY(-8px);
  box-shadow:0 16px 34px rgba(13,71,161,0.2);
}

/* ===== PDF PREVIEW ===== */
.pdf-preview{
  height:190px;
  overflow:hidden;
  background:#f6f9fd;
  border-bottom:1px solid #e2e8f0;
}

.pdf-preview iframe{
  width:100%;
  height:420px;
  border:none;
  transform:scale(0.9);
  transform-origin:top;
}

/* ===== CARD BODY ===== */
.card-body{
  padding:18px;
}

.card-body h5{
  font-size:18px;
  font-weight:600;
  color:#0d47a1;
  margin-bottom:6px;
}

.card-body h6{
  font-size:14px;
  font-weight:500;
  color:#6c757d;
  margin-bottom:10px;
}

.card-body p{
  font-size:14px;
  color:#555;
  line-height:1.6;
  margin-bottom:0;
}

/* Buttons */
.card-body .btn{
  border-radius:8px;
  font-size:13px;
  padding:6px 12px;
}

/* ===== ANIMATION ===== */
@keyframes fadeUp{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}

/* ===== RESPONSIVE ===== */
@media(max-width:992px){
  .page-title{
    font-size:38px;
  }
}

@media(max-width:576px){
  .page-title{
    font-size:32px;
  }
  .pdf-preview{
    height:160px;
  }
}
</style>
<div class="container my-5">

  <div class="text-center">
    <h1 class="page-title">Tenders</h1>
    <p class="page-subtitle">
      Nagar Palika Parishad, Chinyalisaur – Tender Notices & Documents
    </p>
  </div>

  <div class="row g-4">

    @foreach($tenders as $tender)
    <div class="col-lg-4 col-md-6 d-flex">
      <div class="card tender-card w-100">

        <!-- PDF PREVIEW -->
        <div class="pdf-preview">
          <iframe 
            src="{{ asset('upload/tender/'.$tender->tender_file) }}#toolbar=0">
          </iframe>
        </div>

        <div class="card-body">
          <h5>{{ $tender->name }}</h5>
          <h6>Ref No: {{ $tender->ref_no }}</h6>
          <p>{{ $tender->description }}</p>

          <div class="d-flex gap-2 mt-3">
            <a href="{{ asset('upload/tender/'.$tender->tender_file) }}"
               target="_blank"
               class="btn btn-outline-primary btn-sm">
               View PDF
            </a>

            <a href="{{ asset('upload/tender/'.$tender->tender_file) }}"
               download
               class="btn btn-success btn-sm">
               Download
            </a>
          </div>
        </div>

      </div>
    </div>
    @endforeach

  </div>
</div>
