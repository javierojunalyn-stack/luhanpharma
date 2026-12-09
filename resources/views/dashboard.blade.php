<x-app-layout>
    <div class="px-6 py-6 space-y-5">

        {{-- Pamagat --}}
        <div>
            <h1 class="text-3xl md:text-4xl font-bold text-teal-950">Welcome Back, {{ auth()->user()->name }}!</h1>
            <div class="w-16 h-0.5 bg-teal-700 mt-2"></div>
        </div>

        {{-- Mga card --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-3xl bg-gradient-to-br from-[#2ef2d6] to-[#12e0c2] p-4 flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-teal-700 text-white flex items-center justify-center">
                    <i class="fa-solid fa-pills"></i>
                </div>
                <div>
                    <p class="text-sm text-teal-900">Total Medicines</p>
                    <p class="text-2xl font-bold text-teal-950">{{ number_format($medicineCount) }}</p>
                </div>
            </div>

            <div class="rounded-3xl bg-gradient-to-br from-[#2ef2d6] to-[#12e0c2] p-4 flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-teal-700 text-white flex items-center justify-center">
                    <i class="fa-solid fa-cube"></i>
                </div>
                <div>
                    <p class="text-sm text-teal-900">Total Inventory</p>
                    <p class="text-2xl font-bold text-teal-950">{{ number_format($inventoryTotal) }}</p>
                </div>
            </div>

            <div class="rounded-3xl bg-gradient-to-br from-[#2ef2d6] to-[#12e0c2] p-4 flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-teal-700 text-white flex items-center justify-center">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <div>
                    <p class="text-sm text-teal-900">Sales This Month</p>
                    <p class="text-2xl font-bold text-teal-950">₱{{ number_format($salesMonth, 2) }}</p>
                    @if (! is_null($salesChange))
                        <p class="text-xs {{ $salesChange >= 0 ? 'text-teal-800' : 'text-red-700' }}">
                            {{ $salesChange >= 0 ? '+' : '' }}{{ $salesChange }}% vs. last month
                        </p>
                    @endif
                </div>
            </div>

            <div class="rounded-3xl bg-gradient-to-br from-[#2ef2d6] to-[#12e0c2] p-4 flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-teal-700 text-white flex items-center justify-center">
                    <i class="fa-solid fa-truck"></i>
                </div>
                <div>
                    <p class="text-sm text-teal-900">Total Suppliers</p>
                    <p class="text-2xl font-bold text-teal-950">{{ number_format($supplierCount) }}</p>
                </div>
            </div>
        </div>

        {{-- Gitnang hilera --}}
        <div class="grid lg:grid-cols-12 gap-4">

            {{-- Sales Overview --}}
            <div class="lg:col-span-5 rounded-3xl bg-[#22cbb0] p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-teal-950"><i class="fa-solid fa-chart-line mr-1"></i> Sales Overview</h3>
                    <select id="range" class="text-sm rounded-lg px-2 py-1 bg-white text-gray-700 outline-none">
                        <option value="month">This Month</option>
                        <option value="week">Last 7 Days</option>
                        <option value="year">This Year</option>
                    </select>
                </div>
                <div class="relative h-52">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            {{-- Stock Status --}}
            <div class="lg:col-span-3 rounded-3xl bg-[#5eeed9] p-5">
                <h3 class="font-semibold text-teal-950 mb-3"><i class="fa-solid fa-cube mr-1"></i> Stock Status</h3>
                <div class="relative h-36 flex items-center justify-center">
                    <canvas id="stockChart"></canvas>
                    <div class="absolute text-center">
                        <p class="text-2xl font-bold text-teal-950">{{ $inStockPct }}%</p>
                        <p class="text-xs text-teal-900">In Stock</p>
                    </div>
                </div>
                <ul class="mt-4 space-y-1 text-sm text-teal-950">
                    <li><span class="inline-block w-2.5 h-2.5 rounded-full bg-[#0f766e] mr-2"></span>In Stock ({{ $inStock }})</li>
                    <li><span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-500 mr-2"></span>Low Stock ({{ $lowStockCount }})</li>
                    <li><span class="inline-block w-2.5 h-2.5 rounded-full bg-red-500 mr-2"></span>Out of Stock ({{ $outOfStock }})</li>
                </ul>
            </div>

            {{-- Expiring Soon --}}
            <div class="lg:col-span-4 rounded-3xl bg-[#26e8cc] p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-teal-950"><i class="fa-regular fa-calendar-days mr-1"></i> Expiring Soon</h3>
                    <a href="{{ route('medicines.index') }}" class="text-xs text-teal-900">View All →</a>
                </div>

                <div class="space-y-3">
                    @forelse ($expiring as $m)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white/70 text-teal-700 flex items-center justify-center">
                                <i class="fa-solid fa-capsules"></i>
                            </div>
                            <div>
                                <p class="font-medium text-teal-950 leading-tight">{{ $m->name }}</p>
                                <span class="inline-block text-xs px-2 py-0.5 rounded-full bg-red-100 text-red-600">
                                    {{ $m->expiry_date->isPast() ? 'Expired:' : 'Exp:' }}
                                    {{ $m->expiry_date->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-teal-900">Walang malapit nang mag-expire. 👍</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Ibabang hilera --}}
        <div class="grid lg:grid-cols-12 gap-4">

            {{-- Recent Transactions --}}
            <div class="lg:col-span-7 rounded-3xl bg-[#0b9e87] p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-xl font-bold text-white">Recent Transactions</h3>
                    <a href="{{ route('sales.index') }}" class="text-xs text-white/80">View All →</a>
                </div>

                <div class="bg-[#d9fbf3] rounded-2xl p-3 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-teal-900">
                            <tr>
                                <th class="py-2 px-2">Date</th>
                                <th class="py-2 px-2">Transaction ID</th>
                                <th class="py-2 px-2">Type</th>
                                <th class="py-2 px-2">Amount</th>
                                <th class="py-2 px-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recent as $t)
                                <tr class="border-t border-teal-200">
                                    <td class="py-2 px-2">{{ $t->date->format('M d, Y') }}</td>
                                    <td class="py-2 px-2">
                                        <a href="{{ $t->url }}" class="text-teal-800 hover:underline">#{{ $t->code }}</a>
                                    </td>
                                    <td class="py-2 px-2">{{ $t->type }}</td>
                                    <td class="py-2 px-2">{{ $t->amount }}</td>
                                    <td class="py-2 px-2">
                                        <span class="text-xs px-2 py-0.5 rounded bg-green-200 text-green-800">Completed</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-3 px-2 text-gray-500">Wala pang transaksyon.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="lg:col-span-5 rounded-3xl bg-[#8be3d5] p-5">
                <h3 class="text-xl font-bold text-teal-950 mb-3"><i class="fa-solid fa-bolt mr-1"></i> Quick Actions</h3>

                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('medicines.create') }}"
                       class="rounded-2xl bg-white/60 hover:bg-white/90 p-4 text-center text-sm text-teal-950">
                        <i class="fa-solid fa-pills text-xl text-teal-700 block mb-1"></i> Add Medicine
                    </a>
                    <a href="{{ route('sales.create') }}"
                       class="rounded-2xl bg-white/60 hover:bg-white/90 p-4 text-center text-sm text-teal-950">
                        <i class="fa-solid fa-cart-shopping text-xl text-teal-700 block mb-1"></i> Process Sale
                    </a>
                    <a href="{{ route('suppliers.create') }}"
                       class="rounded-2xl bg-white/60 hover:bg-white/90 p-4 text-center text-sm text-teal-950">
                        <i class="fa-solid fa-truck text-xl text-teal-700 block mb-1"></i> Add Supplier
                    </a>
                    <a href="{{ route('stock-ins.create') }}"
                       class="rounded-2xl bg-white/60 hover:bg-white/90 p-4 text-center text-sm text-teal-950">
                        <i class="fa-solid fa-boxes-stacked text-xl text-teal-700 block mb-1"></i> Record Delivery
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const chartData = @json($chart);

        const salesChart = new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: chartData.month.labels,
                datasets: [{
                    data: chartData.month.data,
                    borderColor: '#0f766e',
                    backgroundColor: 'rgba(15, 118, 110, 0.18)',
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#0f766e',
                    pointRadius: 4,
                }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: v => '₱' + Number(v).toLocaleString() },
                    },
                },
            },
        });

        document.getElementById('range').addEventListener('change', (e) => {
            const d = chartData[e.target.value];
            salesChart.data.labels = d.labels;
            salesChart.data.datasets[0].data = d.data;
            salesChart.update();
        });

        new Chart(document.getElementById('stockChart'), {
            type: 'doughnut',
            data: {
                labels: ['In Stock', 'Low Stock', 'Out of Stock'],
                datasets: [{
                    data: @json([$inStock, $lowStockCount, $outOfStock]),
                    backgroundColor: ['#0f766e', '#f59e0b', '#ef4444'],
                    borderWidth: 0,
                }],
            },
            options: {
                cutout: '72%',
                plugins: { legend: { display: false } },
            },
        });
    </script>
</x-app-layout>