@extends('admin.layouts.app')

@section('title', 'Product Categories')

@section('content')
<div class="mk-page">

    <div class="mk-filter-card">
        <div class="mk-filter-top">
            <div class="mk-filter-title">
                <div>
                    <strong>Product Categories</strong>
                    <span>Manage all product categories</span>
                </div>
            </div>
            <a href="{{ route('admin.product-categories.create') }}" class="mk-create-btn">
                <i class="bi bi-plus-lg"></i> Add Category
            </a>
        </div>
    </div>

    <div class="mk-card">
        <div class="mk-table-wrap">
            <table class="mk-table">
                <thead>
                    <tr>
                        <th style="padding-left:17px;">NAME</th>
                        <th>SLUG</th>
                        <th>STATUS</th>
                        <th style="text-align:right;padding-right:17px;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td style="padding-left:17px;"><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->slug }}</td>
                        <td>
                            @if($category->status === 'active')
                                <span class="mk-status active">Active</span>
                            @else
                                <span class="mk-status inactive">Inactive</span>
                            @endif
                        </td>
                        <td style="text-align:right;padding-right:17px;">
                            <a href="{{ route('admin.product-categories.edit', $category) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.product-categories.destroy', $category) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center;">No product categories found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            @php
                $query = request()->query();
                $currentPage = $categories->currentPage();
                $lastPage = $categories->lastPage();
                $startPage = max(1, $currentPage - 2);
                $endPage = min($lastPage, $currentPage + 2);
            @endphp

            <div class="mk-pagination">
                <div class="mk-pagination-info">
                    <span>Showing</span>
                    <strong>{{ $categories->firstItem() ?? 0 }}</strong>
                    <span>–</span>
                    <strong>{{ $categories->lastItem() ?? 0 }}</strong>
                    <span>of</span>
                    <strong>{{ $categories->total() }}</strong>
                    <span>categories</span>
                </div>

                <nav class="mk-pagination-nav" aria-label="Categories pagination">
                    @if($categories->onFirstPage())
                        <span class="mk-page-btn disabled">
                            <i class="bi bi-chevron-left"></i>
                            <span>Previous</span>
                        </span>
                    @else
                        <a href="{{ $categories->appends($query)->previousPageUrl() }}" class="mk-page-btn">
                            <i class="bi bi-chevron-left"></i>
                            <span>Previous</span>
                        </a>
                    @endif

                    <div class="mk-page-list">
                        @if($startPage > 1)
                            <a href="{{ $categories->appends($query)->url(1) }}" class="mk-page-number">1</a>
                            @if($startPage > 2)
                                <span class="mk-page-dots">...</span>
                            @endif
                        @endif

                        @for($page = $startPage; $page <= $endPage; $page++)
                            @if($page == $currentPage)
                                <span class="mk-page-number active">{{ $page }}</span>
                            @else
                                <a href="{{ $categories->appends($query)->url($page) }}" class="mk-page-number">{{ $page }}</a>
                            @endif
                        @endfor

                        @if($endPage < $lastPage)
                            @if($endPage < $lastPage - 1)
                                <span class="mk-page-dots">...</span>
                            @endif
                            <a href="{{ $categories->appends($query)->url($lastPage) }}" class="mk-page-number">{{ $lastPage }}</a>
                        @endif
                    </div>

                    @if($categories->hasMorePages())
                        <a href="{{ $categories->appends($query)->nextPageUrl() }}" class="mk-page-btn">
                            <span>Next</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    @else
                        <span class="mk-page-btn disabled">
                            <span>Next</span>
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    @endif
                </nav>
            </div>
        @endif
    </div>
</div>
@endsection
