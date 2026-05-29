@extends('Admin.Sidebar');
@section('admin')
<style>
  :root {
  font-family: sans-serif;
  padding: 3rem;
}

.table-wrapper {
  position: relative;
  border-radius: 0.5rem;
  overflow: hidden;

  &::after {
    --shadow-size: 20px;
    content: "";
    position: absolute;
    inset: 0;
    box-shadow: inset 0 calc(var(--shadow-size) * -1) var(--shadow-size) calc(var(--shadow-size) * -1) rgb(0 0 0 / 0.35);
    pointer-events: none;
  }
}

.table-container {
  max-height: 24rem;
  overflow: auto;
  height: 100%;
}

table {
  width: 100%;
  border-collapse: separate; /* make border sticky */
}

th,
td {
  border: none;
  padding: 1rem 2rem;
  text-align: left;

  &:last-of-type {
    text-align: right;
  }
}

th {
  background-color: #d0f0ee;
  color: #15928a;
  font-weight: bold;
  position: sticky;
  top: 0;
  border-bottom: 2px solid #15928a;
}

tbody {
  tr:nth-of-type(even) {
    background-color: hsl(0 0 95);
  }
}

</style>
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
<div class="table-wrapper mt-5 mb-5">
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Staff Name</th>
          <th>Staff Role</th>
          <th>Staff's Services</th>
          <th>Start time</th>
          <th>End Time</th>
          <th>Availability</th>
          <th>Edit</th>
          <th>Delete</th>
        </tr>
      </thead>
      <tbody>
        @if($staff->isEmpty())
        <tr class="text-center">
            <td>No Data Found</td>
        </tr>
        @else
       @foreach($staff as $member)

<tr>

    <td>{{ $member->id }}</td>

    <td>{{ $member->full_name }}</td>

    <td>{{ $member->role }}</td>

    <td>

        @foreach($member->services as $service)

            {{ $service->service_name }} <br>

        @endforeach

    </td>

    <td>{{ $member->start_time }}</td>

    <td>{{ $member->end_time }}</td>

    <td>{{ $member->is_available }}</td>

    <td>
        <a href="{{ route('editstaff', $member->id) }}">
            <i class="fa-regular fa-pen-to-square"></i>
        </a>
    </td>

    <td>
        <a href="{{ route('deletestaff', $member->id) }}">
           <i class="fa-solid fa-trash"></i>
        </a>
    </td>

</tr>

@endforeach
      </tbody>
    </table>
    @endif
  </div>
</div>
@endsection