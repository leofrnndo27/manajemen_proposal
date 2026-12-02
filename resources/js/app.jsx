// resources/js/app.jsx

import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
// Ganti menjadi default import
import StatistikHeadline from './components/StatistikHeadline'; 

// Cari div dengan ID 'statistik-headline' di Blade
const headlineContainer = document.getElementById('statistik-headline');

// Jika div-nya ada, render komponen React ke dalamnya
if (headlineContainer) {
    const root = createRoot(headlineContainer);
    root.render(
      <React.StrictMode>
        {/* Panggil komponen Anda. Props (text, words) sudah di-set di dalam komponennya */}
        <StatistikHeadline />
      </React.StrictMode>
    );
}