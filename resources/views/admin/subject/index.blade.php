@extends('layouts.admin')

@section('title', 'বিষয় ব্যবস্থাপনা')

@section('content')
<div class="page-header">
    <h1 class="page-title">বিষয় ব্যবস্থাপনা</h1>
    <a href="{{ route('admin.subjects.create') }}" class="btn-primary">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        নতুন বিষয়
    </a>
</div>

<!-- Filter -->
<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="form-label">শ্রেণী</label>
                <select name="class_id" class="form-select">
                    <option value="">সকল শ্রেণী</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">ফিল্টার</button>
            <a href="{{ route('admin.subjects.index') }}" class="btn-outline">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table datatable">
            <thead>
                <tr>
                    <th>কোড</th>
                    <th>বিষয়ের নাম</th>
                    <th>বিষয়ের নাম (বাংলা)</th>
                    <th>শ্রেণী</th>
                    <th>পূর্ণমান</th>
                    <th>পাশ নম্বর</th>
                    <th>ঐচ্ছিক</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $subject)
                <tr>
                    <td><span class="badge badge-info">{{ $subject->code }}</span></td>
                    <td class="font-medium">{{ $subject->name }}</td>
                    <td>{{ $subject->name_bn ?? '-' }}</td>
                    <td>{{ $subject->classRoom->name }}</td>
                    <td>{{ $subject->full_marks }}</td>
                    <td>{{ $subject->pass_marks }}</td>
                    <td>
                        @if($subject->is_optional)
                            <span class="badge badge-warning">ঐচ্ছিক</span>
                        @else
                            <span class="badge badge-success">আবশ্যিক</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="text-blue-600 hover:text-blue-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" data-confirm="এই বিষয়টি মুছে ফেলতে চান?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $subjects->withQueryString()->links() }}</div>
</div>
@endsection
