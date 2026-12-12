@extends('layouts.app')
@section('title', 'Violations')
@section('content')
<div class="page-heading"><div><p class="eyebrow">ENFORCEMENT RECORDS</p><h1>Violations</h1><p class="muted">Search tickets, review evidence, and follow their status.</p></div><a class="btn primary" href="{{ route('violations.create') }}">Issue ticket</a></div>
<section class="panel">
    <form method="get" class="filter-row record-filters">
        <label class="search-field">Ticket, plate or location
            <input name="search" value="{{ request('search') }}">
        </label>
        <label>Status
            <select name="status">
                <option value="">All statuses</option>
                @foreach(['issued', 'paid', 'appealed'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </label>
        <label>From<input type="date" name="from" value="{{ request('from') }}"></label>
        <label>To<input type="date" name="to" value="{{ request('to') }}"></label>
        <button class="btn primary">Apply filters</button>
        <a class="link" href="{{ route('violations.index') }}">Clear filters</a>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Ticket</th><th>Plate</th><th>Violation</th><th>Location</th><th>Penalty</th><th>Status</th><th>Occurred</th></tr></thead>
            <tbody>
                @forelse($violations as $violation)
                    <tr>
                        <td><a class="table-link" href="{{ route('violations.show', $violation) }}">{{ $violation->ticket_number }}</a></td>
                        <td>{{ $violation->vehicle?->plate_number }}</td>
                        <td>{{ $violation->type?->name }}</td>
                        <td>{{ $violation->location }}</td>
                        <td>₱{{ number_format($violation->penalty_amount, 2) }}</td>
                        <td><span class="badge {{ $violation->status }}">{{ ucfirst($violation->status) }}</span></td>
                        <td>{{ $violation->occurred_at->format('M j, Y g:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-cell">No tickets match these filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $violations->links() }}</div>
</section>
@endsection
