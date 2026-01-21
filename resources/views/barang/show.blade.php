@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-eye"></i> Detail Barang
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Kode Barang</label>
                            <div class="fs-5">
                                <span class="badge bg-primary">{{ $barang->kode_barang }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Kategori</label>
                            <div class="fs-5">
                                <span class="badge bg-info">{{ $barang->kategori }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Nama Barang</label>
                    <div class="fs-4 fw-bold">{{ $barang->nama_barang }}</div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="text-muted small">Jumlah</label>
                            <div class="fs-5 fw-bold text-primary">
                                {{ number_format($barang->jumlah) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="text-muted small">Satuan</label>
                            <div class="fs-5">{{ $barang->satuan }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="text-muted small">Harga</label>
                            <div class="fs-5 fw-bold text-success">
                                Rp {{ number_format($barang->harga, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Keterangan</label>
                    <div class="p-3 bg-light rounded">
                        {{ $barang->keterangan ?? '-' }}
                    </div>
                </div>

                <hr>

                <div class="row text-muted small">
                    <div class="col-md-6">
                        <i class="bi bi-calendar-plus"></i> Dibuat: {{ $barang->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="col-md-6 text-end">
                        <i class="bi bi-calendar-check"></i> Diperbarui: {{ $barang->updated_at->format('d/m/Y H:i') }}
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <div>
                        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                </div>

                <form id="delete-form" action="{{ route('barang.destroy', $barang) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete() {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form').submit();
        }
    });
}
</script>
@endsection
