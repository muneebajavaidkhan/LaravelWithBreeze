@extends('layout.master')
@section('content')


<div class="container"> 
  <a href="{{route('student.index')}}" class = "btn btn-primary text-align-right">View Products</a>
    <br><br><h3>Add Product in Database</h3> <br>

    <form action="{{route('student.store')}}" method="POST" >
       @csrf
        <div class="form-group">
            <label for="name" class="fw-bold">Student name:</label>
            <input type="text" class="form-control mt-3" id="name" 
            placeholder="Enter Your Student Name" name="name" >

        </div>

      
        <div class="form-group">
            <label for="pwd" class = "mt-3 fw-bold">Student Email:</label>
            <input type="email" class="form-control mt-3" id="edu" 
            placeholder="Enter your Email" name="email" >

            
        </div>
        <div class="form-group">
            <label for="pwd" class = "mt-3 fw-bold">Student Age:</label>
            <input type="number" class="form-control mt-3" id="edu" 
            placeholder="Enter your Age" name="age" >


        </div>
        <div class="form-group">
            <label for="pwd" class = "mt-3 fw-bold">City:</label>
            <input type="text" class="form-control mt-3" id="edu" 
            placeholder="Enter your City" name="city" >


        </div>
      

        <button type="submit" class="btn btn-primary mt-5" name="ins">Submit</button>
    </form>
</div>

@endsection