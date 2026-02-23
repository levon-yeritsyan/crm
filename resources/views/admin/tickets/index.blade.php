@extends('layouts.admin')

@section('title', 'Tickets')

@section('content')
<h1 class="page-title">Tickets</h1>

<div class="card">
    <form method="GET" action="{{ route('admin.tickets.index') }}" class="filter-form">
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="">All statuses</option>
                <option value="new"         @selected(($filters['status'] ?? '') === 'new')>New</option>
                <option value="in_progress" @selected(($filters['status'] ?? '') === 'in_progress')>In Progress</option>
                <option value="processed"   @selected(($filters['status'] ?? '') === 'processed')>Processed</option>
            </select>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ $filters['email'] ?? '' }}" placeholder="client@example.com">
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ $filters['phone'] ?? '' }}" placeholder="+7900...">
        </div>

        <div class="form-group">
            <label>Date from</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
        </div>

        <div class="form-group">
            <label>Date to</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
        </div>

        <div class="form-group">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </div>

        @if(array_filter($filters))
        <div class="form-group">
            <label>&nbsp;</label>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        </div>
        @endif
    </form>

    @if($tickets->isEmpty())
        <p style="color:#94a3b8;font-size:14px">No tickets found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ Str::limit($ticket->subject, 40) }}</td>
                    <td>
                        <div>{{ $ticket->customer->name }}</div>
                        <div style="font-size:12px;color:#94a3b8">{{ $ticket->customer->email }}</div>
                    </td>
                    <td>{{ $ticket->customer->phone }}</td>
                    <td><span class="badge badge-{{ $ticket->status }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                    <td style="font-size:12px">{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="btn btn-secondary btn-sm">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $tickets->withQueryString()->links('pagination::simple-bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
