@extends('layouts.public')
@section('title', 'Online Admission')
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Online Admission</h1>
        <p class="text-blue-200 mt-2">Apply for admission in our school</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-xl border p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Admission Application Form</h2>
            <form action="{{ route('public.admission.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                {{-- Student Information --}}
                <h3 class="font-semibold text-gray-800 mb-3 mt-2">Student Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name (English) *</label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" class="w-full rounded-lg border-gray-300 text-sm" required>
                        @error('full_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name (Bengali)</label>
                        <input type="text" name="name_bn" value="{{ old('name_bn') }}" class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="w-full rounded-lg border-gray-300 text-sm" required>
                        @error('date_of_birth')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gender *</label>
                        <select name="gender" class="w-full rounded-lg border-gray-300 text-sm" required>
                            <option value="">Select</option>
                            <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Blood Group</label>
                        <select name="blood_group" class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">Select</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                            <option value="{{ $bg }}" {{ old('blood_group') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Religion</label>
                        <select name="religion" class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">Select</option>
                            @foreach(['Islam','Hinduism','Buddhism','Christianity','Other'] as $r)
                            <option value="{{ $r }}" {{ old('religion') === $r ? 'selected' : '' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Applying for Class *</label>
                        <select name="desired_class_id" class="w-full rounded-lg border-gray-300 text-sm" required>
                            <option value="">Select Class</option>
                            @foreach($classes ?? [] as $class)
                            <option value="{{ $class->id }}" {{ old('desired_class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                            @endforeach
                        </select>
                        @error('desired_class_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Previous School</label>
                        <input type="text" name="previous_school" value="{{ old('previous_school') }}" class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Student Photo</label>
                        <input type="file" name="photo" class="w-full text-sm border border-gray-300 rounded-lg p-2" accept="image/*">
                        @error('photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Birth Certificate</label>
                        <input type="file" name="birth_certificate" class="w-full text-sm border border-gray-300 rounded-lg p-2" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>

                {{-- Guardian Information --}}
                <h3 class="font-semibold text-gray-800 mb-3 border-t pt-4">Guardian Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Father's Name *</label>
                        <input type="text" name="father_name" value="{{ old('father_name') }}" class="w-full rounded-lg border-gray-300 text-sm" required>
                        @error('father_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Father's Occupation</label>
                        <input type="text" name="father_occupation" value="{{ old('father_occupation') }}" class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mother's Name *</label>
                        <input type="text" name="mother_name" value="{{ old('mother_name') }}" class="w-full rounded-lg border-gray-300 text-sm" required>
                        @error('mother_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mother's Occupation</label>
                        <input type="text" name="mother_occupation" value="{{ old('mother_occupation') }}" class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Guardian Phone *</label>
                        <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}" class="w-full rounded-lg border-gray-300 text-sm" pattern="01[3-9]\d{8}" placeholder="01XXXXXXXXX" required>
                        @error('guardian_phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Guardian Email</label>
                        <input type="email" name="guardian_email" value="{{ old('guardian_email') }}" class="w-full rounded-lg border-gray-300 text-sm">
                        @error('guardian_email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Address --}}
                <h3 class="font-semibold text-gray-800 mb-3 border-t pt-4">Address</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Present Address *</label>
                        <textarea name="present_address" rows="2" class="w-full rounded-lg border-gray-300 text-sm" required>{{ old('present_address') }}</textarea>
                        @error('present_address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Permanent Address</label>
                        <textarea name="permanent_address" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('permanent_address') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">Submit Application</button>
            </form>
        </div>
    </div>
</section>
@endsection
