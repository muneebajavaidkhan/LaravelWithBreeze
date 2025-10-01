
@extends('Student.layout')

@section('student-content')
<div class="container">
      <button><a href="{{route('student.create')}}" class = "btn btn-primary">Add Student</a></button>
        @if(session('success'))
        <p>{{ session('success') }}</p>
        @endif
        <h1>Student List</h1>
        <table class="table">
            <thead>
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Age</th>
                <th scope="col">City</th>
              </tr>
            </thead>
            <tbody>
                @foreach ($students as $stud)
                    <tr>
                        <td>{{ $stud->id }}</td>
                        <td>{{ $stud->name }}</td>
                        <td>{{ $stud->email }}</td>
                        <td>{{ $stud->age }}</td>
                        <td>{{ $stud->city }}</td>
                        <td><a href="{{route('student.edit', $stud->id)}}" class = "btn btn-primary">Edit</a></td>
                        <td>
                          <form action="{{route('student.destroy', $stud->id)}}" method="POST">
                            @csrf 
                            @method('DELETE')
                            <input type="submit" value="Delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')"
                        
                            ></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
          </table>
    </div>
@endsection

<!-- 
<x-app-layout>
    <div class="container">
      <button><a href="{{route('student.create')}}" class = "btn btn-primary">Add Student</a></button>
        @if(session('success'))
        <p>{{ session('success') }}</p>
        @endif
        <h1>Student List</h1>
        <table class="table">
            <thead>
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Age</th>
                <th scope="col">City</th>
              </tr>
            </thead>
            <tbody>
                @foreach ($students as $stud)
                    <tr>
                        <td>{{ $stud->id }}</td>
                        <td>{{ $stud->name }}</td>
                        <td>{{ $stud->email }}</td>
                        <td>{{ $stud->age }}</td>
                        <td>{{ $stud->city }}</td>
                        <td><a href="{{route('student.edit', $stud->id)}}" class = "btn btn-primary">Edit</a></td>
                        <td>
                          <form action="{{route('student.destroy', $stud->id)}}" method="POST">
                            @csrf 
                            @method('DELETE')
                            <input type="submit" value="Delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')"
                        
                            ></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
          </table>
    </div>
</x-app-layout> -->
