@extends('layouts.admin')
@section('title', 'Promote Students')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Promote Students</h1>
        <a href="{{ route('admin.students.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.students.promote.process') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">From Class *</label>
                <select name="from_class_id" id="fromClass" required class="form-select">
                    <option value="">Select Class</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">To Class *</label>
                <select name="to_class_id" required class="form-select">
                    <option value="">Select Class</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Academic Year *</label>
                <select name="academic_year_id" required class="form-select">
                    @foreach($academicYears as $y)
                        <option value="{{ $y->id }}">{{ $y->year }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div id="studentList" class="hidden">
            <div class="flex items-center gap-2 mb-4">
                <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-primary-600">
                <label for="selectAll" class="text-sm font-medium">Select All Students</label>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left"><input type="checkbox" class="select-all-check rounded border-gray-300 text-primary-600"></th>
                            <th class="px-4 py-3 text-left">Roll</th>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody id="studentTableBody" class="divide-y divide-gray-200"></tbody>
                </table>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="btn-primary">Promote Selected Students</button>
        </div>
    </form>
</div>
<script>
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.student-check').forEach(cb => cb.checked = this.checked);
});
</script>
@endsection
