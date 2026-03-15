@extends('layouts.admin')
@section('title', 'Add Student')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Add New Student</h1>
        <a href="{{ route('admin.students.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.students.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div><label class="form-label">Full Name *</label><input type="text" name="full_name" value="{{ old('full_name') }}" required class="form-input">@error('full_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Date of Birth *</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required class="form-input">@error('date_of_birth')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Gender *</label><select name="gender" required class="form-select"><option value="">Select</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select>@error('gender')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Father's Name *</label><input type="text" name="father_name" value="{{ old('father_name') }}" required class="form-input"></div>
            <div><label class="form-label">Mother's Name *</label><input type="text" name="mother_name" value="{{ old('mother_name') }}" required class="form-input"></div>
            <div><label class="form-label">Class *</label><select name="class_id" required class="form-select"><option value="">Select Class</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="form-label">Section</label><select name="section_id" class="form-select"><option value="">Select Section</option></select></div>
            <div><label class="form-label">Academic Year *</label><select name="academic_year_id" required class="form-select"><option value="">Select</option>@foreach($academicYears as $ay)<option value="{{ $ay->id }}">{{ $ay->name }}</option>@endforeach</select></div>
            <div><label class="form-label">Roll Number</label><input type="text" name="roll_number" value="{{ old('roll_number') }}" class="form-input"></div>
            <div><label class="form-label">Blood Group</label><select name="blood_group" class="form-select"><option value="">Select</option>@foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)<option value="{{ $bg }}">{{ $bg }}</option>@endforeach</select></div>
            <div><label class="form-label">Religion</label><input type="text" name="religion" value="{{ old('religion') }}" class="form-input"></div>
            <div><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" class="form-input"></div>
            <div><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-input"></div>
            <div><label class="form-label">Photo</label><input type="file" name="photo" accept="image/*" class="form-input"></div>
            <div class="md:col-span-2 lg:col-span-3"><label class="form-label">Present Address</label><textarea name="present_address" rows="2" class="form-input">{{ old('present_address') }}</textarea></div>
            <div class="md:col-span-2 lg:col-span-3"><label class="form-label">Permanent Address</label><textarea name="permanent_address" rows="2" class="form-input">{{ old('permanent_address') }}</textarea></div>
        </div>
        <hr class="my-6">
        <h3 class="font-semibold text-gray-900 mb-4">Guardian Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div><label class="form-label">Guardian Name</label><input type="text" name="guardian_name" value="{{ old('guardian_name') }}" class="form-input"></div>
            <div><label class="form-label">Guardian Phone</label><input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}" placeholder="01XXXXXXXXX" class="form-input"></div>
            <div><label class="form-label">Relation</label><select name="guardian_relation" class="form-select"><option value="">Select</option><option value="father">Father</option><option value="mother">Mother</option><option value="uncle">Uncle</option><option value="aunt">Aunt</option><option value="grandfather">Grandfather</option><option value="grandmother">Grandmother</option><option value="other">Other</option></select></div>
        </div>
        <div class="mt-6 flex justify-end"><button type="submit" class="btn-primary">Save Student</button></div>
    </form>
</div>
@endsection
