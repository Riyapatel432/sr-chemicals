@extends('admin.layouts.app')

@section('title', 'Opening Popup Banners')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Opening Website Popup</h1>
        <p class="text-muted small mb-0">Upload and manage the promotional, seasonal, or announcement image popup shown when visitors open the website.</p>
    </div>
    <div>
        <a href="{{ route('admin.popups.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Popup Banner
        </a>
    </div>
</div>

<div class="card-custom bg-white overflow-hidden">
    @if($popups->isEmpty())
        <div class="p-5 text-center">
            <div class="mb-3 text-muted" style="font-size: 48px;"><i class="bi bi-window-stack"></i></div>
            <h5 class="fw-bold text-dark">No Opening Popups Configured</h5>
            <p class="text-muted small mb-4">Upload an image banner to display automatically when visitors open the S R Chemicals website.</p>
            <a href="{{ route('admin.popups.create') }}" class="btn btn-orange">
                <i class="bi bi-upload me-1"></i> Upload First Popup Image
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 110px;">Preview</th>
                        <th>Title &amp; Link URL</th>
                        <th>Show On</th>
                        <th>Frequency</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 190px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($popups as $popup)
                    <tr>
                        <td>
                            <img src="{{ $popup->image_url }}" alt="{{ $popup->title ?: 'Popup' }}"
                                 class="rounded border object-fit-cover"
                                 style="width: 88px; height: 60px;">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $popup->title ?: 'Website Opening Banner #' . $popup->id }}</div>
                            @if($popup->link_url)
                                <div class="small text-primary text-truncate" style="max-width: 280px;">
                                    <i class="bi bi-link-45deg"></i> {{ $popup->link_url }}
                                </div>
                            @else
                                <span class="small text-muted">Display only (no click link)</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                {{ $popup->show_on === 'home' ? 'Homepage Only' : 'All Pages (First Visit)' }}
                            </span>
                        </td>
                        <td class="small text-secondary">
                            @if($popup->frequency === 'once_per_session')
                                Once per session
                            @elseif($popup->frequency === 'once_per_day')
                                Once per day
                            @else
                                Every page load
                            @endif
                            <div class="text-muted" style="font-size: 11px;">Delay: {{ $popup->delay_ms }} ms</div>
                        </td>
                        <td class="small text-muted">
                            @if($popup->starts_at || $popup->ends_at)
                                {{ $popup->starts_at ? $popup->starts_at->format('d M Y') : 'Now' }} → {{ $popup->ends_at ? $popup->ends_at->format('d M Y') : 'Always' }}
                            @else
                                Always active
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.popups.toggle-status', $popup) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $popup->is_active ? 'btn-success-subtle text-success border border-success-subtle' : 'btn-secondary-subtle text-secondary border' }}" title="Click to toggle status">
                                    @if($popup->is_active)
                                        <i class="bi bi-check-circle-fill me-1"></i> Active
                                    @else
                                        <i class="bi bi-pause-circle me-1"></i> Inactive
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.popups.edit', $popup) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.popups.destroy', $popup) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this popup banner?');">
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
        @if($popups->hasPages())
            <div class="p-3 border-top">
                {{ $popups->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
