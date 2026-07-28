@extends('layouts.admin')
@section('title', 'Détails du prospect')
@section('breadcrumb', 'Commercial › Prospects › Détails')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $prospect->name }}</h1>
        <p class="page-subtitle">{{ $prospect->company ?? 'Particulier' }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.prospects.edit', $prospect) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Modifier</a>
        <a href="{{ route('admin.prospects.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-address-card"></i> Fiche Prospect</h4></div>
    <div class="card-body" style="padding:24px">
        <div style="display:flex;flex-direction:column;gap:20px">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Nom du contact</label>
                    <span style="font-size:1.1rem;font-weight:700;color:white">{{ $prospect->name }}</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Entreprise</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">{{ $prospect->company ?? '—' }}</span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Téléphone</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">
                        @if($prospect->phone)
                            <a href="tel:{{ $prospect->phone }}" style="color:var(--blue-bright)">{{ $prospect->phone }}</a>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $prospect->phone) }}" target="_blank" style="margin-left:8px;color:#25d366" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        @else
                            —
                        @endif
                    </span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Adresse email</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">{{ $prospect->email ?? '—' }}</span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Source</label>
                    <span class="badge badge-gray" style="font-size:0.9rem">{{ \App\Models\Prospect::SOURCES[$prospect->source] ?? $prospect->source }}</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Statut du pipeline</label>
                    @php $statusColors=['nouveau'=>'blue','contacte'=>'orange','devis_envoye'=>'orange','gagne'=>'green','perdu'=>'red']; @endphp
                    <span class="badge badge-{{ $statusColors[$prospect->status] ?? 'gray' }}" style="font-size:0.9rem">{{ \App\Models\Prospect::STATUSES[$prospect->status] ?? $prospect->status }}</span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Prochaine relance</label>
                    <span style="font-size:1.1rem;color:white">{{ $prospect->next_followup?->format('d/m/Y') ?? 'Aucune relance planifiée' }}</span>
                </div>
            </div>

            @if($prospect->notes)
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Notes internes</label>
                <p style="font-size:0.95rem;color:var(--chrome);background:rgba(255,255,255,0.03);padding:12px;border-radius:8px;border:1px solid rgba(250,250,250,0.05);line-height:1.6;white-space:pre-wrap">{{ $prospect->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
