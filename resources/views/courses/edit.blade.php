@php
    $neededPrerequisites = [
        ['code' => 'REQ-SHS', 'label' => 'Senior High School Form 138 / Report Card'],
        ['code' => 'REQ-PSA', 'label' => 'PSA Birth Certificate'],
        ['code' => 'REQ-GM', 'label' => 'Certificate of Good Moral Character'],
        ['code' => 'REQ-EXAM', 'label' => 'Entrance Exam Passed'],
        ['code' => 'REQ-ID', 'label' => '2x2 ID Picture'],
        ['code' => 'REQ-MED', 'label' => 'Medical & Health Clearances: Basic physical exam, Chest X-ray, CBC, Urinalysis'],
        ['code' => 'REQ-TOR', 'label' => 'Transcript of Records / Honorable Dismissal (Transferee)'],
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('courses.index') }}" class="text-sm text-gray-500 hover:text-indigo-700 transition-colors">Program Catalog</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <h2 class="font-semibold text-lg text-slate-800 leading-tight">Edit Program: {{ $course->course_code }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-7">
                <h1 class="text-xl font-bold text-indigo-950 mb-6">Edit Program: {{ $course->course_code }}</h1>

                @if ($errors->any())
                    <div class="mb-5 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800">
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('courses.update', $course) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="course_code" class="block font-medium text-sm text-indigo-900 mb-1">Program Code</label>
                        <input id="course_code" type="text" name="course_code" value="{{ old('course_code', $course->course_code) }}" required
                            class="w-full border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                    </div>

                    <div>
                        <label for="title" class="block font-medium text-sm text-indigo-900 mb-1">Program Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $course->title) }}" required
                            class="w-full border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                    </div>

                    <div>
                        <label for="college" class="block font-medium text-sm text-indigo-900 mb-1">College / Building</label>
                        <select id="college" name="college" required
                            class="w-full border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                            <option value="">-- Select College / Building --</option>
                            @foreach ($colleges as $col)
                                <option value="{{ $col }}" @selected(old('college', $course->college) === $col)>{{ $col }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="max_slots" class="block font-medium text-sm text-indigo-900 mb-1">Max Slots</label>
                        <input id="max_slots" type="number" name="max_slots" min="0" max="500" value="{{ old('max_slots', $course->max_slots) }}" required
                            class="w-full border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                        <p class="text-xs text-gray-500 mt-1">Currently enrolled: {{ $course->enrolled_count }}</p>
                    </div>

                    <div>
                        <span class="block font-medium text-sm text-indigo-900 mb-2">Prerequisites Needed (Program Code &amp; Requirement)</span>
                        @php
                            $defaultPrereqs = $course->prerequisites->pluck('course_code')->map(fn ($val) => (string) $val)->all();
                            $selectedPrereqs = collect(old('prerequisite_ids', $defaultPrereqs))->map(fn ($val) => (string) $val)->all();
                        @endphp
                        <div class="border border-purple-200 rounded-xl p-4 max-h-64 overflow-y-auto space-y-3 bg-purple-50/30">
                            @foreach ($neededPrerequisites as $req)
                                <label class="flex items-start gap-3 cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="prerequisite_ids[]"
                                        value="{{ $req['code'] }}"
                                        @checked(in_array($req['code'], $selectedPrereqs, true))
                                        class="mt-0.5 rounded border-purple-200 text-sky-500 shadow-sm focus:ring-sky-500"
                                    >
                                    <span class="text-sm text-slate-700"><strong class="text-indigo-900">{{ $req['code'] }}</strong> — {{ $req['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="px-5 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">Update Program</button>
                        <a href="{{ route('courses.index') }}" class="px-5 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 text-sm font-medium rounded-xl transition-colors">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>