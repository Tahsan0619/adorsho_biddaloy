@extends('layouts.admin')

@section('title', isset($subject) ? 'বিষয় সম্পাদনা' : 'নতুন বিষয়')

@section('content')
<div class="page-header">
    <h1 class="page-title">{{ isset($subject) ? 'বিষয় সম্পাদনা' : 'নতুন বিষয় যোগ করুন' }}</h1>
    <a href="{{ route('admin.subjects.index') }}" class="btn-outline">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        ফিরে যান
    </a>
</div>

<div class="card max-w-2xl">
    <div class="card-body">
        <form action="{{ isset($subject) ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}" method="POST">
            @csrf
            @if(isset($subject))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">বিষয়ের নাম (English) <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $subject->name ?? '') }}" class="form-input" required>
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">বিষয়ের নাম (বাংলা)</label>
                    <input type="text" name="name_bn" value="{{ old('name_bn', $subject->name_bn ?? '') }}" class="form-input">
                    @error('name_bn') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">বিষয় কোড <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $subject->code ?? '') }}" class="form-input" placeholder="e.g. BNG1, ENG2" required>
                    @error('code') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">শ্রেণী <span class="text-red-500">*</span></label>
                    <select name="class_id" class="form-select" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id', $subject->class_id ?? '') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">পূর্ণমান <span class="text-red-500">*</span></label>
                    <input type="number" name="full_marks" value="{{ old('full_marks', $subject->full_marks ?? 100) }}" class="form-input" min="1" max="200" required>
                    @error('full_marks') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">পাশ নম্বর <span class="text-red-500">*</span></label>
                    <input type="number" name="pass_marks" value="{{ old('pass_marks', $subject->pass_marks ?? 40) }}" class="form-input" min="0" required>
                    @error('pass_marks') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">ক্রম নম্বর</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $subject->sort_order ?? 0) }}" class="form-input" min="0">
                    @error('sort_order') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_optional" value="1" class="rounded border-gray-300 text-primary-600" {{ old('is_optional', $subject->is_optional ?? false) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">ঐচ্ছিক বিষয়</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-6 border-t">
                <a href="{{ route('admin.subjects.index') }}" class="btn-outline">বাতিল</a>
                <button type="submit" class="btn-primary">{{ isset($subject) ? 'আপডেট করুন' : 'সংরক্ষণ করুন' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
