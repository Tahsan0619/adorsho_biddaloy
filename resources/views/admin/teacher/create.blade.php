@extends('layouts.admin')
@section('title', 'Add New Teacher')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Add New Teacher</h1>
        <a href="{{ route('admin.teachers.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.teachers.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf
        <h3 class="text-lg font-semibold border-b pb-2">Personal Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div><label class="form-label">Full Name *</label><input type="text" name="full_name" value="{{ old('full_name') }}" required class="form-input @error('full_name') border-red-500 @enderror">@error('full_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Email *</label><input type="email" name="email" value="{{ old('email') }}" required class="form-input @error('email') border-red-500 @enderror">@error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Phone *</label><input type="text" name="phone" value="{{ old('phone') }}" required placeholder="01XXXXXXXXX" class="form-input @error('phone') border-red-500 @enderror">@error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Gender *</label><select name="gender" required class="form-select"><option value="">Select</option><option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option><option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option><option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option></select></div>
            <div><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="form-input"></div>
            <div><label class="form-label">NID Number</label><input type="text" name="nid" value="{{ old('nid') }}" class="form-input"></div>
            <div><label class="form-label">Blood Group</label><select name="blood_group" class="form-select"><option value="">Select</option>@foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)<option value="{{ $bg }}" {{ old('blood_group') === $bg ? 'selected' : '' }}>{{ $bg }}</option>@endforeach</select></div>
            <div><label class="form-label">Religion</label><input type="text" name="religion" value="{{ old('religion') }}" class="form-input"></div>
            <div><label class="form-label">Photo</label><input type="file" name="photo" accept="image/*" class="form-input"></div>
        </div>
        <h3 class="text-lg font-semibold border-b pb-2">Professional Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div><label class="form-label">Designation *</label><input type="text" name="designation" value="{{ old('designation') }}" required class="form-input"></div>
            <div><label class="form-label">Qualification *</label><input type="text" name="qualification" value="{{ old('qualification') }}" required class="form-input"></div>
            <div><label class="form-label">Joining Date *</label><input type="date" name="joining_date" value="{{ old('joining_date', date('Y-m-d')) }}" required class="form-input"></div>
            <div><label class="form-label">Experience (Years)</label><input type="number" name="experience_years" value="{{ old('experience_years', 0) }}" min="0" class="form-input"></div>
            <div><label class="form-label">Password *</label><input type="password" name="password" required class="form-input @error('password') border-red-500 @enderror">@error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
        </div>
        <h3 class="text-lg font-semibold border-b pb-2">Address</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Present Address</label><textarea name="present_address" rows="2" class="form-input">{{ old('present_address') }}</textarea></div>
            <div><label class="form-label">Permanent Address</label><textarea name="permanent_address" rows="2" class="form-input">{{ old('permanent_address') }}</textarea></div>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.teachers.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Save Teacher</button>
        </div>
    </form>
</div>
@endsection
