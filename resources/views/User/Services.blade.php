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
    <link rel="stylesheet" href="/css/services.css">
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
  <div class="text-carousel-2">
    <h1 data-aos="fade-up" class="mt-5">Professional nail care </h1>
    <h6 data-aos="fade-up">long-lasting results.</h6>
  </div>
</div>
<!-- carousel ends -->
<!-- category section -->
 <div class="filter-section">
  <div class="container">
    <div class="filter-tabs">
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="manicure">Manicure</button>
      <button class="filter-btn" data-filter="pedicure">Pedicure</button>
      <button class="filter-btn" data-filter="acrylic">Acrylic Nail</button>
      <button class="filter-btn" data-filter="gel">Gel Nails</button>
      <button class="filter-btn" data-filter="art">Nail Art</button>
    </div>
  </div>
</div>
 <!-- category ends -->
<div class="gallery-section">
  <div class="container">
    <h1 class="text-center" style="font-family:serif;" data-aos="fade-up">Our Services</h1>
    <div class="gallery-grid">
      <div class="gallery-item" data-category="manicure">
       <div class="card" style="width: 18rem; border:none;">
  <div class="card-body">
    <h5 class="card-title">Manicure</h5>
    <h6 class="card-subtitle mb-2 text-muted">Gel Manicure</h6>
    <h6 class="text-success">30 minutes</h6>
    <p class="text-success">$35</p>
  </div>
</div>
      </div>
      <div class="gallery-item" data-category="pedicure">
        <div class="card-body">
    <h5 class="card-title">Pedicure</h5>
    <h6 class="card-subtitle mb-2 text-muted">Basic Pedicure</h6>
    <h6 class="text-success">40 minutes</h6>
    <p class="text-success">$40</p>
  </div>
      </div>
      <div class="gallery-item" data-category="acrylic">
 <div class="card-body">
    <h5 class="card-title">Arcylic Nail</h5>
    <h6 class="card-subtitle mb-2 text-muted">Squoval Nails</h6>
    <h6 class="text-success">35 minutes</h6>
    <p class="text-success">$90</p>
  </div>
      </div>
      <div class="gallery-item" data-category="gel">
<div class="card-body">
    <h5 class="card-title">Gel Nail</h5>
    <h6 class="card-subtitle mb-2 text-muted">Soft Gel</h6>
    <h6 class="text-success">25 minutes</h6>
    <p class="text-success">$95</p>
  </div>
      </div>
      <div class="gallery-item" data-category="art">
<div class="card-body">
    <h5 class="card-title">Nail Art</h5>
    <h6 class="card-subtitle mb-2 text-muted">3D Nail Art</h6>
    <h6 class="text-success">65 minutes</h6>
    <p class="text-success">$170</p>
  </div>
      </div>
      <div class="gallery-item" data-category="manicure">
<div class="card-body">
    <h5 class="card-title">Manicure</h5>
    <h6 class="card-subtitle mb-2 text-muted">Classic Manicure</h6>
    <h6 class="text-success">40 minutes</h6>
    <p class="text-success">$70</p>
  </div>
      </div>
      <div class="gallery-item" data-category="pedicure">
 <div class="card-body">
    <h5 class="card-title">Pedicure</h5>
    <h6 class="card-subtitle mb-2 text-muted">Spa Pedicure</h6>
    <h6 class="text-success">45 minutes</h6>
    <p class="text-success">$80</p>
  </div>
      </div>
      <div class="gallery-item" data-category="acrylic">
    <div class="card-body">
    <h5 class="card-title">Arcylic Nail</h5>
    <h6 class="card-subtitle mb-2 text-muted">Almond Nails</h6>
    <h6 class="text-success">45 minutes</h6>
    <p class="text-success">$80</p>
  </div>
      </div>
      <div class="gallery-item" data-category="gel">
<div class="card-body">
    <h5 class="card-title">Gel Nail</h5>
    <h6 class="card-subtitle mb-2 text-muted">Hard Gel Nails</h6>
    <h6 class="text-success">55 minutes</h6>
    <p class="text-success">$70</p>
  </div>
      </div>
      <div class="gallery-item" data-category="art">
<div class="card-body">
    <h5 class="card-title">Nail Art</h5>
    <h6 class="card-subtitle mb-2 text-muted">Floral Nail Art</h6>
    <h6 class="text-success">55 minutes</h6>
    <p class="text-success">$70</p>
  </div>
      </div>
      <div class="gallery-item" data-category="manicure">
<div class="card-body">
    <h5 class="card-title">Manicure</h5>
    <h6 class="card-subtitle mb-2 text-muted">French Manicure</h6>
    <h6 class="text-success">50 minutes</h6>
    <p class="text-success">$90</p>
  </div>
      </div>
      <div class="gallery-item" data-category="pedicure">
<div class="card-body">
    <h5 class="card-title">Pedicure</h5>
    <h6 class="card-subtitle mb-2 text-muted">Paraffin Pedicure </h6>
    <h6 class="text-success">55 minutes</h6>
    <p class="text-success">$65</p>
  </div>
      </div>
    </div>
  </div>
</div>
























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
 // Gallery Filter Functionality
 <script>
      document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
          button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');

            galleryItems.forEach(item => {
              if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                item.style.display = 'block';
              } else {
                item.style.display = 'none';
              }
            });
          });
        });
      });
      </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script>
      AOS.init();
    </script>
</body>
</html>