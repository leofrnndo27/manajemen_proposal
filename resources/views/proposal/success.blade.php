<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposal Berhasil Dikirim</title>

    {{-- Panggil Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Pastikan Bootstrap Icons tersedia untuk icon check --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        /* Definisi Warna Utama */
        :root {
            --main-green: #0D4A2B;
            --secondary-green: #166534;
            --light-bg: #E9ECEF;
            --dark-text: #343a40;
        }

        {{-- Pengaturan Dasar Body --}}
        body {
            background-color: var(--light-bg);
            font-family: 'Poppins', sans-serif;
            color: #495057;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- HEADER & FOOTER Styling --- */
        .header {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-bottom: 3px solid var(--secondary-green);
        }
        .header img { height: 40px; }
        .header span { font-weight: 700; font-size: 1.25rem; color: var(--secondary-green); }
        .footer {
            background-color: var(--main-green);
            color: white;
            padding: 1.5rem 0;
            margin-top: auto;
        }

        /* --- KONTEN UTAMA (Tengah Halaman) --- */
        .main-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }

        /* --- KARTU SUKSES (Animasi & Tampilan) --- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .success-card {
            background-color: #ffffff;
            border: none;
            border-radius: 1.5rem;
            padding: 4rem 3rem;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15); /* Shadow lebih menonjol */
            max-width: 650px;
            width: 90%;
            text-align: center;
            animation: fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        /* Icon dengan background circle */
        .success-icon {
            font-size: 3.5rem;
            color: #ffffff;
            background-color: var(--secondary-green);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(22, 101, 52, 0.4);
        }

        .success-card h2 {
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 0.5rem;
        }

        /* --- TICKET BOX (Penekanan Nomor Tiket) --- */
        .ticket-box {
            background-color: #f8f9fa; /* Latar belakang abu-abu muda */
            border: 1px solid #e9ecef;
            border-radius: 1rem;
            padding: 1.5rem 2rem;
            margin: 2rem 0;
            display: inline-block; /* Agar lebar sesuai konten */
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
        }
        .ticket-box .ticket-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #6c757d;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .ticket-box .ticket-number {
            font-size: 2.5rem;
            font-family: monospace; /* Font monospace untuk kode */
            font-weight: 700;
            color: var(--secondary-green);
            letter-spacing: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Tombol Copy */
        .btn-copy {
            background: none;
            border: none;
            color: #adb5bd;
            font-size: 1.25rem;
            margin-left: 10px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .btn-copy:hover {
            color: var(--secondary-green);
        }

        /* Tombol Aksi Utama (Default Desktop) */
        .btn-primary-action {
            background-color: var(--secondary-green);
            border-color: var(--secondary-green);
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px; /* Radius Default */
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(22, 101, 52, 0.3);
            min-width: 160px; /* Lebar minimum untuk desktop */
        }
        .btn-primary-action:hover {
            background-color: #1a7440;
            border-color: #1a7440;
            box-shadow: 0 6px 15px rgba(22, 101, 52, 0.4);
            transform: translateY(-2px);
        }

        /* Tombol Aksi Sekunder (Kembali) (Default Desktop) */
        .btn-back-action {
            border: 1px solid #ced4da;
            background-color: transparent;
            color: var(--dark-text);
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 50px; /* Radius Default */
            transition: all 0.3s ease;
            min-width: 160px;
        }
        .btn-back-action:hover {
            background-color: #f1f3f5;
            border-color: #adb5bd;
        }

        /* Utility untuk flex (Default Desktop: Row) */
        .d-flex-center {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        /* ================================================== */
        /* MEDIA QUERY KHUSUS UNTUK MOBILE */
        /* ================================================== */
        @media (max-width: 768px) {
            .success-card {
                padding: 3rem 1.5rem; /* Kurangi padding kartu */
            }
            .ticket-box {
                margin: 1.5rem 0;
            }
            .ticket-box .ticket-number {
                font-size: 1.8rem; /* Perkecil ukuran tiket */
                letter-spacing: 1px;
            }

            /* Perbaikan Tata Letak Tombol */
            .d-flex-center {
                flex-direction: column; /* Tombol tersusun vertikal */
                gap: 0.75rem; /* Jarak antar tombol */
                margin-top: 1.5rem;
            }

            /* Perbaikan Gaya Tombol Mobile */
            .btn-primary-action,
            .btn-back-action {
                width: 100%; /* Tombol ambil lebar penuh */
                min-width: unset;
                padding: 1rem; /* Padding lebih besar untuk area sentuh */
                font-size: 1.05rem;
                /* Gunakan border-radius yang lebih kotak/moderat di mobile */
                border-radius: 0.75rem; 
            }
        }
        /* ================================================== */
    </style>
</head>
<body>

    <header class="header d-flex align-items-center">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <img src="{{ asset('assets/image/logo-kemenag.png') }}" alt="Logo Kemenag" class="me-3">
                <span>Bimas Hindu</span>
            </div>
        </div>
    </header>

    <div class="main-container">
        <div class="success-card">
            <div class="success-icon">
                {{-- Menggunakan ikon check untuk lebih visual --}}
                <i class="bi bi-check-lg"></i>
            </div>
            <h2>Proposal Berhasil Dikirim!</h2>
            <p class="text-muted lead">Terima kasih atas pengajuan Anda. Proses verifikasi akan segera dimulai.</p>

            <div class="ticket-box">
                <div class="ticket-label">NOMOR TIKET PENGAJUAN ANDA</div>
                <div class="ticket-number">
                    <span id="ticketNumberDisplay">{{ $nomor_tiket }}</span>
                    <button class="btn-copy" onclick="copyTicketNumber()">
                        <i class="far fa-copy"></i>
                    </button>
                </div>
            </div>

            <p class="text-muted small">
                <b>PENTING!</b> Simpan Nomor Tiket ini. Anda akan menggunakannya untuk melacak status dan progres proposal di sistem kami.
            </p>

            <div class="d-flex-center">
                {{-- Tombol untuk Cek Status Proposal (Tujuan utama) --}}
                <a href="{{ route('status.show', $nomor_tiket) }}" class="btn btn-primary-action">
                    <i class="fas fa-search me-2"></i>Cek Status Proposal
                </a>

                {{-- Tombol kembali (Aksi Sekunder) --}}
                <a href="{{ route('home') }}" class="btn btn-back-action">
                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container text-center">
            <small>&copy; {{ date('Y') }} Direktorat Jenderal Bimbingan Masyarakat Hindu. Hak Cipta Dilindungi.</small>
        </div>
    </footer>

    {{-- Panggil Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        {{-- Fungsi untuk menyalin Nomor Tiket ke clipboard --}}
        function copyTicketNumber() {
            const ticketText = document.getElementById('ticketNumberDisplay').textContent;

            // Menggunakan API Clipboard modern
            navigator.clipboard.writeText(ticketText).then(() => {
                const copyButton = document.querySelector('.btn-copy');
                const originalIcon = copyButton.innerHTML;

                // Ganti ikon sementara menjadi centang
                copyButton.innerHTML = '<i class="fas fa-check"></i>';
                copyButton.style.color = 'var(--secondary-green)';

                // Kembalikan ikon setelah 1.5 detik
                setTimeout(() => {
                    copyButton.innerHTML = originalIcon;
                    copyButton.style.color = '#adb5bd';
                }, 1500);

            }).catch(err => {
                console.error('Gagal menyalin: ', err);
            });
        }
    </script>
</body>
</html>