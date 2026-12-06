<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checked-in patients | ChikondiCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen py-8">
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Checked-in patients</h1>
        <a href="{{ route('patients.index') }}" class="px-4 py-2 border rounded">All patients</a>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="p-2">Patient no.</th>
                <th class="p-2">Name</th>
                <th class="p-2">Phone</th>
                <th class="p-2">Checked in</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($patients as $patient)
                <tr class="border-b">
                    <td class="p-2 font-mono">{{ $patient->patient_number }}</td>
                    <td class="p-2">
                        <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:underline">{{ $patient->full_name }}</a>
                    </td>
                    <td class="p-2">{{ $patient->phone }}</td>
                    <td class="p-2">{{ $patient->checked_in_at->format('d M Y, H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">No patients are checked in.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>