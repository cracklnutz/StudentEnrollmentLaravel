<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Audit Trail</h2>
            <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action or details..."
                    class="border-gray-300 rounded-md text-sm">
                <button type="submit" class="px-3 py-1.5 bg-gray-800 text-white text-sm rounded-md">Search</button>
            </form>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg p-6 overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2">Date & Time</th>
                        <th class="py-2">Admin</th>
                        <th class="py-2">Action</th>
                        <th class="py-2">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="py-3 text-gray-500 whitespace-nowrap">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                            <td class="py-3 font-medium">{{ $log->admin?->user?->name ?? 'Admin #' . $log->admin_id }}</td>
                            <td class="py-3">
                                <span class="px-2 py-0.5 bg-indigo-100 text-indigo-800 rounded text-xs font-semibold">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3">{{ $log->details }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-gray-500">No audit logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $logs->links() }}</div>
        </div>
    </div>
</x-app-layout>
