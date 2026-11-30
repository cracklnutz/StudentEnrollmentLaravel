<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-indigo-700 transition-colors">User Management</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <h2 class="font-semibold text-lg text-slate-800 leading-tight">
                {{ __('Verify Admission Requirements') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-7">

                <h1 class="text-xl font-bold text-indigo-950 mb-5">
                    Verify Admission Requirements
                </h1>

                {{-- Student Info Card --}}
                <div class="mb-6 p-4 bg-purple-50/60 border border-purple-100 rounded-xl">
                    <div class="flex items-center gap-3 mb-1">
                        <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                        @if ($user->is_transferee)
                            <span class="px-2 py-0.5 rounded-lg text-xs font-semibold bg-purple-100 text-purple-800">Transferee</span>
                        @else
                            <span class="px-2 py-0.5 rounded-lg text-xs font-semibold bg-sky-100 text-sky-700">New Student</span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600">
                        Student Number:
                        @if ($user->student_number)
                            <span class="font-medium text-slate-800">{{ $user->student_number }}</span>
                        @else
                            <span class="italic text-amber-700">Pending Approval</span>
                        @endif
                    </p>
                    <p class="text-sm text-gray-600">Email: {{ $user->email }}</p>
                </div>

                <form method="POST" action="{{ route('admin.users.requirements.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-3 mb-6">
                        @forelse ($requirements as $req)
                            <label class="flex items-start gap-3 p-3 border border-purple-100 rounded-xl hover:bg-violet-50/40 cursor-pointer transition-colors">
                                <input
                                    type="checkbox"
                                    name="requirement_ids[]"
                                    value="{{ $req->id }}"
                                    @checked(in_array($req->id, $passedIds))
                                    class="mt-0.5 rounded border-purple-200 text-sky-500 shadow-sm focus:ring-sky-500"
                                >
                                <div>
                                    <span class="font-semibold text-indigo-900">{{ $req->course_code }}</span>
                                    <span class="text-gray-700"> — {{ $req->title }}</span>
                                </div>
                            </label>
                        @empty
                            <p class="text-gray-500 text-sm">No admission requirements found.</p>
                        @endforelse
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            type="submit"
                            class="px-5 py-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors"
                        >
                            Save Verified Requirements
                        </button>

                        <a
                            href="{{ route('admin.users.index') }}"
                            class="px-5 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 text-sm font-medium rounded-xl transition-colors"
                        >
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
