<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="hero-container mb-4">
 <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= base_url('assets/img/hero-1.jpg') ?>" class="d-block w-100" alt="Pemandangan Merauke 1">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url('assets/img/hero-2.jpg') ?>" class="d-block w-100" alt="Pemandangan Merauke 2">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url('assets/img/hero-3.jpg') ?>" class="d-block w-100" alt="Pemandangan Merauke 3">
            </div>
        </div>
    </div>

   <div class="hero-text-overlay">
    <div class="container">
        <h1 class="display-4 fw-bold" data-aos="fade-down">Jelajahi Pesona Ujung Timur Indonesia</h1>
        
        <p class="fs-4" data-aos="fade-up">Temukan Tempat-Tempat Menakjubkan Di Merauke, Dari Alam Liar Hingga Kuliner Khas Yang Tak Terlupakan.</p>

        <p class="fs-5 mt-3" id="realtime-clock" data-aos="fade-up" data-aos-delay="100"></p>
    </div>
</div>
</div>

<h2 class="text-center mb-4">DESTINASI POPULER DI MERAUKE</h2>

<div class="row mb-5">
    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-sm h-100">
            <img src="<?= base_url('assets/img/destinasi-1.jpg') ?>" class="card-img-top" alt="Destinasi 1" style="height: 220px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">ANASAI BEACH</h5>
                <p class="card-text">“Nikmati keindahan Anasai Beach surga tersembunyi di ujung Papua. Dikenal sebagai Serengeti-nya Papua, pantai ini memadukan keaslian alam dan pesona budaya lokal yang menenangkan jiwa.”</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card shadow-sm h-100">
            <img src="<?= base_url('assets/img/destinasi-2.jpg') ?>" class="card-img-top" alt="Destinasi 2" style="height: 220px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">PLBN SOTA</h5>
                <p class="card-text">“Melangkah ke ujung timur Indonesia di PLBN Sota! Selain menjadi pintu batas negara, tempat ini menawarkan panorama eksotis dan pengalaman wisata penuh makna.”</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card shadow-sm h-100">
            <img src="<?= base_url('assets/img/destinasi-3.jpg') ?>" class="card-img-top" alt="Destinasi 3" style="height: 220px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">TABLEM COUNTRY</h5>
                <p class="card-text">“Tablem Country — destinasi wisata unik bernuansa futuristik yang menampilkan perpaduan budaya dan modernitas. Tempat ini menjadi ikon impian baru bagi generasi muda Merauke.”</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
        </div>
    </div>
</div>

<h2 class="text-center mb-4">KULINER KHAS MERAUKE</h2> <div class="row mb-5">
    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-sm h-100">
            <img src="<?= base_url('assets/img/kuliner-1.jpg') ?>" class="card-img-top" alt="Kuliner 1" style="height: 220px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">PAPEDA KUAH KUNING</h5>
                <p class="card-text">“Setiap suapan papeda bercerita tentang laut Arafura dan rempah yang menyatu dalam kuah kuning yang menggugah selera 🐟💛”</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card shadow-sm h-100">
            <img src="<?= base_url('assets/img/kuliner-2.jpg') ?>" class="card-img-top" alt="Kuliner 2" style="height: 220px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">SATE RUSA</h5>
                <p class="card-text">“Sate rusa Merauke — daging lembut berpadu aroma asap yang menggoda, menghadirkan cita rasa eksotis dari ujung timur Nusantara.”</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card shadow-sm h-100">
            <img src="<?= base_url('assets/img/kuliner-3.jpg') ?>" class="card-img-top" alt="Kuliner 3" style="height: 220px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">NASI GORENG SEAFOOD</h5>
                <p class="card-text">“Nasi goreng khas Merauke — sederhana tapi kaya rasa, berpadu rempah dan cinta dari ujung timur Indonesia 🍚🌅”</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <?php if (!empty($places)) : ?>
        <?php foreach ($places as $place) : ?>
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <div class="card h-100">
                    <img src="/uploads/<?= $place['gambar'] ?? 'default.jpg'; ?>" class="card-img-top" alt="<?= $place['nama_tempat']; ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($place['nama_tempat']); ?></h5>
                        <p class="card-text"><?= esc(word_limiter($place['deskripsi'], 15)); ?></p>
                        <a href="#" class="btn btn-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
    <?php endif; ?>
</div>

<style>
    /* Container utama untuk hero section agar posisi teks bisa diatur */
    .hero-container {
        position: relative;
        text-align: center;
        color: white;
    }

    /* Mengatur gambar di dalam carousel agar ukurannya seragam dan tidak terlalu besar */
    #heroCarousel .carousel-item img {
        height: 68vh; /* Tinggi carousel adalah 60% dari tinggi layar */
        object-fit: cover; /* Membuat gambar menutupi area tanpa gepeng */
        filter: brightness(60%); /* Membuat gambar sedikit lebih gelap agar teks terbaca */
    }

    #heroCarousel .carousel-item {
    transition-duration: 1.1s;/* 1.5 detik untuk efek fade yang sangat halus */
}
    .hero-text-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        z-index: 10; /* Memastikan teks berada di atas gambar */
    }

    /* Bayangan untuk teks agar tetap terbaca */
    .hero-text-overlay h1, .hero-text-overlay p {
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    /* CSS untuk animasi kartu destinasi */
    .card {
        transition: all 0.3s ease-in-out;
        overflow: hidden;
    }
    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    .card .card-img-top {
        transition: transform 0.3s ease-in-out;
    }
    .card:hover .card-img-top {
        transform: scale(1.1);
    }
</style>

<script>
    function updateClock() {
        const clockElement = document.getElementById('realtime-clock');
        if (clockElement) {
            const now = new Date();

            // Array untuk nama hari dan bulan dalam Bahasa Indonesia
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            // Format Tanggal
            const dayName = days[now.getDay()];
            const day = now.getDate();
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();

            // Format Waktu
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            // Gabungkan dan tampilkan
            clockElement.textContent = `${dayName}, ${day} ${monthName} ${year} | ${hours}:${minutes}:${seconds} WIT`;
        }
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>

<?= $this->endSection() ?>