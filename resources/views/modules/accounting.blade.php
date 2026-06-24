<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Accounting') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-blue-600">KSh 4.5M</div>
                    <div class="text-gray-500 text-sm mt-1">Total Revenue</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-red-600">KSh 2.1M</div>
                    <div class="text-gray-500 text-sm mt-1">Total Expenses</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-green-600">KSh 2.4M</div>
                    <div class="text-gray-500 text-sm mt-1">Net Profit</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-yellow-600">KSh 320K</div>
                    <div class="text-gray-500 text-sm mt-1">Pending Invoices</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Recent Transactions</h3>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">+ New Invoice</button>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3">01 Jun 2026</td>
                            <td class="px-4 py-3">Client A Invoice</td>
                            <td class="px-4 py-3 text-green-600">Income</td>
                            <td class="px-4 py-3">KSh 250,000</td>
                            <td class="px-4 py-3"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Paid</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3">05 Jun 2026</td>
                            <td class="px-4 py-3">Office Rent</td>
                            <td class="px-4 py-3 text-red-600">Expense</td>
                            <td class="px-4 py-3">KSh 80,000</td>
                            <td class="px-4 py-3"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Paid</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3">10 Jun 2026</td>
                            <td class="px-4 py-3">Client B Invoice</td>
                            <td class="px-4 py-3 text-green-600">Income</td>
                            <td class="px-4 py-3">KSh 320,000</td>
                            <td class="px-4 py-3"><span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs">Pending</span></td>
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