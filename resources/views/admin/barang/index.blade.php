@extends('layouts.app')

@section('page_title', 'Barang')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bx bx-package me-2 text-primary"></i>Daftar Barang
            </h5>
            <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Barang
            </a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($barangs as $index => $barang)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($barang->gambar)
                                <img src="{{ asset('storage/barang/' . $barang->gambar) }}"
                                     alt="{{ $barang->nama }}"
                                     class="rounded"
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <div class="rounded d-flex align-items-center justify-content-center"
                                     style="width: 50px; height: 50px; background-color: #EFEBE9;">
                                    <i class="bx bx-image text-primary" style="font-size:1.5rem;"></i>
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $barang->nama }}</strong></td>
                        <td>{{ $barang->kategori->nama }}</td>
                        <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                        <td>{{ $barang->stok }}</td>
                        <td>
                            <span class="badge bg-label-{{ $barang->status == 'tersedia' ? 'success' : ($barang->status == 'habis' ? 'danger' : 'secondary') }}">
                                {{ ucfirst($barang->status) }}
                            </span>
                        </td>
                        <td>
                            <div >
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded text-dark"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('admin.barang.show', $barang->id) }}">
                                        <i class="bx bx-show me-2"></i> Lihat
                                    </a>
                                    <a class="dropdown-item" href="{{ route('admin.barang.edit', $barang->id) }}">
                                        <i class="bx bx-edit-alt me-2"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.barang.destroy', $barang->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                            <i class="bx bx-trash me-2"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bx bx-package" style="font-size: 4rem; color: var(--text-muted); opacity: 0.2;"></i>
                            <p class="text-muted mt-3 mb-0">Tidak ada data barang</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer border-top-0">
            {{ $barangs->links() }}
        </div>
    </div>
</div>
@endsection
