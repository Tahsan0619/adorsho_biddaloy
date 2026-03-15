<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">{{ session('message') }}</div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Class</label>
            <select wire:model.live="classRoomId" class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Select Class</option>
                @foreach($classes ?? [] as $class)
                <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Section</label>
            <select wire:model.live="sectionId" class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Select Section</option>
                @foreach($sections ?? [] as $section)
                <option value="{{ $section->id }}">{{ $section->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
            <input type="date" wire:model.live="date" class="w-full rounded-lg border-gray-300 text-sm" max="{{ now()->format('Y-m-d') }}">
        </div>
    </div>

    @if($classRoomId && $sectionId && $date)
    <div class="flex gap-3 mb-4">
        <button wire:click="loadStudents" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Load Students</button>
    </div>
    @endif

    @if(count($students))
    <div class="flex flex-wrap gap-2 mb-4">
        <button wire:click="markAll('present')" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200">All Present</button>
        <button wire:click="markAll('absent')" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-red-100 text-red-700 hover:bg-red-200">All Absent</button>
    </div>

    <div class="bg-white rounded-xl border overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3 w-12">#</th>
                    <th class="text-left px-4 py-3">Roll</th>
                    <th class="text-left px-4 py-3">Student Name</th>
                    <th class="text-center px-4 py-3">Present</th>
                    <th class="text-center px-4 py-3">Absent</th>
                    <th class="text-center px-4 py-3">Late</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($students as $index => $student)
                <tr class="{{ ($attendance[$student['id']] ?? 'present') === 'absent' ? 'bg-red-50' : (($attendance[$student['id']] ?? '') === 'late' ? 'bg-yellow-50' : '') }}">
                    <td class="px-4 py-2 text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 font-medium">{{ $student['roll'] }}</td>
                    <td class="px-4 py-2">{{ $student['name'] }}</td>
                    <td class="px-4 py-2 text-center"><input type="radio" wire:model.defer="attendance.{{ $student['id'] }}" value="present" class="w-4 h-4 text-green-600"></td>
                    <td class="px-4 py-2 text-center"><input type="radio" wire:model.defer="attendance.{{ $student['id'] }}" value="absent" class="w-4 h-4 text-red-600"></td>
                    <td class="px-4 py-2 text-center"><input type="radio" wire:model.defer="attendance.{{ $student['id'] }}" value="late" class="w-4 h-4 text-yellow-600"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4 flex items-center justify-between">
        <p class="text-sm text-gray-500">
            Present: <span class="font-semibold text-green-600">{{ collect($attendance)->filter(fn($s) => $s === 'present')->count() }}</span>
            Absent: <span class="font-semibold text-red-600">{{ collect($attendance)->filter(fn($s) => $s === 'absent')->count() }}</span>
            Late: <span class="font-semibold text-yellow-600">{{ collect($attendance)->filter(fn($s) => $s === 'late')->count() }}</span>
        </p>
        <button wire:click="saveAttendance" class="bg-green-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700">
            <span wire:loading.remove wire:target="saveAttendance">Save Attendance</span>
            <span wire:loading wire:target="saveAttendance">Saving...</span>
        </button>
    </div>
    @elseif($classRoomId && $sectionId && $date)
    <div class="text-center py-8 text-gray-500">Click "Load Students" to take attendance.</div>
    @endif
</div>
