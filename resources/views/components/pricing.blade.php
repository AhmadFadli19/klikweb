<section id="pricing" class="kw-section"><div class="kw-container"><div class="kw-section-heading"><div><p class="eyebrow-blue">03 / LAYANAN KHUSUS</p><h2>Butuh lebih?<br>Mari bangun bersama.</h2></div><p>Punya kebutuhan di luar landing page sederhana? Diskusikan ruang lingkup dan pengerjaannya bersama tim. Biaya disusun sesuai kebutuhan.</p></div><div class="kw-services" id="solutions">
    @foreach([
        ['Starter', 'Untuk langkah digital pertama.', ['Landing page atau profil usaha', 'Struktur informasi dan kontak', 'Tampilan responsif']],
        ['Company Profile', 'Untuk cerita perusahaan yang lebih lengkap.', ['Profil, layanan, dan tim', 'Beberapa halaman sesuai kebutuhan', 'Pengelolaan konten sesuai kesepakatan']],
        ['Custom', 'Untuk kebutuhan yang lebih spesifik.', ['Diskusi kebutuhan dan alur pengguna', 'Rancangan fitur serta integrasi', 'Lingkup, jadwal, dan biaya disepakati']],
    ] as [$name,$description,$features])
    <article class="kw-service"><p class="eyebrow-blue">PENGERJAAN OLEH TIM</p><h3>{{ $name }}</h3><p>{{ $description }}</p><ul>@foreach($features as $feature)<li>{{ $feature }}</li>@endforeach</ul><p class="kw-service-price">Penawaran sesuai kebutuhan</p><a class="kw-button secondary" href="#contact">Diskusikan kebutuhan ↗</a></article>
    @endforeach
</div></div></section>
