@extends('admin.layouts.app')

@section('content')
<div class="oh-page-head">
    <div>
        <h1 class="oh-page-title">Users</h1>
        <p class="oh-page-sub">View and manage registered customers and staff.</p>
    </div>
</div>

<div class="oh-table-wrap">
    {{-- Desktop / tablet table --}}
    <div class="oh-table-scroll oh-desktop-only">
        <table class="oh-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Email Address</th>
                    <th>Orders</th>
                    <th>Joined Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="oh-td-muted">#{{ $user->id }}</td>
                    <td>
                        <div class="oh-user-cell">
                            <div class="oh-user-av oh-av-{{ ($loop->index % 6) + 1 }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="oh-user-name">{{ $user->name }}</div>
                                @if($user->is_staff ?? false)
                                    <span class="oh-staff-badge">STAFF</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="oh-td-muted">{{ $user->email }}</td>
                    <td>
                        <span class="oh-orders-badge">
                            {{ $user->orders_count }} {{ Str::plural('Order', $user->orders_count) }}
                        </span>
                    </td>
                    <td class="oh-td-muted">{{ $user->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile compact list --}}
    <div class="oh-mlist oh-mobile-only">
        @foreach($users as $user)
        <div class="oh-mcard">
            <div class="oh-user-av oh-av-{{ ($loop->index % 6) + 1 }}">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="oh-mcard-main">
                <div class="oh-mcard-title-row">
                    <div class="oh-mcard-title">{{ $user->name }}</div>
                    @if($user->is_staff ?? false)
                        <span class="oh-staff-badge">STAFF</span>
                    @endif
                </div>
                <div class="oh-mcard-meta">{{ $user->email }}</div>
            </div>
            <div class="oh-mcard-side">
                <span class="oh-orders-badge oh-orders-badge-sm">
                    {{ $user->orders_count }} {{ Str::plural('Order', $user->orders_count) }}
                </span>
                <div class="oh-mcard-date">{{ $user->created_at->format('d/m/Y') }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Footer + Pagination --}}
    <div class="oh-table-footer">
        @if(method_exists($users, 'firstItem'))
            <span class="oh-desktop-only">Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} users</span>
            <span class="oh-mobile-only">{{ $users->total() }} users</span>
        @else
            <span>Showing {{ $users->count() }} users</span>
        @endif

        @if(method_exists($users, 'lastPage') && $users->lastPage() > 1)
        {{-- Desktop: full page-number row --}}
        <div class="oh-pagination oh-desktop-only">
            <a href="{{ $users->previousPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ $users->onFirstPage() ? 'disabled' : '' }}">‹</a>
            @for($i = 1; $i <= $users->lastPage(); $i++)
                <a href="{{ $users->url($i) }}"
                   class="oh-page-btn {{ $users->currentPage() === $i ? 'active' : '' }}">{{ $i }}</a>
            @endfor
            <a href="{{ $users->nextPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ !$users->hasMorePages() ? 'disabled' : '' }}">›</a>
        </div>

        {{-- Mobile: compact prev / page X of Y / next --}}
        <div class="oh-pagination-compact oh-mobile-only">
            <a href="{{ $users->previousPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ $users->onFirstPage() ? 'disabled' : '' }}">‹ Prev</a>
            <span class="oh-page-current">Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
            <a href="{{ $users->nextPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ !$users->hasMorePages() ? 'disabled' : '' }}">Next ›</a>
        </div>
        @endif
    </div>
</div>

<style>
.oh-page-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}
.oh-page-title { font-size: 24px; font-weight: 700; color: #1a2e1f; letter-spacing: -.4px; margin: 0 0 2px; }
.oh-page-sub   { font-size: 12.5px; color: #7a8c80; margin: 0; }

.oh-table-wrap {
    background: #fff;
    border: 1px solid #e2e6de;
    border-radius: 14px;
    overflow: hidden;
    margin-top: 16px;
}

.oh-table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; position: relative; }
.oh-table { width: 100%; border-collapse: collapse; min-width: 680px; }
.oh-table thead tr { border-bottom: 1px solid #e2e6de; }
.oh-table thead th {
    padding: 11px 16px;
    font-size: 10.5px; font-weight: 600;
    letter-spacing: .8px; text-transform: uppercase;
    color: #7a8c80; background: #fff;
    text-align: left;
    white-space: nowrap;
}
.oh-table tbody tr { border-bottom: 1px solid #f0f2ee; transition: background .12s; }
.oh-table tbody tr:last-child { border-bottom: none; }
.oh-table tbody tr:hover { background: #fafbf8; }
.oh-table tbody td { padding: 13px 16px; font-size: 13.5px; color: #1a2e1f; vertical-align: middle; }
.oh-td-muted { color: #7a8c80 !important; font-size: 13px !important; }

.oh-user-cell { display: flex; align-items: center; gap: 10px; }
.oh-user-name { font-weight: 600; color: #1a2e1f; font-size: 13.5px; }

.oh-user-av {
    width: 32px; height: 32px; border-radius: 50%;
    font-size: 12px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.oh-av-1 { background: #f9e3e9; color: #9b3f57; }
.oh-av-2 { background: #e1f3e7; color: #1e6b3f; }
.oh-av-3 { background: #e2eef8; color: #1e5278; }
.oh-av-4 { background: #f5efdb; color: #8a6a1c; }
.oh-av-5 { background: #ece2f8; color: #5a3f8a; }
.oh-av-6 { background: #dff3f0; color: #1f7a6c; }

.oh-staff-badge {
    display: inline-block;
    margin-top: 3px;
    font-size: 9.5px; font-weight: 700; letter-spacing: .4px;
    color: #7a8c80; background: #f0f2ee;
    border: 1px solid #e2e6de;
    padding: 2px 7px; border-radius: 5px;
    text-transform: uppercase;
}

.oh-orders-badge {
    display: inline-flex; align-items: center;
    background: #f0f2ee; color: #4a5e4f;
    font-size: 11.5px; font-weight: 500;
    padding: 4px 11px; border-radius: 99px;
    white-space: nowrap;
}

.oh-table-footer {
    padding: 10px 16px;
    font-size: 11.5px; color: #7a8c80;
    border-top: 1px solid #f0f2ee;
    background: #fff;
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

/* ── Mobile compact list ── */
@media (max-width: 767px) {
    .oh-page-title { font-size: 20px; }
    .oh-page-sub   { font-size: 12px; }

    .oh-desktop-only { display: none; }
    .oh-mobile-only  { display: block; }

    .oh-mlist { padding: 8px; display: flex; flex-direction: column; gap: 8px; }

    .oh-mcard {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid #eceee9;
        border-radius: 12px;
        background: #fff;
    }

    .oh-mcard-main { min-width: 0; flex: 1; display: flex; flex-direction: column; gap: 3px; }
    .oh-mcard-title-row { display: flex; align-items: center; gap: 6px; }
    .oh-mcard-title {
        font-size: 13.5px; font-weight: 600; color: #1a2e1f;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .oh-staff-badge { margin-top: 0; }
    .oh-mcard-meta {
        font-size: 11px; color: #7a8c80;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }

    .oh-mcard-side { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; flex-shrink: 0; }
    .oh-orders-badge-sm { font-size: 10px; padding: 3px 9px; }
    .oh-mcard-date { font-size: 10.5px; color: #7a8c80; white-space: nowrap; }

    .oh-table-footer { flex-direction: column; align-items: stretch; text-align: center; }
    .oh-pagination-compact { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .oh-page-current { font-size: 12px; color: #4a5e4f; font-weight: 600; }
}
</style>
@endsection