<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Human Resources') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Stats Row -->
            <div class="grid grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ $employees->count() }}</div>
                    <div class="text-gray-500 text-sm mt-1">Total Employees</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $employees->where('status','active')->count() }}</div>
                    <div class="text-gray-500 text-sm mt-1">Active</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-yellow-600">{{ $employees->where('status','on_leave')->count() }}</div>
                    <div class="text-gray-500 text-sm mt-1">On Leave</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-red-600">{{ $employees->where('status','inactive')->count() }}</div>
                    <div class="text-gray-500 text-sm mt-1">Inactive</div>
                </div>
            </div>

            <!-- Add Employee Form -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Add New Employee</h3>
                <form method="POST" action="/hr">
                    @csrf
                    <div class="grid grid-cols-3 gap-4">
                        <input type="text" name="name" placeholder="Full Name" required class="border rounded-lg px-3 py-2 text-sm w-full"/>
                        <input type="email" name="email" placeholder="Email" required class="border rounded-lg px-3 py-2 text-sm w-full"/>
                        <input type="text" name="phone" placeholder="Phone" class="border rounded-lg px-3 py-2 text-sm w-full"/>
                        <input type="text" name="department" placeholder="Department" required class="border rounded-lg px-3 py-2 text-sm w-full"/>
                        <input type="text" name="position" placeholder="Position" required class="border rounded-lg px-3 py-2 text-sm w-full"/>
                        <input type="number" name="salary" placeholder="Salary (KSh)" required class="border rounded-lg px-3 py-2 text-sm w-full"/>
                        <input type="date" name="hire_date" required class="border rounded-lg px-3 py-2 text-sm w-full"/>
                        <select name="status" class="border rounded-lg px-3 py-2 text-sm w-full">
                            <option value="active">Active</option>
                            <option value="on_leave">On Leave</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm">+ Add Employee</button>
                    </div>
                </form>
            </div>

            <!-- Employee Table -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Employee Records</h3>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Department</th>
                            <th class="px-4 py-3">Position</th>
                            <th class="px-4 py-3">Salary</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($employees as $employee)
                        <tr>
                            <td class="px-4 py-3">{{ $employee->name }}</td>
                            <td class="px-4 py-3">{{ $employee->email }}</td>
                            <td class="px-4 py-3">{{ $employee->department }}</td>
                            <td class="px-4 py-3">{{ $employee->position }}</td>
                            <td class="px-4 py-3">KSh {{ number_format($employee->salary) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs
                                    {{ $employee->status == 'active' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $employee->status == 'on_leave' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $employee->status == 'inactive' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ ucfirst($employee->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="/hr/{{ $employee->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 text-xs" onclick="return confirm('Delete this employee?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-400">No employees yet. Add one above!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                <a href="/dashboard" class="text-blue-600 text-sm">← Back to Dashboard</a>
            </div>

        </div>
    </div>
</x-app-layout>