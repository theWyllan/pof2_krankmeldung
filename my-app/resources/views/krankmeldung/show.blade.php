@extends('layout')

@section('page_title', 'Krankmeldung Details')
@section('title', 'Krankmeldung anzeigen')

@section('content')
<div class="module-header">
    <h1>Krankmeldung Details</h1>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('krankmeldungen.edit', $krankmeldung->id) }}" style="color: #fff; font-size: 14px; padding: 8px 16px; background: rgba(255,165,0,0.4); border-radius: 6px; text-decoration: none;">✎ Bearbeiten</a>
        <form action="{{ route('krankmeldungen.destroy', $krankmeldung->id) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" style="color: #fff; font-size: 14px; padding: 8px 16px; background: rgba(245,87,108,0.4); border-radius: 6px; text-decoration: none; border: none; cursor: pointer;" onclick="return confirm('Wirklich löschen?')">🗑 Löschen</button>
        </form>
        <a href="{{ route('krankmeldungen.index') }}" style="color: #fff; font-size: 14px; padding: 8px 16px; background: rgba(0,0,0,0.3); border-radius: 6px; text-decoration: none;">← Übersicht</a>
    </div>
</div>

<div class="module-content">
    <div class="info-row">
<div class="info-box">
            <div class="info-grid">
                <div>
                    <h4 style="color: #999; margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; font-weight: 600;">Mitarbeiter</h4>
                    <div class="value" style="height: auto; background: transparent; color: #fff; font-size: 16px; font-weight: 500;">{{ $krankmeldung->employee_name }}</div>
                </div>

                <div>
                    <h4 style="color: #999; margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; font-weight: 600;">Grund</h4>
                    <div class="value" style="height: auto; background: transparent; color: #fff; font-size: 16px; font-weight: 500;">{{ $krankmeldung->reason ?? '-' }}</div>
                </div>

                <div>
                    <h4 style="color: #999; margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; font-weight: 600;">Von Datum</h4>
                    <div class="value" style="height: auto; background: transparent; color: #fff; font-size: 16px; font-weight: 500;">{{ $krankmeldung->start_date->format('d.m.Y') }}</div>
                </div>

                <div>
                    <h4 style="color: #999; margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; font-weight: 600;">Bis Datum</h4>
                    <div class="value" style="height: auto; background: transparent; color: #fff; font-size: 16px; font-weight: 500;">{{ $krankmeldung->end_date->format('d.m.Y') }}</div>
                </div>

                <div>
                    <h4 style="color: #999; margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; font-weight: 600;">Dauer (Tage)</h4>
                    <div class="value" style="height: auto; background: transparent; color: #fff; font-size: 16px; font-weight: 500;">{{ $krankmeldung->start_date->diffInDays($krankmeldung->end_date) + 1 }}</div>
                </div>

                <div>
                    <h4 style="color: #999; margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; font-weight: 600;">Attest</h4>
                    <div class="value" style="height: auto; background: transparent; color: #fff; font-size: 16px; font-weight: 500;">
                        @if ($krankmeldung->electronic_health_insurance_certificate) ✓ Ja @else ✗ Nein @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="info-box">
            <h2 style="margin-top: 0;">Weitere Informationen</h2>
            <div>
                <h4 style="color: #999; margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; font-weight: 600;">Arbeitsunfall</h4>
                <div style="padding: 8px 12px; background: rgba(0,0,0,0.2); border-radius: 4px; color: #fff; font-weight: 500;">
                    @if ($krankmeldung->unfall) ✓ Ja @else ✗ Nein @endif
                </div>
            </div>
            @if ($krankmeldung->note)
                <div style="margin-top: 16px;">
                    <h4 style="color: #999; margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; font-weight: 600;">Notizen</h4>
                    <div style="padding: 12px; background: rgba(0,0,0,0.2); border-radius: 4px; color: #fff; white-space: pre-wrap; font-size: 14px;">{{ $krankmeldung->note }}</div>
                </div>
            @endif
        </div>
    </div>

    @if ($krankmeldung->image)
        <div class="info-box" style="margin-top: 22px;">
            <h2 style="margin-top: 0;">Anhang (Bild)</h2>
            <img src="{{ Storage::url($krankmeldung->image) }}" alt="Anhang" style="max-width: 100%; max-height: 400px; border-radius: 8px;">
        </div>
    @endif

    <div class="info-box" style="margin-top: 22px; background: rgba(0,0,0,0.1); border-left: 4px solid rgba(102, 126, 234, 0.5);">
        <h3 style="color: #999; margin-top: 0; font-size: 12px; text-transform: uppercase;">Metadaten</h3>
        <p style="color: #ccc; font-size: 13px; margin: 6px 0;">
            <strong>Erstellt:</strong> {{ $krankmeldung->created_at->format('d.m.Y H:i') }}
        </p>
        <p style="color: #ccc; font-size: 13px; margin: 6px 0;">
            <strong>Zuletzt geändert:</strong> {{ $krankmeldung->updated_at->format('d.m.Y H:i') }}
        </p>
    </div>
</div>
@endsection
