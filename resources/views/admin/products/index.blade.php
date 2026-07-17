@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
    <div>
        <h1 class="oh-page-title">Products</h1>
        <p class="oh-page-sub">Manage your organic harvest listings and stock levels.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="oh-btn-primary">
        + Add Product
    </a>
</div>

<div class="oh-table-wrap">
    {{-- Desktop / tablet table --}}
    <div class="oh-table-scroll oh-desktop-only">
    <table class="oh-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td class="oh-td-muted">{{ $product->id }}</td>
                <td>
                    <div class="oh-product-cell">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="oh-product-img" width="40" height="40"
                                 style="object-fit:cover">
                        @else
                            <div class="oh-product-img oh-product-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif
                        <div>
                            <div class="oh-product-name">{{ $product->name }}</div>
                            <div class="oh-product-tag">Organic</div>
                        </div>
                    </div>
                </td>
                <td><span class="oh-slug">{{ $product->category->name }}</span></td>
                <td class="oh-price">${{ $product->price }}</td>
                <td class="oh-td-muted"><span class="oh-stock-dot">●</span> {{ $product->stock }}</td>
                <td>
                    <div class="oh-action-group">
                        <a href="{{ route('admin.products.edit', $product) }}" class="oh-btn-edit">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}"
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="oh-btn-delete"
                                    onclick="return confirm('ចង់លប់មែនទេ?')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    {{-- Mobile compact list --}}
    <div class="oh-mlist oh-mobile-only">
        @foreach($products as $product)
        <div class="oh-mcard">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="oh-product-img" width="40" height="40" style="object-fit:cover">
            @else
                <div class="oh-product-img oh-product-placeholder"><i class="bi bi-image"></i></div>
            @endif
            <div class="oh-mcard-main">
                <div class="oh-mcard-title">{{ $product->name }}</div>
                <span class="oh-slug oh-slug-sm">{{ $product->category->name }}</span>
            </div>
            <div class="oh-mcard-side">
                <div class="oh-mcard-amount">${{ $product->price }}</div>
                <div class="oh-mcard-meta"><span class="oh-stock-dot">●</span> {{ $product->stock }}</div>
            </div>
            <div class="oh-mcard-actions">
                <a href="{{ route('admin.products.edit', $product) }}" class="oh-micon" aria-label="Edit">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="oh-micon oh-micon-delete" aria-label="Delete"
                            onclick="return confirm('ចង់លប់មែនទេ?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination Footer --}}
    <div class="oh-table-footer">
        <span class="oh-desktop-only">Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} products</span>
        <span class="oh-mobile-only">{{ $products->total() }} products</span>

        @if($products->lastPage() > 1)
        {{-- Desktop: full page-number row --}}
        <div class="oh-pagination oh-desktop-only">
            <a href="{{ $products->previousPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ $products->onFirstPage() ? 'disabled' : '' }}">‹</a>
            @for($i = 1; $i <= $products->lastPage(); $i++)
                <a href="{{ $products->url($i) }}"
                   class="oh-page-btn {{ $products->currentPage() === $i ? 'active' : '' }}">{{ $i }}</a>
            @endfor
            <a href="{{ $products->nextPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ !$products->hasMorePages() ? 'disabled' : '' }}">›</a>
        </div>

        {{-- Mobile: compact prev / page X of Y / next --}}
        <div class="oh-pagination-compact oh-mobile-only">
            <a href="{{ $products->previousPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ $products->onFirstPage() ? 'disabled' : '' }}">‹ Prev</a>
            <span class="oh-page-current">Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>
            <a href="{{ $products->nextPageUrl() ?? '#' }}"
               class="oh-page-btn oh-page-arrow {{ !$products->hasMorePages() ? 'disabled' : '' }}">Next ›</a>
        </div>
        @endif
    </div>
</div>

<style>
.oh-page-title { font-size: 24px; font-weight: 700; color: #1a2e1f; letter-spacing: -.4px; margin: 0 0 2px; }
.oh-page-sub   { font-size: 12.5px; color: #7a8c80; margin: 0; }

.oh-btn-primary {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 18px; border-radius: 99px;
    background: #1e3a2b; color: #fff;
    font-size: 13px; font-weight: 600;
    text-decoration: none; border: none; cursor: pointer;
    transition: background .15s;
}
.oh-btn-primary:hover { background: #2d5a3d; color: #fff; }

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

.oh-product-cell { display: flex; align-items: center; gap: 10px; }
.oh-product-img { width: 40px; height: 40px; border-radius: 8px; object-fit: cover; flex-shrink: 0; }
.oh-product-placeholder {
    width: 40px; height: 40px; border-radius: 8px;
    background: #f0f2ee; display: flex; align-items: center;
    justify-content: center; color: #b0bcb4; font-size: 16px; flex-shrink: 0;
}
.oh-product-name { font-weight: 600; color: #1a2e1f; font-size: 13.5px; }
.oh-product-tag  { font-size: 10.5px; color: #5a8a6a; margin-top: 1px; }

.oh-slug {
    display: inline-block;
    background: #f0f2ee; color: #5a7a65;
    font-size: 11.5px; font-weight: 500;
    padding: 3px 9px; border-radius: 6px;
}
.oh-price { font-weight: 600; color: #1a2e1f; }
.oh-stock-dot { color: #2d7a45; font-size: 10px; margin-right: 3px; }

.oh-action-group { display: flex; align-items: center; gap: 6px; }
.oh-btn-edit {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 12px; border-radius: 7px;
    background: #eef6f0; color: #1e5234;
    border: 1px solid #c0ddc8;
    font-size: 12px; font-weight: 500;
    text-decoration: none; transition: background .15s;
}
.oh-btn-edit:hover { background: #d6ead9; color: #1e3a2b; }
.oh-btn-delete {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 12px; border-radius: 7px;
    background: #fdf0f0; color: #8a2020;
    border: 1px solid #f5c0c0;
    font-size: 12px; font-weight: 500; cursor: pointer;
    transition: background .15s;
}
.oh-btn-delete:hover { background: #fadadd; color: #6a1010; }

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

/* ── Mobile compact list ── */
@media (max-width: 767px) {
    .oh-page-title { font-size: 20px; }
    .oh-page-sub   { font-size: 12px; }
    .oh-btn-primary { padding: 8px 14px; font-size: 12.5px; }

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
        flex-wrap: wrap;
    }

    .oh-mcard-main { min-width: 0; flex: 1; display: flex; flex-direction: column; gap: 3px; }
    .oh-mcard-title {
        font-size: 13.5px; font-weight: 600; color: #1a2e1f;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .oh-slug-sm { align-self: flex-start; font-size: 10.5px; padding: 2px 7px; }

    .oh-mcard-side { display: flex; flex-direction: column; align-items: flex-end; gap: 2px; flex-shrink: 0; }
    .oh-mcard-amount { font-size: 13.5px; font-weight: 700; color: #1a2e1f; }
    .oh-mcard-meta { font-size: 11px; color: #7a8c80; white-space: nowrap; }

    .oh-mcard-actions { display: flex; gap: 4px; width: 100%; justify-content: flex-end; margin-top: 2px; }
    .oh-micon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px; border-radius: 8px;
        background: #eef6f0; color: #1e5234;
        border: 1px solid #c0ddc8; font-size: 13px;
        text-decoration: none; cursor: pointer;
    }
    .oh-micon-delete { background: #fdf0f0; color: #8a2020; border-color: #f5c0c0; }

    .oh-table-footer { flex-direction: column; align-items: stretch; text-align: center; }
    .oh-pagination-compact {
        display: flex; align-items: center; justify-content: space-between;
        gap: 8px;
    }
    .oh-page-current { font-size: 12px; color: #4a5e4f; font-weight: 600; }
}
</style>
@endsection