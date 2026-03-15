@extends('layouts.admin')
@section('title', 'Generate Certificate')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Generate Certificate</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.certificates.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Certificate Type</label><select name="type" required class="w-full rounded-lg border-gray-300 text-sm"><option value="transfer">Transfer Certificate</option><option value="character">Character Certificate</option><option value="birth">Birth Certificate</option><option value="bonafide">Bonafide Certificate</option><option value="testimonial">Testimonial</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Student</label><select name="student_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select Student</option>@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->user->name ?? '' }} - {{ $s->classRoom->name ?? '' }} ({{ $s->roll_number }})</option>@endforeach</select></div>
                <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label><textarea name="notes" rows="3" class="w-full rounded-lg border-gray-300 text-sm"></textarea></div>
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.certificates.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">Generate</button>
            </div>
        </form>
    </div>
</div>
@endsection
