@extends('layout')

@section('page_title', 'Krankmeldung bearbeiten')
@section('title', 'Krankmeldung bearbeiten')

@section('content')
<div class="module-header">
    <h1>Krankmeldung bearbeiten (ID: {{ $krankmeldung->id }})</h1>
    <a href="{{ route('krankmeldungen.show', $krankmeldung->id) }}" style="color: #fff; text-decoration: none;">← Zurück</a>
</div>

<div class="module-content" style="max-width: 700px;">
    @if ($errors->any())
        <div class="info-box" style="background: rgba(245,87,108,0.15); border-left: 4px solid #f5576c; margin-bottom: 20px;">
            @foreach ($errors->all() as $error)
                <p style="color: #fff; margin: 8px 0; font-size: 14px;">❌ {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('krankmeldungen.update', $krankmeldung->id) }}" method="POST" enctype="multipart/form-data" 
          style="background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); padding: 28px; border-radius: 12px; margin-top: 20px;">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
            <div>
                <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Mitarbeiter *</label>
                <input type="text" name="employee_name" value="{{ old('employee_name', $krankmeldung->employee_name) }}" 
                       style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;"
                       required>
            </div>

            <div>
                <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Grund</label>
                <input type="text" name="reason" value="{{ old('reason', $krankmeldung->reason) }}" 
                       style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
            <div>
                <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Von Datum *</label>
                <input type="date" name="start_date" value="{{ old('start_date', $krankmeldung->start_date->format('Y-m-d')) }}" 
                       style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;"
                       required>
            </div>

            <div>
                <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Bis Datum *</label>
                <input type="date" name="end_date" value="{{ old('end_date', $krankmeldung->end_date->format('Y-m-d')) }}" 
                       style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;"
                       required>
            </div>
        </div>

        <div style="margin-bottom: 18px;">
            <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Notizen</label>
            <textarea name="note" 
                      style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px; min-height: 80px;">{{ old('note', $krankmeldung->note) }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
            <label style="display: flex; align-items: center; cursor: pointer; color: #fff; font-weight: 500; font-size: 14px;">
                <input type="checkbox" name="electronic_health_insurance_certificate" value="1" 
                       {{ old('electronic_health_insurance_certificate', $krankmeldung->electronic_health_insurance_certificate) ? 'checked' : '' }}
                       style="width: 18px; height: 18px; margin-right: 10px; cursor: pointer;">
                Attest vorhanden
            </label>

            <label style="display: flex; align-items: center; cursor: pointer; color: #fff; font-weight: 500; font-size: 14px;">
                <input type="checkbox" name="unfall" value="1" 
                       {{ old('unfall', $krankmeldung->unfall) ? 'checked' : '' }}
                       style="width: 18px; height: 18px; margin-right: 10px; cursor: pointer;">
                Arbeitsunfall
            </label>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Datei (optional)</label>
            <input type="file" name="image" accept="image/*"
                   style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;">
            @if ($krankmeldung->image)
                <p style="color: #ccc; font-size: 12px; margin-top: 8px;">Aktuelle Datei: {{ basename($krankmeldung->image) }}</p>
            @endif
        </div>

        <div style="display: flex; gap: 12px;">
            <button type="submit" style="flex: 1; padding: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                ✓ Speichern
            </button>
            <a href="{{ route('krankmeldungen.show', $krankmeldung->id) }}" 
               style="flex: 1; padding: 12px; background: rgba(0,0,0,0.3); color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px; text-align: center; text-decoration: none;">
                ✗ Abbrechen
            </a>
        </div>
    </form>
</div>
@endsection
