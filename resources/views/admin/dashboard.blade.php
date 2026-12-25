<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Utama - Undangan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Header Atas -->
    <header class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">Admin Utama - Daftar Pelanggan</h1>
        <!-- Tombol Ikon Plus (+) untuk Tambah Pelanggan -->
        <button onclick="document.getElementById('addModal').classList.remove('hidden')"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-blue-700">
            <span class="text-lg font-bold">+</span> Tambah Pelanggan
        </button>
    </header>

    <!-- Tabel Daftar Pelanggan -->
    <main class="p-6 max-w-6xl mx-auto">
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">Nama Pasangan</th>
                        <th class="p-4">Password</th>
                        <th class="p-4">Masa Berlaku</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invitations as $inv)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4 font-semibold">{{ $inv->couple_name }}</td>
                            <td class="p-4">
                                <span id="pass-{{ $inv->id }}">••••••••</span>
                                <button onclick="requestOtp('reveal_password', {{ $inv->id }})"
                                    class="ml-2 text-blue-600 text-sm underline">Lihat</button>
                            </td>
                            <td class="p-4">{{ $inv->expires_at }}</td>
                            <td class="p-4 flex justify-center gap-2">
                                <button onclick="requestOtp('edit_customer', {{ $inv->id }})"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</button>
                                <button onclick="requestOtp('delete_customer', {{ $inv->id }})"
                                    class="bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                                <a href="/admin/send-link/{{ $inv->id }}" target="_blank"
                                    class="bg-green-600 text-white px-3 py-1 rounded text-sm">Kirim Link</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

    <!-- Pop-up Modal Tambah Pelanggan -->
    <div id="addModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-xl">
            <h2 class="text-lg font-bold mb-4">Tambah Pelanggan Baru</h2>
            <form id="formAddCustomer" action="{{ url('/admin/store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="text-sm font-medium">Nama Laki-laki</label>
                    <input type="text" id="groom_name" name="groom_name" oninput="checkFormComplete()"
                        class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="text-sm font-medium">Nama Wanita</label>
                    <input type="text" id="bride_name" name="bride_name" oninput="checkFormComplete()"
                        class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="text-sm font-medium">Desain Undangan</label>
                    <select id="design_template" name="design_template" onchange="checkFormComplete()"
                        class="w-full border p-2 rounded" required>
                        <option value="">-- Pilih Desain --</option>
                        <option value="template-1">Desain Elegan Gold</option>
                        <option value="template-2">Desain Floral Pastel</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">Masa Berlaku Akun</label>
                    <input type="date" id="expires_at" name="expires_at" onchange="checkFormComplete()"
                        class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="text-sm font-medium">Password</label>
                    <div class="flex gap-2">
                        <input type="text" id="password" name="password" class="w-full border p-2 rounded" required>
                        <button type="button" id="btn-generate-password" onclick="generateCustomPassword()"
                            class="hidden bg-gray-800 text-white px-3 py-2 rounded text-sm" title="Buat Password Acak">
                            🎲
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')"
                        class="px-4 py-2 border rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript Form & Generator Password -->
    <script>
        // Cek kelengkapan form
        function checkFormComplete() {
            const groom = document.getElementById('groom_name').value.trim();
            const bride = document.getElementById('bride_name').value.trim();
            const design = document.getElementById('design_template').value;
            const exp = document.getElementById('expires_at').value;
            const btnGen = document.getElementById('btn-generate-password');

            if (groom && bride && design && exp) {
                btnGen.classList.remove('hidden');
            } else {
                btnGen.classList.add('hidden');
            }
        }

        // Generator Password (Tanpa 'l' dan 'i' kecil, hanya 'L' dan 'I' kapital)
        function generateCustomPassword(length = 8) {
            const chars = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789LI";
            let result = "";
            for (let i = 0; i < length; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('password').value = result;
        }
    </script>
</body>

</html>
