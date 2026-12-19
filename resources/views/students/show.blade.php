@extends('layouts.app')
@section('content')
<h1>{{ $student->name }}</h1>
<p>Email: {{ $student->email }}</p>
<p>Phone: {{ $student->phone }}</p>
<p>Address: {{ $student->address }}</p>
<p>Date of birth: {{ $student->date_of_birth }}</p>
<a href="{{ route('students.index') }}">Back</a>
@endsection
