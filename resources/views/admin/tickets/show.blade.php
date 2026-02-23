@extends('layouts.admin')

@section('title', 'Ticket #' . $ticket->id)

@section('content')
<div style="margin-bottom:16px">
    <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary btn-sm">← Back to tickets</a>
</div>

<h1 class="page-title">Ticket #{{ $ticket->id }}</h1>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px">

    {{-- Main info --}}
    <div>
        <div class="card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px">{{ $ticket->subject }}</h3>

            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value"><span class="badge badge-{{ $ticket->status }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Created</span>
                <span class="detail-value">{{ $ticket->created_at->format('d.m.Y H:i') }}</span>
            </div>
            @if($ticket->answered_at)
            <div class="detail-row">
                <span class="detail-label">Answered at</span>
                <span class="detail-value">{{ $ticket->answered_at->format('d.m.Y H:i') }}</span>
            </div>
            @endif

            <hr style="border:none;border-top:1px solid #f1f5f9;margin:16px 0">

            <div style="font-size:14px;line-height:1.7;white-space:pre-wrap">{{ $ticket->text }}</div>
        </div>

        {{-- Attachments --}}
        @if($ticket->getMedia('attachments')->isNotEmpty())
        <div class="card">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px">Attachments</h3>
            <div style="display:flex;flex-direction:column;gap:8px">
                @foreach($ticket->getMedia('attachments') as $media)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:#f8fafc;border-radius:8px;font-size:13px">
                    <div>
                        <div style="font-weight:600">{{ $media->file_name }}</div>
                        <div style="color:#94a3b8">{{ $media->mime_type }} · {{ round($media->size / 1024, 1) }} KB</div>
                    </div>
                    <a href="{{ $media->getFullUrl() }}" target="_blank" class="btn btn-secondary btn-sm">Download</a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar: customer info + status change --}}
    <div>
        <div class="card">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px">Customer</h3>
            <div class="detail-row">
                <span class="detail-label">Name</span>
                <span class="detail-value">{{ $ticket->customer->name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email</span>
                <span class="detail-value" style="word-break:break-all">{{ $ticket->customer->email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Phone</span>
                <span class="detail-value">{{ $ticket->customer->phone }}</span>
            </div>
        </div>

        <div class="card">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px">Change Status</h3>
            <form method="POST" action="{{ route('admin.tickets.status', $ticket->id) }}">
                @csrf
                @method('PATCH')
                <div class="form-group" style="margin-bottom:12px">
                    <select name="status" style="width:100%;padding:8px 10px;border:1.5px solid #e2e8f0;border-radius:6px;font-size:14px">
                        <option value="new"         @selected($ticket->status === 'new')>New</option>
                        <option value="in_progress" @selected($ticket->status === 'in_progress')>In Progress</option>
                        <option value="processed"   @selected($ticket->status === 'processed')>Processed</option>
                    </select>
                    @error('status') <div style="font-size:12px;color:#ef4444;margin-top:4px">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
