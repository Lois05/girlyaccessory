@extends('admin.layouts.admin')

@section('title', 'Activité récente')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-activity me-2"></em>Activité récente
            </h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour au profil
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <div class="timeline">
                @forelse($activities as $activity)
                    <div class="timeline-item">
                        <div class="timeline-status bg-{{ $activity->type == 'connexion' ? 'success' : 'info' }}"></div>
                        <div class="timeline-date">{{ $activity->created_at->format('d/m/Y H:i') }}</div>
                        <div class="timeline-content">
                            <h6 class="title">{{ $activity->description }}</h6>
                            <p class="text-muted small mb-0">IP: {{ $activity->ip }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted py-4">Aucune activité récente</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    .timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #667eea, #764ba2);
        border-radius: 2px;
    }
    .timeline-item {
        position: relative;
        padding-left: 50px;
        margin-bottom: 30px;
    }
    .timeline-status {
        position: absolute;
        left: 14px;
        top: 0;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        z-index: 2;
    }
    .timeline-status.bg-success { background-color: #48bb78; }
    .timeline-status.bg-info { background-color: #4299e1; }
    .timeline-date {
        font-size: 0.85rem;
        color: #8392a5;
        margin-bottom: 5px;
    }
    .timeline-content {
        background: #f8fafc;
        padding: 15px 20px;
        border-radius: 12px;
        border: 1px solid #e9ecef;
    }
</style>
@endpush
@endsection
