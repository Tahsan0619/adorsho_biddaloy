@extends('layouts.teacher')
@section('title', 'My Profile')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
            <div class="w-24 h-24 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl font-bold mx-auto mb-3">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <h3 class="font-semibold text-gray-900">{{ auth()->user()->name }}</h3>
            <p class="text-sm text-gray-500">{{ $teacher->designation ?? '' }}</p>
            <p class="text-xs text-gray-400">ID: {{ $teacher->employee_id ?? '' }}</p>
        </div>
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Update Profile</h3>
            <form method="POST" action="{{ route('teacher.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Name</label><input type="text" name="name" value="{{ auth()->user()->name }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" value="{{ auth()->user()->phone ?? '' }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" value="{{ auth()->user()->email }}" disabled class="w-full rounded-lg border-gray-300 text-sm bg-gray-50"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Photo</label><input type="file" name="photo" accept="image/*" class="w-full text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">New Password</label><input type="password" name="password" minlength="8" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Leave blank to keep current"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label><input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300 text-sm"></div>
                </div>
                <div class="flex justify-end"><button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Update</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
