@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul"></i> Daftar Barang</span>
        <a href="{{ route('barang.create') }}" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Barang
        </a>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <form action="{{ route('barang.index') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari berdasarkan kode, nama, atau kategori..." 
                       value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        @if($barangs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="12%">Kode Barang</th>
                            <th width="20%">Nama Barang</th>
                            <th width="12%">Kategori</th>
                            <th width="10%">Jumlah</th>
                            <th width="10%">Satuan</th>
                            <th width="13%">Harga</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangs as $index => $barang)
                            <tr>
                                <td>{{ $barangs->firstItem() + $index }}</td>
                                <td><span class="badge bg-primary">{{ $barang->kode_barang }}</span></td>
                                <td><strong>{{ $barang->nama_barang }}</strong></td>
                                <td><span class="badge bg-info">{{ $barang->kategori }}</span></td>
                                <td>{{ number_format($barang->jumlah) }}</td>
                                <td>{{ $barang->satuan }}</td>
                                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('barang.show', $barang) }}" 
                                           class="btn btn-sm btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('barang.edit', $barang) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                onclick="confirmDelete({{ $barang->id }})" 
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $barang->id }}" 
                                          action="{{ route('barang.destroy', $barang) }}" 
                                          method="POST" 
                                          class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
                    Menampilkan {{ $barangs->firstItem() }} - {{ $barangs->lastItem() }} 
                    dari {{ $barangs->total() }} data
                </div>
                <div>
                    {{ $barangs->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <p class="mt-3 text-muted">
                    @if(request('search'))
                        Tidak ada data yang sesuai dengan pencarian "{{ request('search') }}"
                    @else
                        Belum ada data barang. Silakan tambah data baru.
                    @endif
                </p>
                @if(!request('search'))
                    <a href="{{ route('barang.create') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-plus-circle"></i> Tambah Barang Pertama
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(id) {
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
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@endsection
