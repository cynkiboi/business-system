<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payroll') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Stats Row -->
            <div class="grid grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-blue-600">24</div>
                    <div class="text-gray-500 text-sm mt-1">Employees on Payroll</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-green-600">KSh 1.2M</div>
                    <div class="text-gray-500 text-sm mt-1">Monthly Gross</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-yellow-600">KSh 980K</div>
                    <div class="text-gray-500 text-sm mt-1">Net Pay</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="text-3xl font-bold text-red-600">KSh 220K</div>
                    <div class="text-gray-500 text-sm mt-1">Total Deductions</div>
                </div>
            </div>

            <!-- Payroll Table -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Payroll Records — June 2026</h3>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">Process Payroll</button>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Employee</th>
                            <th class="px-4 py-3">Basic Salary</th>
                            <th class="px-4 py-3">PAYE</th>
                            <th class="px-4 py-3">NSSF</th>
                            <th class="px-4 py-3">NHIF</th>
                            <th class="px-4 py-3">Net Pay</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3">John Kamau</td>
                            <td class="px-4 py-3">KSh 80,000</td>
                            <td class="px-4 py-3">KSh 18,000</td>
                            <td class="px-4 py-3">KSh 1,080</td>
                            <td class="px-4 py-3">KSh 1,700</td>
                            <td class="px-4 py-3 font-semibold text-green-700">KSh 59,220</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3">Mary Wanjiku</td>
                            <td class="px-4 py-3">KSh 65,000</td>
                            <td class="px-4 py-3">KSh 12,500</td>
                            <td class="px-4 py-3">KSh 1,080</td>
                            <td class="px-4 py-3">KSh 1,700</td>
                            <td class="px-4 py-3 font-semibold text-green-700">KSh 49,720</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3">Peter Odhiambo</td>
                            <td class="px-4 py-3">KSh 90,000</td>
                            <td class="px-4 py-3">KSh 22,000</td>
                            <td class="px-4 py-3">KSh 1,080</td>
                            <td class="px-4 py-3">KSh 1,700</td>
                            <td class="px-4 py-3 font-semibold text-green-700">KSh 65,220</td>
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