<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder; // Ini penting!
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Collection; // Import Collection untuk fallback

// Implemetasikan interface yang diperlukan, termasuk WithCustomValueBinder
class ProposalExport extends DefaultValueBinder implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStrictNullComparison, WithCustomValueBinder, WithStyles
{
    protected $proposals;

    /**
     * Style untuk header dan kolom numerik
     */
    public function styles(Worksheet $sheet)
    {
        // Header rata tengah dan bold
        $sheet->getStyle('A1:R1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:R1')->getFont()->setBold(true);
        // Kolom numerik dan indikator rata tengah (seluruh kolom, bukan hanya header)
        $sheet->getStyle('I:I')->getAlignment()->setHorizontal('center'); // Biaya
        $sheet->getStyle('J:J')->getAlignment()->setHorizontal('center'); // Ukuran Pura
        $sheet->getStyle('P:P')->getAlignment()->setHorizontal('center'); // Indikator Penilaian
        $sheet->getStyle('Q:Q')->getAlignment()->setHorizontal('center'); // Skor Indikator
        $sheet->getStyle('R:R')->getAlignment()->setHorizontal('center'); // Bobot Indikator
        return [];
    }

    public function __construct($proposalsQuery)
    {
        $this->proposals = $proposalsQuery;
    }

    public function query()
    {
        return $this->proposals;
    }

    // Mendefinisikan Header Kolom di Excel (tidak berubah)
    public function headings(): array
    {
        return [
            'No. Tiket',
            'Kategori',
            'Judul Proposal',
            'Nama Pengusul',
            'NIK Pengusul',
            'Provinsi',
            'Kontak',
            'Tgl. Pengajuan',
            'Biaya',
            'Ukuran Pura (m2)',
            'Status Verifikasi',
            'Catatan Verifikasi',
            'Status Seleksi',
            'Catatan Seleksi',
            'Link File Proposal',
            'Indikator Penilaian',
            'Skor Indikator',
            'Bobot Indikator',
        ];
    }
    
    /**
     * Metode untuk mengikat nilai sel, khusus untuk NIK agar menjadi teks.
     */
    public function bindValue(Cell $cell, $value)
    {
        // Mendapatkan indeks kolom (Contoh: 'E' untuk NIK)
        $column = $cell->getColumn();
        
        // Cek jika kolom adalah 'E' (kolom NIK)
        if ($column === 'E' && is_numeric($value) && strlen((string)$value) > 12) {
            // Set tipe data sebagai string (DataType::TYPE_STRING)
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        // Terapkan binding default untuk kolom lainnya
        return parent::bindValue($cell, $value);
    }
    
    // Mapping data ke dalam kolom Excel (perbaikan di bagian indikatorPenilaian)
    public function map($proposal): array
    {
        $pengusul = $proposal->pengusul;

        // PERBAIKAN: Gunakan '?? collect()' untuk menghindari 'Call to a member function map() on null'
        // Jika indikatorPenilaian null, gunakan Collection kosong.
        $indikatorPenilaianCollection = $proposal->indikatorPenilaian ?? collect();

        $indikatorList = $indikatorPenilaianCollection->map(function($indikator) {
            return $indikator->indikator;
        })->implode(', ');
        
        $skorList = $indikatorPenilaianCollection->map(function($indikator) {
            return $indikator->skor;
        })->implode(', ');
        
        $bobotList = $indikatorPenilaianCollection->map(function($indikator) {
            return $indikator->bobot;
        })->implode(', ');

        return [
            $proposal->nomor_tiket,
            $proposal->kategori,
            $proposal->judul,
            $pengusul ? $pengusul->nama : 'N/A',
            $pengusul ? $pengusul->nik : 'N/A',
            $pengusul ? $pengusul->provinsi : 'N/A',
            $pengusul ? $pengusul->kontak : 'N/A',
            $proposal->tanggal_pengajuan ? $proposal->tanggal_pengajuan->format('d/m/Y') : null,
            $proposal->biaya ?? '',
            $proposal->ukuran_pura ?? '',
            $proposal->status_verifikasi,
            $proposal->catatan_verifikasi,
            $proposal->status_seleksi,
            $proposal->catatan_seleksi,
            $proposal->file_proposal ? URL::to(Storage::url($proposal->file_proposal)) : null,
            $indikatorList,
            $skorList,
            $bobotList,
        ];
    }
}
