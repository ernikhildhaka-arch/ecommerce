@extends('admin.layouts.app')
@section('title', 'Dashboard — Abhinandan Admin')

@section('content')

{{-- PAGE HEADER --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
    <div>
        <h1 style="font-family:var(--font-serif);font-size:26px;font-weight:600;color:var(--text-main);">Dashboard</h1>
        <p style="font-size:13px;color:var(--text-muted);margin-top:3px;">Home / Overview</p>
    </div>
    <a href="#" onclick="window.print()" class="btn btn-primary">
        <i class="ti ti-download"></i> Export Report
    </a>
</div>

{{-- 8 KPI CARDS --}}
<div class="grid-cards" style="grid-template-columns:repeat(4,1fr);margin-bottom:28px;">

    <div class="card" style="border-top:3px solid #1e4d2b;">
        <h3>Total Revenue</h3>
        <p>₹{{ number_format($totalSales, 2) }}</p>
        <div style="font-size:12px;color:var(--color-success);margin-top:6px;display:flex;align-items:center;gap:4px;">
            <i class="ti ti-trending-up"></i> All time sales
        </div>
        <i class="ti ti-coin" style="position:absolute;right:16px;top:16px;font-size:26px;opacity:.08;"></i>
    </div>

    <div class="card" style="border-top:3px solid #d4af37;">
        <h3>Today's Revenue</h3>
        <p>₹{{ number_format($todaySales, 2) }}</p>
        <div style="font-size:12px;color:var(--color-success);margin-top:6px;display:flex;align-items:center;gap:4px;">
            <i class="ti ti-calendar"></i> Today only
        </div>
        <i class="ti ti-calendar" style="position:absolute;right:16px;top:16px;font-size:26px;opacity:.08;"></i>
    </div>

    <div class="card" style="border-top:3px solid #3b82f6;">
        <h3>Total Orders</h3>
        <p>{{ $totalOrders }}</p>
        <div style="font-size:12px;color:var(--text-muted);margin-top:6px;display:flex;align-items:center;gap:4px;">
            <i class="ti ti-shopping-bag"></i> All orders
        </div>
        <i class="ti ti-shopping-bag" style="position:absolute;right:16px;top:16px;font-size:26px;opacity:.08;"></i>
    </div>

    <div class="card" style="border-top:3px solid #ef4444;">
        <h3>Pending Orders</h3>
        <p style="color:#ef4444;">{{ $pendingOrders }}</p>
        <div style="font-size:12px;color:#ef4444;margin-top:6px;display:flex;align-items:center;gap:4px;">
            <i class="ti ti-alert-circle"></i> Needs attention
        </div>
        <i class="ti ti-clock" style="position:absolute;right:16px;top:16px;font-size:26px;opacity:.08;"></i>
    </div>

    <div class="card" style="border-top:3px solid #10b981;">
        <h3>Completed Orders</h3>
        <p style="color:#10b981;">{{ $completedOrders }}</p>
        <div style="font-size:12px;color:var(--color-success);margin-top:6px;display:flex;align-items:center;gap:4px;">
            <i class="ti ti-circle-check"></i> Delivered
        </div>
        <i class="ti ti-circle-check" style="position:absolute;right:16px;top:16px;font-size:26px;opacity:.08;"></i>
    </div>

    <div class="card" style="border-top:3px solid #8b5cf6;">
        <h3>Total Customers</h3>
        <p>{{ $totalCustomers }}</p>
        <div style="font-size:12px;color:var(--text-muted);margin-top:6px;display:flex;align-items:center;gap:4px;">
            <i class="ti ti-users"></i> Registered users
        </div>
        <i class="ti ti-users" style="position:absolute;right:16px;top:16px;font-size:26px;opacity:.08;"></i>
    </div>

    <div class="card" style="border-top:3px solid #ec4899;">
        <h3>Total Products</h3>
        <p>{{ $totalProducts }}</p>
        <div style="font-size:12px;color:var(--text-muted);margin-top:6px;display:flex;align-items:center;gap:4px;">
            <i class="ti ti-package"></i> In catalog
        </div>
        <i class="ti ti-package" style="position:absolute;right:16px;top:16px;font-size:26px;opacity:.08;"></i>
    </div>

    <div class="card" style="border-top:3px solid #f59e0b;">
        <h3>Low Stock Items</h3>
        <p style="color:#f59e0b;">{{ $lowStockCount }}</p>
        <div style="font-size:12px;color:#f59e0b;margin-top:6px;display:flex;align-items:center;gap:4px;">
            <i class="ti ti-alert-triangle"></i> Restock needed
        </div>
        <i class="ti ti-alert-triangle" style="position:absolute;right:16px;top:16px;font-size:26px;opacity:.08;"></i>
    </div>

</div>

{{-- 3 CHARTS --}}
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-bottom:28px;">

    <div class="panel" style="margin-bottom:0;">
        <div class="panel-header">
            <h3><i class="ti ti-chart-line" style="color:var(--color-primary);margin-right:8px;"></i>Daily Sales</h3>
            <span style="font-size:12px;color:var(--text-muted);">Last 7 days</span>
        </div>
        <div style="position:relative;height:180px;">
            <canvas id="chartDaily"></canvas>
        </div>
    </div>

    <div class="panel" style="margin-bottom:0;">
        <div class="panel-header">
            <h3><i class="ti ti-chart-bar" style="color:#3b82f6;margin-right:8px;"></i>Weekly Orders</h3>
            <span style="font-size:12px;color:var(--text-muted);">This month</span>
        </div>
        <div style="position:relative;height:180px;">
            <canvas id="chartWeekly"></canvas>
        </div>
    </div>

    <div class="panel" style="margin-bottom:0;">
        <div class="panel-header">
            <h3><i class="ti ti-chart-area" style="color:#d4af37;margin-right:8px;"></i>Monthly Revenue</h3>
            <span style="font-size:12px;color:var(--text-muted);">This year</span>
        </div>
        <div style="position:relative;height:180px;">
            <canvas id="chartMonthly"></canvas>
        </div>
    </div>

</div>

{{-- RECENT ORDERS + LOW STOCK --}}
<div class="grid-2" style="margin-bottom:28px;">

    {{-- RECENT ORDERS --}}
    <div class="panel" style="margin-bottom:0;">
        <div class="panel-header">
            <h3><i class="ti ti-shopping-cart" style="color:var(--color-primary);margin-right:8px;"></i>Recent Orders</h3>
            <a href="{{ route('admin.orders.index') }}" style="font-size:13px;color:var(--color-primary);font-weight:500;">View all →</a>
        </div>

        @if($recentOrders->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           style="font-weight:600;color:var(--color-primary);">
                            #{{ $order->order_number ?? $order->id }}
                        </a>
                    </td>
                    <td>{{ $order->user->name ?? 'Guest' }}</td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        @php
                            $statusClass = match($order->status  ?? '') {
                                'delivered' => 'badge-success',
                                'shipped'   => 'badge-info',
                                'pending'   => 'badge-warning',
                                'cancelled' => 'badge-danger',
                                default     => 'badge-warning'
                            };
                        @endphp
                        <span class="badge {{ $statusClass }}">
                            {{ ucfirst($order->status ?? 'Pending') }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px;">
                        {{ $order->created_at->format('d M') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           style="font-size:13px;color:var(--color-primary);font-weight:500;display:flex;align-items:center;gap:4px;">
                            <i class="ti ti-eye"></i> View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <p style="color:var(--text-muted);font-size:14px;margin-top:15px;">No recent orders found.</p>
        @endif
    </div>

    {{-- LOW STOCK + RECENT CUSTOMERS --}}
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- LOW STOCK ALERTS --}}
        <div class="panel" style="margin-bottom:0;">
            <div class="panel-header">
                <h3><i class="ti ti-alert-triangle" style="color:#f59e0b;margin-right:8px;"></i>Low Stock Alerts</h3>
                <a href="{{ route('admin.products.index') }}" style="font-size:13px;color:var(--color-primary);font-weight:500;">Manage →</a>
            </div>

            @if($lowStockProducts->count() > 0)
                @foreach($lowStockProducts as $product)
                <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border-color);">
                    <div style="width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;
                        background:{{ $product->stock == 0 ? 'rgba(239,68,68,0.1)' : 'rgba(245,158,11,0.1)' }};
                        color:{{ $product->stock == 0 ? '#ef4444' : '#f59e0b' }};">
                        <i class="ti ti-{{ $product->stock == 0 ? 'x' : 'arrow-down' }}"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ $product->name }}
                        </div>
                        <div style="font-size:11px;color:var(--text-muted);">
                            {{ $product->stock == 0 ? 'Out of stock' : $product->stock.' units left' }}
                        </div>
                    </div>
                    <a href="{{ route('admin.products.edit', $product->id) }}"
                       style="font-size:11px;color:var(--color-primary);font-weight:600;white-space:nowrap;">
                        + Restock
                    </a>
                </div>
                @endforeach
            @else
                <p style="color:var(--text-muted);font-size:13px;margin-top:10px;">
                    <i class="ti ti-circle-check" style="color:#10b981;"></i> All products well stocked!
                </p>
            @endif
        </div>

        {{-- RECENT CUSTOMERS --}}
        <div class="panel" style="margin-bottom:0;">
            <div class="panel-header">
                <h3><i class="ti ti-users" style="color:#8b5cf6;margin-right:8px;"></i>Recent Customers</h3>
                <a href="{{ route('admin.customers.index') }}" style="font-size:13px;color:var(--color-primary);font-weight:500;">View all →</a>
            </div>

            @foreach($recentCustomers as $customer)
            <div style="display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid var(--border-color);">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--color-primary);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:#fff;flex-shrink:0;">
                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:500;">{{ $customer->name }}</div>
                    <div style="font-size:11px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $customer->email }}</div>
                </div>
                <div style="font-size:11px;color:var(--text-muted);white-space:nowrap;">
                    {{ $customer->created_at->diffForHumans() }}
                </div>
            </div>
            @endforeach

            @if($recentCustomers->isEmpty())
                <p style="color:var(--text-muted);font-size:13px;margin-top:10px;">No customers yet.</p>
            @endif
        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
    const tickColor = isDark ? '#94a398' : '#6b7a70';

    const commonOptions = (yPrefix = '₹') => ({
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { color: tickColor, font: { size: 10 } } },
            y: { grid: { color: gridColor }, ticks: { color: tickColor, font: { size: 10 },
                callback: v => yPrefix + (v >= 1000 ? (v/1000).toFixed(1)+'k' : v) } }
        }
    });

    // DAILY SALES CHART
    const dailyRaw = @json($dailySales);
    const dailyLabels = Object.keys(dailyRaw).map(d => {
        const date = new Date(d);
        return date.toLocaleDateString('en-IN', { weekday: 'short' });
    });
    const dailyData = Object.values(dailyRaw);

    new Chart(document.getElementById('chartDaily'), {
        type: 'line',
        data: {
            labels: dailyLabels.length ? dailyLabels : ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
            datasets: [{
                data: dailyData.length ? dailyData : [0,0,0,0,0,0,0],
                borderColor: '#1e4d2b',
                backgroundColor: 'rgba(30,77,43,0.08)',
                borderWidth: 2, fill: true, tension: 0.4,
                pointBackgroundColor: '#d4af37', pointRadius: 4
            }]
        },
        options: commonOptions()
    });

    // WEEKLY CHART
    const weeklyRaw = @json($weeklySales);
    const weeklyData = Object.values(weeklyRaw);

    new Chart(document.getElementById('chartWeekly'), {
        type: 'bar',
        data: {
            labels: weeklyData.length ? Object.keys(weeklyRaw).map((w,i) => 'Week '+(i+1)) : ['W1','W2','W3','W4'],
            datasets: [{
                data: weeklyData.length ? weeklyData : [0,0,0,0],
                backgroundColor: 'rgba(59,130,246,0.7)',
                borderRadius: 6
            }]
        },
        options: commonOptions()
    });

    // MONTHLY CHART
    const monthlyRaw = @json($monthlySales);
    const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const monthlyLabels = Object.keys(monthlyRaw).map(m => monthNames[m-1]);
    const monthlyData = Object.values(monthlyRaw);

    new Chart(document.getElementById('chartMonthly'), {
        type: 'line',
        data: {
            labels: monthlyLabels.length ? monthlyLabels : monthNames,
            datasets: [{
                data: monthlyData.length ? monthlyData : new Array(12).fill(0),
                borderColor: '#d4af37',
                backgroundColor: 'rgba(212,175,55,0.08)',
                borderWidth: 2, fill: true, tension: 0.4,
                pointBackgroundColor: '#1e4d2b', pointRadius: 4
            }]
        },
        options: commonOptions()
    });

});
</script>
@endpush

@endsection