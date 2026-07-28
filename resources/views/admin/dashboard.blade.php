@extends('layouts.admin')
@section('title', 'Tableau de bord')
@section('breadcrumb', 'Tableau de bord')

@section('content')

{{-- Page Header --}}
<div class="page-header">
  <div>
    <h1 class="page-title">Tableau de bord</h1>
    <p class="page-subtitle">{{ now()->translatedFormat('l d F Y') }}</p>
  </div>
  <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> Nouveau rendez-vous
  </a>
</div>

{{-- KPI Cards --}}
<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-header">
      <div class="kpi-icon blue"><i class="fas fa-calendar-day"></i></div>
    </div>
    <div class="kpi-value">{{ $kpis['today_appointments'] }}</div>
    <div class="kpi-label">Rendez-vous aujourd'hui</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-header">
      <div class="kpi-icon green"><i class="fas fa-check-circle"></i></div>
    </div>
    <div class="kpi-value">{{ $kpis['vehicles_checked'] }}</div>
    <div class="kpi-label">Véhicules contrôlés ce mois</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-header">
      <div class="kpi-icon orange"><i class="fas fa-users"></i></div>
    </div>
    <div class="kpi-value">{{ $kpis['new_clients'] }}</div>
    <div class="kpi-label">Nouveaux clients ce mois</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-header">
      <div class="kpi-icon red"><i class="fas fa-exclamation-triangle"></i></div>
    </div>
    <div class="kpi-value">{{ $kpis['critical_alerts'] }}</div>
    <div class="kpi-label">Véhicules critiques (≤7j)</div>
  </div>
</div>

{{-- Dashboard Grid --}}
<div class="dashboard-grid">

  {{-- Today's appointments --}}
  <div class="card">
    <div class="card-header">
      <h2 class="card-title"><i class="fas fa-calendar-check" style="color:var(--blue);margin-right:8px"></i>Rendez-vous aujourd'hui</h2>
      <a href="{{ route('admin.appointments.index', ['date' => today()->toDateString()]) }}" class="card-action">Voir tout</a>
    </div>
    <div class="card-body" style="padding:0">
      @if($todayAppointments->isEmpty())
        <div style="padding:40px;text-align:center;color:var(--text-muted)">
          <i class="fas fa-calendar-times" style="font-size:2rem;margin-bottom:12px;display:block;opacity:0.3"></i>
          Aucun rendez-vous aujourd'hui
        </div>
      @else
        <table class="admin-table">
          <thead><tr>
            <th>Heure</th><th>Client</th><th>Service</th><th>Véhicule</th><th>Statut</th>
          </tr></thead>
          <tbody>
            @foreach($todayAppointments as $appt)
              <tr>
                <td><strong>{{ $appt->scheduled_at->format('H:i') }}</strong></td>
                <td>
                  <div style="font-weight:600">{{ $appt->client?->display_name ?? '—' }}</div>
                  <div style="font-size:0.8rem;color:var(--text-muted)">{{ $appt->client?->phone }}</div>
                </td>
                <td>{{ $appt->service?->name_fr ?? '—' }}</td>
                <td>{{ $appt->vehicle?->plate ?? '—' }}</td>
                <td>
                  @php $colors = ['planifie'=>'blue','confirme'=>'green','en_cours'=>'orange','termine'=>'gray','annule'=>'red']; @endphp
                  <span class="badge badge-{{ $colors[$appt->status] ?? 'gray' }}">
                    {{ $appt->status_label }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>

  {{-- Right column --}}
  <div style="display:flex;flex-direction:column;gap:20px">

    {{-- Critical vehicles --}}
    <div class="card">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-truck" style="color:var(--orange);margin-right:8px"></i>Véhicules urgents</h2>
        <a href="{{ route('admin.vehicles.index', ['urgency'=>'critical']) }}" class="card-action">Voir tout</a>
      </div>
      <div class="card-body" style="padding:0">
        @if($criticalVehicles->isEmpty())
          <div style="padding:24px;text-align:center;color:var(--text-muted);font-size:0.875rem">
            <i class="fas fa-check-circle" style="color:var(--green);margin-right:6px"></i>Aucune urgence
          </div>
        @else
          @foreach($criticalVehicles as $v)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 20px;border-bottom:1px solid var(--border)">
              <div>
                <div style="font-weight:600;font-size:0.875rem">{{ $v->plate }}</div>
                <div style="font-size:0.8rem;color:var(--text-muted)">{{ $v->client?->display_name }}</div>
              </div>
              <div style="text-align:right">
                @php $days = $v->days_until_next_check; @endphp
                <div class="urgency-{{ $v->urgency }}" style="font-size:0.8rem;font-weight:700">
                  @if($days < 0) Expiré depuis {{ abs($days) }}j
                  @elseif($days === 0) Aujourd'hui !
                  @else {{ $days }}j restants
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </div>

    {{-- Unread messages --}}
    <div class="card">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-envelope" style="color:var(--blue);margin-right:8px"></i>Messages récents</h2>
        <a href="{{ route('admin.contacts.index') }}" class="card-action">Voir tout</a>
      </div>
      <div class="card-body" style="padding:0">
        @forelse($recentContacts as $msg)
          <a href="{{ route('admin.contacts.show', $msg) }}" style="display:block;padding:14px 20px;border-bottom:1px solid var(--border);transition:background 0.2s" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
            <div style="display:flex;justify-content:space-between;margin-bottom:4px">
              <span style="font-weight:600;font-size:0.875rem">{{ $msg->name }}</span>
              <span style="font-size:0.75rem;color:var(--text-muted)">{{ $msg->created_at->diffForHumans() }}</span>
            </div>
            <div style="font-size:0.8rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $msg->subject }}</div>
          </a>
        @empty
          <div style="padding:24px;text-align:center;color:var(--text-muted);font-size:0.875rem">
            <i class="fas fa-inbox" style="margin-right:6px"></i>Aucun nouveau message
          </div>
        @endforelse
      </div>
    </div>

  </div>
</div>

{{-- Stats summary row --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:20px">
  @foreach([
    ['label'=>'RDV cette semaine','value'=>$kpis['week_appointments'],'icon'=>'fa-calendar-week','color'=>'blue'],
    ['label'=>'En attente','value'=>$kpis['vehicles_pending'],'icon'=>'fa-clock','color'=>'orange'],
    ['label'=>'Messages non lus','value'=>$kpis['unread_messages'],'icon'=>'fa-envelope','color'=>'red'],
    ['label'=>'Total clients','value'=>$kpis['total_clients'],'icon'=>'fa-users','color'=>'green'],
  ] as $s)
    <div class="card" style="padding:20px;display:flex;align-items:center;gap:16px">
      <div class="kpi-icon {{ $s['color'] }}"><i class="fas {{ $s['icon'] }}"></i></div>
      <div>
        <div style="font-size:1.5rem;font-weight:800">{{ $s['value'] }}</div>
        <div style="font-size:0.8rem;color:var(--text-muted)">{{ $s['label'] }}</div>
      </div>
    </div>
  @endforeach
</div>

@endsection
