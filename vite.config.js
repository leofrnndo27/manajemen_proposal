import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
// Impor plugin SSL jika Anda ingin menggunakan HTTPS di lokal
// import basicSsl from '@vitejs/plugin-basic-ssl'; 

export default defineConfig({
    plugins: [
        laravel({
            // ⭐ REVISI: Gabungkan semua JS/JSX ke dalam satu entry point utama
            // Ini biasanya praktik terbaik kecuali ada alasan kuat untuk memisahkan
            input: [
                'resources/sass/app.scss',
                'resources/css/app.css',
                'resources/js/app.jsx', // Ini sudah mencakup semua React
                // Hapus 'resources/js/app.js' jika sudah diganti oleh app.jsx
            ],
            refresh: true,
        }),
        react(),
        // basicSsl(), // Uncomment ini JIKA Anda ingin menjalankan Vite di HTTPS (Langkah 2)
    ],
    server: {
        // PENTING UNTUK MENGATASI CORS DAN [::1] error
        host: '0.0.0.0', 
        
        // PENTING untuk mengatasi masalah origin, harus sesuai dengan port Vite
        // Biarkan di HTTP selama Anda mengakses Laravel di HTTP
        origin: 'http://localhost:5173', 
        
        // Mengizinkan Vite diakses oleh origin Laravel Anda
        cors: true, 
        
        // Opsi: AKTIFKAN INI JIKA ANDA MENGGUNAKAN basicSsl()
        // https: true 
    },
});