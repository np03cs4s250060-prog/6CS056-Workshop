
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="/students/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')

        Name:
        <input type="text" name="name"
               value="{{ old('name', $student->name) }}" required><br><br>

        Email:
        <input type="email" name="email"
               value="{{ old('email', $student->email) }}" required><br><br>

        Phone:
        <input type="text" name="phone"
               value="{{ old('phone', $student->phone) }}" required><br><br>

        Address:
        <textarea name="address">{{ old('address', $student->address) }}</textarea><br><br>

        Date of Birth:
        <input type="date" name="date_of_birth"
               value="{{ old('date_of_birth', $student->date_of_birth) }}"><br><br>

        <button type="submit">Update Student</button>
    </form>

    <a href="/students">Back</a>
</body>
</html>
