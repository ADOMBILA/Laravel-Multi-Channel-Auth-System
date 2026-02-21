<!DOCTYPE html>
<html>
<head>
    <title>Set New Password</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Create New Password</h2>

    @if ($errors->any())
        <div class="mb-4 text-red-600 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ url('/password/sms/reset') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-2 text-sm font-medium">New Password</label>
            <input type="password" name="password" required
                class="w-full px-4 py-2 border rounded-md focus:ring focus:ring-blue-200">
        </div>

        <div class="mb-6">
            <label class="block mb-2 text-sm font-medium">Confirm Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full px-4 py-2 border rounded-md focus:ring focus:ring-blue-200">
        </div>

        <button type="submit"
            class="w-full bg-green-600 text-white py-2 rounded-md hover:bg-green-700">
            Reset Password
        </button>
    </form>
</div>

</body>
</html>
