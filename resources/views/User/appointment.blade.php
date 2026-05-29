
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
    <link rel="stylesheet" href="/css/appointment.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script>

window.bookingRoutes = {

    getStaff:
        "{{ route('booking.getStaff') }}",

    checkDate:
        "{{ route('booking.checkDate') }}",

    getTimeslots:
        "{{ route('booking.getTimeslots') }}"
};

</script>

<script src="{{ asset('js/script.js') }}"></script>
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
<div class="container mt-5">
<h1 class="text-center text-carousel-2" data-aos="fade-up">Appointment Booking Form</h1>
<!-- form start -->
 <!--
  Dream Nails — Appointment Booking Form
  Semantic, accessible, and backend-friendly structure.
  Dynamic backend placeholders are marked with comments.
-->
<!-- error -->
  @if(session('error'))
            <div class="alert alert-danger" role="alert">
 {{session('error')}}
</div>
            @endif
<!-- error -->
  @if(session('success'))
            <div class="alert alert-success" role="alert">
 {{session('success')}}
</div>
            @endif
<section class="booking-section" aria-labelledby="booking-title">
  <div class="booking-container">

    <!-- Left Intro Panel -->
    <aside class="booking-info">
      <p class="eyebrow">Luxury Nail Experience</p>

      <h1 id="booking-title">
        Book Your Appointment at <span>Dream Nails</span>
      </h1>

      <p class="booking-description">
        Indulge in premium nail artistry tailored to your style.
        Select your desired services, choose your preferred artist,
        and reserve your perfect time.
      </p>

      <div class="salon-highlights">
        <div class="highlight-card">
          <span>✨</span>
          <p>Premium Products</p>
        </div>

        <div class="highlight-card">
          <span>💅</span>
          <p>Expert Nail Artists</p>
        </div>

        <div class="highlight-card">
          <span>🕒</span>
          <p>Flexible Scheduling</p>
        </div>
      </div>
    </aside>

    <!-- Booking Form -->
    <form class="booking-form" action="{{route('Bookinginsert')}}" method="POST">
      @csrf

      <!-- Name -->
      <div class="form-group">
        <label for="fullName">Full Name</label>

        <input
          type="text"
          id="fullName"
          name="customer_name"
          placeholder="Enter your full name"
          autocomplete="name"
          required
        />
      </div>

      <!-- Phone -->
      <div class="form-group">
        <label for="phoneNumber">Phone Number</label>

        <input
          type="tel"
          id="phoneNumber"
          name="phone_number"
          placeholder="+1 (555) 123-4567"
          autocomplete="tel"
          required
        />
      </div>

      <!-- Services -->
      <fieldset class="form-group">
        <legend>Select Services</legend>

        <div class="services-grid">

          <!--
            Backend Loop Example:
            {% for service in services %}
          -->
@foreach ($services as $service)

<label class="service-card">

    <input
        type="checkbox"
        name="services[]"
        value="{{ $service->id }}"
    >

    <span class="custom-checkbox"></span>

    <div>
        <strong>{{ $service->service_name }}</strong>
        <small>Duration:{{ $service->service_time }}</small>
        <small>Price:{{ $service->service_price}}</small>
    </div>

</label>

@endforeach
          <!-- {% endfor %} -->

        </div>
      </fieldset>

      <!-- Staff Selection -->
      <div class="form-group">
        <label for="artistSelect">Preferred Nail Artist</label>

       <select id="staffSelect" name="staff_id" required>

    <option value="">
        Select Nail Artist
    </option>

</select>
      </div>

      <!-- Date -->
     <input
    type="date"
    id="appointmentDate"
    name="appointment_date"
    min="{{ date('Y-m-d') }}"
    required
>

<small
    id="dateError"
    class="error-message"
></small>

      <!-- Timeslots -->
      <fieldset class="form-group">
        <legend>Available Time Slots</legend>
<div
    class="timeslot-grid"
    id="timeslotGrid"
    name="appointment_time"
    >
    
    

</div>

      </fieldset>

      <!-- Notes -->
      <div class="form-group">
        <label for="notes">Notes / Special Requests</label>

        <textarea
          id="notes"
          name="notes"
          rows="5"
          placeholder="Tell us about your preferred style, colors, nail inspiration, or any special requests..."
        ></textarea>
      </div>

      <!-- Submit -->
      <button
        type="submit"
        class="submit-button"
      >
        Book Appointment
      </button>

    </form>
  </div>
</section>
 <!-- form end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script>
      AOS.init();
    </script>

</body>
</html>