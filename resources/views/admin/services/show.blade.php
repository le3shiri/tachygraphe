@extends('layouts.admin')
@section('title', 'Détails du service')
@section('breadcrumb', 'Gestion › Services › Détails')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $service->name_fr }}</h1>
        <p class="page-subtitle">Détails de la prestation technique</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Modifier</a>
        <a href="{{ route('admin.services.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-cogs"></i> Fiche Service</h4></div>
    <div class="card-body" style="padding:24px">
        <div style="display:flex;flex-direction:column;gap:20px">
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Nom (FR)</label>
                <span style="font-size:1.15rem;font-weight:700;color:white">{{ $service->name_fr }}</span>
            </div>
            @if($service->name_ar)
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Nom (AR)</label>
                <span style="font-size:1.15rem;font-weight:700;color:white" dir="rtl">{{ $service->name_ar }}</span>
            </div>
            @endif
            @if($service->name_en)
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Nom (EN)</label>
                <span style="font-size:1.15rem;font-weight:700;color:white">{{ $service->name_en }}</span>
            </div>
            @endif

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Durée estimée</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">{{ $service->duration_minutes ?? '—' }} minutes</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Tarif indicatif</label>
                    <span style="font-size:1.1rem;color:var(--chrome);font-weight:700">{{ $service->price ? $service->price . ' DH' : 'Sur devis' }}</span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Icône</label>
                    <span style="font-size:1.1rem;color:var(--blue-bright)"><i class="fas {{ $service->icon ?? 'fa-tools' }}"></i> {{ $service->icon ?? 'fa-tools' }}</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Statut</label>
                    <div>
                        <span class="badge badge-{{ $service->active ? 'green' : 'red' }}">
                            {{ $service->active ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                </div>
            </div>

            @if($service->description_fr)
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Description détaillée (FR)</label>
                <p style="font-size:0.95rem;color:var(--chrome);background:rgba(255,255,255,0.03);padding:12px;border-radius:8px;border:1px solid rgba(250,250,250,0.05);line-height:1.6;white-space:pre-wrap">{{ $service->description_fr }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
