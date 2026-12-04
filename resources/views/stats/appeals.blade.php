@extends('layouts.app')
@section('title', 'Statistics - Appeals')
@section('content')
<div class="dropdown">
    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Change chart
    </button>
    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
        @foreach($chartlinks as $key=>$link)
            <a class="dropdown-item" href="{{ $link }}">{{ $key }}</a>
        @endforeach
    </div>
    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Change time
    </button>
    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
        @foreach($timelinks as $key=>$link)
            <a class="dropdown-item" href="{{ $link }}">{{ $key }}</a>
        @endforeach
    </div>
    <button class="btn btn-warning dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Change wiki
    </button>
    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
        @foreach($wikilinks as $key=>$link)
            <a class="dropdown-item" href="{{ $link }}">{{ $key }}</a>
        @endforeach
    </div>
</div>
@if($chart == 'blkreason' && $wiki == 'all')
    <br /><br />
    <div class="alert alert-danger" role="alert">
        Due to varying block reasons and parsing paramaters, this chart is not available for all UTRS wikis. Please select a local wiki.
    </div>
@elseif($chartData)
    @if(count($chartData['rows']) === 0)
        <p>No data available</p>
    @else
        @php
            $height = $chartData['type'] === 'ColumnChart'
                ? $chartData['options']['height']
                : max($chartData['options']['height'], count($chartData['rows']) * 28 + 100);
        @endphp
        <div style="overflow-x: auto;">
            <div style="position: relative; width: {{ $chartData['options']['width'] }}px; height: {{ $height }}px;">
                <canvas id="stats-chart" data-chart="{{ json_encode($chartData, JSON_THROW_ON_ERROR) }}" role="img" aria-label="{{ $chartData['options']['title'] }}"></canvas>
            </div>
        </div>
        <details>
            <summary>View chart data</summary>
            <table class="table table-sm">
                <thead>
                    <tr><th scope="col">{{ $chartData['columns'][0][1] }}</th><th scope="col">{{ $chartData['columns'][1][1] }}</th></tr>
                </thead>
                <tbody>
                    @foreach($chartData['rows'] as $row)
                        <tr><td>{{ $row[0] }}</td><td>{{ $row[1] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </details>
        @vite('resources/js/stats.js')
    @endif
@endif
@endsection
