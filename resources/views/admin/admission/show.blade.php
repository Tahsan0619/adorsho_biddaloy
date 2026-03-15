@extends('layouts.admin')
@section('title', 'Admission: ' . $admission->student_name)
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">{{ $admission->student_name }}</h1><p class="text-sm text-gray-500">Admission Application #{{ $admission->id }}</p></div>
        <div class="flex gap-2">
            @if($admission->status === 'pending')
            <form method="POST" action="{{ route('admin.admissions.approve', $admission) }}">@csrf <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700">Approve</button></form>
            <form method="POST" action="{{ route('admin.admissions.reject', $admission) }}">@csrf <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700">Reject</button></form>
            @endif
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Student Information</h3>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-gray-500">Name</dt><dd class="font-semibold">{{ $admission->student_name }}</dd></div>
                <div><dt class="text-gray-500">Bengali Name</dt><dd class="font-semibold">{{ $admission->student_name_bn ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Date of Birth</dt><dd class="font-semibold">{{ $admission->date_of_birth ? \Carbon\Carbon::parse($admission->date_of_birth)->format('d/m/Y') : '-' }}</dd></div>
                <div><dt class="text-gray-500">Gender</dt><dd class="font-semibold capitalize">{{ $admission->gender ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Blood Group</dt><dd class="font-semibold">{{ $admission->blood_group ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Religion</dt><dd class="font-semibold capitalize">{{ $admission->religion ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Desired Class</dt><dd class="font-semibold">{{ $admission->classRoom->name ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Previous School</dt><dd class="font-semibold">{{ $admission->previous_school ?? '-' }}</dd></div>
            </dl>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Guardian Information</h3>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-gray-500">Father's Name</dt><dd class="font-semibold">{{ $admission->father_name ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Mother's Name</dt><dd class="font-semibold">{{ $admission->mother_name ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Guardian Name</dt><dd class="font-semibold">{{ $admission->guardian_name ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Phone</dt><dd class="font-semibold">{{ $admission->phone ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Email</dt><dd class="font-semibold">{{ $admission->email ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Address</dt><dd class="font-semibold">{{ $admission->address ?? '-' }}</dd></div>
            </dl>
        </div>
    </div>
    @if($admission->documents)
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-900 mb-4">Uploaded Documents</h3>
        <div class="flex flex-wrap gap-3">
            @foreach(json_decode($admission->documents, true) ?? [] as $doc)
            <a href="{{ asset('storage/'.$doc) }}" target="_blank" class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 text-sm text-primary-600">{{ basename($doc) }}</a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
