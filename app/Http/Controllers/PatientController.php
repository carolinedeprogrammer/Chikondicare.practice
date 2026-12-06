<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $patients = Patient::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('patient_number', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients', 'search'));
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create($request->validated());

        return redirect()
            ->route('patients.create')
            ->with('success', 'Patient registered. Patient number: ' . $patient->patient_number);
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient details updated.');
    }

    public function checkIn(Patient $patient)
    {
        if ($patient->check_in_status === 'checked_in') {
            return redirect()
                ->route('patients.show', $patient)
                ->with('error', 'This patient is already checked in.');
        }

        $patient->check_in_status = 'checked_in';
        $patient->checked_in_at = now();
        $patient->save();

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient checked in at ' . $patient->checked_in_at->format('H:i') . '.');
    }

    public function checkedIn()
    {
        $patients = Patient::where('check_in_status', 'checked_in')
            ->orderBy('checked_in_at')
            ->get();

        return view('patients.checked-in', compact('patients'));
    }
    public function markAttended(Patient $patient)
{
    if ($patient->check_in_status !== 'checked_in') {
        return redirect()
            ->route('patients.show', $patient)
            ->with('error', 'Only a checked-in patient can be marked as attended.');
    }

    $patient->check_in_status = 'completed';
    $patient->save();

    return redirect()
        ->route('patients.show', $patient)
        ->with('success', 'Patient marked as attended.');
}
}