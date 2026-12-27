@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('page_title', 'Customer Messages')

@section('content')
<div class="d-grid gap-3">
    @forelse ($messages as $message)
        @php
            $statusClass = match ($message->status) {
                'replied' => 'bg-success-subtle text-success border border-success-subtle',
                'read' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                'archived' => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
                default => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            };
        @endphp
        <div class="card border rounded-4 bg-white p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-3">
                <div>
                    <h2 class="h5 font-serif fw-bold mb-1">{{ $message->subject }}</h2>
                    <div class="small text-muted">
                        <strong>{{ $message->name }}</strong> &middot;
                        <a href="mailto:{{ $message->email }}" class="text-decoration-none">{{ $message->email }}</a> &middot;
                        {{ $message->created_at?->format('d M Y, h:i A') }}
                    </div>
                </div>
                <span class="badge status-badge {{ $statusClass }}">{{ ucfirst($message->status) }}</span>
            </div>

            <p class="small mb-3" style="white-space: pre-line;">{{ $message->message }}</p>

            <div class="border-top pt-3 d-flex flex-column flex-lg-row gap-2 justify-content-between align-items-lg-end">
                <form action="{{ route('admin.messages.update', $message) }}" method="POST" class="row g-2 flex-grow-1 align-items-end">
                    @csrf
                    @method('PATCH')
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="new" @selected($message->status === 'new')>New</option>
                            <option value="read" @selected($message->status === 'read')>Read</option>
                            <option value="replied" @selected($message->status === 'replied')>Replied</option>
                            <option value="archived" @selected($message->status === 'archived')>Archived</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Internal Note</label>
                        <input type="text" name="admin_note" value="{{ $message->admin_note }}" maxlength="1000" placeholder="Add internal reply note..." class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-sm btn-soif-dark rounded-pill w-100">Save</button>
                    </div>
                </form>

                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="ms-lg-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card border rounded-4 bg-white p-5 text-center text-muted small">
            No customer messages in your inbox yet.
        </div>
    @endforelse
</div>

@if ($messages->hasPages())
    <div class="mt-4">
        {{ $messages->links() }}
    </div>
@endif
@endsection
