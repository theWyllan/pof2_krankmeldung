@extends('layout')

@section('page_title', 'Übersicht Krankmeldungen')
@section('title', 'Alle Krankmeldungen')

@section('content')
<div class="module-header">
    <h1>Übersicht Krankmeldungen</h1>
    <a href="{{ route('krankmeldungen.create') }}" style="color: #fff; font-size: 14px; padding: 8px 16px; background: rgba(0,0,0,0.3); border-radius: 6px; text-decoration: none;">+ Neue Meldung</a>
</div>

<div class="module-functions">
    <span style="color: #fff; font-size: 13px; background: rgba(0,0,0,0.2); padding: 6px 12px; border-radius: 6px;">Gesamt: {{ $krankmeldungen->total() }} Meldungen</span>
    @if($krankmeldungen->count() > 0)
        <span style="color: #fff; font-size: 13px; background: rgba(0,0,0,0.2); padding: 6px 12px; border-radius: 6px;">Diese Seite: {{ $krankmeldungen->count() }} Einträge</span>
    @endif
</div>

<div class="module-content">
    @if ($krankmeldungen->count() > 0)
        <div class="info-box" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Mitarbeiter</th>
                        <th>Von</th>
                        <th>Bis</th>
                        <th>Grund</th>
                        <th>Attest</th>
                        <th>Unfall</th>
                        <th style="text-align: center;">Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($krankmeldungen as $krankmeldung)
                        <tr>
                            <td>{{ $krankmeldung->employee_name }}</td>
                            <td>{{ $krankmeldung->start_date->format('d.m.Y') }}</td>
                            <td>{{ $krankmeldung->end_date->format('d.m.Y') }}</td>
                            <td>{{ $krankmeldung->reason ?? '-' }}</td>
                            <td style="text-align: center;">
                                @if ($krankmeldung->electronic_health_insurance_certificate)
                                    <span style="background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 3px; font-size: 0.85em;">✓ Ja</span>
                                @else
                                    <span style="background: #f8f9fa; color: #666; padding: 4px 8px; border-radius: 3px; font-size: 0.85em;">✗ Nein</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                @if ($krankmeldung->unfall)
                                    <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 3px; font-size: 0.85em;">✓ Ja</span>
                                @else
                                    <span style="background: #f8f9fa; color: #666; padding: 4px 8px; border-radius: 3px; font-size: 0.85em;">✗ Nein</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('krankmeldungen.show', $krankmeldung) }}" 
                                   style="color: #667eea; text-decoration: none; margin: 0 5px; font-weight: 500;">Details</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px; display: flex; justify-content: center;">
            {{ $krankmeldungen->links() }}
        </div>
    @else
        <div class="info-box" style="text-align: center; padding: 60px 20px;">
            <p style="color: #fff; font-size: 1.1em; margin-bottom: 20px;">Keine Krankmeldungen vorhanden</p>
            <a href="{{ route('krankmeldungen.create') }}" 
               style="display: inline-block; color: #fff; background: rgba(0,0,0,0.3); padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 500;">Erste Meldung erstellen</a>
        </div>
    @endif
</div>
@endsection
