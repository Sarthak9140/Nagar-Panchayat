<style>
.officials-section{
  padding:80px 0;
  background:#ffffff;
}
.section-heading{
  text-align:center;
  margin-bottom:60px;
}

.section-heading h2{
  font-size:52px;
  font-weight:700;
  color:#0d47a1;
  display:inline-block;
  position:relative;
  padding-bottom:14px;
}

.section-heading h2::after{
  content:"";
  position:absolute;
  left:50%;
  bottom:0;
  transform:translateX(-50%);
  width:90px;
  height:4px;
  background:#0d6efd;
  border-radius:10px;
}

.official-card{
  background:#f9f9f9;
  border-radius:18px;
  padding:45px 30px;
  text-align:center;
  min-height:420px;
  display:flex;
  flex-direction:column;
  align-items:center;
  transition:0.35s ease;
}

.official-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 45px rgba(0,0,0,0.12);
}

.official-img{
  width:200px;
  height:200px;
  margin-bottom:28px;
  border-radius:50%;
  border:4px dotted #2e7d32;
  display:flex;
  align-items:center;
  justify-content:center;
}

.official-img img{
  width:160px;
  height:160px;
  border-radius:50%;
  object-fit:cover;
}

.designation{
  font-size:20px;
  color:#333;
  margin-top:auto;
}
</style>

<section class="officials-section">
  <div class="container">

    <div class="section-heading">
      <h2>Members</h2>
    </div>

    <div class="row justify-content-center g-5">

      @forelse($officers as $item)
      <div class="col-lg-4 col-md-6">
        <div class="official-card">

          <div class="official-img">
            <img
              src="{{ asset('upload/officers/'.$item->image) }}"
              onerror="this.src='https://via.placeholder.com/160'"
            >
          </div>

          <h4>{{ $item->name }}</h4>

          <p class="designation">
            {{ $item->title }}
            @if($item->mobile)
              <br><strong>📞 {{ $item->mobile }}</strong>
            @endif
          </p>

        </div>
      </div>
      @empty
      <div class="col-12 text-center text-muted">
        No officers found.
      </div>
      @endforelse

    </div>
  </div>
</section>
