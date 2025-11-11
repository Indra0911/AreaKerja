@extends('perusahaan.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow z-20 mb-10 mt-10 space-y-6">
    <h2 class="text-lg font-semibold border-b-2 border-orange-500 pb-2 mb-4">Edit Alamat</h2>

    <form action="{{ route('perusahaan.profil.alamat.update', $alamat->id) }}" method="POST" class="space-y-5">
        @csrf

        <input type="text" name="label" value="{{ old('label', $alamat->label) }}" placeholder="Nama Alamat"
            class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">

        <input type="text" name="provinsi" value="{{ old('provinsi', $alamat->provinsi) }}" placeholder="Provinsi"
            class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">

        <input type="text" name="kota" value="{{ old('kota', $alamat->kota) }}" placeholder="Kabupaten/Kota"
            class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">

        <input type="text" name="kecamatan" value="{{ old('kecamatan', $alamat->kecamatan) }}" placeholder="Kecamatan"
            class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">

        <textarea name="detail" rows="3" placeholder="Detail Alamat"
            class="w-full border border-orange-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-400">{{ old('detail', $alamat->detail) }}</textarea>

        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="utama" value="1" class="rounded" {{ $alamat->utama ? 'checked disabled' : '' }}>
            @if($alamat->utama)
                <span class="text-gray-600">Alamat ini adalah alamat utama</span>
            @else
                <span class="text-gray-700">Jadikan alamat utama</span>
            @endif
        </label>

        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
            <a href="{{ route('perusahaan.profil.alamat.index') }}" 
               class="px-5 py-2 border border-gray-400 text-gray-600 rounded-lg hover:bg-gray-100 transition">
                Batal
            </a>

            @if(!$alamat->utama)
                <button type="submit" name="utama" value="1"
                    class="px-5 py-2 border border-orange-500 text-orange-500 rounded-lg hover:bg-orange-50 transition">
                    Ganti Alamat Utama
                </button>
            @endif

            <button type="submit"
                class="px-5 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
