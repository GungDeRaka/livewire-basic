<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Komik as Komik;

class KomikController extends Component
{
    public $judul = '';
    public $penulis = '';
    public $tahun = '';

    // Aturan validasi
    protected $rules = [
        'judul' => 'required|string|min:3|max:255',
        'penulis' => 'required|string|min:3|max:255',
        'tahun' => 'required|integer|min:1900|max:2100',
    ];

    // Pesan error custom (opsional)
    protected $messages = [
        'judul.required'   => 'Judul komik wajib diisi.',
        'judul.digits'   => 'Judul komik harus lebih dari 3 karakter.',
        'penulis.required' => 'Nama penulis wajib diisi.',
        'penulis.digits' => 'Nama penulis harus lebih dari 3 karakter.',
        'tahun.required'   => 'Tahun terbit wajib diisi.',
        'tahun.digits'     => 'Tahun harus 4 digit.',
        'tahun.min'        => 'Tahun tidak boleh sebelum 1900.',
        'tahun.max'        => 'Tahun tidak boleh lebih dari tahun sekarang.',
    ];

    // Lifecycle hook global
    public function updated($property, $value)
    {
        $this->validateOnly($property); // validasi realtime per field
    }

    // Simpan data ke DB
    public function simpanKomik()
    {
        $this->validate(); // validasi semua field

        Komik::create([
            'judul'   => $this->judul,
            'penulis' => $this->penulis,
            'tahun'   => $this->tahun,
        ]);

        // Reset form setelah simpan
        $this->reset(['judul', 'penulis', 'tahun']);

        session()->flash('success', 'Data komik berhasil disimpan!');
    }

    public function render()
    {
        return view('livewire.komik', [
            'daftarKomik' => Komik::latest()->get(),
        ]);
    }
}
