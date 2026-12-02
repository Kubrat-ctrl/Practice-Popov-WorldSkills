@extends('layouts.admin')
@section('sidebar') @include('partials.event-sidebar') @endsection
@section('content')
@include('partials.event-title')
<div class="mb-3 pt-3 pb-2"><h2 class="h4">Room Capacity</h2></div>
<div><canvas id="capacityChart" height="130"></canvas></div>

<script src="{{ asset('assets/js/Chart.bundle.min.js') }}"></script>
<script>
    var rows = @json($rows);
    var GREEN = 'rgba(197, 225, 165, 1)', BLUE = 'rgba(144, 202, 249, 1)', RED = 'rgba(239, 154, 154, 1)';

    new Chart(document.getElementById('capacityChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: rows.map(function (r) { return r.title; }),
            datasets: [
                {
                    label: 'Attendees',
                    legendColor: GREEN,
                    data: rows.map(function (r) { return r.attendees; }),
                    // over capacity -> red bar
                    backgroundColor: rows.map(function (r) { return r.attendees > r.capacity ? RED : GREEN; })
                },
                {
                    label: 'Capacity',
                    legendColor: BLUE,
                    data: rows.map(function (r) { return r.capacity; }),
                    backgroundColor: rows.map(function () { return BLUE; })
                }
            ]
        },
        options: {
            legend: {
                position: 'right',
                labels: {
                    generateLabels: function (chart) {
                        return chart.data.datasets.map(function (d, i) {
                            return { text: d.label, fillStyle: d.legendColor, strokeStyle: d.legendColor, hidden: !chart.isDatasetVisible(i), datasetIndex: i };
                        });
                    }
                }
            },
            scales: {
                xAxes: [{ scaleLabel: { display: true, labelString: 'Sessions' } }],
                yAxes: [{ ticks: { beginAtZero: true }, scaleLabel: { display: true, labelString: 'Capacity' } }]
            }
        }
    });
</script>
@endsection
