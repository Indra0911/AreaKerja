<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Curriculum Vitae</title>
    <style>
        /* Gaya Dasar Halaman */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff; /* Latar putih seperti dokumen */
            font-size: 11pt;
        }

        /* Container untuk membatasi lebar seperti CV */
        .cv-container {
            width: 800px; /* Lebar dokumen untuk tampilan desktop */
            margin: 30px auto;
            padding: 40px;
            background-color: #ffffff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        /* Tata Letak Utama - Dua Kolom */
        .main-layout {
            display: flex;
            gap: 40px; /* Jarak antara dua kolom */
        }

        .column {
            flex: 1; /* Kedua kolom memiliki lebar yang sama */
            padding-right: 20px; /* Sedikit padding di kolom kiri */
        }

        /* Gaya Header Nama dan Kontak (Bagian Atas) */
        .header-section {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
            border: 2px solid #ddd;
        }

        .name-contact h1 {
            font-size: 28px;
            color: #ff6600; /* Warna oranye terang */
            margin-bottom: 5px;
        }

        .contact-info {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 12px;
            color: #555;
        }

        /* Gaya Judul Bagian */
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            padding-bottom: 5px;
            margin-bottom: 10px;
            border-bottom: 3px solid #ff6600; /* Garis oranye di bawah judul */
            display: inline-block; /* Agar garis hanya sepanjang teks */
        }

        /* Gaya Item Pengalaman/Pendidikan */
        .item {
            margin-bottom: 15px;
        }

        .item-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 2px;
            font-size: 13px;
        }
        .item-subtitle {
            font-weight: normal;
            font-style: italic;
            color: #666;
            font-size: 12px;
            margin-bottom: 5px;
        }
        .item-period {
            font-weight: normal;
            color: #666;
            float: right; /* Pindah ke kanan */
            font-size: 12px;
        }
        .item-description {
            font-size: 11pt;
            color: #333;
            text-align: justify;
        }

        /* Gaya Bagian Keahlian */
        .skills-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .skills-list li {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 12px;
        }
        .skill-level {
            font-weight: bold;
            color: #555;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="cv-container">
    
    <div class="header-section">
        <img src="{{ $fotoPath }}" alt="Foto Profil" class="profile-pic">
        <div class="name-contact">
            <h1>{{ strtoupper($kandidat->nama_pelamar) }}</h1>
            <p style="font-size: 12px;">
                @foreach ($kandidat->alamatPelamar as $alamat)
                    {{ $alamat->detail }}, {{ $alamat->desa }}, {{ $alamat->kecamatan }}, {{ $alamat->kota }}, {{ $alamat->provinsi }}, {{ $alamat->kode_pos }}
                @endforeach
            </p>
            <ul class="contact-info">
                <li>📧 {{ $kandidat->user->email }}</li>
                <li>📞 {{ $kandidat->teleponPelamar ?: '-' }}</li>
                @if ($kandidat->socialMediaPelamar)
                    @if ($kandidat->socialMediaPelamar->instagram)
                        <li>📸 {{ $kandidat->socialMediaPelamar->instagram }}</li>
                    @endif
                    @if ($kandidat->socialMediaPelamar->linkedin)
                        <li>🔗 {{ $kandidat->socialMediaPelamar->linkedin }}</li>
                    @endif
                @endif
            </ul>
        </div>
    </div>

    <div style="display: flex; gap: 40px;">
        <div style="flex: 2;">
            <div class="section">
                <div class="section-title">TENTANG SAYA</div>
                <p class="item-description">{{ $kandidat->deskripsi_diri ?: '-' }}</p>
            </div>

            <div class="section">
                <div class="section-title">KEAHLIAN & KOMPETENSI</div>
                <ul class="skills-list">
                    @foreach ($kandidat->skill as $skill)
                        <li><span>{{ $skill->skill }}</span> <span class="skill-level">{{ ucfirst($skill->experience_level) }}</span></li>
                    @endforeach
                </ul>
            </div>
            
            <div class="section">
                <div class="section-title">ORGANISASI</div>
                @foreach ($kandidat->pengalamanOrganisasi as $org)
                    <div class="item">
                        <div class="item-title">{{ $org->jabatan }} <span class="item-period">({{ $org->tahun_awal }}-{{ $org->tahun_akhir ?: 'Sekarang' }})</span></div>
                        <div class="item-subtitle">{{ $org->nama_organisasi }}</div>
                        <p class="item-description">{{ $org->deskripsi ?: '-' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div style="flex: 3;">
            <div class="section">
                <div class="section-title">PENGALAMAN KERJA</div>
                @foreach ($kandidat->pengalamanKerja as $kerja)
                    <div class="item">
                        <div class="item-title">{{ $kerja->jabatan_pekerjaan }} <span class="item-period">({{ $kerja->tahun_awal }}-{{ $kerja->tahun_akhir ?: 'Sekarang' }})</span></div>
                        <div class="item-subtitle">{{ $kerja->nama_perusahaan }}</div>
                        <p class="item-description">{{ $kerja->deskripsi ?: '-' }}</p>
                    </div>
                @endforeach
            </div>

            <div class="section">
                <div class="section-title">LATAR BELAKANG PENDIDIKAN</div>
                @foreach ($kandidat->riwayatPendidikan as $pendidikan)
                    <div class="item">
                        <div class="item-title">{{ $pendidikan->asal_pendidikan }} <span class="item-period">({{ $pendidikan->tahun_awal }}-{{ $pendidikan->tahun_akhir ?: 'Sekarang' }})</span></div>
                        <div class="item-subtitle">{{ $pendidikan->jurusan }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Copyright © AREAKERJA.com</p>
    </div>

</div>

</body>
</html>