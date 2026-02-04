@extends('layouts.app')

@section('page_title', 'Detail Barang')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header fw-bold text-dark">
                    <i class="bx bx-show me-2 text-primary"></i>Detail Barang: {{ $barang->nama }}
                </h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($barang->gambar)
                                <img src="{{ asset('storage/barang/' . $barang->gambar) }}"
                                     alt="{{ $barang->nama }}"
                                     class="img-fluid rounded">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="height: 300px; background: rgba(121, 85, 72, 0.1) !important;">
                                    <i class="bx bx-image text-primary" style="font-size: 4rem;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong class="text-dark">Nama Barang:</strong></td>
                                    <td class="text-dark">{{ $barang->nama }}</td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark">Kategori:</strong></td>
                                    <td class="text-dark">{{ $barang->kategori->nama }}</td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark">Harga:</strong></td>
                                    <td class="fw-bold text-primary">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark">Stok:</strong></td>
                                    <td>
                                        <span class="badge bg-label-{{ $barang->stok > 0 ? 'success' : 'danger' }}">
                                            {{ $barang->stok }} Unit
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark">Status:</strong></td>
                                    <td>
                                        <span class="badge bg-label-{{ $barang->status == 'tersedia' ? 'success' : ($barang->status == 'habis' ? 'danger' : 'secondary') }}">
                                            {{ ucfirst($barang->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark">Deskripsi:</strong></td>
                                    <td class="text-muted">{{ $barang->deskripsi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark">Dibuat:</strong></td>
                                    <td class="text-muted">{{ $barang->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark">Diperbarui:</strong></td>
                                    <td class="text-muted">{{ $barang->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i> Kembali
                        </a>
                        <div>
                            <a href="{{ route('admin.barang.edit', $barang->id) }}" class="btn btn-primary me-2">
                                <i class="bx bx-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.barang.destroy', $barang->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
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
