<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-96">

        <h1 class="text-3xl font-bold text-center text-blue-600 mb-6">
            Register
        </h1>

        <form action="/register" method="POST" class="space-y-4">

            @csrf

            <input type="text" name="name"
                placeholder="Nama"
                class="w-full border p-3 rounded-lg">

            <input type="email" name="email"
                placeholder="Email"
                class="w-full border p-3 rounded-lg">

            <input type="password" name="password"
                placeholder="Password"
                class="w-full border p-3 rounded-lg">

            <select name="role"
                class="w-full border p-3 rounded-lg">

                <option value="konsumen">Konsumen</option>
                <option value="karyawan">Karyawan</option>
                <option value="admin">Admin</option>

            </select>

            <button type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded-lg">
                Register
            </button>

        </form>

    </div>

</body>
</html>