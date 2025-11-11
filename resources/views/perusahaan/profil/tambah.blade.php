@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow z-20 mb-10 mt-10 space-y-6">
    <h2 class="text-lg font-semibold border-b-2 border-orange-500 pb-2 mb-4">Tambah Alamat</h2>

    <form action="{{ route('perusahaan.profil.alamat.store') }}" method="POST" class="space-y-5">
        @csrf
        <input type="text" name="label" placeholder="Nama Alamat" class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">
        <input type="text" name="provinsi" placeholder="Provinsi" class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">
        <input type="text" name="kota" placeholder="Kabupaten/Kota" class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">
        <input type="text" name="kecamatan" placeholder="Kecamatan" class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">
        <textarea name="detail" rows="3" placeholder="Detail Alamat" class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400"></textarea>

        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="utama" value="1" class="rounded"> Jadikan alamat utama
        </label>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('perusahaan.profil.alamat.index') }}" class="px-5 py-2 border border-orange-500 text-orange-500 rounded-lg hover:bg-orange-50">Batal</a>
            <button type="submit" class="px-5 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600">Simpan</button>
        </div>
    </form>
</div>
@endsection
