<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="mb-1 fw-semibold">Produk</h4>
            <small class="text-muted">Kelola data produk dengan cepat & rapi</small>
        </div>

        <button wire:click="create"
            class="btn btn-dark rounded-3 px-3">
            + Tambah
        </button>

    </div>

    {{-- SEARCH --}}
    <div class="mb-3">
        <input type="text"
            wire:model.live.debounce.300ms="search"
            class="form-control form-control-lg rounded-3 border-0 shadow-sm"
            placeholder="Cari produk...">
    </div>

    {{-- LOADING --}}
    <div wire:loading class="text-center my-3">
        <div class="text-muted small">Memuat...</div>
    </div>

    {{-- TABLE CARD --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead class="bg-light">
                    <tr class="text-muted small">
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $row)
                    <tr class="border-top">

                        <td class="ps-3 fw-medium">
                            {{ $row->nama }}
                        </td>

                        <td class="text-success fw-semibold">
                            Rp {{ number_format($row->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="badge bg-secondary-subtle text-dark px-3 py-2 rounded-pill">
                                {{ $row->stok }}
                            </span>
                        </td>

                        <td class="text-end pe-3">

                            <button wire:click="edit({{ $row->id }})"
                                class="btn btn-sm btn-outline-dark rounded-3 me-1">
                                Edit
                            </button>

                            <button onclick="confirm('Hapus data ini?') || event.stopImmediatePropagation()"
                                wire:click="delete({{ $row->id }})"
                                class="btn btn-sm btn-outline-danger rounded-3">
                                Hapus
                            </button>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            Tidak ada data
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-3">
        {{ $products->links() }}
    </div>

    {{-- MODAL CLEAN --}}
    @if($isOpen)
    <div class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
        style="background: rgba(0,0,0,.4);">

        <div class="bg-white rounded-4 shadow p-4" style="width: 420px;">

            <div class="mb-3">
                <h5 class="mb-0">
                    {{ $product_id ? 'Edit Produk' : 'Tambah Produk' }}
                </h5>
                <small class="text-muted">Isi data dengan benar</small>
            </div>

            <div x-data="{ step: 1 }">

                {{-- NAMA --}}
                <input type="text"
                    wire:model="nama"
                    id="nama"
                    class="form-control mb-2"
                    placeholder="Nama produk"
                    x-on:keydown.enter.prevent="$refs.harga.focus()">

                {{-- HARGA --}}
                <input type="number"
                    wire:model="harga"
                    x-ref="harga"
                    class="form-control mb-2"
                    placeholder="Harga"
                    x-on:keydown.enter.prevent="$refs.stok.focus()">

                {{-- STOK --}}
                <input type="number"
                    wire:model="stok"
                    x-ref="stok"
                    class="form-control mb-3"
                    placeholder="Stok"
                    x-on:keydown.enter.prevent="$wire.store()">

            </div>

            <div class="d-flex justify-content-end gap-2">

                <button wire:click="closeModal"
                    class="btn btn-light rounded-3">
                    Batal
                </button>

                <button wire:click="store"
                    class="btn btn-dark rounded-3">
                    Simpan
                </button>

            </div>

        </div>

    </div>
    @endif


</div>