<x-filament-panels::page>
    <x-filament-panels::form>
        {{ $this->form }}
        <div class="flex justify-end">
            <x-filament::button wire:click="generateReport" color="primary">
                Generate Report
            </x-filament::button>
        </div>
    </x-filament-panels::form>

    @if(!empty($summary))
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <h3 class="text-sm font-medium text-gray-500">Total Sales</h3>
                <p class="text-2xl font-bold text-gray-900 mt-2">৳ {{ number_format($summary['total_sales'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <h3 class="text-sm font-medium text-gray-500">Total Collections</h3>
                <p class="text-2xl font-bold text-green-600 mt-2">৳ {{ number_format($summary['total_collections'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <h3 class="text-sm font-medium text-gray-500">Outstanding Due</h3>
                <p class="text-2xl font-bold text-red-600 mt-2">৳ {{ number_format($summary['outstanding_due'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <h3 class="text-sm font-medium text-gray-500">Stock Value</h3>
                <p class="text-2xl font-bold text-blue-600 mt-2">৳ {{ number_format($summary['stock_value'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <h3 class="text-sm font-medium text-gray-500">Intake Cost</h3>
                <p class="text-2xl font-bold text-orange-600 mt-2">৳ {{ number_format($summary['total_intake_cost'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <h3 class="text-sm font-medium text-gray-500">Wastage Loss</h3>
                <p class="text-2xl font-bold text-red-600 mt-2">৳ {{ number_format($summary['total_wastage_loss'] ?? 0, 2) }}</p>
            </div>
        </div>
    @endif
</x-filament-panels::page>
