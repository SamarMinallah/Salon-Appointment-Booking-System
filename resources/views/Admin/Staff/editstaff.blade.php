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
   <form action="{{route('updatestaff',$result->id)}}" method="post">
  @csrf
    <div class="container mt-5">
    <div class="row">
       <div class="col-md-8 offset-3">
         <section>
  <h2>Add Staff Name</h2>
  <input class="c-textarea --auto"  placeholder="Staff Name" name="staff_name" value="{{$result->full_name}}"></input>
  @error("staff_name")
  <p class="text-danger">{{$message}}</p>
  @enderror
</section>
<!-- price -->
 <section>
  <h2>Add Staff Role</h2>
  <input class="c-textarea --auto" name="role" type="text" placeholder="Staff Role" value="{{$result->role}}"></input>
  @error("role")
  <p class="text-danger">{{$message}}</p>
  @enderror
</section>
<!-- start_time -->
<section>
  <h2>Add Staff's Start Timing</h2>
  <input class="c-textarea --auto" name="start_time" type="time" placeholder="Staff's Start Timing" value="{{$result->start_time}}">
</input>
@error("start_time")
  <p class="text-danger">{{$message}}</p>
  @enderror
</section>
<!-- end time -->
<section>
  <h2>Add Staff's End Timing</h2>
  <input class="c-textarea --auto" name="end_time" type="time" placeholder="Staff's End Timing" value="{{$result->end_time}}">
</input>
@error("end_time")
  <p class="text-danger">{{$message}}</p>
  @enderror
</section>
<!-- services -->
<h6>Staff's Services</h6>
@foreach($services as $service)

    <div>

        <input
            type="checkbox"
            name="service_id[]"
            value="{{ $service->id }}"

            {{ $result->services->contains($service->id) ? 'checked' : '' }}
        >

        {{ $service->service_name }}

    </div>

@endforeach
<!-- is active -->
 <section class="c-textarea --auto">
 <h2>Add Staff Availabilty</h2>
<select name="status">
    <option value="1">Active</option>
    <option value="0">Inactive</option>
</select>
</section>

 <button class="btn btn-outline-primary mt-2" style="margin-left: 20%;">Update staff</button>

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
