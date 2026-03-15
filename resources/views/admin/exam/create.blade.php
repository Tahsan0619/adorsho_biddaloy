@extends('layouts.admin')
@section('title', 'Create Exam')
@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Exam</h1>
    <form method="POST" action="{{ route('admin.exams.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Exam Name *</label><input type="text" name="name" required class="w-full rounded-lg border-gray-300 text-sm"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Exam Type *</label>
                <select name="exam_type_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select</option>@foreach($examTypes as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Class *</label>
                <select name="class_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Academic Year *</label>
                <select name="academic_year_id" required class="w-full rounded-lg border-gray-300 text-sm">@foreach($academicYears as $ay)<option value="{{ $ay->id }}">{{ $ay->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label><input type="date" name="start_date" required class="w-full rounded-lg border-gray-300 text-sm"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">End Date *</label><input type="date" name="end_date" required class="w-full rounded-lg border-gray-300 text-sm"></div>
        </div>
        <div class="flex gap-4"><button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 text-sm font-medium">Create Exam</button><a href="{{ route('admin.exams.index') }}" class="text-gray-600 text-sm font-medium py-2.5">Cancel</a></div>
    </form>
</div>
@endsection
