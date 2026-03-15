@extends('layouts.guardian')
@section('title', 'My Profile')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border p-6 text-center">
            <div class="w-24 h-24 mx-auto rounded-full bg-purple-100 flex items-center justify-center overflow-hidden mb-4">
                @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="w-full h-full object-cover" alt="">
                @else
                <span class="text-3xl font-bold text-purple-600">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                @endif
            </div>
            <h2 class="font-semibold text-lg">{{ auth()->user()->name }}</h2>
            @if(auth()->user()->name_bn)<p class="text-gray-500">{{ auth()->user()->name_bn }}</p>@endif
            <p class="text-sm text-gray-500 mt-1">{{ auth()->user()->email }}</p>
            <p class="text-sm text-gray-500">{{ auth()->user()->phone }}</p>
            @php $guardian = auth()->user()->guardian; @endphp
            @if($guardian)
            <div class="mt-4 pt-4 border-t">
                <p class="text-xs text-gray-500">Children</p>
                @foreach($guardian->students ?? [] as $student)
                <p class="text-sm font-medium">{{ $student->user->name ?? '' }} — {{ $student->classRoom->name ?? '' }}</p>
                @endforeach
            </div>
            @endif
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border p-6">
                <h2 class="font-semibold mb-4 border-b pb-2">Update Profile</h2>
                <form action="{{ route('guardian.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                            <input type="text" value="{{ auth()->user()->name }}" class="w-full rounded-lg border-gray-300 text-sm bg-gray-50" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" class="w-full rounded-lg border-gray-300 text-sm bg-gray-50" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full rounded-lg border-gray-300 text-sm" pattern="01[3-9]\d{8}">
                            @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Avatar</label>
                            <input type="file" name="avatar" class="w-full text-sm border border-gray-300 rounded-lg p-2" accept="image/*">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <input type="text" name="address" value="{{ old('address', auth()->user()->address) }}" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                    </div>
                    <button type="submit" class="mt-4 bg-purple-600 text-white px-6 py-2.5 rounded-lg hover:bg-purple-700 text-sm font-medium">Update Profile</button>
                </form>
            </div>

            <div class="bg-white rounded-xl border p-6">
                <h2 class="font-semibold mb-4 border-b pb-2">Change Password</h2>
                <form action="{{ route('guardian.profile.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="space-y-4 max-w-md">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                            <input type="password" name="current_password" class="w-full rounded-lg border-gray-300 text-sm" required>
                            @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                            <input type="password" name="password" class="w-full rounded-lg border-gray-300 text-sm" required minlength="8">
                            @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300 text-sm" required>
                        </div>
                        <button type="submit" class="bg-gray-800 text-white px-6 py-2.5 rounded-lg hover:bg-gray-900 text-sm font-medium">Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
