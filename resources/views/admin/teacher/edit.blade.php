@extends('layouts.admin')
@section('title', 'Edit Teacher')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Edit Teacher: {{ $teacher->full_name }}</h1>
        <a href="{{ route('admin.teachers.show', $teacher) }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf @method('PUT')
        <h3 class="text-lg font-semibold border-b pb-2">Personal Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div><label class="form-label">Full Name *</label><input type="text" name="full_name" value="{{ old('full_name', $teacher->full_name) }}" required class="form-input"></div>
            <div><label class="form-label">Email *</label><input type="email" name="email" value="{{ old('email', $teacher->user->email ?? '') }}" required class="form-input"></div>
            <div><label class="form-label">Phone *</label><input type="text" name="phone" value="{{ old('phone', $teacher->phone) }}" required class="form-input"></div>
            <div><label class="form-label">Gender *</label><select name="gender" required class="form-select"><option value="male" {{ $teacher->gender === 'male' ? 'selected' : '' }}>Male</option><option value="female" {{ $teacher->gender === 'female' ? 'selected' : '' }}>Female</option><option value="other" {{ $teacher->gender === 'other' ? 'selected' : '' }}>Other</option></select></div>
            <div><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth', $teacher->date_of_birth?->format('Y-m-d')) }}" class="form-input"></div>
            <div><label class="form-label">NID</label><input type="text" name="nid" value="{{ old('nid', $teacher->nid) }}" class="form-input"></div>
            <div><label class="form-label">Blood Group</label><select name="blood_group" class="form-select"><option value="">Select</option>@foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)<option value="{{ $bg }}" {{ $teacher->blood_group === $bg ? 'selected' : '' }}>{{ $bg }}</option>@endforeach</select></div>
            <div><label class="form-label">Religion</label><input type="text" name="religion" value="{{ old('religion', $teacher->religion) }}" class="form-input"></div>
            <div><label class="form-label">Photo</label><input type="file" name="photo" accept="image/*" class="form-input">@if($teacher->photo)<img src="{{ asset('storage/'.$teacher->photo) }}" class="mt-1 w-16 h-16 rounded object-cover">@endif</div>
            <div><label class="form-label">Status *</label><select name="status" required class="form-select"><option value="active" {{ $teacher->status === 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ $teacher->status === 'inactive' ? 'selected' : '' }}>Inactive</option><option value="on_leave" {{ $teacher->status === 'on_leave' ? 'selected' : '' }}>On Leave</option></select></div>
        </div>
        <h3 class="text-lg font-semibold border-b pb-2">Professional Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div><label class="form-label">Designation *</label><input type="text" name="designation" value="{{ old('designation', $teacher->designation) }}" required class="form-input"></div>
            <div><label class="form-label">Qualification *</label><input type="text" name="qualification" value="{{ old('qualification', $teacher->qualification) }}" required class="form-input"></div>
            <div><label class="form-label">Joining Date</label><input type="date" name="joining_date" value="{{ old('joining_date', $teacher->joining_date?->format('Y-m-d')) }}" class="form-input"></div>
            <div><label class="form-label">Experience (Years)</label><input type="number" name="experience_years" value="{{ old('experience_years', $teacher->experience_years) }}" min="0" class="form-input"></div>
            <div><label class="form-label">New Password</label><input type="password" name="password" class="form-input" placeholder="Leave blank to keep current"></div>
        </div>
        <h3 class="text-lg font-semibold border-b pb-2">Address</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Present Address</label><textarea name="present_address" rows="2" class="form-input">{{ old('present_address', $teacher->present_address) }}</textarea></div>
            <div><label class="form-label">Permanent Address</label><textarea name="permanent_address" rows="2" class="form-input">{{ old('permanent_address', $teacher->permanent_address) }}</textarea></div>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.teachers.show', $teacher) }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Update Teacher</button>
        </div>
    </form>
</div>
@endsection
