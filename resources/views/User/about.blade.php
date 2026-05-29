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
    <link rel="stylesheet" href="/css/about.css">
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
          <a class="nav-link active ms-5" aria-current="page" href="{{route('welcome')}}">Home</a>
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
  <div class="text-carousel-2">
    <h1 data-aos="fade-up" class="mt-5">About Our Salon</h1>
    <h6 data-aos="fade-up">Clean, modern nail care focused on comfort, safety, and lasting results.</h6>
    <a href="{{route('servicesinform')}}"><button class="carousel-book-btn mt-4">Book Appointment</button></a>
  </div>
</div>
<!-- carousel ends -->
<!-- wh we wre start -->
 <div class="container-fluid view-bg">
    <h1 style="font-family:serif;" data-aos="fade-up" class="text-center" >Who we are</h1>
    <div class="container">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-4 mt-5 mb-5">
                <img src="..\nailpics\Beauty Salon.jpg" alt="" width="100%">
            </div>
            <div class="col-md-4 ms-5 mt-5">
                <h6 style="margin-top:20px;">
                    We’re a team of licensed nail technicians dedicated to delivering safe, consistent, and professional nail services.
Our goal is simple — help you leave feeling refreshed, confident, and completely satisfied with your nails.
 <a href="{{route('servicesinform')}}"><button class="carousel-book-btn mt-4 ms-5">Book Appointment</button></a>
                </h6>
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>
 </div>
<!-- wh we wre end-->
 <!-- safety start -->
  <div class="container-fluid safety-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="text-carousel text-dark">
             <h1 data-aos="fade-up">Your Safety Comes First</h1>
                </div>  
            <h6 style="font-family:Inter, sans-serif" class="mt-4" >Your health and safety are our top priority. We follow strict hygiene <br> standards to ensure every visit is clean and worry-free.</h6>
            <ul class="ms-3 mt-4">
                <li>Tools are thoroughly sterilized after every use</li>
                <li>Disposable items are used whenever needed</li>
                <li>Clean, well-maintained, and ventilated workspace</li>
                <li>All technicians are trained and licensed professionals</li>
            </ul>
             <h5 style="font-family:Inter, sans-serif" class="mt-5" data-aos="fade-up">You can relax knowing you’re in safe hands.</h5>
            </div>
           
            <div class="col-md-6 mt-5 mb-5">
                 <img src="../nailpics\hygiene.jpg" width="70%">
            </div>
        </div>
    </div>
  </div>
  <!-- safety ends -->
<!-- space start -->
<div class="carousel-2">
  <div class="text-carousel-2">
    <h1 data-aos="fade-up" class="mt-5">A Space to Relax</h1>
    <h6 data-aos="fade-up">Clean, modern nail care focused on comfort, safety, and lasting results.</h6>
  </div>
</div>
  <!--space ens  -->
  <!-- adress start -->
  <div class="container-fluid address-section py-5">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-6">
          <div class="address-copy p-4 rounded-4 shadow-sm">
            <h2 class="section-title">Dream Salon</h2>
            <p class="section-subtitle">A premium nail salon in Alabama, built for effortless beauty and relaxation.</p>
            <div class="address-details mt-4">
              <p><strong>Address:</strong> 123 Dream Street, Birmingham, Alabama 35203</p>
              <p><strong>Phone:</strong> (205) 555-0199</p>
              <p><strong>Email:</strong> hello@dreamsalon.al</p>
              <p><strong>Hours:</strong> Mon–Sat 9:00 AM – 8:00 PM</p>
            </div>
            <div class="social-links mt-4">
              <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
              <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
              <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
              <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="map-wrapper rounded-4 overflow-hidden shadow-sm">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3326.3416456301253!2d-86.80249!3d33.52068!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88891b01903ae311%3A0x3db27f8f8d4b4a31!2sBirmingham%2C%20AL%2C%20USA!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" width="100%" height="430" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- adress end -->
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
