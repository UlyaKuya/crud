<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;

class ProductManager extends Component
{
    use WithPagination;

    public $nama, $harga, $stok, $product_id;
    public $search = '';
    public $isOpen = false;

    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'nama' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
    ];

    public function render()
    {
        $products = Product::where('nama', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(5);

        return view('livewire.product-manager', [
            'products' => $products
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetInput();
        $this->isOpen = true;
    }

    public function store()
    {
        $this->validate();

        Product::updateOrCreate(
            ['id' => $this->product_id],
            [
                'nama' => $this->nama,
                'harga' => $this->harga,
                'stok' => $this->stok,
            ]
        );

        session()->flash('message', 'Data berhasil disimpan');

        $this->closeModal();
        $this->resetInput();
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $this->product_id = $id;
        $this->nama = $product->nama;
        $this->harga = $product->harga;
        $this->stok = $product->stok;

        $this->isOpen = true;
    }

    public function delete($id)
    {
        Product::find($id)->delete();
        session()->flash('message', 'Data berhasil dihapus');
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInput()
    {
        $this->nama = '';
        $this->harga = '';
        $this->stok = '';
        $this->product_id = null;
    }
    public function focusHarga()
    {
        $this->dispatch('focus-harga');
    }

    public function focusStok()
    {
        $this->dispatch('focus-stok');
    }
}
