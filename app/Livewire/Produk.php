<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Produk as ProdukModel;

class Produk extends Component
{
    public $pilihMenu = 'lihat';
    public $kode;
    public $nama;
    public $harga;
    public $stok;
    public $produkTerpilih;

    public function render()
    {
        return view('livewire.produk')->with([
            'semuaProduk' => ProdukModel::all()
        ]);
    }

    public function pilihMenu($menu)
    {
        $this->pilihMenu = $menu;
    }

    public function simpan()
    {
        $this->validate([
            'kode' => 'required|unique:produks,kode',
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        ProdukModel::create([
            'kode' => $this->kode,
            'nama' => $this->nama,
            'harga' => $this->harga,
            'stok' => $this->stok,
        ]);

        session()->flash('message', 'Berhasil Menambah Produk');
        $this->reset(['kode', 'nama', 'harga', 'stok']);
        $this->pilihMenu = 'lihat';
    }

    public function pilihEdit($id)
    {
        $this->produkTerpilih = ProdukModel::find($id);
        $this->kode = $this->produkTerpilih->kode;
        $this->nama = $this->produkTerpilih->nama;
        $this->harga = $this->produkTerpilih->harga;
        $this->stok = $this->produkTerpilih->stok;
        $this->pilihMenu = 'edit';
    }

    public function simpanEdit()
    {
        $this->validate([
            'kode' => 'required|unique:produks,kode,' . $this->produkTerpilih->id,
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        $simpan = $this->produkTerpilih;
        $simpan->kode = $this->kode;
        $simpan->nama = $this->nama;
        $simpan->harga = $this->harga;
        $simpan->stok = $this->stok;
        $simpan->save();

        session()->flash('message', 'Berhasil Mengedit Produk');
        $this->reset(['kode', 'nama', 'harga', 'stok', 'produkTerpilih']);
        $this->pilihMenu = 'lihat';
    }

    public function pilihHapus($id)
    {
        $this->produkTerpilih = ProdukModel::find($id);
        $this->pilihMenu = 'hapus';
    }

    public function hapus()
    {
        $this->produkTerpilih->delete();
        session()->flash('message', 'Berhasil Menghapus Produk');
        $this->reset(['kode', 'nama', 'harga', 'stok', 'produkTerpilih']);
        $this->pilihMenu = 'lihat';
    }

    public function batal()
    {
        $this->reset(['kode', 'nama', 'harga', 'stok', 'produkTerpilih']);
        $this->pilihMenu = 'lihat';
    }
}
