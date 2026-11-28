<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patients | ChikondiCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen py-8">
<div class="max-w-5xl mx-auto bg-white rounded-lg shadow p-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Patients</h1>
        <a href="{{ route('patients.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
            Register new patient
        </a>
    </div>

    <form method="GET" action="{{ route('patients.index') }}" class="flex gap-2 mb-6">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, patient number or phone"
               class="flex-1 border rounded p-2">
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded">Search</button>
        @if ($search)
            <a href="{{ route('patients.index') }}" class="px-4 py-2 border rounded">Clear</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="p-2">Patient no.</th>
                    <th class="p-2">Name</th>
                    <th class="p-2">Gender</th>
                    <th class="p-2">Phone</th>
                    <th class="p-2">Registered</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr class="border-b">
                        <td class="p-2 font-mono">{{ $patient->patient_number }}</td>
                        <td class="p-2">
    <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:underline">{{ $patient->full_name }}</a>
</td>
                        <td class="p-2">{{ $patient->gender }}</td>
                        <td class="p-2">{{ $patient->phone }}</td>
                        <td class="p-2">{{ $patient->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">No patients found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $patients->links() }}
    </div>
</div>
</body>
</html>