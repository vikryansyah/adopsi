@extends('layouts.app')

@section('title', 'Kelola Artikel')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold"><i class="fas fa-newspaper"></i> Kelola Artikel</h2>
            <p class="text-muted mb-0">Artikel yang telah Anda buat</p>
        </div>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tulis Artikel Baru
        </a>
    </div>

    @if($articles->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                <h4>Belum Ada Artikel</h4>
                <p class="text-muted mb-3">Mulai berbagi pengetahuan dengan menulis artikel pertama Anda</p>
                <a href="{{ route('articles.create') }}" class="btn btn-primary">
                    <i class="fas fa-pen"></i> Tulis Artikel
                </a>
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50%">Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($articles as $article)
                            <tr>
                                <td>
                                    <strong>{{ Str::limit($article->title, 60) }}</strong>
                                    @if($article->image)
                                        <br><small class="text-muted"><i class="fas fa-image"></i> Ada gambar</small>
                                    @endif
                                </td>
                                <td>
                                    @if($article->is_published)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Dipublikasikan
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-file"></i> Draft
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $article->created_at->format('d M Y') }}</small>
                                    @if($article->created_at != $article->updated_at)
                                        <br><small class="text-muted">Diupdate: {{ $article->updated_at->format('d M Y') }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('articles.show', $article) }}" 
                                           class="btn btn-outline-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('articles.edit', $article) }}" 
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="confirmDelete({{ $article->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $article->id }}" 
                                          action="{{ route('articles.destroy', $article) }}" 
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
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete(articleId) {
        if (confirm('Apakah Anda yakin ingin menghapus artikel ini?')) {
            document.getElementById('delete-form-' + articleId).submit();
        }
    }
</script>
@endsection