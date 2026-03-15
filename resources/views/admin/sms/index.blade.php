@extends('layouts.admin')
@section('title', 'Send SMS')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Send SMS</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <form method="POST" action="{{ route('admin.sms.send') }}" class="space-y-4">
                @csrf
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Recipients</label>
                    <select name="target" id="smsTarget" onchange="document.getElementById('customNumbers').classList.toggle('hidden', this.value !== 'custom')" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="all_students">All Students' Guardians</option>
                        <option value="all_teachers">All Teachers</option>
                        <option value="class">Specific Class</option>
                        <option value="custom">Custom Numbers</option>
                    </select>
                </div>
                <div id="classSelect" class="hidden"><select name="class_id" class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select Class</option>@foreach($classes ?? [] as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div id="customNumbers" class="hidden"><label class="block text-sm font-medium text-gray-700 mb-1">Phone Numbers (comma separated)</label><textarea name="numbers" rows="2" placeholder="01700000000, 01800000000" class="w-full rounded-lg border-gray-300 text-sm"></textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Message</label><textarea name="message" rows="4" required maxlength="500" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Type your message here..."></textarea><p class="text-xs text-gray-400 mt-1">Max 500 characters</p></div>
                <div class="flex justify-end"><button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">Send SMS</button></div>
            </form>
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-3">SMS Balance</h3>
                <p class="text-3xl font-bold text-primary-600">{{ $smsBalance ?? 'N/A' }}</p>
                <p class="text-xs text-gray-500">Remaining SMS credits</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Quick Templates</h3>
                <div class="space-y-2">
                    <button type="button" onclick="document.querySelector('textarea[name=message]').value='Dear Parent, this is to inform you that your ward was absent today. Please ensure regular attendance.'" class="w-full text-left text-sm border border-gray-200 rounded-lg p-2 hover:bg-gray-50">Absence Notification</button>
                    <button type="button" onclick="document.querySelector('textarea[name=message]').value='Dear Parent, your fee payment is overdue. Please clear the dues at the earliest.'" class="w-full text-left text-sm border border-gray-200 rounded-lg p-2 hover:bg-gray-50">Fee Reminder</button>
                    <button type="button" onclick="document.querySelector('textarea[name=message]').value='Dear Parent/Teacher, the school will remain closed tomorrow due to a holiday. Regular classes will resume next working day.'" class="w-full text-left text-sm border border-gray-200 rounded-lg p-2 hover:bg-gray-50">Holiday Notice</button>
                    <button type="button" onclick="document.querySelector('textarea[name=message]').value='Dear Parent, the exam results have been published. Please check the school portal for details.'" class="w-full text-left text-sm border border-gray-200 rounded-lg p-2 hover:bg-gray-50">Result Published</button>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>document.getElementById('smsTarget').addEventListener('change',function(){document.getElementById('classSelect').classList.toggle('hidden',this.value!=='class');document.getElementById('customNumbers').classList.toggle('hidden',this.value!=='custom')});</script>
@endpush
@endsection
