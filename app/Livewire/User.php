<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User as UserModel;
use Illuminate\Support\Facades\Hash;

class User extends Component
{
    public $pilihMenu = 'lihat';
    public $nama;
    public $email;
    public $password;
    public $peran;
    public $penggunaTerpilih;

    public function render()
    {
        return view('livewire.user')->with([
            'semuaPengguna' => UserModel::all()
        ]);
    }

    public function pilihMenu($menu)
    {
        $this->pilihMenu = $menu;
    }

    public function simpan()
    {
        $this->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'peran' => 'required',
        ]);

        UserModel::create([
            'name' => $this->nama,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'peran' => $this->peran,
        ]);

        session()->flash('message', 'Berhasil Menambah Pengguna');
        $this->reset(['nama', 'email', 'password', 'peran']);
        $this->pilihMenu = 'lihat';
    }

    public function pilihEdit($id)
    {
        $this->penggunaTerpilih = UserModel::find($id);
        $this->nama = $this->penggunaTerpilih->name;
        $this->email = $this->penggunaTerpilih->email;
        $this->peran = $this->penggunaTerpilih->peran;
        $this->pilihMenu = 'edit';
    }

    public function pilihHapus($id)
    {
        $this->penggunaTerpilih = UserModel::find($id);
        $this->pilihMenu = 'hapus';
    }

    public function simpanEdit()
    {
        $this->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email,' . $this->penggunaTerpilih->id,
            'peran' => 'required',
        ]);

        $simpan = $this->penggunaTerpilih;
        $simpan->name = $this->nama;
        $simpan->email = $this->email;
        if ($this->password) {
            $simpan->password = Hash::make($this->password);
        }
        $simpan->peran = $this->peran;
        $simpan->save();

        session()->flash('message', 'Berhasil Mengedit Pengguna');
        $this->reset(['nama', 'email', 'password', 'peran', 'penggunaTerpilih']);
        $this->pilihMenu = 'lihat';
    }

    public function hapus()
    {
        $this->penggunaTerpilih->delete();
        session()->flash('message', 'Berhasil Menghapus Pengguna');
        $this->reset(['nama', 'email', 'password', 'peran', 'penggunaTerpilih']);
        $this->pilihMenu = 'lihat';
    }

    public function batal()
    {
        $this->reset(['nama', 'email', 'password', 'peran', 'penggunaTerpilih']);
        $this->pilihMenu = 'lihat';
    }
}
