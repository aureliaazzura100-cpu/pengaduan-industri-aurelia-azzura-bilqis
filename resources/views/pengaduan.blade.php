<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-xl shadow-lg">

        <h1 @if(session('success'))
    <div class="bg-green-200 text-green-800 p-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif
        </h1>

        <form action="/pengaduan" method="POST" class="space-y-5">

            @csrf

            <div>
                <label class="block mb-2 font-semibold">
                    Nama
                </label>

                <input type="text"
                    name="nama"
                    class="w-full border rounded-lg p-3"
                    placeholder="Masukkan nama">
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    Email
                </label>

                <input type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    placeholder="Masukkan email">
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    Keluhan
                </label>

                <textarea
                    name="keluhan"
                    rows="5"
                    class="w-full border rounded-lg p-3"
                    placeholder="Tulis keluhan"></textarea>
            </div>

            <button type="submit"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Kirim Pengaduan
            </button>

        </form>

    </div>

</body>
</html>