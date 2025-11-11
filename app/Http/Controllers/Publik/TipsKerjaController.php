<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\TipsKerja;
use App\Models\HeaderImg;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class TipsKerjaController extends Controller
{
    /**
     * Ambil social link aktif
     */
    private function getSocialLinks()
    {
        return SocialLink::whereNotNull('link')->get();
    }

    /**
     * Ambil header berdasarkan nama halaman
     */
    private function getHeader($halaman)
    {
        return HeaderImg::where('halaman', $halaman)
            ->where('is_active', 1)
            ->first();
    }

    /**
     * Halaman utama Tips Kerja
     */
    public function tipsKerja()
    {
        $artikel = TipsKerja::where('status', 'terbit')
            ->latest()
            ->paginate(1);

        return view('publik.tips.tipsKerja', [
            'artikel'      => $artikel,
            'header'       => $this->getHeader('Tips Kerja'),
            'socialLinks'  => $this->getSocialLinks(),
        ]);
    }

    /**
     * Halaman detail artikel Tips Kerja
     */
    public function show($id)
    {
        $tip = TipsKerja::where('status', 'terbit')->findOrFail($id);

        $tip->increment('views');

        $rekomendasi = TipsKerja::where('status', 'terbit')
            ->where('id', '!=', $id)
            ->latest()
            ->take(5)
            ->get();

        return view('publik.tips.show', [
            'tip'          => $tip,
            'rekomendasi'  => $rekomendasi,
            'header'       => $this->getHeader('Tips Kerja'),
            'socialLinks'  => $this->getSocialLinks(),
        ]);
    }

    /**
     * Halaman Top News
     */
    public function topnews()
    {
        $topnews = TipsKerja::where('status', 'terbit')
            ->orderByDesc('views')
            ->take(12)
            ->get();

        return view('publik.tips.topnews', [
            'topnews'      => $topnews,
            'header'       => $this->getHeader('Top News'),
            'socialLinks'  => $this->getSocialLinks(),
        ]);
    }
}
