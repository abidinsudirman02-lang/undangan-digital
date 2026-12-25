<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Undangan - {{ $invitation->couple_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AOS Animation (muncul kembali saat scroll naik & turun) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Cropper.js untuk edit/crop foto galeri -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
</head>

<body class="bg-gray-100 {{ $isExpired ? 'overflow-hidden' : '' }}">

    <!-- POP-UP KADALUARSA (TIDAK BISA DIHILANGKAN & MENGUNCI MENU) -->
    @if ($isExpired)
        <div class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl p-6 max-w-md text-center shadow-2xl">
                <h2 class="text-2xl font-bold text-red-600 mb-2">Akun Kadaluarsa</h2>
                <p class="text-gray-700">Masa aktif akun undangan digital Anda telah berakhir. Silakan hubungi admin
                    utama untuk melakukan perpanjangan.</p>
            </div>
        </div>
    @endif

    <!-- TOMBOL MELAYANG DI SAMPING PREVIEW -->
    <div
        class="fixed right-6 top-1/2 -translate-y-1/2 z-40 flex flex-col gap-3 {{ $isExpired ? 'pointer-events-none opacity-40' : '' }}">
        <!-- Ikon Pensil (Buka Form Edit) -->
        <button onclick="toggleModal('editModal')"
            class="w-12 h-12 bg-blue-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700"
            title="Edit Undangan">
            ✏️
        </button>
        <!-- Ikon Kirim (Tepat di bawah tombol pensil) -->
        <button onclick="toggleModal('sendModal')"
            class="w-12 h-12 bg-green-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-green-700"
            title="Kirim Undangan">
            📤
        </button>
    </div>

    <!-- PREVIEW UNDANGAN DIGITAL -->
    <div id="preview-area" class="max-w-md mx-auto bg-white min-h-screen shadow-2xl overflow-hidden">
        <!-- Hero -->
        <section class="min-h-screen flex flex-col items-center justify-center p-6 text-center bg-amber-50"
            data-aos="fade-up">
            <p class="uppercase tracking-widest text-sm text-amber-700">The Wedding Of</p>
            <h1 class="text-4xl font-serif font-bold my-4">
                <span id="prev-groom-nick">{{ $invitation->groom_nickname ?? 'Pria' }}</span> &
                <span id="prev-bride-nick">{{ $invitation->bride_nickname ?? 'Wanita' }}</span>
            </h1>
        </section>

        <!-- Mempelai & Orang Tua -->
        <section class="p-8 text-center" data-aos="fade-up">
            <h2 class="text-xl font-bold" id="prev-groom-full">{{ $invitation->groom_full_name }}</h2>
            <p id="prev-parents-groom"
                class="{{ $invitation->show_parents ? '' : 'hidden' }} text-sm text-gray-600 mb-6">
                Putra ke-{{ $invitation->groom_child_order }} dari Bpk. {{ $invitation->groom_father }} & Ibu
                {{ $invitation->groom_mother }}
            </p>

            <h2 class="text-xl font-bold mt-4" id="prev-bride-full">{{ $invitation->bride_full_name }}</h2>
            <p id="prev-parents-bride" class="{{ $invitation->show_parents ? '' : 'hidden' }} text-sm text-gray-600">
                Putri ke-{{ $invitation->bride_child_order }} dari Bpk. {{ $invitation->bride_father }} & Ibu
                {{ $invitation->bride_mother }}
            </p>
        </section>

        <!-- Galeri Otomatis -->
        <section id="prev-gallery-section" class="{{ $invitation->show_gallery ? '' : 'hidden' }} p-6 bg-gray-50"
            data-aos="zoom-in">
            <h3 class="text-center font-bold mb-4">Galeri Bahagia</h3>
            <div id="gallery-slider" class="relative w-full h-64 overflow-hidden rounded-lg">
                <!-- Foto bergeser otomatis satu per satu via JS -->
            </div>
        </section>

        <!-- Lokasi Maps -->
        <section id="prev-maps-section" class="{{ $invitation->show_maps ? '' : 'hidden' }} p-6" data-aos="fade-up">
            <h3 class="text-center font-bold mb-2">Lokasi Acara</h3>
            <div class="w-full h-64 rounded-lg overflow-hidden border">
                <iframe id="prev-maps-iframe" src="{{ $invitation->maps_embed_code }}" class="w-full h-full"
                    allowfullscreen loading="lazy"></iframe>
            </div>
        </section>

        <!-- Gift / Hadiah -->
        <section id="prev-gift-section" class="{{ $invitation->show_gifts ? '' : 'hidden' }} p-6 bg-amber-50"
            data-aos="fade-up">
            <h3 class="text-center font-bold mb-4">Kirim Hadiah</h3>
            <div id="prev-gift-list" class="space-y-3"></div>
        </section>

        <!-- Komentar -->
        <section id="prev-comment-section" class="{{ $invitation->show_comments ? '' : 'hidden' }} p-6"
            data-aos="fade-up">
            <h3 class="text-center font-bold mb-4">Ucapan & Doa</h3>
            <form action="/comment" method="POST" class="space-y-2 mb-4">
                @csrf
                <input type="text" name="name" placeholder="Nama / Inisial / Anonim"
                    class="w-full border p-2 rounded">
                <textarea name="message" placeholder="Tulis ucapan..." class="w-full border p-2 rounded"></textarea>
                <button class="w-full bg-amber-600 text-white py-2 rounded">Kirim Ucapan</button>
            </form>
        </section>
    </div>

    <script>
        // Animasi muncul kembali setiap kali scroll naik atau turun
        AOS.init({
            once: false,
            mirror: true,
            duration: 800
        });

        function toggleModal(id) {
            document.getElementById(id).classList.toggle('hidden');
        }
    </script>
</body>

</html>
