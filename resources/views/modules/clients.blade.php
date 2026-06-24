<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Client Position') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-blue-600">12</div>
                    <div class="text-gray-500 text-sm mt-1">Total Clients</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-green-600">8</div>
                    <div class="text-gray-500 text-sm mt-1">Active Contracts</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-yellow-600">3</div>
                    <div class="text-gray-500 text-sm mt-1">Pending Renewals</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-red-600">1</div>
                    <div class="text-gray-500 text-sm mt-1">Overdue Payments</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Client Records</h3>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">+ Add Client</button>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Client Name</th>
                            <th class="px-4 py-3">Contract Value</th>
                            <th class="px-4 py-3">Start Date</th>
                            <th class="px-4 py-3">End Date</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3">Safaricom PLC</td>
                            <td class="px-4 py-3">KSh 500,000</td>
                            <td class="px-4 py-3">Jan 2026</td>
                            <td class="px-4 py-3">Dec 2026</td>
                            <td class="px-4 py-3"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Active</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3">KCB Bank</td>
                            <td class="px-4 py-3">KSh 750,000</td>
                            <td class="px-4 py-3">Mar 2026</td>
                            <td class="px-4 py-3">Feb 2027</td>
                            <td class="px-4 py-3"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Active</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3">Equity Bank</td>
                            <td class="px-4 py-3">KSh 300,000</td>
                            <td class="px-4 py-3">Jun 2025</td>
                            <td class="px-4 py-3">Jun 2026</td>
                            <td class="px-4 py-3"><span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">Overdue</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                <a href="/dashboard" class="text-blue-600 text-sm">← Back to Dashboard</a>
            </div>

        </div>
    </div>
</x-app-layout>