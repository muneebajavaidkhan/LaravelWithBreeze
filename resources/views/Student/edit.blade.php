@extends('Layout.master')
@section('content')
<div class="container"> 
  <a href="{{route('student.index')}}" class = "btn btn-primary text-align-right">View Products</a>
    <br><br><h3>Add Product in Database</h3> <br>

 <form action="{{ route('student.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name" class="fw-bold">Student name:</label>
        <input type="text" class="form-control mt-3" id="name" 
               placeholder="Enter Your Student Name" name="name" 
               value="{{ $student->name }}">
    </div>

    <div class="form-group">
        <label for="email" class="mt-3 fw-bold">Student Email:</label>
        <input type="email" class="form-control mt-3" id="email" 
               placeholder="Enter your Email" name="email" 
               value="{{ $student->email }}">
    </div>

    <div class="form-group">
        <label for="age" class="mt-3 fw-bold">Student Age:</label>
        <input type="number" class="form-control mt-3" id="age" 
               placeholder="Enter your Age" name="age" 
               value="{{ $student->age }}">
    </div>

    <div class="form-group">
        <label for="city" class="mt-3 fw-bold">City:</label>
        <input type="text" class="form-control mt-3" id="city" 
               placeholder="Enter your City" name="city" 
               value="{{ $student->city }}">
    </div>

    <button type="submit" class="btn btn-primary mt-5" name="ins">Submit</button>
</form>

</div>
@endsection