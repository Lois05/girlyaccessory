@extends('admin.layouts.admin')

@section('title', 'Gestion des pages statiques')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-file-docs me-2"></em>Pages statiques
            </h3>
            <div class="nk-block-des text-soft">
                <p>Gérez les pages (À propos, CGV, Mentions légales...)</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                <em class="icon ni ni-plus"></em> Nouvelle page
            </a>
        </div>
    </div>
</div>

<div class="card card-bordered">
    <div class="card-inner">
        <table class="table table-bordered" id="pages-table">
        <thead>
    <tr>
        <th>ID</th>                <!-- Colonne 1 -->
        <th>Titre</th>              <!-- Colonne 2 -->
        <th>Slug</th>               <!-- Colonne 3 -->
        <th>Statut</th>             <!-- Colonne 4 -->
        <th>Dernière modif</th>     <!-- Colonne 5 -->
        <th>Actions</th>             <!-- Colonne 6 -->
    </tr>
</thead>
<tbody>
    @forelse($pages as $page)
    <tr>
        <td>{{ $page->id }}</td>                    <!-- 1 -->
        <td>{{ $page->titre }}</td>                  <!-- 2 -->
        <td><code>/{{ $page->slug }}</code></td>     <!-- 3 -->
        <td>                                          <!-- 4 -->
            @if($page->est_active)
                <span class="badge bg-success">Publiée</span>
            @else
                <span class="badge bg-secondary">Brouillon</span>
            @endif
        </td>
        <td>{{ $page->updated_at->format('d/m/Y H:i') }}</td> <!-- 5 -->
        <td>                                          <!-- 6 -->
            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-warning">
                <em class="icon ni ni-edit"></em>
            </a>
            <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" style="display: inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">
                    <em class="icon ni ni-trash"></em>
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="text-center py-4">  <!-- ← colspan DOIT ÊTRE 6 -->
            <em class="icon ni ni-file-docs fs-3 text-muted"></em>
            <p class="mt-2">Aucune page trouvée</p>
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary mt-2">
                <em class="icon ni ni-plus"></em> Créer la première page
            </a>
        </td>
    </tr>
    @endforelse
</tbody>
        </table>
    </div>
</div>
@endsection
