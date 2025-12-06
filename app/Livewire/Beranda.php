<?php

namespace App\Livewire;

use Livewire\Component;

class Beranda extends Component
{
    public function render()
    {
        $jmlUser = \App\Models\User::count();
        $jmlProduk = \App\Models\Produk::count();
        $jmlTransaksi = \App\Models\Transaksi::count();
        $jmlStok = \App\Models\Produk::sum('stok');

        return view('livewire.beranda')->with([
            'jmlUser' => $jmlUser,
            'jmlProduk' => $jmlProduk,
            'jmlTransaksi' => $jmlTransaksi,
            'jmlStok' => $jmlStok
        ]);
    }
}
