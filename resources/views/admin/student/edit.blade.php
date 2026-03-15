@extends('layouts.admin')
@section('title', 'Edit Student')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Edit Student: {{ $student->full_name }}</h1>
        <a href="{{ route('admin.students.show', $student) }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.students.update', $student) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div><label class="form-label">Full Name *</label><input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}" required class="form-input"></div>
            <div><label class="form-label">Date of Birth *</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" required class="form-input"></div>
            <div><label class="form-label">Gender *</label><select name="gender" required class="form-select"><option value="male" {{ $student->gender === 'male' ? 'selected' : '' }}>Male</option><option value="female" {{ $student->gender === 'female' ? 'selected' : '' }}>Female</option><option value="other" {{ $student->gender === 'other' ? 'selected' : '' }}>Other</option></select></div>
            <div><label class="form-label">Father's Name *</label><input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}" required class="form-input"></div>
            <div><label class="form-label">Mother's Name *</label><input type="text" name="mother_name" value="{{ old('mother_name', $student->mother_name) }}" required class="form-input"></div>
            <div><label class="form-label">Class *</label><select name="class_id" required class="form-select">@foreach($classes as $c)<option value="{{ $c->id }}" {{ $student->class_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="form-label">Section</label><select name="section_id" class="form-select"><option value="">Select</option>@foreach($classes->find($student->class_id)?->sections ?? [] as $s)<option value="{{ $s->id }}" {{ $student->section_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select></div>
            <div><label class="form-label">Roll Number</label><input type="text" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" class="form-input"></div>
            <div><label class="form-label">Blood Group</label><select name="blood_group" class="form-select"><option value="">Select</option>@foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)<option value="{{ $bg }}" {{ $student->blood_group === $bg ? 'selected' : '' }}>{{ $bg }}</option>@endforeach</select></div>
            <div><label class="form-label">Religion</label><input type="text" name="religion" value="{{ old('religion', $student->religion) }}" class="form-input"></div>
            <div><label class="form-label">Status *</label><select name="status" required class="form-select"><option value="active" {{ $student->status === 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ $student->status === 'inactive' ? 'selected' : '' }}>Inactive</option><option value="suspended" {{ $student->status === 'suspended' ? 'selected' : '' }}>Suspended</option><option value="transferred" {{ $student->status === 'transferred' ? 'selected' : '' }}>Transferred</option><option value="graduated" {{ $student->status === 'graduated' ? 'selected' : '' }}>Graduated</option></select></div>
            <div><label class="form-label">Photo</label><input type="file" name="photo" accept="image/*" class="form-input">@if($student->photo)<img src="{{ asset('storage/'.$student->photo) }}" class="mt-1 w-16 h-16 rounded object-cover">@endif</div>
            <div class="md:col-span-2 lg:col-span-3"><label class="form-label">Present Address</label><textarea name="present_address" rows="2" class="form-input">{{ old('present_address', $student->present_address) }}</textarea></div>
            <div class="md:col-span-2 lg:col-span-3"><label class="form-label">Permanent Address</label><textarea name="permanent_address" rows="2" class="form-input">{{ old('permanent_address', $student->permanent_address) }}</textarea></div>
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <a href="{{ route('admin.students.show', $student) }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Update Student</button>
        </div>
    </form>
</div>
@endsection
