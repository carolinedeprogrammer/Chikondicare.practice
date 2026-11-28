<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit {{ $patient->full_name }} | ChikondiCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen py-8">
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold">Edit patient</h1>
        <p class="text-gray-500 font-mono">{{ $patient->patient_number }}</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
            Please fix the errors below.
        </div>
    @endif

    <form method="POST" action="{{ route('patients.update', $patient) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <h2 class="text-lg font-semibold">Personal details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">First name</label>
                <input type="text" name="first_name" value="{{ old('first_name', $patient->first_name) }}" class="mt-1 w-full border rounded p-2">
                @error('first_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Last name</label>
                <input type="text" name="last_name" value="{{ old('last_name', $patient->last_name) }}" class="mt-1 w-full border rounded p-2">
                @error('last_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Date of birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth->format('Y-m-d')) }}" class="mt-1 w-full border rounded p-2">
                @error('date_of_birth') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Gender</label>
                <select name="gender" class="mt-1 w-full border rounded p-2">
                    <option value="Male" @selected(old('gender', $patient->gender) == 'Male')>Male</option>
                    <option value="Female" @selected(old('gender', $patient->gender) == 'Female')>Female</option>
                    <option value="Other" @selected(old('gender', $patient->gender) == 'Other')>Other</option>
                </select>
                @error('gender') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <h2 class="text-lg font-semibold">Contact details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}" class="mt-1 w-full border rounded p-2">
                @error('phone') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Email (optional)</label>
                <input type="email" name="email" value="{{ old('email', $patient->email) }}" class="mt-1 w-full border rounded p-2">
                @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium">Address (optional)</label>
                <textarea name="address" rows="2" class="mt-1 w-full border rounded p-2">{{ old('address', $patient->address) }}</textarea>
                @error('address') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <h2 class="text-lg font-semibold">Next of kin</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Full name</label>
                <input type="text" name="next_of_kin_name" value="{{ old('next_of_kin_name', $patient->next_of_kin_name) }}" class="mt-1 w-full border rounded p-2">
                @error('next_of_kin_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Relationship</label>
                <input type="text" name="next_of_kin_relationship" value="{{ old('next_of_kin_relationship', $patient->next_of_kin_relationship) }}" class="mt-1 w-full border rounded p-2">
                @error('next_of_kin_relationship') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Phone</label>
                <input type="text" name="next_of_kin_phone" value="{{ old('next_of_kin_phone', $patient->next_of_kin_phone) }}" class="mt-1 w-full border rounded p-2">
                @error('next_of_kin_phone') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded">
                Save changes
            </button>
            <a href="{{ route('patients.show', $patient) }}" class="px-5 py-2 border rounded">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>