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
          <th>Service Name</th>
          <th>Service Duration</th>
          <th>Serive Price &nbsp;($)</th>
          <th>Service Status</th>
          <th>Edit</th>
          <th>Delete</th>
        </tr>
      </thead>
      <tbody>
        @if($alldata->isEmpty())
        <tr class="text-center">
            <td>No Data Found</td>
        </tr>
        @else
        @foreach($alldata as $Service)
        <tr>
            <td>{{$Service->id}}</td>
          <td>{{$Service->service_name}}</td>
          <td>{{$Service->service_time}}</td>
          <td>{{$Service->service_price}}</td>    
          <td>{{$Service->is_active}}</td>    
            
           <td><a href="{{route('editservice',$Service->id)}}"><i class="fa-regular fa-pen-to-square"></i></a></td>
            <td><a href="{{route('deleteservice',$Service->id)}}"><i class="fa-solid fa-trash"></i></a></td>      
        </tr>
        @endforeach
        @endif 
      </tbody>
    </table>
  </div>
</div>
@endsection