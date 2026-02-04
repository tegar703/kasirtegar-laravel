@extends('layouts.app')

@section('page_title', 'Kategori')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bx bx-category me-2 text-primary"></i>Daftar Kategori
            </h5>
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Kategori
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Barang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($kategoris as $index => $kategori)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $kategori->nama }}</strong></td>
                            <td>
                                <span class="badge bg-label-primary">{{ $kategori->barangs_count ?? 0 }} Item</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori ini? Barang terkait akan kehilangan kategorinya.')">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i class="bx bx-category" style="font-size: 4rem; color: var(--text-muted); opacity: 0.2;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada kategori</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $kategoris->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
