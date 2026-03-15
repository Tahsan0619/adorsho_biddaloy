@extends('layouts.admin')
@section('title', $student->full_name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ $student->full_name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.students.edit', $student) }}" class="bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 text-sm font-medium">Edit</a>
            <a href="{{ route('admin.students.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 text-sm font-medium">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="text-center mb-4">
                @if($student->photo)
                <img src="{{ Storage::url($student->photo) }}" alt="" class="w-24 h-24 rounded-full mx-auto object-cover">
                @else
                <div class="w-24 h-24 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center mx-auto text-3xl font-bold">{{ substr($student->full_name, 0, 1) }}</div>
                @endif
                <h3 class="font-semibold mt-3">{{ $student->full_name }}</h3>
                @if($student->name_bn)<p class="text-sm text-gray-500">{{ $student->name_bn }}</p>@endif
                <p class="text-xs font-mono text-gray-400 mt-1">{{ $student->student_id }}</p>
            </div>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Class</dt><dd class="font-medium">{{ $student->classRoom->name ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Section</dt><dd class="font-medium">{{ $student->section->name ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Roll</dt><dd class="font-medium">{{ $student->roll_number }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Gender</dt><dd class="font-medium">{{ ucfirst($student->gender) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">DOB</dt><dd class="font-medium">{{ $student->date_of_birth?->format('d/m/Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Blood</dt><dd class="font-medium">{{ $student->blood_group ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Religion</dt><dd class="font-medium">{{ $student->religion ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Status</dt>
                    <dd><span class="px-2 py-0.5 text-xs rounded-full {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($student->status) }}</span></dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Guardian Information</h3>
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div><dt class="text-gray-500">Father</dt><dd class="font-medium">{{ $student->father_name }}</dd></div>
                    <div><dt class="text-gray-500">Mother</dt><dd class="font-medium">{{ $student->mother_name }}</dd></div>
                    <div><dt class="text-gray-500">Guardian</dt><dd class="font-medium">{{ $student->guardian->name ?? '-' }}</dd></div>
                    <div><dt class="text-gray-500">Phone</dt><dd class="font-medium">{{ $student->guardian->phone ?? '-' }}</dd></div>
                    <div class="col-span-2"><dt class="text-gray-500">Address</dt><dd class="font-medium">{{ $student->address ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Recent Results</h3>
                @if($student->results->isEmpty())
                    <p class="text-sm text-gray-500">No results yet.</p>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-3 py-2 font-medium text-gray-600">Exam</th>
                                <th class="text-left px-3 py-2 font-medium text-gray-600">GPA</th>
                                <th class="text-left px-3 py-2 font-medium text-gray-600">Grade</th>
                                <th class="text-left px-3 py-2 font-medium text-gray-600">Position</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($student->results->take(5) as $result)
                            <tr>
                                <td class="px-3 py-2">{{ $result->exam->examType->name ?? '' }} {{ $result->exam->academicYear->name ?? '' }}</td>
                                <td class="px-3 py-2 font-medium">{{ $result->gpa }}</td>
                                <td class="px-3 py-2">{{ $result->grade }}</td>
                                <td class="px-3 py-2">{{ $result->position }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
