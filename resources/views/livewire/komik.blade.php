<div>
    <h2>Input Data Komik</h2>

    {{-- Pesan sukses --}}
    @if (session()->has('success'))
        <div style="color: green; margin-bottom:10px;">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="simpanKomik">
        <div style="margin-bottom: 10px;">
            <label>Judul:</label>
            <input type="text" wire:model="judul" placeholder="Masukkan judul">
            @error('judul') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Penulis:</label>
            <input type="text" wire:model="penulis" placeholder="Masukkan penulis">
            @error('penulis') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Tahun:</label>
            <input type="number" wire:model="tahun" placeholder="Masukkan tahun">
            @error('tahun') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <button type="submit">Simpan Komik</button>
    </form>

    <hr>

    <h3>Daftar Komik</h3>
    <ul>
        @foreach ($daftarKomik as $komik)
            <li>
                {{ $komik->judul }} - {{ $komik->penulis }} ({{ $komik->tahun }})
            </li>
        @endforeach
    </ul>
</div>
