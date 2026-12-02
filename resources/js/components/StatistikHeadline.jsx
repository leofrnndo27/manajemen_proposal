"use client";
import React, { useState, useEffect } from "react";
import { motion, AnimatePresence } from "framer-motion";
// Pastikan path ini benar mengarah ke file utils Anda
import { cn } from "../lib/utils"; 

export default function StatistikHeadline({
  // Mengganti teks statis agar lebih pendek dan fokus
  text = "Data Statistik", 
  // Menambahkan kata-kata yang relevan dengan konteks kementerian
  words = ["Transparan", "Akuntabel", "Terkini"], 
  duration = 3000,
}) {
  const [currentIndex, setCurrentIndex] = useState(0);

  useEffect(() => {
    const interval = setInterval(() => {
      setCurrentIndex((prevIndex) => (prevIndex + 1) % words.length);
    }, duration);

    return () => clearInterval(interval);
  }, [words, duration]);

  return (
    // Mengubah ukuran font menjadi sedikit lebih kecil untuk sub-judul
    <div className="text-xl font-semibold tracking-wide text-gray-300 md:text-2xl drop-shadow-md">
      
      {/* Bagian 1: Teks Statis */}
      <motion.span layoutId="subtext" className="text-white opacity-90">
        {text}
      </motion.span>

      {/* Bagian 2: Teks Berputar (Box) - Desain Premium */}
      <motion.span
        layout
        // Gaya: Latar belakang hijau kementerian, teks kuning/emas, sudut lebih membulat
        className="relative ml-2 inline-block overflow-hidden rounded-full bg-[#16a34a] px-3 py-0.5 text-[#fde047] shadow-xl ring-2 ring-white/30"
      >
        {/* Mode layout diubah menjadi 'wait' untuk transisi yang lebih mulus */}
        <AnimatePresence mode="wait">
          <motion.span
            key={currentIndex}
            // Efek masuk: Sedikit naik dan pudar
            initial={{ y: 5, opacity: 0, filter: 'blur(3px)' }}
            animate={{ y: 0, opacity: 1, filter: 'blur(0px)' }}
            // Efek keluar: Turun dan pudar
            exit={{ y: -5, opacity: 0, filter: 'blur(3px)' }} 
            // Transisi lebih lambat dan elegan
            transition={{ duration: 0.5, ease: "easeOut" }} 
            className={cn("inline-block whitespace-nowrap text-lg font-bold tracking-tight")}
          >
            {words[currentIndex]}
          </motion.span>
        </AnimatePresence>
      </motion.span>
    </div>
  );
}