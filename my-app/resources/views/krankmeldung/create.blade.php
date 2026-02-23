@extends('layout')

@section('page_title', 'Neue Krankmeldung')
@section('title', 'Krankmeldung einreichen')

@section('content')
<div class="module-header">
    <h1>Neue Krankmeldung</h1>
    <a href="{{ route('krankmeldungen.index') }}" style="color: #fff; text-decoration: none;">← Übersicht</a>
</div>

<div class="module-content" style="max-width: 700px;">
    @if ($errors->any())
        <div class="info-box" style="background: rgba(245,87,108,0.15); border-left: 4px solid #f5576c; margin-bottom: 20px;">
            @foreach ($errors->all() as $error)
                <p style="color: #fff; margin: 8px 0; font-size: 14px;">❌ {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('krankmeldungen.store') }}" method="POST" enctype="multipart/form-data" 
          style="background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); padding: 28px; border-radius: 12px; margin-top: 20px;">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
            <div>
                <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Mitarbeiter *</label>
                <input type="text" name="employee_name" value="{{ old('employee_name') }}" 
                       style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;"
                       placeholder="Name" required>
            </div>

            <div>
                <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Grund</label>
                <input type="text" name="reason" value="{{ old('reason') }}" 
                       style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;"
                       placeholder="z.B. Grippe">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
            <div>
                <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Von Datum *</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}" 
                       style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;"
                       required>
            </div>

            <div>
                <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Bis Datum *</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" 
                       style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;"
                       required>
            </div>
        </div>

        <div style="margin-bottom: 18px;">
            <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Notizen</label>
            <textarea name="note" 
                      style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px; min-height: 80px;"
                      placeholder="Weitere Informationen...">{{ old('note') }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
            <label style="display: flex; align-items: center; cursor: pointer; color: #fff; font-weight: 500; font-size: 14px;">
                <input type="checkbox" name="electronic_health_insurance_certificate" value="1" 
                       {{ old('electronic_health_insurance_certificate') ? 'checked' : '' }}
                       style="width: 18px; height: 18px; margin-right: 10px; cursor: pointer;">
                Attest vorhanden
            </label>

            <label style="display: flex; align-items: center; cursor: pointer; color: #fff; font-weight: 500; font-size: 14px;">
                <input type="checkbox" name="unfall" value="1" 
                       {{ old('unfall') ? 'checked' : '' }}
                       style="width: 18px; height: 18px; margin-right: 10px; cursor: pointer;">
                Arbeitsunfall
            </label>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="color: #fff; font-weight: 600; font-size: 13px; display: block; margin-bottom: 8px;">Datei hochladen</label>
            <input type="file" name="image" accept="image/*"
                   style="width: 100%; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; font-size: 14px;">
        </div>

        <button type="submit" style="width: 100%; padding: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
            → Einreichen
        </button>
    </form>
</div>
@endsection
