<x-app-layout>
    <div class="py-8 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

            <div class="mb-8 text-center">
                <h1 class="text-6xl font-bold text-gray-900 mb-2">Welcome, {{ Auth::user()->name }}!</h1>
                <p class="text-slate-600 text-lg">{{ date('F d, Y') }}</p>
            </div>

            {{-- CSS Grid Layout --}}
            <div style="
                display: grid;
                grid-template-columns: repeat(12, 1fr);
                grid-template-rows: auto auto auto auto;
                gap: 1.5rem;
            ">

                {{-- Row 1: Stat Cards (span 3 each) --}}
                <div style="grid-column: span 3;">
                    <div class="bg-gradient-to-br from-violet-600 to-purple-700 rounded-2xl p-5 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all h-full">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-white/20 backdrop-blur rounded-xl p-3">
                                <i class="fas fa-boxes text-black text-xl"></i>
                            </div>
                            <span class="text-black/70 text-sm">Inventory</span>
                        </div>
                        <h3 class="text-3xl font-bold text-black">{{ number_format(\App\Models\Rice::sum('stock') ?? 0) }}</h3>
                        <p class="text-black/60 text-sm mt-1">Total Stock (kg)</p>
                    </div>
                </div>

                <div style="grid-column: span 3;">
                    <div class="bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl p-5 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all h-full">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-white/20 backdrop-blur rounded-xl p-3">
                                <i class="fas fa-shopping-cart text-black text-xl"></i>
                            </div>
                            <span class="text-black/70 text-sm">Orders</span>
                        </div>
                        <h3 class="text-3xl font-bold text-black">{{ \App\Models\Order::count() }}</h3>
                        <p class="text-black/60 text-sm mt-1">All Orders</p>
                    </div>
                </div>

                <div style="grid-column: span 3;">
                    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-5 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all h-full">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-white/20 backdrop-blur rounded-xl p-3">
                                <i class="fas fa-peso-sign text-black text-xl"></i>
                            </div>
                            <span class="text-black/70 text-sm">Revenue</span>
                        </div>
                        <h3 class="text-3xl font-bold text-black">₱{{ number_format(\App\Models\Payment::sum('amount'), 0) }}</h3>
                        <p class="text-black/60 text-sm mt-1">Total Earned</p>
                    </div>
                </div>

                <div style="grid-column: span 3;">
                    <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-5 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all h-full">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-white/20 backdrop-blur rounded-xl p-3">
                                <i class="fas fa-hourglass-half text-black text-xl"></i>
                            </div>
                            <span class="text-black/70 text-sm">Pending</span>
                        </div>
                        <h3 class="text-3xl font-bold text-black">{{ \App\Models\Order::where('status', 'pending')->count() }}</h3>
                        <p class="text-black/60 text-sm mt-1">Awaiting Process</p>
                    </div>
                </div>

                {{-- Row 2: Order Status Bars (span 4 each) --}}
                <div style="grid-column: span 4;">
                    <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl p-5 shadow-xl hover:shadow-2xl transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="bg-white/20 backdrop-blur rounded-xl p-3">
                                <i class="fas fa-clock text-black text-lg"></i>
                            </div>
                            <h3 class="text-lg font-bold text-black">Pending</h3>
                        </div>
                        <div class="text-4xl font-bold text-black mb-2">{{ \App\Models\Order::where('status', 'pending')->count() }}</div>
                        <div class="w-full bg-white/20 rounded-full h-2">
                            <div class="bg-black h-2 rounded-full" style="width: {{ \App\Models\Order::count() > 0 ? round((\App\Models\Order::where('status', 'pending')->count() / \App\Models\Order::count()) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>

                <div style="grid-column: span 4;">
                    <div class="bg-gradient-to-br from-green-400 to-emerald-500 rounded-2xl p-5 shadow-xl hover:shadow-2xl transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="bg-white/20 backdrop-blur rounded-xl p-3">
                                <i class="fas fa-check-circle text-black text-lg"></i>
                            </div>
                            <h3 class="text-lg font-bold text-black">Completed</h3>
                        </div>
                        <div class="text-4xl font-bold text-black mb-2">{{ \App\Models\Order::where('status', 'completed')->count() }}</div>
                        <div class="w-full bg-white/20 rounded-full h-2">
                            <div class="bg-black h-2 rounded-full" style="width: {{ \App\Models\Order::count() > 0 ? round((\App\Models\Order::where('status', 'completed')->count() / \App\Models\Order::count()) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>

                <div style="grid-column: span 4;">
                    <div class="bg-gradient-to-br from-red-400 to-rose-500 rounded-2xl p-5 shadow-xl hover:shadow-2xl transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="bg-white/20 backdrop-blur rounded-xl p-3">
                                <i class="fas fa-times-circle text-black text-lg"></i>
                            </div>
                            <h3 class="text-lg font-bold text-black">Cancelled</h3>
                        </div>
                        <div class="text-4xl font-bold text-black mb-2">{{ \App\Models\Order::where('status', 'cancelled')->count() }}</div>
                        <div class="w-full bg-white/20 rounded-full h-2">
                            <div class="bg-black h-2 rounded-full" style="width: {{ \App\Models\Order::count() > 0 ? round((\App\Models\Order::where('status', 'cancelled')->count() / \App\Models\Order::count()) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>

                {{-- Row 3: Metric Circles (span 3 each) --}}
                <div style="grid-column: span 3;">
                    <div class="bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl p-5 shadow-xl hover:shadow-2xl transition-all text-center h-full flex flex-col justify-center">
                        <div class="bg-white/20 backdrop-blur w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-users text-black text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-black">{{ \App\Models\Order::distinct('user_id')->count() }}</h3>
                        <p class="text-black/70 text-sm mt-1">Customers</p>
                    </div>
                </div>

                <div style="grid-column: span 3;">
                    <div class="bg-gradient-to-br from-fuchsia-500 to-pink-600 rounded-2xl p-5 shadow-xl hover:shadow-2xl transition-all text-center h-full flex flex-col justify-center">
                        <div class="bg-white/20 backdrop-blur w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-seedling text-black text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-black">{{ \App\Models\Rice::count() }}</h3>
                        <p class="text-black/70 text-sm mt-1">Products</p>
                    </div>
                </div>

                <div style="grid-column: span 3;">
                    <div class="bg-gradient-to-br from-rose-500 to-red-600 rounded-2xl p-5 shadow-xl hover:shadow-2xl transition-all text-center h-full flex flex-col justify-center">
                        <div class="bg-white/20 backdrop-blur w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-receipt text-black text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-black">{{ \App\Models\Payment::count() }}</h3>
                        <p class="text-black/70 text-sm mt-1">Transactions</p>
                    </div>
                </div>

                <div style="grid-column: span 3;">
                    <div class="bg-gradient-to-br from-teal-500 to-cyan-600 rounded-2xl p-5 shadow-xl hover:shadow-2xl transition-all text-center h-full flex flex-col justify-center">
                        <div class="bg-white/20 backdrop-blur w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-chart-line text-black text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-black">
                            @if(\App\Models\Order::count() > 0)
                                {{ round((\App\Models\Order::where('status', 'completed')->count() / \App\Models\Order::count()) * 100) }}%
                            @else
                                0%
                            @endif
                        </h3>
                        <p class="text-black/70 text-sm mt-1">Success Rate</p>
                    </div>
                </div>

                {{-- Row 4: Bottom Panels (span 6 each) --}}
                <div style="grid-column: span 6;">
                    <div class="bg-gradient-to-br from-amber-500 via-orange-500 to-red-500 rounded-2xl p-6 shadow-xl h-full">
                        <h2 class="text-xl font-bold text-black mb-5 flex items-center gap-2">
                            <i class="fas fa-trophy"></i> Top 5 Rice Products
                        </h2>
                        <div style="display: grid; grid-template-columns: 1fr; gap: 0.75rem;">
                            @forelse(\App\Models\Rice::orderBy('stock', 'desc')->take(5)->get() as $rice)
                                <div class="bg-white/95 backdrop-blur rounded-xl p-3 shadow-sm">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="bg-amber-500 w-10 h-10 rounded-full flex items-center justify-center">
                                                <i class="fas fa-bowl-rice text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">{{ $rice->name }}</h4>
                                                <p class="text-xs text-gray-500">₱{{ number_format($rice->price, 2) }}/kg</p>
                                            </div>
                                        </div>
                                        <span class="font-bold text-amber-600 bg-amber-100 px-3 py-1 rounded-full text-sm">{{ number_format($rice->stock) }} kg</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6 text-black">
                                    <i class="fas fa-box-open text-3xl mb-2"></i>
                                    <p>No products yet</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div style="grid-column: span 6;">
                    <div class="bg-gradient-to-br from-slate-700 via-slate-800 to-slate-900 rounded-2xl p-6 shadow-xl h-full">
                        <h2 class="text-xl font-bold text-black mb-5 flex items-center gap-2">
                            <i class="fas fa-chart-pie"></i> Summary Metrics
                        </h2>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl p-4 text-center shadow-lg">
                                <p class="text-black/80 text-sm font-medium">Avg Order Value</p>
                                <p class="text-2xl font-bold text-black mt-1">
                                    @if(\App\Models\Order::count() > 0)
                                        ₱{{ number_format(\App\Models\Payment::sum('amount') / \App\Models\Order::count(), 0) }}
                                    @else
                                        ₱0
                                    @endif
                                </p>
                            </div>
                            <div class="bg-gradient-to-br from-violet-500 to-purple-600 rounded-xl p-4 text-center shadow-lg">
                                <p class="text-black/80 text-sm font-medium">Stock Value</p>
                                <p class="text-2xl font-bold text-black mt-1">₱{{ number_format(\App\Models\Rice::sum(\DB::raw('price * stock')), 0) }}</p>
                            </div>
                            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl p-4 text-center shadow-lg">
                                <p class="text-black/80 text-sm font-medium">Active Products</p>
                                <p class="text-2xl font-bold text-black mt-1">{{ \App\Models\Rice::where('stock', '>', 0)->count() }}</p>
                            </div>
                            <div class="bg-gradient-to-br from-orange-500 to-red-600 rounded-xl p-4 text-center shadow-lg">
                                <p class="text-black/80 text-sm font-medium">Out of Stock</p>
                                <p class="text-2xl font-bold text-black mt-1">{{ \App\Models\Rice::where('stock', 0)->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>