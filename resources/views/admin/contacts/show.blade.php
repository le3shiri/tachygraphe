@extends('layouts.admin')
@section('title', 'Détails du message')
@section('breadcrumb', 'Communication › Messages › Détails')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Message de {{ $contact->name }}</h1>
        <p class="page-subtitle">Reçu le {{ $contact->created_at->format('d/m/Y \à H:i') }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-envelope-open-text"></i> Contenu de la demande</h4></div>
    <div class="card-body" style="padding:24px">
        <div style="display:flex;flex-direction:column;gap:20px">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Nom de l'expéditeur</label>
                    <span style="font-size:1.1rem;font-weight:700;color:white">{{ $contact->name }}</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Adresse email</label>
                    <span style="font-size:1.1rem;color:var(--chrome)"><a href="mailto:{{ $contact->email }}" style="color:var(--blue-bright)">{{ $contact->email }}</a></span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Téléphone</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">
                        @if($contact->phone)
                            <a href="tel:{{ $contact->phone }}" style="color:var(--blue-bright)">{{ $contact->phone }}</a>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}" target="_blank" style="margin-left:8px;color:#25d366" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        @else
                            —
                        @endif
                    </span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Sujet / Motif</label>
                    <span style="font-size:1.1rem;color:white;font-weight:600">{{ $contact->subject }}</span>
                </div>
            </div>

            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Message</label>
                <p style="font-size:1rem;color:var(--chrome);background:rgba(255,255,255,0.03);padding:16px;border-radius:8px;border:1px solid rgba(250,250,250,0.05);line-height:1.6;white-space:pre-wrap">{{ $contact->message }}</p>
            </div>

            <div style="margin-top:12px;display:flex;gap:12px;justify-content:flex-end">
                <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Confirmer la suppression définitive ?')"><i class="fas fa-trash"></i> Supprimer le message</button>
                </form>
                <a href="mailto:{{ $contact->email }}?subject=Re: {{ rawurlencode($contact->subject) }}" class="btn btn-primary"><i class="fas fa-reply"></i> Répondre par email</a>
            </div>
        </div>
    </div>
</div>
@endsection
