<style>
/* ===== CONTACT SECTION ===== */
.contact-section{
  padding:70px 0;
  background: linear-gradient(135deg,#eef4f8,#ffffff);
}

/* Title */
.contact-title{
  font-family:'Poppins','Segoe UI',sans-serif;
  font-size:48px;
  font-weight:700;
  text-align:center;
  margin-bottom:12px;
  color:#0d47a1;
  position:relative;
  display:inline-block;
}

/* Animated underline */
.contact-title::after{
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

/* Subtitle */
.contact-subtitle{
  text-align:center;
  font-size:17px;
  color:#6c757d;
  margin-bottom:40px;
}

/* Cards */
.card{
  border:none;
  border-radius:16px;
  background:#ffffff;
  height:100%;
  box-shadow:0 10px 24px rgba(13,71,161,0.12);
  animation:fadeUp 0.8s ease both;
}

/* Form Heading */
.card h5{
  font-size:20px;
  font-weight:600;
  color:#0d47a1;
}

/* Form Fields */
.form-control{
  border-radius:8px;
  font-size:15px;
  padding:10px 12px;
}

.form-control:focus{
  box-shadow:none;
  border-color:#0d6efd;
}

/* Button */
.btn-primary{
  border-radius:8px;
  font-weight:500;
}

/* Map */
.map-container iframe{
  width:100%;
  height:100%;
  min-height:360px;
  border-radius:16px;
  border:0;
}

/* Animation */
@keyframes fadeUp{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}

/* Responsive */
@media(max-width:768px){
  .contact-title{
    font-size:34px;
  }
  .contact-subtitle{
    font-size:15px;
  }
}
</style>
<section class="contact-section">
  <div class="container">

    <div class="text-center">
      <h2 class="contact-title">Contact Us</h2>
      <p class="contact-subtitle">
        Nagar Palika Parishad, Chinyalisaur – Uttarkashi, Uttarakhand
      </p>
    </div>

    <div class="row g-4 align-items-stretch">

      <!-- LEFT : CONTACT FORM -->
      <div class="col-md-6">
        <div class="card p-4 h-100">

          <h5 class="mb-3">Send Your Message</h5>

          <form action="{{ route('acc.contactStore') }}" method="POST">
            @csrf

            <div class="mb-3">
              <input type="text"
                     name="name"
                     class="form-control"
                     placeholder="Full Name"
                     required>
            </div>

            <div class="mb-3">
              <input type="number"
                     name="mob"
                     class="form-control"
                     placeholder="Mobile Number"
                     maxlength="10"
                     oninput="this.value=this.value.slice(0,10)"
                     required>
            </div>

            <div class="mb-3">
              <input type="email"
                     name="email"
                     class="form-control"
                     placeholder="Email Address"
                     required>
            </div>

            <div class="mb-3">
              <textarea name="message"
                        class="form-control"
                        rows="4"
                        placeholder="Write your message here"
                        required></textarea>
            </div>

            <button class="btn btn-primary w-100" type="submit">
              Submit Message
            </button>

          </form>
        </div>
      </div>

      <!-- RIGHT : MAP -->
      <div class="col-md-6">
        <div class="card p-0 h-100">
          <div class="map-container">
            <iframe 
              src="https://www.google.com/maps?q=Chinyalisaur%20Nagar%20Palika%20Parishad%20Uttarkashi%20Uttarakhand&output=embed"
              loading="lazy">
            </iframe>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
