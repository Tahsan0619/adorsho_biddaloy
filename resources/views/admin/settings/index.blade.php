@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">School Settings</h1>
    @if(session('success'))<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>@endif
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')
            <div>
                <h3 class="font-semibold text-gray-900 mb-3 pb-2 border-b">General Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">School Name</label><input type="text" name="school_name" value="{{ $settings->school_name ?? '' }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">School Name (Bengali)</label><input type="text" name="school_name_bn" value="{{ $settings->school_name_bn ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">EIIN Number</label><input type="text" name="eiin" value="{{ $settings->eiin ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Established Year</label><input type="number" name="established_year" value="{{ $settings->established_year ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Address</label><textarea name="address" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ $settings->address ?? '' }}</textarea></div>
                </div>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 mb-3 pb-2 border-b">Contact</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" value="{{ $settings->phone ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" value="{{ $settings->email ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Website</label><input type="url" name="website" value="{{ $settings->website ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                </div>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 mb-3 pb-2 border-b">Branding</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">School Logo</label><input type="file" name="logo" accept="image/*" class="w-full text-sm">@if($settings->logo ?? false)<img src="{{ asset('storage/'.$settings->logo) }}" class="h-16 mt-2 rounded">@endif</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Favicon</label><input type="file" name="favicon" accept="image/*" class="w-full text-sm"></div>
                </div>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 mb-3 pb-2 border-b">Academic Year</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Current Year</label><select name="current_academic_year_id" class="w-full rounded-lg border-gray-300 text-sm">@foreach($academicYears ?? [] as $ay)<option value="{{ $ay->id }}" {{ ($settings->current_academic_year_id ?? '') == $ay->id ? 'selected' : '' }}>{{ $ay->title }}</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Start Month</label><input type="month" name="year_start" value="{{ $settings->year_start ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">End Month</label><input type="month" name="year_end" value="{{ $settings->year_end ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                </div>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 mb-3 pb-2 border-b">SMS Configuration</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">SMS API Key</label><input type="text" name="sms_api_key" value="{{ $settings->sms_api_key ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">SMS Sender ID</label><input type="text" name="sms_sender_id" value="{{ $settings->sms_sender_id ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                </div>
            </div>
            <div class="flex justify-end"><button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">Save Settings</button></div>
        </form>
    </div>
</div>
@endsection
