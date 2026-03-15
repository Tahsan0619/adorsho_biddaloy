@extends('layouts.admin')
@section('title', isset($student) ? 'Edit Student' : 'Add Student')

@section('content')
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ isset($student) ? 'Edit Student' : 'Add New Student' }}</h1>

    <form method="POST" action="{{ isset($student) ? route('admin.students.update', $student) : route('admin.students.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($student)) @method('PUT') @endif

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
            <h3 class="font-semibold text-gray-900 border-b pb-2">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name (English) *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $student->full_name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name (Bangla)</label>
                    <input type="text" name="full_name_bn" value="{{ old('full_name_bn', $student->full_name_bn ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gender *</label>
                    <select name="gender" required class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Select</option>
                        @foreach(['male', 'female', 'other'] as $g)
                        <option value="{{ $g }}" {{ old('gender', $student->gender ?? '') === $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Blood Group</label>
                    <select name="blood_group" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Select</option>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                        <option value="{{ $bg }}" {{ old('blood_group', $student->blood_group ?? '') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Religion</label>
                    <select name="religion" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Select</option>
                        @foreach(['Islam','Hinduism','Buddhism','Christianity','Other'] as $r)
                        <option value="{{ $r }}" {{ old('religion', $student->religion ?? '') === $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-sm">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
            <h3 class="font-semibold text-gray-900 border-b pb-2">Academic Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Class *</label>
                    <select name="class_id" id="classSelect" required class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id', $student->class_id ?? '') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Section *</label>
                    <select name="section_id" id="sectionSelect" required class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Select Section</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Class Roll *</label>
                    <input type="number" name="roll_number" value="{{ old('roll_number', $student->roll_number ?? '') }}" required min="1" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year *</label>
                    <select name="academic_year_id" required class="w-full rounded-lg border-gray-300 text-sm">
                        @foreach($academicYears as $ay)
                        <option value="{{ $ay->id }}" {{ old('academic_year_id', $student->academic_year_id ?? '') == $ay->id ? 'selected' : '' }}>{{ $ay->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
            <h3 class="font-semibold text-gray-900 border-b pb-2">Guardian Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Father's Name *</label>
                    <input type="text" name="father_name" value="{{ old('father_name', $student->father_name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mother's Name *</label>
                    <input type="text" name="mother_name" value="{{ old('mother_name', $student->mother_name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Guardian Phone *</label>
                    <input type="text" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian->phone ?? '') }}" required placeholder="01XXXXXXXXX" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Guardian Email</label>
                    <input type="email" name="guardian_email" value="{{ old('guardian_email', $student->guardian->user->email ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <textarea name="address" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('address', $student->address ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 font-medium text-sm transition-colors">
                {{ isset($student) ? 'Update Student' : 'Create Student' }}
            </button>
            <a href="{{ route('admin.students.index') }}" class="text-gray-600 hover:text-gray-800 text-sm font-medium">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('classSelect')?.addEventListener('change', function() {
    const classId = this.value;
    const sectionSelect = document.getElementById('sectionSelect');
    sectionSelect.innerHTML = '<option value="">Loading...</option>';

    if (!classId) { sectionSelect.innerHTML = '<option value="">Select Section</option>'; return; }

    fetch(`/admin/api/sections/${classId}`)
        .then(r => r.json())
        .then(sections => {
            sectionSelect.innerHTML = '<option value="">Select Section</option>';
            sections.forEach(s => {
                sectionSelect.innerHTML += `<option value="${s.id}">${s.name}</option>`;
            });
        });
});
</script>
@endpush
