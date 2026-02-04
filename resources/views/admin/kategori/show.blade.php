@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header fw-bold">
                    <i class="bx bx-show me-2 text-primary"></i>Detail Kategori: {{ $kategori->nama }}
                </h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Nama Kategori:</strong></td>
                                    <td>{{ $kategori->nama }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Dibuat:</strong></td>
                                    <td>{{ $kategori->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diperbarui:</strong></td>
                                    <td>{{ $kategori->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bx bx-package me-2 text-primary"></i>Produk dalam Kategori Ini
                        </h6>
                        @if($kategori->barangs->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Nama Produk</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($kategori->barangs as $barang)
                                        <tr>
                                            <td>{{ $barang->nama }}</td>
                                            <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                            <td>{{ $barang->stok }}</td>
                                            <td>
                                                @if($barang->status == 'tersedia')
                                                    <span class="badge bg-label-success">Tersedia</span>
                                                @elseif($barang->status == 'habis')
                                                    <span class="badge bg-label-warning">Habis</span>
                                                @else
                                                    <span class="badge bg-label-danger">Nonaktif</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">Belum ada produk dalam kategori ini.</p>
                        @endif
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i> Kembali
                        </a>
                        <div>
                            <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-primary me-2">
                                <i class="bx bx-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                    <i class="bx bx-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
