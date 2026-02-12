<footer class="footer-section mt-5 pt-5 pb-3">
  <div class="container">
    <div class="row g-4 text-center text-md-start">

      <div class="col-md-3">
        <h5 class="footer-title">Nagar Palika Parishad , Chinyalisaur</h5>
        <p class="footer-text">
          Nagar Palika Parishad, Chinyalisaur is committed to providing
          quality civic services, infrastructure development, and public
          welfare for sustainable urban growth.
        </p>
      </div>

      <div class="col-md-3">
        <h5 class="footer-title">Quick Links</h5>
        <ul class="list-unstyled footer-links">
          <li>
            <a href="https://www.india.gov.in/" target="_blank">
              Goverment of India
            </a>
          </li>
          <li>
            <a href="https://www.digitalindia.gov.in/" target="_blank">
              Digital India
            </a>
          </li>
          <li>
            <a href="https://udd.uk.gov.in/" target="_blank">
              Urban Development Department, Uttarakhand
            </a>
          </li>
          <li>
            <a href="https://uk.gov.in/" target="_blank">
              Government of Uttarakhand
            </a>
          </li>
          <li>
            <a href="https://uttarkashi.nic.in/" target="_blank">
              District Uttarkashi
            </a>
          </li>
          <li>
            <a href="#" target="_blank">
              Nagar Palika Parishad, Chinyalisaur
            </a>
          </li>
          
        </ul>
      </div>

      <div class="col-md-3">
        <h5 class="footer-title">Contact Information</h5>
        <p class="mb-1">
          Chinyalisaur, Uttarkashi<br>
          Uttarakhand – 249196
        </p>
        <p class="mb-1">📞 +91 XXXXX XXXXX</p>
        <a href="https://urban.uk.gov.in/" class="footer-link" target="_blank">
          urban.uk.gov.in
        </a>
      </div>

      <div class="col-md-3">
        <h5 class="footer-title">Office Location</h5>
        <iframe
          src="https://www.google.com/maps?q=Nagar%20Palika%20Parishad%20Chinyalisaur%20Uttarkashi%20Uttarakhand&output=embed"
          width="100%"
          height="180"
          style="border:0; border-radius:12px;"
          loading="lazy">
        </iframe>
      </div>

    </div>

    <hr class="my-4">

    <div class="row align-items-center text-center text-md-start">
      <div class="col-md-6 mb-2 mb-md-0">
        © {{ date('Y') }} Nagar Palika Parishad, Chinyalisaur.
        All Rights Reserved.
      </div>

      <div class="col-md-6 text-md-end">
        <a href="https://www.itacademics.co.in/" target="_blank">
          <img src="{{ asset('assests/acdemics.png') }}"
               alt="IT Academics"
               style="height:38px;">
        </a>
      </div>
    </div>
  </div>
</footer>
<style>
.footer-section{
  background:#0b1d3a;
  color:#ffffff;
  border-top:4px solid #0d6efd;
}

/* Footer Titles */
.footer-title{
  font-size:18px;
  font-weight:600;
  margin-bottom:14px;
  color:#ffffff;
}

/* Footer Text */
.footer-text{
  font-size:14px;
  color:#d1d9e6;
  line-height:1.6;
}

/* Links */
.footer-links li{
  margin-bottom:8px;
}

.footer-links a,
.footer-link{
  text-decoration:none;
  font-size:14px;
  color:#d1d9e6;
  transition:0.3s ease;
}

.footer-links a:hover,
.footer-link:hover{
  color:#0d6efd;
  padding-left:4px;
}

/* Divider */
.footer-section hr{
  border-color:rgba(255,255,255,0.15);
}

/* Responsive */
@media(max-width:768px){
  .footer-section{
    text-align:center;
  }

  .footer-links a:hover{
    padding-left:0;
  }

  iframe{
    height:200px;
  }
}
</style>
