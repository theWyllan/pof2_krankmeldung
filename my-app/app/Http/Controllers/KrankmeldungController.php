<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Krankmeldung;

class KrankmeldungController extends Controller
{
    public function index()
    {
        $krankmeldungen = Krankmeldung::paginate(10);
        return view('krankmeldung.index', compact('krankmeldungen'));
    }
     public function create()
    {
        return view('krankmeldung.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_name' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'reason' => 'required|string',
            'electronic_health_insurance_certificate' => 'boolean',
            'unfall' => 'boolean',
            'note' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

       //If there is an image file
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        Krankmeldung::create($data);

        return redirect()->back()->with('success', 'The pass has been sent successfully!');
    }

    public function show(Krankmeldung $krankmeldung)
    {
        return view('krankmeldung.show', compact('krankmeldung'));
    }

    public function edit(Krankmeldung $krankmeldung)
    {
        return view('krankmeldung.edit', compact('krankmeldung'));
    }

    public function update(Request $request, Krankmeldung $krankmeldung)
    {
        $data = $request->validate([
            'employee_name' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'reason' => 'required|string',
            'electronic_health_insurance_certificate' => 'boolean',
            'unfall' => 'boolean',
            'note' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $krankmeldung->update($data);

        return redirect()->route('krankmeldungen.show', $krankmeldung->id)->with('success', 'Krankmeldung aktualisiert!');
    }

    public function destroy(Krankmeldung $krankmeldung)
    {
        $krankmeldung->delete();
        return redirect()->route('krankmeldungen.index')->with('success', 'Krankmeldung gelöscht!');
    }
}
