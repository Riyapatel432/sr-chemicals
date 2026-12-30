@extends('admin.layouts.app')

@section('title', 'About Us Locations')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Export Locations (About Us)</h1>
        <p class="text-muted small mb-0">Manage the global export location cards displayed dynamically on the About Us page.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('about') }}#locations" target="_blank" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-eye me-1"></i> View on About Page
        </a>
        <a href="{{ route('admin.locations.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Location
        </a>
    </div>
</div>

<div class="card-custom bg-white overflow-hidden">
    @if($locations->isEmpty())
        <div class="p-5 text-center">
            <div class="mb-3 text-muted" style="font-size: 48px;"><i class="bi bi-globe-americas"></i></div>
            <h5 class="fw-bold text-dark">No Export Locations Configured</h5>
            <p class="text-muted small mb-4">Add your export corridors (e.g., Vietnam, Thailand, North America, South America) to display them dynamically on the About Us page.</p>
            <a href="{{ route('admin.locations.create') }}" class="btn btn-orange">
                <i class="bi bi-plus-lg me-1"></i> Add First Location
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">Order</th>
                        <th style="width: 100px;">Image</th>
                        <th>Location &amp; Headline</th>
                        <th>Hubs / Ports</th>
                        <th>Page URL</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 190px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($locations as $location)
                    <tr>
                        <td class="fw-bold text-muted">{{ $location->sort_order }}</td>
                        <td>
                            @if($location->image_url)
                                <img src="{{ $location->image_url }}" alt="{{ $location->name }}"
                                     class="rounded border object-fit-cover"
                                     style="width: 82px; height: 54px;">
                            @else
                                <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted"
                                     style="width: 82px; height: 54px;">
                                    <i class="bi {{ $location->badge_icon ?: 'bi-globe2' }} fs-4"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">
                                <i class="bi {{ $location->badge_icon ?: 'bi-globe2' }} text-primary me-1"></i>
                                {{ $location->name }}
                            </div>
                            <div class="small text-secondary text-truncate" style="max-width: 280px;">{{ $location->title }}</div>
                            @if($location->badge_text)
                                <span class="badge bg-light text-muted border mt-1" style="font-size: 11px;">{{ $location->badge_text }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1" style="max-width: 240px;">
                                @forelse($location->hubs_list as $hub)
                                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle" style="font-size: 11px;">{{ $hub }}</span>
                                @empty
                                    <span class="small text-muted">—</span>
                                @endforelse
                            </div>
                        </td>
                        <td>
                            @if($location->page_url)
                                <a href="{{ $location->resolved_url }}" target="_blank" class="small font-monospace text-decoration-none text-truncate d-inline-block" style="max-width: 210px;">
                                    {{ $location->page_url }}
                                </a>
                            @else
                                <span class="small text-muted">No link</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.locations.toggle-status', $location) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $location->is_active ? 'btn-success-subtle text-success border border-success-subtle' : 'btn-secondary-subtle text-secondary border' }}" title="Click to toggle status">
                                    @if($location->is_active)
                                        <i class="bi bi-check-circle-fill me-1"></i> Active
                                    @else
                                        <i class="bi bi-pause-circle me-1"></i> Hidden
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.locations.edit', $location) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.locations.destroy', $location) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete location {{ addslashes($location->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($locations->hasPages())
            <div class="p-3 border-top">
                {{ $locations->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
