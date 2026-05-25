<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-96">
        <h1 class="text-3xl font-bold text-center text-blue-600 mb-6">
            Login
        </h1>

        <form>
            <div class="mb-4">
                <label class="block mb-2">Email</label>
                <input type="email"
                    class="w-full border p-3 rounded-lg"
                    placeholder="Masukkan email">
            </div>

            <div class="mb-4">
                <label class="block mb-2">Password</label>
                <input type="password"
                    class="w-full border p-3 rounded-lg"
                    placeholder="Masukkan password">
            </div>

            <button
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
                Masuk
            </button>
        </form>
    </div>

</body>
</html>