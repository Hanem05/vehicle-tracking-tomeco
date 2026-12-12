@extends('layouts.app')
@section('title', 'Enforcer workspace')
@section('content')
<div class="page-heading">
    <div>
        <h1>Enforcer workspace</h1>
        <p class="muted">Look up vehicles and review the tickets you issued.</p>
    </div>
    <a class="btn primary" href="{{ route('violations.create') }}">Issue a ticket</a>
</div>

<section class="panel enforcer-quick-search" aria-labelledby="vehicle-lookup-heading">
    <h2 id="vehicle-lookup-heading">Find a vehicle</h2>
    <p class="muted">Check the registry before registering a vehicle.</p>
    <form class="filter-row" method="get" action="{{ route('vehicles.index') }}">
        <label for="enforcer-plate-search">Plate number
            <input id="enforcer-plate-search" name="search" placeholder="Enter the full plate number" required>
        </label>
        <button class="btn primary">Search vehicles</button>
        <a class="btn secondary" href="{{ route('vehicles.scan') }}">Scan vehicle QR</a>
    </form>
</section>

<div class="metrics dashboard-metrics">
    <a href="{{ route('vehicles.index') }}" class="metric"><span>Vehicles registered by you</span><strong>{{ number_format($vehicleCount) }}</strong><small>New vehicle records</small></a>
    <div class="metric"><span>Tickets issued by you</span><strong>{{ number_format($ticketCount) }}</strong><small>All your tickets</small></div>
    <div class="metric"><span>Open tickets</span><strong>{{ number_format($openCount) }}</strong><small>Awaiting resolution</small></div>
    <div class="metric"><span>Tickets today</span><strong>{{ number_format($todayCount) }}</strong><small>Created during this workday</small></div>
</div>

<section class="panel">
    <div class="panel-head"><div><p class="eyebrow">YOUR WORK</p><h2>Recent tickets</h2></div></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Ticket</th><th>Plate</th><th>Violation</th><th>Location</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($recent as $violation)
                <tr>
                    <td><a class="table-link" href="{{ route('violations.show', $violation) }}">{{ $violation->ticket_number }}</a></td>
                    <td>{{ $violation->vehicle?->plate_number }}</td>
                    <td>{{ $violation->type?->name }}</td>
                    <td>{{ $violation->location }}</td>
                    <td><span class="badge {{ $violation->status }}">{{ ucfirst($violation->status) }}</span></td>
                    <td>{{ $violation->occurred_at->format('M j, Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-cell">No tickets yet. Search for a vehicle or issue your first ticket.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
