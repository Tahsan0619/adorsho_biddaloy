<div>
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">{{ session('message') }}</div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Exam</label>
            <select wire:model.live="examId" class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Select Exam</option>
                @foreach($exams ?? [] as $exam)
                <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                @endforeach
            </select>
        </div>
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
            <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
            <select wire:model.live="subjectId" class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Select Subject</option>
                @foreach($subjects ?? [] as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if($examId && $classRoomId && $sectionId && $subjectId)
    <div class="flex gap-3 mb-4">
        <button wire:click="loadStudents" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Load Students</button>
    </div>
    @endif

    @if(count($students))
    <div class="bg-white rounded-xl border overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3 w-12">#</th>
                    <th class="text-left px-4 py-3">Roll</th>
                    <th class="text-left px-4 py-3">Student Name</th>
                    <th class="text-center px-4 py-3 w-40">Obtained Marks (out of {{ $fullMarks }})</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($students as $index => $student)
                <tr>
                    <td class="px-4 py-2 text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 font-medium">{{ $student['roll'] }}</td>
                    <td class="px-4 py-2">{{ $student['name'] }}</td>
                    <td class="px-4 py-2 text-center">
                        <input type="number" wire:model.defer="marks.{{ $student['id'] }}" min="0" max="{{ $fullMarks }}" step="0.5" class="w-24 rounded-lg border-gray-300 text-sm text-center" placeholder="—">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4 flex justify-end">
        <button wire:click="saveMarks" class="bg-green-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700">
            <span wire:loading.remove wire:target="saveMarks">Save All Marks</span>
            <span wire:loading wire:target="saveMarks">Saving...</span>
        </button>
    </div>
    @elseif($examId && $classRoomId && $sectionId && $subjectId)
    <div class="text-center py-8 text-gray-500">Click "Load Students" to begin mark entry.</div>
    @else
    <div class="text-center py-8 text-gray-500">Select exam, class, section, and subject to enter marks.</div>
    @endif
</div>
