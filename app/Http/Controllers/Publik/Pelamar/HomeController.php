<?php

namespace App\Http\Controllers\Publik\Pelamar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialLink;
use App\Models\HeaderImg;

class HomeController extends Controller
{
    /**
     * Ambil semua social link aktif.
     */
    private function getSocialLinks()
    {
        return SocialLink::whereNotNull('link')->get();
    }

    /**
     * Ambil header berdasarkan nama halaman.
     */
    private function getHeader($halaman)
    {
        return HeaderImg::where('halaman', $halaman)
            ->where('is_active', 1)
            ->first();
    }

    /**
     * 🏠 Halaman Beranda
     */
    public function index()
    {
        return view('publik.beranda.index', [
            'socialLinks' => $this->getSocialLinks(),
            'header' => $this->getHeader('Beranda'),
        ]);
    }

    /**
     * 👤 Halaman Kandidat
     */
    public function kandidat()
    {
        return view('publik.kandidat.index', [
            'socialLinks' => $this->getSocialLinks(),
            'header' => $this->getHeader('Kandidat'),
        ]);
    }

    /**
     * 💼 Halaman Talent Hunter
     */
    public function hunter()
    {
        return view('publik.hunter.index', [
            'socialLinks' => $this->getSocialLinks(),
            'header' => $this->getHeader('Talent Hunter'),
        ]);
    }

    /**
     * 📰 Halaman Tips Umum
     */
    public function tips()
    {
        return view('publik.tips.tips', [
            'socialLinks' => $this->getSocialLinks(),
            'header' => $this->getHeader('Tips'),
        ]);
    }

    /**
     * 💡 Halaman Tips Kerja
     */
    public function tipsKerja()
    {
        return view('publik.tips.tipsKerja', [
            'socialLinks' => $this->getSocialLinks(),
            'header' => $this->getHeader('Tips Kerja'),
        ]);
    }

    /**
     * 🗞️ Halaman Top News
     */
    public function topNews()
    {
        return view('publik.tips.topnews', [
            'socialLinks' => $this->getSocialLinks(),
            'header' => $this->getHeader('Top News'),
        ]);
    }

    /**
     * ❓ Halaman Bantuan & FAQ
     */
    public function bantuanFaq()
    {
        return view('publik.bantuan-FAQ.index', [
            'socialLinks' => $this->getSocialLinks(),
            'header' => $this->getHeader('Bantuan & FAQ'),
        ]);
    }

    /**
     * 🧾 Halaman Pasang Lowongan
     */
    public function pasangLowongan()
    {
        return view('publik.pasang-lamaran.index', [
            'socialLinks' => $this->getSocialLinks(),
            'header' => $this->getHeader('Pasang Lowongan'),
        ]);
    }
}
