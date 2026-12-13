<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">View and manage all registered students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700">Create Student</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $student->id }}</td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">{{ $student->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $student->email }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $student->phone }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('students.show', $student) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                <a href="{{ route('students.edit', $student) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                                <x-delete-form :action="route('students.destroy', $student)" />
                            </div>
                        </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
