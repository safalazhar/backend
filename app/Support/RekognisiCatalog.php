<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class RekognisiCatalog
{
    /**
     * Canonical list of competition fields (Bidang Lomba) from the Fasilkom recognition table.
     *
     * @return array<int, array{nama: string, keterangan: string}>
     */
    public static function bidangs(): array
    {
        return [
            ['nama' => 'Kewirausahaan', 'keterangan' => 'Bidang kewirausahaan, inovasi bisnis, dan pengembangan usaha mahasiswa'],
            ['nama' => 'Graphic Design', 'keterangan' => 'Akan diakomodir pada Fasilkom Credit Point'],
            ['nama' => 'Desain Poster', 'keterangan' => 'Akan diakomodir pada Fasilkom Credit Point'],
            ['nama' => 'VGK', 'keterangan' => 'Bidang Video Gagasan Konstruktif (VGK)'],
            ['nama' => 'UI/UX', 'keterangan' => 'Bidang perancangan dan pengujian antarmuka serta pengalaman pengguna (UI/UX)'],
            ['nama' => 'Programming', 'keterangan' => 'Bidang pemrograman kompetitif, web, dan mobile (disesuaikan tim rekognisi)'],
            ['nama' => 'Software Development', 'keterangan' => 'Bidang rekayasa, analisis, desain, dan pengembangan perangkat lunak (disesuaikan tim rekognisi)'],
            ['nama' => 'Karya Tulis Ilmiah', 'keterangan' => 'Bidang penulisan karya tulis ilmiah dan metodologi penelitian'],
            ['nama' => 'Matematika Komputasi', 'keterangan' => 'Bidang matematika dasar, diskrit, statistika, dan aljabar linier'],
            ['nama' => 'Non Akademik', 'keterangan' => 'Akan diakomodir pada Fasilkom Credit Point'],
            ['nama' => 'Immersive Development', 'keterangan' => 'Bidang pengembangan aplikasi interaktif, game, dan teknologi imersi / Augmented Reality'],
            ['nama' => 'KKN', 'keterangan' => 'Bidang Kuliah Kerja Nyata (KKN)'],
            ['nama' => 'Embedded dan IOT', 'keterangan' => 'Bidang sistem tertanam dan Internet of Things (IoT)'],
            ['nama' => 'Jaringan dan Sekuritas', 'keterangan' => 'Bidang jaringan komputer, kriptografi, forensik digital, dan keamanan informasi'],
            ['nama' => 'PPK Ormawa', 'keterangan' => 'Bidang Program Penguatan Kapasitas Organisasi Kemahasiswaan (PPK Ormawa)'],
            ['nama' => 'BMC', 'keterangan' => 'Bidang Business Model Canvas (BMC) dan bisnis digital'],
        ];
    }

    /**
     * Canonical courses per study program (SI, TI, IF) with SKS, semester, and mapped bidang names.
     *
     * @return array<int, array{prodi: string, kode_mk: string, nama_mk: string, sks: int, semester: int|null, bidangs: array<int, string>}>
     */
    public static function courses(): array
    {
        return [
            // Sistem Informasi (SI)
            ['prodi' => 'SI', 'kode_mk' => 'MKI9007', 'nama_mk' => 'Manajemen dan Kewirausahaan', 'sks' => 2, 'semester' => 3, 'bidangs' => ['Kewirausahaan', 'PPK Ormawa', 'BMC']],
            ['prodi' => 'SI', 'kode_mk' => 'KSI1408', 'nama_mk' => 'Rekayasa Proses Bisnis', 'sks' => 3, 'semester' => 5, 'bidangs' => ['Kewirausahaan', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KSI1413', 'nama_mk' => 'Profesional Issue', 'sks' => 2, 'semester' => 4, 'bidangs' => ['VGK', 'Karya Tulis Ilmiah', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1107', 'nama_mk' => 'IMK', 'sks' => 2, 'semester' => 1, 'bidangs' => ['UI/UX']],
            ['prodi' => 'SI', 'kode_mk' => 'KMU1010', 'nama_mk' => 'UI/UX Design', 'sks' => 4, 'semester' => null, 'bidangs' => ['UI/UX']],
            ['prodi' => 'SI', 'kode_mk' => 'KMU1042', 'nama_mk' => 'UI/UX Testing', 'sks' => 3, 'semester' => null, 'bidangs' => ['UI/UX']],
            ['prodi' => 'SI', 'kode_mk' => 'KIU1047', 'nama_mk' => 'UI/UX Design', 'sks' => 3, 'semester' => null, 'bidangs' => ['UI/UX']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1104', 'nama_mk' => 'Algoritma dan Pemrograman I', 'sks' => 3, 'semester' => 1, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1206', 'nama_mk' => 'Algoritma dan Pemrograman II', 'sks' => 3, 'semester' => 2, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1208', 'nama_mk' => 'Pemrograman Berorientasi Obyek', 'sks' => 4, 'semester' => 3, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KSI1412', 'nama_mk' => 'Pemrograman Berbasis Web', 'sks' => 4, 'semester' => 4, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KMU1012', 'nama_mk' => 'Perancangan Website Lanjut', 'sks' => 4, 'semester' => null, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KSI1409', 'nama_mk' => 'Pemrograman Berbasis Web', 'sks' => 3, 'semester' => null, 'bidangs' => ['Programming', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1205', 'nama_mk' => 'Pengantar Rekayasa Perangkat Lunak', 'sks' => 2, 'semester' => 2, 'bidangs' => ['Software Development', 'Immersive Development']],
            ['prodi' => 'SI', 'kode_mk' => 'KSI1302', 'nama_mk' => 'Analisa dan Perancangan Sistem', 'sks' => 3, 'semester' => 3, 'bidangs' => ['Software Development', 'Immersive Development']],
            ['prodi' => 'SI', 'kode_mk' => 'KSI1306', 'nama_mk' => 'Object Oriented Design', 'sks' => 3, 'semester' => 3, 'bidangs' => ['Software Development', 'Immersive Development']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1501', 'nama_mk' => 'Pengembangan PL Untuk Agroindustri Modern', 'sks' => 3, 'semester' => 4, 'bidangs' => ['Software Development']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1601', 'nama_mk' => 'Metodologi Penelitian', 'sks' => 2, 'semester' => 3, 'bidangs' => ['Karya Tulis Ilmiah', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1207', 'nama_mk' => 'Matematika Diskrit', 'sks' => 2, 'semester' => 2, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1101', 'nama_mk' => 'Matematika Dasar', 'sks' => 3, 'semester' => 1, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'SI', 'kode_mk' => 'KFU1016', 'nama_mk' => 'Augmented Reality', 'sks' => 3, 'semester' => null, 'bidangs' => ['Immersive Development']],
            ['prodi' => 'SI', 'kode_mk' => 'UNU9003', 'nama_mk' => 'KKN', 'sks' => 3, 'semester' => null, 'bidangs' => ['KKN', 'PPK Ormawa']],
            ['prodi' => 'SI', 'kode_mk' => 'KTU1024', 'nama_mk' => 'IoT dalam Agroindustri', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'SI', 'kode_mk' => 'KTU1025', 'nama_mk' => 'Sistem Cerdas IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'SI', 'kode_mk' => 'KTU1026', 'nama_mk' => 'Jaringan IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'SI', 'kode_mk' => 'KTU1027', 'nama_mk' => 'Sistem Keamanan IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'SI', 'kode_mk' => 'KTU1028', 'nama_mk' => 'Packaging Produk IoT', 'sks' => 2, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'SI', 'kode_mk' => 'KSI1308', 'nama_mk' => 'Manajemen Keamanan Sistem Informasi', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'SI', 'kode_mk' => 'KSU1303', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'SI', 'kode_mk' => 'KIU1023', 'nama_mk' => 'E-Business', 'sks' => 3, 'semester' => null, 'bidangs' => ['BMC']],

            // Teknologi Informasi (TI)
            ['prodi' => 'TI', 'kode_mk' => 'MKI9007', 'nama_mk' => 'Manajemen dan Kewirausahaan', 'sks' => 2, 'semester' => 3, 'bidangs' => ['Kewirausahaan', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1053', 'nama_mk' => 'Model Bisnis Digital', 'sks' => 3, 'semester' => 4, 'bidangs' => ['Kewirausahaan', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1055', 'nama_mk' => 'Analisis Pasar dan Validasi Produk', 'sks' => 3, 'semester' => 3, 'bidangs' => ['Kewirausahaan', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KSI1413', 'nama_mk' => 'Profesional Issue', 'sks' => 2, 'semester' => 4, 'bidangs' => ['VGK']],
            ['prodi' => 'TI', 'kode_mk' => 'KST1205', 'nama_mk' => 'IMK', 'sks' => 3, 'semester' => 1, 'bidangs' => ['UI/UX']],
            ['prodi' => 'TI', 'kode_mk' => 'KST1304', 'nama_mk' => 'UI/UX Desain', 'sks' => 3, 'semester' => 3, 'bidangs' => ['UI/UX']],
            ['prodi' => 'TI', 'kode_mk' => 'KMU1010', 'nama_mk' => 'UI/UX Design', 'sks' => 4, 'semester' => null, 'bidangs' => ['UI/UX']],
            ['prodi' => 'TI', 'kode_mk' => 'KMU1042', 'nama_mk' => 'UI/UX Testing', 'sks' => 3, 'semester' => null, 'bidangs' => ['UI/UX']],
            ['prodi' => 'TI', 'kode_mk' => 'KST1102', 'nama_mk' => 'Algoritma dan Pemrograman', 'sks' => 3, 'semester' => 1, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KST1204', 'nama_mk' => 'Pemrograman Berorientasi Obyek', 'sks' => 3, 'semester' => 2, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KST1407', 'nama_mk' => 'Pemrograman Berbasis Web', 'sks' => 3, 'semester' => 3, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KST1510', 'nama_mk' => 'Pemrograman Berbasis Mobile', 'sks' => 3, 'semester' => 4, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KMU1012', 'nama_mk' => 'Perancangan Website Lanjut', 'sks' => 4, 'semester' => null, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KSU1205', 'nama_mk' => 'Pengantar Rekayasa Perangkat Lunak', 'sks' => 2, 'semester' => 2, 'bidangs' => ['Software Development', 'Immersive Development']],
            ['prodi' => 'TI', 'kode_mk' => 'KST1404', 'nama_mk' => 'Analisa dan Desain Perangkat Lunak', 'sks' => 3, 'semester' => 4, 'bidangs' => ['Software Development', 'Immersive Development']],
            ['prodi' => 'TI', 'kode_mk' => 'KSU1501', 'nama_mk' => 'Pengembangan PL Untuk Agroindustri Modern', 'sks' => 3, 'semester' => 4, 'bidangs' => ['Software Development']],
            ['prodi' => 'TI', 'kode_mk' => 'KSU1601', 'nama_mk' => 'Metodologi Penelitian', 'sks' => 2, 'semester' => 3, 'bidangs' => ['Karya Tulis Ilmiah', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KSU1207', 'nama_mk' => 'Matematika Diskrit', 'sks' => 2, 'semester' => 2, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'TI', 'kode_mk' => 'KSU1101', 'nama_mk' => 'Matematika Dasar', 'sks' => 3, 'semester' => 1, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'TI', 'kode_mk' => 'KST1410', 'nama_mk' => 'Statistika', 'sks' => 2, 'semester' => 2, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1042', 'nama_mk' => 'Augmented Reality', 'sks' => 3, 'semester' => null, 'bidangs' => ['Immersive Development']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1044', 'nama_mk' => 'Game Engine Design & Development', 'sks' => 3, 'semester' => null, 'bidangs' => ['Immersive Development']],
            ['prodi' => 'TI', 'kode_mk' => 'UNU9003', 'nama_mk' => 'KKN', 'sks' => 3, 'semester' => null, 'bidangs' => ['KKN', 'PPK Ormawa']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1024', 'nama_mk' => 'IoT dalam Agroindustri', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1025', 'nama_mk' => 'Sistem Cerdas IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1026', 'nama_mk' => 'Jaringan IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1027', 'nama_mk' => 'Sistem Keamanan IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1028', 'nama_mk' => 'Packaging Produk IoT', 'sks' => 2, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1031', 'nama_mk' => 'System Device', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1011', 'nama_mk' => 'Pemrograman Jaringan', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1012', 'nama_mk' => 'Blockchain', 'sks' => 2, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1014', 'nama_mk' => 'Kriptografi', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1015', 'nama_mk' => 'Digital Forensik', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1016', 'nama_mk' => 'Basis Data Terdistribusi', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'TI', 'kode_mk' => 'KTU1017', 'nama_mk' => 'Steganografi', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'TI', 'kode_mk' => 'KSF1506', 'nama_mk' => 'Implementasi dan Pengujian Perangkat Lunak', 'sks' => 2, 'semester' => 4, 'bidangs' => ['PPK Ormawa']],

            // Informatika (IF)
            ['prodi' => 'IF', 'kode_mk' => 'MKI9007', 'nama_mk' => 'Manajemen dan Kewirausahaan', 'sks' => 2, 'semester' => 3, 'bidangs' => ['Kewirausahaan', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSI1413', 'nama_mk' => 'Profesional Issue', 'sks' => 2, 'semester' => 4, 'bidangs' => ['VGK']],
            ['prodi' => 'IF', 'kode_mk' => 'KSU1107', 'nama_mk' => 'IMK', 'sks' => 2, 'semester' => 1, 'bidangs' => ['UI/UX']],
            ['prodi' => 'IF', 'kode_mk' => 'KMU1010', 'nama_mk' => 'UI/UX Design', 'sks' => 4, 'semester' => null, 'bidangs' => ['UI/UX']],
            ['prodi' => 'IF', 'kode_mk' => 'KMU1042', 'nama_mk' => 'UI/UX Testing', 'sks' => 3, 'semester' => null, 'bidangs' => ['UI/UX']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1102', 'nama_mk' => 'Bahasa Pemrograman', 'sks' => 3, 'semester' => 1, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1205', 'nama_mk' => 'Algoritma dan Pemrograman', 'sks' => 3, 'semester' => 2, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSU1208', 'nama_mk' => 'Pemrograman Berorientasi Obyek', 'sks' => 4, 'semester' => 3, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1409', 'nama_mk' => 'Pemrograman Berbasis Website', 'sks' => 3, 'semester' => 4, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KMU1012', 'nama_mk' => 'Perancangan Website Lanjut', 'sks' => 4, 'semester' => null, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSI1409', 'nama_mk' => 'Pemrograman Berbasis Web', 'sks' => 3, 'semester' => null, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1418', 'nama_mk' => 'Pemrograman Berbasis Mobile', 'sks' => 3, 'semester' => 4, 'bidangs' => ['Programming', 'Immersive Development', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSU1205', 'nama_mk' => 'Pengantar Rekayasa Perangkat Lunak', 'sks' => 2, 'semester' => 2, 'bidangs' => ['Software Development', 'Immersive Development']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1401', 'nama_mk' => 'Analisa dan Desain Perangkat Lunak', 'sks' => 3, 'semester' => 3, 'bidangs' => ['Software Development', 'Immersive Development']],
            ['prodi' => 'IF', 'kode_mk' => 'KSU1501', 'nama_mk' => 'Pengembangan PL Untuk Agroindustri Modern', 'sks' => 3, 'semester' => 5, 'bidangs' => ['Software Development', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1513', 'nama_mk' => 'Metodologi Penelitian dan Proposal 1', 'sks' => 4, 'semester' => 5, 'bidangs' => ['Karya Tulis Ilmiah', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSU1207', 'nama_mk' => 'Matematika Diskrit', 'sks' => 2, 'semester' => 2, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'IF', 'kode_mk' => 'KSU1101', 'nama_mk' => 'Matematika Dasar', 'sks' => 3, 'semester' => 1, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1412', 'nama_mk' => 'Statistika', 'sks' => 2, 'semester' => 3, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1101', 'nama_mk' => 'Aljabar Linier', 'sks' => 2, 'semester' => 1, 'bidangs' => ['Matematika Komputasi']],
            ['prodi' => 'IF', 'kode_mk' => 'KFU1527', 'nama_mk' => 'Teknologi Imersi', 'sks' => 3, 'semester' => null, 'bidangs' => ['Immersive Development']],
            ['prodi' => 'IF', 'kode_mk' => 'UNU9003', 'nama_mk' => 'KKN', 'sks' => 3, 'semester' => null, 'bidangs' => ['KKN', 'PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KTU1024', 'nama_mk' => 'IoT dalam Agroindustri', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'IF', 'kode_mk' => 'KTU1025', 'nama_mk' => 'Sistem Cerdas IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'IF', 'kode_mk' => 'KTU1026', 'nama_mk' => 'Jaringan IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'IF', 'kode_mk' => 'KTU1027', 'nama_mk' => 'Sistem Keamanan IoT', 'sks' => 3, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'IF', 'kode_mk' => 'KTU1028', 'nama_mk' => 'Packaging Produk IoT', 'sks' => 2, 'semester' => null, 'bidangs' => ['Embedded dan IOT']],
            ['prodi' => 'IF', 'kode_mk' => 'MKI1309', 'nama_mk' => 'Manajemen Keamanan Sistem Informasi', 'sks' => 2, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'IF', 'kode_mk' => 'KFU1508', 'nama_mk' => 'Forensik Digital', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1206', 'nama_mk' => 'Jaringan Komputer', 'sks' => 2, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'IF', 'kode_mk' => 'KFU1515', 'nama_mk' => 'Kriptografi Modern', 'sks' => 3, 'semester' => null, 'bidangs' => ['Jaringan dan Sekuritas']],
            ['prodi' => 'IF', 'kode_mk' => 'KFU1204', 'nama_mk' => 'Deep Learning', 'sks' => 3, 'semester' => null, 'bidangs' => ['PPK Ormawa']],
            ['prodi' => 'IF', 'kode_mk' => 'KSF1506', 'nama_mk' => 'Implementasi dan Pengujian Perangkat Lunak', 'sks' => 2, 'semester' => 4, 'bidangs' => ['PPK Ormawa']],
        ];
    }

    /**
     * Synchronize all bidang, courses, and mappings. Returns early if prodi rows do not exist yet.
     */
    public static function syncAll(bool $deactivateMissing = true): void
    {
        $prodiMap = self::prodiMap();
        if (count($prodiMap) < 3) {
            return;
        }

        DB::transaction(function () use ($deactivateMissing): void {
            self::syncBidangs($deactivateMissing);
            self::syncCourses($deactivateMissing);
            self::syncMappings($deactivateMissing);
        });
    }

    public static function syncBidangs(bool $deactivateMissing = false): void
    {
        $now = now();

        if ($deactivateMissing) {
            DB::table('bidang_lomba')->update(['is_active' => 0, 'updated_at' => $now]);
        }

        foreach (self::bidangs() as $item) {
            $existingId = DB::table('bidang_lomba')->where('nama', $item['nama'])->value('id');
            if ($existingId) {
                DB::table('bidang_lomba')->where('id', $existingId)->update([
                    'keterangan' => $item['keterangan'],
                    'is_active' => 1,
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('bidang_lomba')->insert([
                    'nama' => $item['nama'],
                    'keterangan' => $item['keterangan'],
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public static function syncCourses(bool $deactivateMissing = false): void
    {
        $prodiMap = self::prodiMap();
        if (count($prodiMap) < 3) {
            return;
        }

        $now = now();

        if ($deactivateMissing) {
            DB::table('mata_kuliah')->update(['is_active' => 0, 'updated_at' => $now]);
        }

        foreach (self::courses() as $item) {
            $prodiId = $prodiMap[$item['prodi']] ?? null;
            if (!$prodiId) {
                continue;
            }

            $existingId = DB::table('mata_kuliah')
                ->where('prodi_id', $prodiId)
                ->where('kode_mk', $item['kode_mk'])
                ->value('id');

            $payload = [
                'nama_mk' => $item['nama_mk'],
                'sks' => $item['sks'],
                'semester' => $item['semester'],
                'is_active' => 1,
                'updated_at' => $now,
            ];

            if ($existingId) {
                DB::table('mata_kuliah')->where('id', $existingId)->update($payload);
            } else {
                DB::table('mata_kuliah')->insert($payload + [
                    'prodi_id' => $prodiId,
                    'kode_mk' => $item['kode_mk'],
                    'created_at' => $now,
                ]);
            }
        }
    }

    public static function syncMappings(bool $deactivateMissing = false): void
    {
        $prodiMap = self::prodiMap();
        if (count($prodiMap) < 3) {
            return;
        }

        $now = now();

        if ($deactivateMissing) {
            DB::table('bidang_mata_kuliah')->update(['is_active' => 0, 'updated_at' => $now]);
        }

        $bidangIds = DB::table('bidang_lomba')->pluck('id', 'nama')->all();
        $courseIds = [];
        foreach (DB::table('mata_kuliah')->get(['id', 'prodi_id', 'kode_mk']) as $row) {
            $courseIds["{$row->prodi_id}|{$row->kode_mk}"] = $row->id;
        }

        foreach (self::courses() as $item) {
            $prodiId = $prodiMap[$item['prodi']] ?? null;
            $mkId = $prodiId ? ($courseIds["{$prodiId}|{$item['kode_mk']}"] ?? null) : null;
            if (!$mkId) {
                continue;
            }

            foreach ($item['bidangs'] as $bidangNama) {
                $bidangId = $bidangIds[$bidangNama] ?? null;
                if (!$bidangId) {
                    continue;
                }

                $existingId = DB::table('bidang_mata_kuliah')
                    ->where('bidang_id', $bidangId)
                    ->where('mata_kuliah_id', $mkId)
                    ->value('id');

                if ($existingId) {
                    DB::table('bidang_mata_kuliah')->where('id', $existingId)->update([
                        'is_active' => 1,
                        'updated_at' => $now,
                    ]);
                } else {
                    DB::table('bidang_mata_kuliah')->insert([
                        'bidang_id' => $bidangId,
                        'mata_kuliah_id' => $mkId,
                        'is_active' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    /**
     * @return array<string, int>
     */
    private static function prodiMap(): array
    {
        return DB::table('prodi')
            ->whereIn('singkatan', ['SI', 'TI', 'IF'])
            ->pluck('id', 'singkatan')
            ->map(fn ($id) => (int) $id)
            ->all();
    }
}
