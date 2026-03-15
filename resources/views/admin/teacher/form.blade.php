@extends('layouts.admin')
@section('title', isset($teacher) ? 'Edit Teacher' : 'Add Teacher')
@section('content')
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ isset($teacher) ? 'Edit Teacher' : 'Add New Teacher' }}</h1>
    <form method="POST" action="{{ isset($teacher) ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($teacher)) @method('PUT') @endif
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Name *</label><input type="text" name="name" value="{{ old('name', $teacher->name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Email *</label><input type="email" name="email" value="{{ old('email', $teacher->user->email ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label><input type="text" name="phone" value="{{ old('phone', $teacher->phone ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Designation</label><input type="text" name="designation" value="{{ old('designation', $teacher->designation ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Department</label><input type="text" name="department" value="{{ old('department', $teacher->department ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                    <select name="gender" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Select</option>
                        @foreach(['male','female','other'] as $g)<option value="{{ $g }}" {{ old('gender', $teacher->gender ?? '') === $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Joining Date</label><input type="date" name="joining_date" value="{{ old('joining_date', isset($teacher->joining_date) ? $teacher->joining_date->format('Y-m-d') : '') }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Salary Grade</label>
                    <select name="salary_grade_id" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Select</option>
                        @foreach($salaryGrades ?? [] as $sg)<option value="{{ $sg->id }}" {{ old('salary_grade_id', $teacher->salary_grade_id ?? '') == $sg->id ? 'selected' : '' }}>{{ $sg->name }} (৳{{ number_format($sg->basic_salary) }})</option>@endforeach
                    </select>
                </div>
                @unless(isset($teacher))
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Password *</label><input type="password" name="password" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                @endunless
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Photo</label><input type="file" name="photo" accept="image/*" class="w-full text-sm"></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Address</label><textarea name="address" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('address', $teacher->address ?? '') }}</textarea></div>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 font-medium text-sm">{{ isset($teacher) ? 'Update' : 'Create' }}</button>
            <a href="{{ route('admin.teachers.index') }}" class="text-gray-600 text-sm font-medium">Cancel</a>
        </div>
    </form>
</div>
@endsection
