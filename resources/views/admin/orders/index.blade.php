@extends('admin.layouts.app')

@section('content')
<div class="mb-2">
    <h1 class="oh-page-title">Orders</h1>
    <p class="oh-page-sub">Manage your daily transaction logs and farm-to-table deliveries.</p>
</div>

<div class="oh-table-wrap">
    {{-- Desktop / tablet table --}}
    <div class="oh-table-scroll oh-desktop-only">
    <table class="oh-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td class="oh-td-muted">{{ $order->id }}</td>
                <td>
                    <div class="oh-customer-cell">
                        <div class="oh-customer-av">{{ strtoupper(substr($order->user->name, 0, 1)) }}</div>
                        <span class="oh-customer-name">{{ $order->user->name }}</span>
                    </div>
                </td>
                <td class="oh-price">${{ $order->total_amount }}</td>
                <td>
                    @if($order->status == 'pending')
                        <span class="oh-badge oh-badge-pending">● PENDING</span>
                    @elseif($order->status == 'processing')
                        <span class="oh-badge oh-badge-processing">● PROCESSING</span>
                    @elseif($order->status == 'completed')
                        <span class="oh-badge oh-badge-completed">● COMPLETED</span>
                    @else
                        <span class="oh-badge oh-badge-cancelled">● CANCELLED</span>
                    @endif
                </td>
                <td class="oh-td-muted">{{ $order->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="oh-btn-view">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    {{-- Mobile compact list: whole row is tappable --}}
    <div class="oh-mlist oh-mobile-only">
        @foreach($orders as $order)
        <a href="{{ route('admin.orders.show', $order) }}" class="oh-mcard oh-mcard-link">
            <div class="oh-customer-av">{{ strtoupper(substr($order->user->name, 0, 1)) }}</div>
            <div class="oh-mcard-main">
                <div class="oh-mcard-title">{{ $order->user->name }}</div>
                <div class="oh-mcard-meta">
                    {{ $order->created_at->format('d/m/Y') }}
                    @if($order->status == 'pending')
                        <span class="oh-badge oh-badge-pending oh-badge-sm">PENDING</span>
                    @elseif($order->status == 'processing')
                        <span class="oh-badge oh-badge-processing oh-badge-sm">PROCESSING</span>
                    @elseif($order->status == 'completed')
                        <span class="oh-badge oh-badge-completed oh-badge-sm">COMPLETED</span>
                    @else
                        <span class="oh-badge oh-badge-cancelled oh-badge-sm">CANCELLED</span>
                    @endif
                </div>
            </div>
            <div class="oh-mcard-side">
                <div class="oh-mcard-amount">${{ $order->total_amount }}</div>
                <div class="oh-mcard-chevron">›</div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="oh-table-footer">
        @if(method_exists($orders, 'firstItem'))
            <span class="oh-desktop-only">Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} orders</span>
            <span class="oh-mobile-only">{{ $orders->total() }} orders</span>
        @else
            <span>Showing {{ $orders->count() }} orders</span>
        @endif

        @if(method_exists($orders, 'lastPage') && $orders->lastPage() > 1)
        {{-- Desktop: full page-number row --}}
        <div class="oh-pagination oh-desktop-only">
            <a href="{{ $orders->previousPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ $orders->onFirstPage() ? 'disabled' : '' }}">‹</a>
            @for($i = 1; $i <= $orders->lastPage(); $i++)
                <a href="{{ $orders->url($i) }}"
                   class="oh-page-btn {{ $orders->currentPage() === $i ? 'active' : '' }}">{{ $i }}</a>
            @endfor
            <a href="{{ $orders->nextPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ !$orders->hasMorePages() ? 'disabled' : '' }}">›</a>
        </div>

        {{-- Mobile: compact prev / page X of Y / next --}}
        <div class="oh-pagination-compact oh-mobile-only">
            <a href="{{ $orders->previousPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ $orders->onFirstPage() ? 'disabled' : '' }}">‹ Prev</a>
            <span class="oh-page-current">Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>
            <a href="{{ $orders->nextPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ !$orders->hasMorePages() ? 'disabled' : '' }}">Next ›</a>
        </div>
        @endif
    </div>
</div>

<style>
.oh-page-title { font-size: 24px; font-weight: 700; color: #1a2e1f; letter-spacing: -.4px; margin: 0 0 2px; }
.oh-page-sub   { font-size: 12.5px; color: #7a8c80; margin: 0; }

.oh-table-wrap {
    background: #fff;
    border: 1px solid #e2e6de;
    border-radius: 14px;
    overflow: hidden;
    margin-top: 16px;
}
.oh-table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.oh-table { width: 100%; border-collapse: collapse; }
.oh-table thead tr { border-bottom: 1px solid #e2e6de; }
.oh-table thead th {
    padding: 11px 16px;
    font-size: 10.5px; font-weight: 600;
    letter-spacing: .8px; text-transform: uppercase;
    color: #7a8c80; background: #fff; text-align: left;
}
.oh-table tbody tr { border-bottom: 1px solid #f0f2ee; transition: background .12s; }
.oh-table tbody tr:last-child { border-bottom: none; }
.oh-table tbody tr:hover { background: #fafbf8; }
.oh-table tbody td { padding: 13px 16px; font-size: 13.5px; color: #1a2e1f; vertical-align: middle; }
.oh-td-muted { color: #7a8c80 !important; font-size: 13px !important; }

.oh-customer-cell { display: flex; align-items: center; gap: 9px; }
.oh-customer-av {
    width: 28px; height: 28px; border-radius: 50%;
    background: #e6f4ec; color: #1e5234;
    font-size: 11px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.oh-customer-name { font-weight: 600; color: #1a2e1f; }
.oh-price { font-weight: 600; color: #1a2e1f; }

.oh-badge {
    display: inline-flex; align-items: center;
    font-size: 10px; font-weight: 700;
    letter-spacing: .5px;
    padding: 4px 10px; border-radius: 99px;
}
.oh-badge-pending   { background: #fef9e6; color: #8a6a00; border: 1px solid #f0d060; }
.oh-badge-processing{ background: #e6f0fe; color: #1a4a8a; border: 1px solid #a0c0f0; }
.oh-badge-completed { background: #e6f4ec; color: #1e5234; border: 1px solid #a0d4b0; }
.oh-badge-cancelled { background: #fdf0f0; color: #8a2020; border: 1px solid #f5c0c0; }

.oh-btn-view {
    display: inline-flex; align-items: center;
    padding: 5px 14px; border-radius: 8px;
    background: #1e3a2b; color: #fff;
    border: 1px solid #1e3a2b;
    font-size: 12px; font-weight: 500;
    text-decoration: none; transition: background .15s;
}
.oh-btn-view:hover { background: #2d5a3d; color: #fff; }

.oh-table-footer {
    padding: 10px 16px;
    font-size: 11.5px; color: #7a8c80;
    border-top: 1px solid #f0f2ee;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.oh-pagination { display: flex; align-items: center; gap: 4px; }
.oh-page-btn {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 30px; height: 30px; padding: 0 8px; border-radius: 7px;
    font-size: 12.5px; font-weight: 500; color: #4a5e4f;
    background: transparent; border: 1px solid transparent;
    text-decoration: none; transition: background .12s, border-color .12s, color .12s;
    cursor: pointer;
}
.oh-page-btn:hover:not(.disabled):not(.active) { background: #f0f2ee; border-color: #d8ddd5; color: #1a2e1f; }
.oh-page-btn.active { background: #1e3a2b; color: #fff; border-color: #1e3a2b; cursor: default; }
.oh-page-btn.disabled { color: #c0ccc4; cursor: not-allowed; pointer-events: none; }
.oh-page-arrow { font-size: 16px; color: #7a8c80; }

/* ── Layout toggle ── */
.oh-mobile-only { display: none; }

/* ── Mobile compact list: one tappable row per order ── */
@media (max-width: 767px) {
    .oh-page-title { font-size: 20px; }
    .oh-page-sub   { font-size: 12px; }

    .oh-desktop-only { display: none; }
    .oh-mobile-only  { display: block; }

    .oh-mlist { padding: 8px; display: flex; flex-direction: column; gap: 8px; }

    .oh-mcard-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid #eceee9;
        border-radius: 12px;
        background: #fff;
        text-decoration: none;
        color: inherit;
    }
    .oh-mcard-link:active { background: #fafbf8; }

    .oh-mcard-main { min-width: 0; flex: 1; display: flex; flex-direction: column; gap: 4px; }
    .oh-mcard-title {
        font-size: 13.5px; font-weight: 600; color: #1a2e1f;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .oh-mcard-meta {
        display: flex; align-items: center; gap: 6px;
        font-size: 11px; color: #7a8c80; white-space: nowrap;
    }
    .oh-badge-sm { padding: 2px 8px; font-size: 9px; }

    .oh-mcard-side { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }
    .oh-mcard-amount { font-size: 13.5px; font-weight: 700; color: #1a2e1f; }
    .oh-mcard-chevron { color: #b0bcb4; font-size: 16px; }

    .oh-table-footer { flex-direction: column; align-items: stretch; text-align: center; }
    .oh-pagination-compact { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .oh-page-current { font-size: 12px; color: #4a5e4f; font-weight: 600; }
}
</style>
@endsection