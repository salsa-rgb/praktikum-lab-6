<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Stock Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Filter --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <form method="GET" action="{{ route('reports.stock') }}" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Filter
                    </button>
                </form>
            </div>

            {{-- Summary --}}
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <p class="text-sm text-green-600">Total Stock In</p>
                    <p class="text-2xl font-bold text-green-700">{{ number_format($totalIn) }}</p>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="text-sm text-red-600">Total Stock Out</p>
                    <p class="text-2xl font-bold text-red-700">{{ number_format($totalOut) }}</p>
                </div>
            </div>

            {{-- Product Summary Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Product Stock Summary</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock In</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Out</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Current Stock</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($productSummary as $row)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $row['product']->product_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $row['product']->category->category_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-right text-green-600">{{ number_format($row['stock_in']) }}</td>
                            <td class="px-4 py-3 text-sm text-right text-red-600">{{ number_format($row['stock_out']) }}</td>
                            <td class="px-4 py-3 text-sm text-right font-semibold">{{ number_format($row['current_stock']) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>