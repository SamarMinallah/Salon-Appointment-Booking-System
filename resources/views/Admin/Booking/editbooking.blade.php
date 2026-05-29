@extends('Admin.sidebar');
@section('admin')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amita:wght@400;700&family=Belleza&family=Cinzel:wght@400..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Rancho&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/form.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
  <!-- foerm start -->
   <form action="{{route('updatebooking',$booking->id)}}" method="post">
  @csrf
    <div class="container mt-5">
    <div class="row">
       <div class="col-md-8 offset-3">
         <section>
  <h2>Edit Customer Name</h2>
  <input class="c-textarea --auto"  placeholder="Phone Number" name="customer_name" value="{{ $booking->customer_name }}"></input>
  @error("customer_name")
  <p class="text-danger">{{$message}}</p>
  @enderror
</section>
<!-- phone -->
 <section>
  <h2>Edit Customer's Phone</h2>
  <input class="c-textarea" name="phone_number" type="tel" placeholder="Phone Number" 
   value="{{ $booking->phone_number }}"></input>
  @error("phone_number")
  <p class="text-danger">{{$message}}</p>
  @enderror
</section>
<!-- date -->
<section>
  <h2>Edit Appointment's Date</h2>
  <input class="c-textarea" type="text" placeholder="Service Duration" name="appointment_date"
    value="{{ $booking->appointment_date }}" >
</input>
@error("appointment_date")
  <p class="text-danger">{{$message}}</p>
  @enderror
</section>
<!-- time -->
<section>
  <h2>Edit Appointment's Timeslot</h2>
  <input class="c-textarea" type="text" placeholder="Service Duration" name="appointment_time"
    value="{{ $booking->appointment_time }}" >
</input>
@error("appointment_time")
  <p class="text-danger">{{$message}}</p>
  @enderror
</section>
<!-- notes -->
  <h6 class="mt-3">Edit Notes</h6>
 <textarea class="mt-3 c-textarea"
    name="notes"
>{{ $booking->notes }}</textarea>
<!-- staff select -->
 <h6 class="mt-3">Edit Staff</h6>
 <select name="staff_id" class="staff-select">

@foreach($staffs as $staff)

<option
    value="{{ $staff->id }}"

    {{ $booking->staff_id == $staff->id ? 'selected' : '' }}
>
    {{ $staff->full_name }}
</option>

@endforeach

</select>
<!-- select services -->
  <h6 class="mt-3">Edit Services</h6>
<div class="services-edit-grid">

@foreach($services as $service)

<label class="service-edit-card">

    <input
        type="checkbox"
        name="services[]"
        value="{{ $service->id }}"

        {{ $booking->services->contains($service->id) ? 'checked' : '' }}
    >

    <span class="custom-service-check"></span>

    <div class="service-content">

        <strong>
            {{ $service->service_name }}
        </strong>

        <small>
            Duration:
            {{ $service->service_time }}
            mins
        </small>

        <small>
            ${{ $service->service_price }}
        </small>

    </div>

</label>

@endforeach

</div>
<!-- status -->
 <select
    name="status"
    class="form-control"
>

    <option
        value="confirmed"

        {{ $booking->status == 'confirmed' ? 'selected' : '' }}
    >
        Confirmed
    </option>

    <option
        value="cancelled"

        {{ $booking->status == 'cancelled' ? 'selected' : '' }}
    >
        Cancelled
    </option>

    <option
        value="completed"

        {{ $booking->status == 'completed' ? 'selected' : '' }}
    >
        Completed
    </option>

    <option
        value="pending"

        {{ $booking->status == 'pending' ? 'selected' : '' }}
    >
        Pending
    </option>

</select>
<!-- butn -->
 <button class="btn btn-outline-primary mt-2" style="margin-left: 20%;">Update Booking</button>
    </div>
</div>
       </div>
       
</form>
  <!-- foerm end -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script>
      AOS.init();
    </script>
</body>
</html>
@endsection

