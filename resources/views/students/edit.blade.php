@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl rounded-xl bg-white p-6 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>

    <form method="POST" action="{{ route('students.update', $student) }}">
        @method('PUT')
        @include('students._form')
    </form>
</div>
@endsection
