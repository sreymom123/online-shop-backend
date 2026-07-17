@extends('admin.layouts.app')

@section('content')
<div class="oh-page-header">
    <h1 class="oh-page-title">Dashboard</h1>
    <p class="oh-page-sub">Welcome back to your harvest command center.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.users.index') }}" class="oh-stat-card oh-stat-card--link">
            <div class="oh-stat-top">
                <div class="oh-stat-icon oh-stat-icon--users"><i class="bi bi-people"></i></div>
                <span class="oh-badge oh-badge-up">↑ 12%</span>
            </div>
            <div class="oh-stat-label">Total Users</div>
            <div class="oh-stat-num">{{ $totalUsers }}</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.products.index') }}" class="oh-stat-card oh-stat-card--link">
            <div class="oh-stat-top">
                <div class="oh-stat-icon oh-stat-icon--products"><i class="bi bi-box"></i></div>
                <span class="oh-badge oh-badge-inv">INVENTORY</span>
            </div>
            <div class="oh-stat-label">Total Products</div>
            <div class="oh-stat-num">{{ $totalProducts }}</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.orders.index') }}" class="oh-stat-card oh-stat-card--link">
            <div class="oh-stat-top">
                <div class="oh-stat-icon oh-stat-icon--orders"><i class="bi bi-cart"></i></div>
                <span class="oh-badge oh-badge-hi">↗ HIGH</span>
            </div>
            <div class="oh-stat-label">Total Orders</div>
            <div class="oh-stat-num">{{ $totalOrders }}</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <div class="oh-stat-card oh-stat-card--dark">
            <div class="oh-stat-top">
                <div class="oh-stat-icon oh-stat-icon--dark"><i class="bi bi-cash-stack"></i></div>
                <span class="oh-badge oh-badge-pend">PENDING</span>
            </div>
            <div class="oh-stat-label oh-stat-label--dark">Total Revenue</div>
            <div class="oh-stat-num oh-stat-num--dark">${{ number_format($totalRevenue, 2) }}</div>
        </div>
    </div>
</div>

<style>
.oh-page-header  { margin-bottom: 22px; }
.oh-page-title   { font-size: 26px; font-weight: 700; color: #1a2e1f; letter-spacing: -.5px; margin: 0 0 2px; }
.oh-page-sub     { font-size: 13px; color: #7a8c80; margin: 0; }

.oh-stat-card {
    display: block;
    background: #fff;
    border: 1px solid #e2e6de;
    border-radius: 14px;
    padding: 16px;
    height: 100%;
    text-decoration: none;
    color: inherit;
    transition: border-color .15s, box-shadow .15s;
}
.oh-stat-card--link:hover,
.oh-stat-card--link:active {
    border-color: #c0ddc8;
    box-shadow: 0 2px 10px rgba(30,58,43,.08);
}
.oh-stat-card--dark { background: #1e3a2b; border-color: #1e3a2b; }

.oh-stat-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 6px; }

.oh-stat-icon {
    width: 32px; height: 32px; border-radius: 8px;
    background: #f0f0e8;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; color: #7a8c80;
    flex-shrink: 0;
}
.oh-stat-icon--users    { background: #e4f5e8; color: #276b36; }
.oh-stat-icon--products { background: #e2eef8; color: #1e5278; }
.oh-stat-icon--orders   { background: #fef3e2; color: #8a5a10; }
.oh-stat-icon--dark     { background: rgba(255,255,255,.15); color: #fff; }

.oh-badge {
    font-size: 9.5px; font-weight: 600;
    border-radius: 99px; padding: 3px 8px;
    letter-spacing: .3px;
    white-space: nowrap;
}
.oh-badge-up   { background: #e4f5e8; color: #276b36; }
.oh-badge-inv  { background: #e2eef8; color: #1e5278; }
.oh-badge-hi   { background: #fef3e2; color: #8a5a10; }
.oh-badge-pend { background: rgba(255,255,255,.18); color: #fff; }

.oh-stat-label       { font-size: 11px; color: #7a8c80; margin-bottom: 4px; }
.oh-stat-label--dark { color: rgba(255,255,255,.7); }
.oh-stat-num         { font-size: 28px; font-weight: 700; color: #1a2e1f; letter-spacing: -1px; overflow-wrap: break-word; }
.oh-stat-num--dark   { color: #fff; }

/* ===== Responsive tweaks ===== */

/* Tablets and small laptops */
@media (max-width: 991px) {
    .oh-stat-num { font-size: 24px; }
}

/* Phones: keep 2-up grid but tighten it */
@media (max-width: 575px) {
    .oh-page-title { font-size: 21px; }
    .oh-page-sub   { font-size: 12px; }

    .row.g-3 {
        --bs-gutter-x: 10px;
        --bs-gutter-y: 10px;
    }

    .oh-stat-card {
        padding: 12px;
        border-radius: 12px;
    }

    .oh-stat-top { margin-bottom: 10px; }

    .oh-stat-icon {
        width: 28px; height: 28px;
        font-size: 13px;
    }

    .oh-badge {
        font-size: 8.5px;
        padding: 2px 6px;
    }

    .oh-stat-label { font-size: 10px; }
    .oh-stat-num   { font-size: 19px; letter-spacing: -0.5px; }
}

/* Very small phones: switch to single-column compact rows so long
   numbers (e.g. revenue) never wrap or get squeezed */
@media (max-width: 420px) {
    .row.g-3 > [class*="col-"] { width: 100%; flex: 0 0 100%; max-width: 100%; }

    .oh-stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 14px;
    }

    .oh-stat-top {
        margin-bottom: 0;
        flex-direction: row-reverse;
        gap: 10px;
    }

    .oh-stat-icon { width: 34px; height: 34px; font-size: 15px; }

    .oh-stat-label { margin-bottom: 2px; }
    .oh-stat-num   { font-size: 20px; }
}
</style>
@endsection