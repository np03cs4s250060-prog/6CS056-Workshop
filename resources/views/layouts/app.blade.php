<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-800 antialiased overflow-x-hidden">

    @auth
    <nav class="bg-gray-900 text-white shadow-md">
        <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                <a href="{{ route('courses.index') }}"
                   class="font-semibold hover:text-blue-300">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="font-semibold hover:text-blue-300">
                    Students
                </a>

                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}"
                       class="font-semibold hover:text-blue-300">
                        Admin Dashboard
                    </a>
                @endif
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 font-medium text-white hover:bg-red-700">
                    Logout
                </button>
            </form>

        </div>
    </nav>
    @endauth

    <main class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

        @if(session('success'))
            <p class="mb-4 rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </p>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-700">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
