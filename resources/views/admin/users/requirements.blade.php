<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Verify Admission Requirements') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h1 class="text-2xl font-bold mb-4">
                        Verify Admission Requirements
                    </h1>

                    <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-md">
                        <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                        <p class="text-sm text-gray-600">Student Number: {{ $user->student_number ?? '—' }}</p>
                        <p class="text-sm text-gray-600">Email: {{ $user->email }}</p>
                    </div>

                    <form method="POST" action="{{ route('admin.users.requirements.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="space-y-3 mb-6">
                            @forelse ($requirements as $req)
                                <label class="flex items-start gap-3 p-3 border border-gray-200 rounded-md hover:bg-gray-50 cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="requirement_ids[]"
                                        value="{{ $req->id }}"
                                        @checked(in_array($req->id, $passedIds))
                                        class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    >
                                    <div>
                                        <span class="font-medium text-gray-900">{{ $req->course_code }}</span>
                                        <span class="text-gray-700"> — {{ $req->title }}</span>
                                    </div>
                                </label>
                            @empty
                                <p class="text-gray-500">No admission requirements found.</p>
                            @endforelse
                        </div>

                        <div class="flex items-center gap-3">
                            <button
                                type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                            >
                                Save Verified Requirements
                            </button>

                            <a
                                href="{{ route('admin.users.index') }}"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300"
                            >
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>
