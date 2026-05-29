<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dream Nails</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amita:wght@400;700&family=Belleza&family=Cinzel:wght@400..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Rancho&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<!-- navbar starts -->
 <nav class="navbar navbar-expand-lg navbar-light navbar-bg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">DreamNails</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active ms-5" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link ms-5" href="{{route('aboutpage')}}">About</a>
        </li>
         <li class="nav-item">
          <a class="nav-link ms-5" href="{{route('gallerypage')}}">Gallery</a>
        </li>
         <li class="nav-item">
          <a class="nav-link ms-5" href="{{route('servicespage')}}">Services</a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item ">
          <a class="btn book-btn" href="{{route('servicesinform')}}">Book Now</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- navbar ends -->
<!-- carousel start -->
<div class="carousel-img">
  <div class="text-carousel">
    <h1 data-aos="fade-up" class="mt-5">Relax. Refresh.<br> Beautiful Nails <br>That Last</h1>
    <h6 data-aos="fade-up">Clean, safe, and expert nail care<br> you can trust</h6>
    <a href="{{route('servicesinform')}}"><button class="carousel-book-btn mt-4">Book Appointment</button></a>
  </div>
</div>
<!-- carousel ends -->
 <!-- vibe section  -->
  <div class="container-fluid mt-2 vibe-bg">
    <div class="row">
      <h1 class="vibe-text text-center mt-5" data-aos="fade">Be Happy. Be Polished. Be You.</h1>
      <p class="vibe-text-p text-center mt-3" data-aos="fade">Dream Nail is all about loving your hands + feet.<br> Our services focus on three areas - clean, treat & style.
All you have to do is unwind and let us breathe new life into your hands and feet.</p>
    </div>
  </div>
 <!-- vibe section ends  -->
  <!-- services  -->
   <div class="container-fluid service-bg">
   <div class="container">
    <h1 class="vibe-text text-center" data-aos="fade-up">Peace, Love & Nails.</h1>
    <div class="row">
      <div class="col-md-4 mt-5 mb-5">
       <div class="card" style="width: 18rem;">
  <img src="../nailpics\manicure.jpg" class="card-img-top img-fluid img-hover" alt="...">
</div>
  <h5 class="ms-5 service-text" data-aos="fade">Manicure</h5>
      </div> 
      <div class="col-md-4 mt-5 mb-5">
        <div class="card" style="width: 18rem;">
  <img src="../nailpics\pedicure.jpg" class="card-img-top img-fluid img-hover" alt="...">
</div>
  <h5 class="ms-5 service-text" data-aos="fade">Pedicure</h5>
      </div>
        <div class="col-md-4 mt-5 mb-5">
        <div class="card" style="width: 18rem;">
  <img src="../nailpics\arcylic.jpg" class="card-img-top img-fluid img-hover" alt="...">
</div>
  <h5 class="ms-5 service-text" data-aos="fade">Acrylic & Gel's</h5>
    </div>
   </div>
   </div>
   </div>
  <!-- services ends -->
<!-- 2 carousel -->
<div class="container-fluid">
  <div class="img-carousel">
    <div class="text-2">
      <h1>Be First at Manicure!</h1>
    </div>
  </div>
</div>
<!-- 2 carousel end -->
<!-- trust start -->
<div class="container-fluid trust-bg py-5">
  <div class="container">
    <div class="row text-center">
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="trust-item" data-aos="fade-up">
          <i class="fas fa-heart fa-3x mb-3 trust-icon"></i>
          <h3 class="trust-number">1M+</h3>
          <p class="trust-text">Treatments Performed</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="trust-item" data-aos="fade-up" data-aos-delay="100">
          <i class="fas fa-calendar-alt fa-3x mb-3 trust-icon"></i>
          <h3 class="trust-number">10+</h3>
          <p class="trust-text">Years Experience</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="trust-item" data-aos="fade-up" data-aos-delay="200">
          <i class="fas fa-map-marker-alt fa-3x mb-3 trust-icon"></i>
          <h3 class="trust-number">5+</h3>
          <p class="trust-text">Branches in USA</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="trust-item" data-aos="fade-up" data-aos-delay="300">
          <i class="fab fa-instagram fa-3x mb-3 trust-icon"></i>
          <h3 class="trust-number">10K+</h3>
          <p class="trust-text">Instagram Followers</p>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- trust end -->

<!-- testimonial section -->
<div class="container-fluid test-bg">
  <h1 class="text-center" style="font-family:serif;" data-aos="fade-up">We Love to Hear Good</h1>
  <div class="container">
<div class="row">
    <div class="col-md-4 mt-5 mb-5 trust-text">
      <div class="card p-3" style="width: 18rem;">
  <div class="card-body">
    <h2 class="card-title text-center" data-aos="fade">"100 Stars!"</h2>
    <p class="card-text mt-3">“I wish I could give them 100 Stars! Nail Garden is my favorite nail place! They are Covid friendly and follow all of the CDC Guidelines. My gel nails last 3-4 weeks and look sooo good!!”
</p>
<h5 class="mt-2">-Lucy T.</h5>
  </div>
</div>

    </div>
    <div class="col-md-4  mt-5 mb-5 trust-text">
      <div class="card p-3" style="width: 18rem;">
  <div class="card-body">
    <h2 class="card-title text-center" data-aos="fade">"Never Been Prettier!"</h2>
    <p class="card-text mt-3">“First time at nail garden and the experience was great. Eric did my pedicure, Heather did my partner's, and our feet have never been prettier. I have NO complaints!”
</p>
<h5 class="mt-2">Vic K.</h5>
  </div>
</div>
    </div>
    <div class="col-md-4   mt-5 mb-5 trust-text">
      <div class="card p-3" style="width: 18rem;">
  <div class="card-body">
    <h2 class="card-title text-center" data-aos="fade">"Exceptional Job!"</h2>
    <p class="card-text mt-3">They got me and my friend an appointment last minute and did an exceptional job on both of us. I  was nervous about trying a new place but I'm so glad I did!.”
</p>
<h5 class="mt-2">-Suzy L.</h5>
  </div>
</div>
    </div>
    <a href=""><button class="carousel-book-btn mt-2 mb-3" style="margin-left:40%;">Book Now</button></a>
  </div>
  </div>
</div>
<!-- testionamila end -->
  <!-- Discover Starts -->
  <div class="Discover-box mb-5">
    <div class="container-fluid">
      <h1 class="text-4k text-center" style="font-family:serif;" data-aos="fade-up">Explore Our Nail Art</h1>
      <div class="row">
        <div class="col-md-4">
          <div class="discover1 discover">
          </div>
          <div class="discover2 discover mt-4">
          </div>
        </div>
        <div class="col-md-4">
          <div class="discover3 discover">
          </div>
        </div>
        <div class="col-md-4">
          <div class="discover4 discover">
          </div>
          <div class="discover5 discover mt-4">
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Discover ends -->
<!-- footer -->
<footer class="service-bg  text-dark py-5">
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-lg-3 mb-4">
        <h2 class="logo mb-3" style="font-family: inter sans-serif;">Dream Nails</h2>
        <p>Step into Dream Nails, where your beauty aspirations become a polished reality. Our salon is a sanctuary dedicated to providing top-tier nail care, offering everything from relaxing manicures and pedicures to intricate, custom nail art that highlights your unique style.</p>
      </div>
      <div class="col-md-3 col-lg-2 mb-4 ms-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled href">
          <li><a href="{{route('welcome')}}" class="text-dark" style="text-decoration:none;">Home</a></li>
          <li><a href="{{route('aboutpage')}}" class="text-dark" style="text-decoration:none;">About</a></li>
          <li><a href="{{route('servicespage')}}" class="text-dark" style="text-decoration:none;">Services</a></li>
          <li><a href="{{route('gallerypage')}}" class="text-dark" style="text-decoration:none;">Gallery</a></li>
          <li><a href="{{route('servicesinform')}}" class="text-dark" style="text-decoration:none;">Booking</a></li>
        </ul>
      </div>
      <div class="col-md-3 col-lg-2 mb-4">
        <h5>Follow Us</h5>
        <ul class="list-unstyled d-flex">
          <li class="me-3"><a href="#" class="text-dark"><i class="fab fa-facebook-f"></i></a></li>
          <li class="me-3"><a href="#" class="text-dark"><i class="fab fa-instagram"></i></a></li>
          <li class="me-3"><a href="#" class="text-dark"><i class="fab fa-twitter"></i></a></li>
          <li class="me-3"><a href="#" class="text-dark"><i class="fab fa-youtube"></i></a></li>
        </ul>
      </div>
    </div>
    <hr>
    <div class="text-center">
      <p class="copyright mb-0">
        &copy; <span id="year"></span> Dream Nails | All Rights Reserved
      </p>
    </div>
  </div>
</footer>















    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script>
      AOS.init();
    </script>
</body>
</html>