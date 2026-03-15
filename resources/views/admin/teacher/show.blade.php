@extends('layouts.admin')
@section('title', 'Teacher Details')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ $teacher->full_name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn-primary">Edit</a>
            <a href="{{ route('admin.teachers.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
            @if($teacher->photo)
                <img src="{{ asset('storage/'.$teacher->photo) }}" class="w-32 h-32 rounded-full mx-auto object-cover mb-4">
            @else
                <div class="w-32 h-32 rounded-full mx-auto bg-gray-200 flex items-center justify-center mb-4"><svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div>
            @endif
            <h2 class="text-xl font-bold">{{ $teacher->full_name }}</h2>
            <p class="text-gray-500">{{ $teacher->designation ?? 'Teacher' }}</p>
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs {{ $teacher->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($teacher->status) }}</span>
        </div>
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Email:</span> <span class="font-medium">{{ $teacher->user->email ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Phone:</span> <span class="font-medium">{{ $teacher->phone ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Gender:</span> <span class="font-medium">{{ ucfirst($teacher->gender ?? 'N/A') }}</span></div>
                    <div><span class="text-gray-500">Date of Birth:</span> <span class="font-medium">{{ $teacher->date_of_birth?->format('d/m/Y') ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Blood Group:</span> <span class="font-medium">{{ $teacher->blood_group ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Religion:</span> <span class="font-medium">{{ $teacher->religion ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">NID:</span> <span class="font-medium">{{ $teacher->nid ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Joining Date:</span> <span class="font-medium">{{ $teacher->joining_date?->format('d/m/Y') ?? 'N/A' }}</span></div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-4">Professional Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Designation:</span> <span class="font-medium">{{ $teacher->designation ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Qualification:</span> <span class="font-medium">{{ $teacher->qualification ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Experience:</span> <span class="font-medium">{{ $teacher->experience_years ?? 0 }} years</span></div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-4">Address</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Present:</span> <span class="font-medium">{{ $teacher->present_address ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Permanent:</span> <span class="font-medium">{{ $teacher->permanent_address ?? 'N/A' }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
