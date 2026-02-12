<style>

.about-section{
  padding:80px 0;
  background:#ffffff;
}

/* Heading wrapper */
.about-heading{
  text-align:center;
  margin-bottom:40px;
}

/* Heading */
.about-heading h1{
  font-family:'Poppins','Segoe UI',sans-serif;
  font-size:52px;
  font-weight:700;
  color:#0d47a1;
  position:relative;
  display:inline-block;
  padding-bottom:14px;
}

/* Underline */
.about-heading h1::after{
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

/* Subtitle */
.about-heading p{
  font-size:22px;
  font-weight:500;
  color:#6c757d;
  margin-top:8px;
}

/* Card */
.about-section .card{
  background:#ffffff;
  border-radius:26px;
  box-shadow:0 20px 50px rgba(13,71,161,0.12);
}

/* Card body – MAIN FIX HERE */
.about-card{
  background:#f8fbff;
  border-radius:20px;
  padding:45px 55px;
  font-size:1.28rem;              /* BIGGER FONT */
  line-height:2.2;                /* Comfortable reading */
  color:#263238;
  text-align:justify;
  max-width:1100px;               /* Paragraph width control */
  margin:auto;
}

/* Paragraph spacing */
.about-card p{
  margin-bottom:32px;             /* CLEAR GAP */
}

/* Last para no extra gap */
.about-card p:last-child{
  margin-bottom:0;
}

/* Mobile */
@media(max-width:768px){
  .about-heading h1{
    font-size:34px;
  }
  .about-heading p{
    font-size:17px;
  }
  .about-card{
    padding:28px 24px;
    font-size:1.08rem;
    line-height:1.9;
  }
}
</style>
<section class="about-section">
  <div class="container">

    <div class="about-heading">
      <h1>About Nagar Palika Parishad Chinyalisaur, Uttarkashi – Uttarakhand</h1>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-12">
        <div class="card border-0">
          <div class="about-card">

            <p>
              Chinyalisaur is a prominent urban town administered by the Nagar Palika Parishad
              in the Uttarkashi district of Uttarakhand, India. The Nagar Palika Parishad acts
              as the local self-government institution, entrusted with the responsibility of
              effective civic administration and the delivery of essential municipal services
              to the residents of the town.
            </p>

            <p>
              Located on the banks of the holy Bhagirathi River, Chinyalisaur holds significant
              geographical and strategic importance in the region. The town is well connected
              by road networks, which support smooth transportation, trade activities, and
              accessibility to nearby towns and districts.
            </p>

            <p>
              Chinyalisaur has rich cultural, historical, and social significance within
              Uttarkashi district. Over the years, the town has witnessed planned and steady
              growth through the development of markets, educational institutions, healthcare
              facilities, and residential areas, contributing to a balanced and organized
              community lifestyle.
            </p>

            <p>
              The Nagar Palika Parishad is responsible for providing essential civic services
              such as sanitation, solid waste management, construction and maintenance of
              roads, street lighting, drainage systems, and safe drinking water supply.
              Continuous development initiatives are undertaken to strengthen infrastructure
              and maintain cleanliness across the municipality.
            </p>

            <p>
              With increasing urbanization and growing public needs, Nagar Palika Parishad,
              Chinyalisaur remains committed to sustainable development, transparent
              governance, and improving the overall quality of life for all citizens, while
              preserving the natural environment and cultural heritage of the region.
            </p>

          </div>
        </div>
      </div>
    </div>

  </div>
</section>
