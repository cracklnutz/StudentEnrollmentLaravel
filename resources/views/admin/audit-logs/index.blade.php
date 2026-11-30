<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-lg text-slate-800 leading-tight">Audit Trail</h2>
            <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action or details..."
                    class="border-purple-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
                <button type="submit" class="px-3 py-1.5 bg-sky-500 hover:bg-sky-600 text-white text-sm font-medium rounded-xl shadow-sm transition-colors">Search</button>
            </form>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl border border-purple-100/80 shadow-sm p-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-purple-50/70">
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-l-lg">Date &amp; Time</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Admin</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider">Action</th>
                        <th class="py-2.5 px-3 text-xs font-semibold text-purple-900 uppercase tracking-wider rounded-r-lg">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-violet-50/40 transition-colors">
                            <td class="py-3 px-3 text-gray-500 whitespace-nowrap">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                            <td class="py-3 px-3 font-medium text-slate-800">{{ $log->admin?->user?->name ?? 'Admin #' . $log->admin_id }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 bg-purple-100 text-purple-800 rounded-lg text-xs font-semibold">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-gray-700">{{ $log->details }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">No audit logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $logs->links() }}</div>
        </div>
    </div>
</x-app-layout>
