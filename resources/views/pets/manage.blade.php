@extends('layouts.app')

@section('title', 'Kelola Hewan')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold"><i class="fas fa-list"></i> Kelola Hewan</h2>
            <p class="text-muted mb-0">Daftar semua hewan di shelter Anda</p>
        </div>
        <a href="{{ route('pets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Hewan Baru
        </a>
    </div>

    @if($pets->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-paw fa-4x text-muted mb-3"></i>
                <h4>Belum Ada Hewan</h4>
                <p class="text-muted mb-3">Mulai tambahkan hewan pertama Anda</p>
                <a href="{{ route('pets.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Hewan
                </a>
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Usia</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pets as $pet)
                            <tr>
                                <td>
                                    @if($pet->photo)
                                        <img src="{{ asset('storage/' . $pet->photo) }}" alt="{{ $pet->name }}" 
                                             class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-paw text-white"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $pet->name }}</strong>
                                    @if($pet->breed)
                                        <br><small class="text-muted">{{ $pet->breed }}</small>
                                    @endif
                                </td>
                                <td>{{ ucfirst($pet->type) }}</td>
                                <td>{{ $pet->age }} bulan</td>
                                <td>
                                    @if($pet->status === 'tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($pet->status === 'dalam_proses')
                                        <span class="badge bg-warning">Dalam Proses</span>
                                    @else
                                        <span class="badge bg-secondary">Diadopsi</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('pets.show', $pet) }}" class="btn btn-outline-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('pets.edit', $pet) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" title="Hapus" 
                                                onclick="confirmDelete({{ $pet->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $pet->id }}" 
                                          action="{{ route('pets.destroy', $pet) }}" 
                                          method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $pets->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete(petId) {
        if (confirm('Apakah Anda yakin ingin menghapus hewan ini?')) {
            document.getElementById('delete-form-' + petId).submit();
        }
    }
</script>
@endsection