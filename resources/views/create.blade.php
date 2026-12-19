
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h1>Add Student</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="/students" method="POST">
        @csrf

        Name: <input type="text" name="name" value="{{ old('name') }}" required><br><br>
        Email: <input type="email" name="email" value="{{ old('email') }}" required><br><br>
        Phone: <input type="text" name="phone" value="{{ old('phone') }}" required><br><br>
        Address: <textarea name="address">{{ old('address') }}</textarea><br><br>
        Date of Birth: <input type="date" name="date_of_birth"><br><br>

        <button type="submit">Save Student</button>
    </form>

    <a href="/students">Back</a>
</body>
</html>
