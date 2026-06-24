<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <h3 class="text-lg font-semibold text-gray-700 mb-6">System Modules</h3>

            <div class="grid grid-cols-2 gap-6">

                <!-- HR Module -->
                <a href="/hr" class="block bg-white rounded-lg shadow p-6 hover:shadow-md transition">
                    <div class="text-3xl mb-3">👥</div>
                    <h4 class="text-lg font-bold text-gray-800">Human Resources</h4>
                    <p class="text-gray-500 text-sm mt-1">Employee records, leave, performance reviews</p>
                </a>

                <!-- Payroll Module -->
                <a href="/payroll" class="block bg-white rounded-lg shadow p-6 hover:shadow-md transition">
                    <div class="text-3xl mb-3">💰</div>
                    <h4 class="text-lg font-bold text-gray-800">Payroll</h4>
                    <p class="text-gray-500 text-sm mt-1">Salary processing, deductions, pay slips</p>
                </a>

                <!-- Accounting Module -->
                <a href="/accounting" class="block bg-white rounded-lg shadow p-6 hover:shadow-md transition">
                    <div class="text-3xl mb-3">📊</div>
                    <h4 class="text-lg font-bold text-gray-800">Accounting</h4>
                    <p class="text-gray-500 text-sm mt-1">General ledger, invoicing, tax & compliance</p>
                </a>

                <!-- Client Position Module -->
                <a href="/clients" class="block bg-white rounded-lg shadow p-6 hover:shadow-md transition">
                    <div class="text-3xl mb-3">🤝</div>
                    <h4 class="text-lg font-bold text-gray-800">Client Position</h4>
                    <p class="text-gray-500 text-sm mt-1">Client profiles, contracts, billing</p>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>