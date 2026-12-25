<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin Utama - Undangan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen text-slate-800">

    <!-- Header Atas -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Admin Utama</h1>
                <p class="text-xs text-slate-500">Kelola daftar pelanggan undangan digital</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="openAddModal()" title="Tambah Pelanggan Baru"
                    class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-sm hover:bg-blue-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </button>
                <a href="{{ url('/admin/logout') }}" title="Keluar"
                    class="w-10 h-10 bg-slate-100 text-slate-600 rounded-xl flex items-center justify-center hover:bg-red-50 hover:text-red-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <!-- Notifikasi -->
        @if (session('success'))
            <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabel Modern dengan Sticky Header -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto max-h-[68vh] overflow-y-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 sticky top-0 z-10">
                        <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Nama Pasangan</th>
                            <th class="px-5 py-3.5">WhatsApp</th>
                            <th class="px-5 py-3.5">Password</th>
                            <th class="px-5 py-3.5">Masa Berlaku</th>
                            <th class="px-5 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($invitations as $inv)
                            @php
                                $isExpired = \Carbon\Carbon::parse($inv->expires_at)->isPast();
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4 font-semibold text-slate-900">
                                    {{ $inv->couple_name }}
                                </td>
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $inv->customer_whatsapp ?? '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <span id="pass-{{ $inv->id }}" class="font-mono text-slate-700 tracking-widest">••••••••</span>
                                        <button onclick="openOtpModal('reveal_password', {{ $inv->id }})" title="Lihat Password (OTP)"
                                            class="p-1.5 rounded-lg text-slate-500 hover:bg-blue-50 hover:text-blue-600 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $isExpired ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ \Carbon\Carbon::parse($inv->expires_at)->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Edit (OTP) -->
                                        <button onclick="openOtpModal('edit_customer', {{ $inv->id }})" title="Edit Pelanggan (OTP)"
                                            class="p-2 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <!-- Hapus (OTP) -->
                                        <button onclick="openOtpModal('delete_customer', {{ $inv->id }})" title="Hapus Pelanggan (OTP)"
                                            class="p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <!-- Kirim Link via Fonnte -->
                                        <a href="{{ url('/admin/send-link/' . $inv->id) }}" title="Kirim Link Login via WhatsApp"
                                            class="p-2 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                                    Belum ada data pelanggan. Klik tombol <strong>+</strong> di kanan atas untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Pop-up Modal Tambah / Edit Pelanggan -->
    <div id="customerModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
            <h2 id="modalTitle" class="text-lg font-bold text-slate-900 mb-4">Tambah Pelanggan Baru</h2>
            <form id="customerForm" action="{{ url('/admin/store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-slate-600">Nama Laki-laki</label>
                    <input type="text" id="groom_name" name="groom_name" oninput="checkFormComplete()"
                        class="w-full mt-1 border border-slate-300 px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-600">Nama Wanita</label>
                    <input type="text" id="bride_name" name="bride_name" oninput="checkFormComplete()"
                        class="w-full mt-1 border border-slate-300 px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-600">Nomor WhatsApp Pelanggan</label>
                    <input type="text" id="customer_whatsapp" name="customer_whatsapp" placeholder="Contoh: 6281234567890" oninput="checkFormComplete()"
                        class="w-full mt-1 border border-slate-300 px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-600">Desain Undangan</label>
                    <select id="design_template" name="design_template" onchange="checkFormComplete()"
                        class="w-full mt-1 border border-slate-300 px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Desain --</option>
                        <option value="template-1">Desain Elegan Gold</option>
                        <option value="template-2">Desain Floral Pastel</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-600">Masa Berlaku Akun</label>
                    <input type="date" id="expires_at" name="expires_at" onchange="checkFormComplete()"
                        class="w-full mt-1 border border-slate-300 px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-600">Password</label>
                    <div class="flex gap-2 mt-1">
                        <input type="text" id="password" name="password"
                            class="w-full border border-slate-300 px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <button type="button" id="btn-generate-password" onclick="generateCustomPassword()"
                            class="hidden bg-slate-800 text-white px-3 py-2 rounded-xl hover:bg-slate-700 transition" title="Buat Password Acak">
                            🎲
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="closeCustomerModal()"
                        class="px-4 py-2 border border-slate-300 rounded-xl text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Pop-up Modal Verifikasi OTP WhatsApp -->
    <div id="otpModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-2xl text-center">
            <h3 class="text-lg font-bold text-slate-900 mb-1">Verifikasi OTP WhatsApp</h3>
            <p id="otpStatus" class="text-xs text-slate-500 mb-4">Mengirim kode OTP ke WhatsApp Admin...</p>
            <input type="text" id="otpCodeInput" maxlength="6" placeholder="000000"
                class="w-full text-center text-2xl tracking-[0.4em] font-mono border border-slate-300 py-2.5 rounded-xl mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <div class="flex justify-center gap-2">
                <button type="button" onclick="closeOtpModal()"
                    class="px-4 py-2 border border-slate-300 rounded-xl text-sm text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="button" onclick="submitOtp()"
                    class="px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition">Verifikasi</button>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let currentOtpAction = '';
        let currentTargetId = null;

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Pelanggan Baru';
            document.getElementById('customerForm').action = "{{ url('/admin/store') }}";
            document.getElementById('customerForm').reset();
            document.getElementById('btn-generate-password').classList.add('hidden');
            document.getElementById('customerModal').classList.remove('hidden');
        }

        function closeCustomerModal() {
            document.getElementById('customerModal').classList.add('hidden');
        }

        function checkFormComplete() {
            const groom = document.getElementById('groom_name').value.trim();
            const bride = document.getElementById('bride_name').value.trim();
            const wa = document.getElementById('customer_whatsapp').value.trim();
            const design = document.getElementById('design_template').value;
            const exp = document.getElementById('expires_at').value;
            const btnGen = document.getElementById('btn-generate-password');

            if (groom && bride && wa && design && exp) {
                btnGen.classList.remove('hidden');
            } else {
                btnGen.classList.add('hidden');
            }
        }

        function generateCustomPassword(length = 8) {
            const chars = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789LI";
            let result = "";
            for (let i = 0; i < length; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('password').value = result;
        }

        // Request OTP ke WhatsApp Admin via Fonnte
        async function openOtpModal(actionType, targetId) {
            currentOtpAction = actionType;
            currentTargetId = targetId;
            document.getElementById('otpCodeInput').value = '';
            document.getElementById('otpStatus').textContent = 'Mengirim kode OTP ke WhatsApp Admin...';
            document.getElementById('otpModal').classList.remove('hidden');

            try {
                const res = await fetch("{{ url('/admin/request-otp') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ action_type: actionType, target_id: targetId })
                });
                const data = await res.json();
                if (res.ok) {
                    document.getElementById('otpStatus').textContent = 'Kode OTP telah dikirim ke WhatsApp Admin.';
                } else {
                    document.getElementById('otpStatus').textContent = data.message || 'Gagal mengirim OTP.';
                }
            } catch (err) {
                document.getElementById('otpStatus').textContent = 'Terjadi kesalahan koneksi.';
            }
        }

        function closeOtpModal() {
            document.getElementById('otpModal').classList.add('hidden');
        }

        async function submitOtp() {
            const code = document.getElementById('otpCodeInput').value.trim();
            if (code.length < 6) {
                alert('Masukkan 6 digit kode OTP!');
                return;
            }

            try {
                const res = await fetch("{{ url('/admin/verify-otp') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        code: code,
                        action_type: currentOtpAction,
                        target_id: currentTargetId
                    })
                });
                const data = await res.json();

                if (!res.ok) {
                    alert(data.message || 'OTP tidak valid.');
                    return;
                }

                closeOtpModal();

                if (currentOtpAction === 'reveal_password') {
                    document.getElementById(`pass-${currentTargetId}`).textContent = data.password;
                } else if (currentOtpAction === 'delete_customer') {
                    window.location.reload();
                } else if (currentOtpAction === 'edit_customer') {
                    document.getElementById('modalTitle').textContent = 'Edit Data Pelanggan';
                    document.getElementById('customerForm').action = `/admin/update/${data.data.id}`;
                    document.getElementById('groom_name').value = data.data.groom_name || '';
                    document.getElementById('bride_name').value = data.data.bride_name || '';
                    document.getElementById('customer_whatsapp').value = data.data.customer_whatsapp || '';
                    document.getElementById('design_template').value = data.data.design_template || '';
                    document.getElementById('expires_at').value = data.data.expires_at || '';
                    document.getElementById('password').value = data.data.password || '';
                    checkFormComplete();
                    document.getElementById('customerModal').classList.remove('hidden');
                }
            } catch (err) {
                alert('Gagal memverifikasi OTP.');
            }
        }
    </script>
</body>

</html>