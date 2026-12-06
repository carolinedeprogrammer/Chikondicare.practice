<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $patient->full_name }} | ChikondiCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen py-8">
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">{{ $patient->full_name }}</h1>
            <p class="text-gray-500 font-mono">{{ $patient->patient_number }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('patients.edit', $patient) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('patients.index') }}" class="px-4 py-2 border rounded">Back to list</a>
        </div>
    </div>
@if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
        {{ session('error') }}
    </div>
@endif

<div class="mb-6 p-4 border rounded bg-gray-50 flex items-center justify-between">
    <div>
        <p class="text-sm text-gray-500">Check-in status</p>
        @if ($patient->check_in_status === 'checked_in')
            <p class="font-semibold text-green-700">
                Checked in at {{ $patient->checked_in_at->format('d M Y, H:i') }} (waiting)
            </p>
        @elseif ($patient->check_in_status === 'completed')
            <p class="font-semibold text-blue-700">
                Attended (checked in at {{ $patient->checked_in_at->format('d M Y, H:i') }})
            </p>
        @else
            <p class="font-semibold text-gray-700">Not checked in</p>
        @endif
    </div>

    @if ($patient->check_in_status === 'checked_in')
        <form method="POST" action="{{ route('patients.attended', $patient) }}">
            @csrf
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
                Mark as attended
            </button>
        </form>
    @elseif ($patient->check_in_status !== 'completed')
        <form method="POST" action="{{ route('patients.check-in', $patient) }}">
            @csrf
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded">
                Check in
            </button>
        </form>
    @endif
</div>
    <div>
        <p class="text-sm text-gray-500">Check-in status</p>
        @if ($patient->check_in_status === 'checked_in')
            <p class="font-semibold text-green-700">
                Checked in at {{ $patient->checked_in_at->format('d M Y, H:i') }}
            </p>
        @else
            <p class="font-semibold text-gray-700">Not checked in</p>
        @endif
    </div>

    @if ($patient->check_in_status !== 'checked_in')
        <form method="POST" action="{{ route('patients.check-in', $patient) }}">
            @csrf
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded">
                Check in
            </button>
        </form>
    @endif
</div>
   

    <h2 class="text-lg font-semibold mb-2">Personal details</h2>
    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <dt class="text-sm text-gray-500">Date of birth</dt>
            <dd>{{ $patient->date_of_birth->format('d M Y') }} ({{ $patient->date_of_birth->age }} years)</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Gender</dt>
            <dd>{{ $patient->gender }}</dd>
        </div>
    </dl>

    <h2 class="text-lg font-semibold mb-2">Contact details</h2>
    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <dt class="text-sm text-gray-500">Phone</dt>
            <dd>{{ $patient->phone }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Email</dt>
            <dd>{{ $patient->email ?? 'Not provided' }}</dd>
        </div>
        <div class="md:col-span-2">
            <dt class="text-sm text-gray-500">Address</dt>
            <dd>{{ $patient->address ?? 'Not provided' }}</dd>
        </div>
    </dl>

    <h2 class="text-lg font-semibold mb-2">Next of kin</h2>
    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <dt class="text-sm text-gray-500">Name</dt>
            <dd>{{ $patient->next_of_kin_name }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Relationship</dt>
            <dd>{{ $patient->next_of_kin_relationship }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Phone</dt>
            <dd>{{ $patient->next_of_kin_phone }}</dd>
        </div>
    </dl>
</div>
</body>
</html>