@extends('layouts.admin')

@section('content')
    @include('partials.event-header')

    <div class="mb-3 pt-3 pb-2">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center">
            <h2 class="h4">Room Capacity</h2>
            <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm btn-outline-secondary">Back to event</a>
        </div>
    </div>

    @if ($rows->isEmpty())
        <p class="text-muted">This event has no sessions yet.</p>
    @else
        <div style="position: relative; height: 420px;">
            <canvas id="capacityChart"></canvas>
        </div>
        <p class="small text-muted mt-2">Red bars: more attendees than the room can hold.</p>

        <div class="table-responsive mt-3">
            <table class="table table-sm table-striped">
                <thead>
                <tr><th>Session</th><th>Capacity</th><th>Attendees</th></tr>
                </thead>
                <tbody>
                @foreach ($rows as $row)
                    <tr @if ($row['over']) class="text-danger font-weight-bold" @endif>
                        <td>{{ $row['title'] }}</td>
                        <td>{{ number_format($row['capacity']) }}</td>
                        <td>{{ number_format($row['attendees']) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection

@push('scripts')
    @if (! $rows->isEmpty())
        <script src="{{ asset('assets/js/chart.min.js') }}"></script>
        <script>
            (function () {
                var rows = @json($rows);

                new Chart(document.getElementById('capacityChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: rows.map(function (r) { return r.title; }),
                        datasets: [
                            {
                                label: 'Capacity',
                                data: rows.map(function (r) { return r.capacity; }),
                                backgroundColor: 'rgba(54, 162, 235, 0.75)'
                            },
                            {
                                label: 'Attendees',
                                data: rows.map(function (r) { return r.attendees; }),
                                // attendees > capacity => red
                                backgroundColor: rows.map(function (r) {
                                    return r.over ? 'rgb(255, 0, 0)' : 'rgba(75, 192, 120, 0.75)';
                                })
                            }
                        ]
                    },
                    options: {
                        maintainAspectRatio: false,
                        scales: {
                            xAxes: [{ scaleLabel: { display: true, labelString: 'Sessions' } }],
                            yAxes: [{
                                ticks: { beginAtZero: true },
                                scaleLabel: { display: true, labelString: 'Number of people' }
                            }]
                        }
                    }
                });
            })();
        </script>
    @endif
@endpush
