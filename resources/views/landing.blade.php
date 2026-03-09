<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SyncTasks - Kelola Tugas Kelompok dengan Mudah</title>
    <link rel="icon" type="image/png" href="{{ asset('images/ikon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Figtree', sans-serif; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .card { background: white; border-radius: 12px; border: 1px solid #f3f4f6; box-shadow: 0 1px 3px rgba(0,0,0,0.06); padding: 20px; }
        .badge { background: #e0f2fe; color: #0284c7; font-weight: 700; font-size: 13px; width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .badge-circle { background: linear-gradient(135deg, #0284c7, #06b6d4); color: white; font-weight: 700; font-size: 13px; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .card-row { display: flex; gap: 16px; background: white; border-radius: 12px; border: 1px solid #f3f4f6; box-shadow: 0 1px 3px rgba(0,0,0,0.06); padding: 20px; }
        .btn-primary { background: linear-gradient(135deg, #0284c7, #06b6d4); color: white; font-size: 14px; font-weight: 600; padding: 12px 28px; border-radius: 8px; text-decoration: none; box-shadow: 0 2px 8px rgba(2,132,199,0.3); }
        .btn-outline { background: white; border: 2px solid #0284c7; color: #0284c7; font-size: 14px; font-weight: 600; padding: 12px 28px; border-radius: 8px; text-decoration: none; }
    </style>
</head>
<body style="background: white; color: #1f2937; margin: 0;">

    {{-- NAVBAR --}}
    <nav style="background: white; border-bottom: 1px solid #f3f4f6; position: sticky; top: 0; z-index: 50;">
        <div style="max-width: 1000px; margin: 0 auto; padding: 8px 24px; display: flex; justify-content: space-between; align-items: center;">
            <img src="{{ asset('images/logo.png') }}" alt="SyncTasks" style="height: 64px;">
            <div style="display: flex; gap: 12px; align-items: center;">
                <a href="{{ route('login') }}"
                   style="font-size: 13px; font-weight: 600; color: #6b7280; padding: 8px 16px; border-radius: 8px; text-decoration: none;">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   style="font-size: 13px; font-weight: 600; background: linear-gradient(135deg, #0284c7, #06b6d4); color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; box-shadow: 0 2px 6px rgba(2,132,199,0.3);">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section style="padding: 80px 24px 64px; background: white; text-align: center;">
        <div style="max-width: 700px; margin: 0 auto;">
            <span style="display: inline-block; background: #e0f2fe; color: #0284c7; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 999px; margin-bottom: 20px; letter-spacing: 2px; text-transform: uppercase;">
                Platform Kolaborasi Tugas Kelompok
            </span>
            <h1 style="font-size: 42px; font-weight: 700; color: #111827; line-height: 1.2; margin-bottom: 20px;">
                Koordinasi Tugas Kelompok <br>
                <span style="background: linear-gradient(135deg, #0284c7, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Jadi Lebih Mudah
                </span>
            </h1>
            <p style="color: #9ca3af; font-size: 15px; margin-bottom: 36px; line-height: 1.7;">
                SyncTasks membantu kelompokmu membagi tugas, memantau progress, dan memastikan semua pekerjaan selesai tepat waktu.
            </p>
            <div style="display: flex; justify-content: center; gap: 12px;">
                <a href="{{ route('register') }}" class="btn-primary">Mulai Sekarang</a>
                <a href="{{ route('login') }}" class="btn-outline">Masuk ke Akun</a>
            </div>
        </div>
    </section>

    {{-- MASALAH --}}
    <section style="padding: 80px 24px; background: #f9fafb;">
        <div style="max-width: 1000px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 48px;">
                <h2 style="font-size: 22px; font-weight: 700; color: #1f2937; margin-bottom: 8px;">Masalah yang Sering Terjadi</h2>
                <p style="color: #9ca3af; font-size: 13px;">Familiar dengan situasi ini?</p>
            </div>
            <div class="grid-3">
                <div class="card">
                    <p style="font-size: 24px; margin-bottom: 12px;">❓</p>
                    <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 8px; font-size: 13px;">Tidak tahu siapa mengerjakan apa</h3>
                    <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Pembagian tugas tidak jelas, akhirnya ada yang tumpang tindih atau tidak dikerjakan.</p>
                </div>
                <div class="card">
                    <p style="font-size: 24px; margin-bottom: 12px;">👀</p>
                    <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 8px; font-size: 13px;">Susah pantau progress anggota</h3>
                    <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Ketua harus tanya satu per satu lewat chat untuk tahu sudah sejauh mana tugasnya.</p>
                </div>
                <div class="card">
                    <p style="font-size: 24px; margin-bottom: 12px;">⏰</p>
                    <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 8px; font-size: 13px;">Deadline terlewat tanpa disadari</h3>
                    <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Tidak ada yang memantau deadline, tugas baru diingat saat sudah terlambat.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section style="padding: 80px 24px; background: white;">
        <div style="max-width: 1000px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 48px;">
                <h2 style="font-size: 22px; font-weight: 700; color: #1f2937; margin-bottom: 8px;">Fitur SyncTasks</h2>
                <p style="color: #9ca3af; font-size: 13px;">Semua yang kamu butuhkan untuk koordinasi kelompok</p>
            </div>
            <div class="grid-2">
                <div class="card-row">
                    <div class="badge">1</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Buat & Kelola Kelompok</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Buat kelompok dan undang anggota dengan kode unik. Satu akun bisa masuk ke banyak kelompok sekaligus.</p>
                    </div>
                </div>
                <div class="card-row">
                    <div class="badge">2</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Assign Tugas ke Anggota</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Ketua bisa langsung assign tugas ke anggota tertentu lengkap dengan deadline dan deskripsi.</p>
                    </div>
                </div>
                <div class="card-row">
                    <div class="badge">3</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Pantau Status Tugas</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Anggota update status tugasnya sendiri. Ketua bisa lihat semua progress secara langsung.</p>
                    </div>
                </div>
                <div class="card-row">
                    <div class="badge">4</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Peran yang Jelas</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Ketua punya kontrol penuh, anggota fokus ke tugasnya. Tidak ada yang bisa ubah tugas orang lain.</p>
                    </div>
                </div>
                <div class="card-row">
                    <div class="badge">5</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Upload File Tugas</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Anggota bisa upload file hasil tugasnya. Ketua bisa download dan review langsung dari dashboard.</p>
                    </div>
                </div>
                <div class="card-row">
                    <div class="badge">6</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Catatan per Tugas</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Anggota bisa tambahkan catatan pada setiap tugas untuk memberikan konteks tambahan ke ketua.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section style="padding: 80px 24px; background: #f9fafb;">
        <div style="max-width: 700px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 48px;">
                <h2 style="font-size: 22px; font-weight: 700; color: #1f2937; margin-bottom: 8px;">Cara Pakai SyncTasks</h2>
                <p style="color: #9ca3af; font-size: 13px;">Mulai dalam 3 langkah mudah</p>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div class="card-row">
                    <div class="badge-circle">1</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Daftar & Buat Kelompok</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Buat akun gratis, lalu buat kelompok baru. Kamu otomatis jadi ketua dan mendapat kode unik kelompok.</p>
                    </div>
                </div>
                <div class="card-row">
                    <div class="badge-circle">2</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Undang Anggota</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Share kode unik ke anggota kelompokmu. Mereka daftar akun lalu masukkan kode untuk bergabung.</p>
                    </div>
                </div>
                <div class="card-row">
                    <div class="badge-circle">3</div>
                    <div>
                        <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 4px; font-size: 13px;">Assign, Upload & Pantau</h3>
                        <p style="font-size: 12px; color: #9ca3af; line-height: 1.6;">Assign tugas ke anggota. Anggota kerjakan dan upload hasilnya. Ketua pantau semua progress dari dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section style="padding: 80px 24px; background: #f9fafb; text-align: center;">
        <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 20px; padding: 48px 40px; box-shadow: 0 4px 24px rgba(2,132,199,0.1); border: 1px solid #e0f2fe;">
            <img src="{{ asset('images/logo.png') }}" alt="SyncTasks" style="height: 64px; margin: 0 auto 20px;">
            <h2 style="font-size: 22px; font-weight: 700; color: #111827; margin-bottom: 12px;">Siap Coba SyncTasks?</h2>
            <p style="color: #9ca3af; font-size: 13px; margin-bottom: 32px;">Gratis, mudah dipakai, dan langsung bisa digunakan bersama kelompokmu.</p>
            <a href="{{ route('register') }}" class="btn-primary">
                Daftar Sekarang
            </a>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer style="background: white; border-top: 1px solid #f3f4f6; padding: 20px 24px; text-align: center;">
        <p style="font-size: 12px; color: #9ca3af;">
            &copy; {{ date('Y') }} SyncTasks. Dibuat untuk memudahkan koordinasi tugas kelompok.
        </p>
    </footer>

</body>
</html>