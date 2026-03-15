@extends('layouts.public')

@section('title', 'Admission Status Check')

@section('content')
<div class="bg-primary-700 text-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold">Check Admission Status</h1>
        <p class="mt-2 text-primary-200">Enter your application number to check the status</p>
    </div>
</div>

<div class="max-w-xl mx-auto px-4 py-12">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('public.admission.status.check') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label">Application Number</label>
                    <input type="text" name="application_number" value="{{ old('application_number') }}" class="form-input" placeholder="e.g. ADM-2024-0001" required>
                    @error('application_number') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Check Status</button>
            </form>
        </div>
    </div>

    @if(isset($admission))
        <div class="card mt-6">
            <div class="card-header">
                <h3 class="font-bold text-lg">Application Details</h3>
            </div>
            <div class="card-body">
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Application No:</span>
                        <span class="font-medium">{{ $admission->application_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Student Name:</span>
                        <span class="font-medium">{{ $admission->full_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Applied Class:</span>
                        <span class="font-medium">{{ $admission->classRoom->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Applied Date:</span>
                        <span>{{ $admission->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Status:</span>
                        <span class="badge {{ match($admission->status) {
                            'approved' => 'badge-success',
                            'rejected' => 'badge-danger',
                            'under_review' => 'badge-warning',
                            default => 'badge-info'
                        } }}">
                            {{ match($admission->status) {
                                'pending' => 'Pending',
                                'under_review' => 'Under Review',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                default => $admission->status
                            } }}
                        </span>
                    </div>
                    @if($admission->status === 'rejected' && $admission->rejection_reason)
                    <div class="mt-4 p-3 bg-red-50 rounded-lg">
                        <p class="text-sm text-red-700"><strong>Reason:</strong> {{ $admission->rejection_reason }}</p>
                    </div>
                    @endif
                    @if($admission->status === 'approved')
                    <div class="mt-4 p-3 bg-green-50 rounded-lg">
                        <p class="text-sm text-green-700">Your admission has been approved! Please visit the school office to complete the process.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    @elseif(request()->isMethod('post'))
        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <p class="text-yellow-800">No application found with this number. Please check and try again.</p>
        </div>
    @endif
</div>
@endsection
