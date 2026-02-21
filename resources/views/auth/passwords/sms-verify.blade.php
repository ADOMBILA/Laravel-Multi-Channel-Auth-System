<!DOCTYPE html>
<html>
<head>
    <title>Verify SMS Code</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Enter Verification Code</h2>

    @if ($errors->any())
        <div class="mb-4 text-red-600 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ url('/password/sms/verify') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-2 text-sm font-medium">6-Digit Code</label>
            <input type="text" name="code" required
                class="w-full px-4 py-2 border rounded-md focus:ring focus:ring-blue-200">
        </div>

        <button type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">
            Verify Code
        </button>
    </form>
</div>

</body>
</html>
