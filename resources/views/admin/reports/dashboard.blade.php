@extends('layouts.admin')

@section('title', 'Reports Center')
@section('heading', 'Reports Center')
@section('subheading', 'Pick a report to generate')

@section('content')
    <div class="row">
        @foreach ([
            ['Alumni Report', 'Demographics, course and batch breakdowns, employment status.', 'fa-graduation-cap', 'bg-aqua', route('admin.reports.alumni')],
            ['Event Participation', 'Attendance counts per event.', 'fa-calendar-check-o', 'bg-green', route('admin.reports.events')],
            ['Survey Results', 'Per-question tallies and free-text responses.', 'fa-check-square-o', 'bg-yellow', route('admin.reports.surveys')],
            ['Analytics & Membership', 'Growth by year, employment mix, geography, traffic.', 'fa-line-chart', 'bg-red', route('admin.reports.analytics')],
        ] as [$title, $description, $icon, $colour, $link])
            <div class="col-md-6">
                <a href="{{ $link }}" style="text-decoration:none;color:inherit">
                    <div class="box box-solid">
                        <div class="box-body" style="display:flex;align-items:center;gap:16px">
                            <span class="info-box-icon {{ $colour }}" style="width:70px;height:70px;line-height:70px;border-radius:6px">
                                <i class="fa {{ $icon }}"></i>
                            </span>
                            <div>
                                <h4 style="margin:0 0 4px">{{ $title }}</h4>
                                <p class="text-muted" style="margin:0">{{ $description }}</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row">
        @foreach ([
            ['Alumni', $totals['alumni']], ['Verified Accounts', $totals['verified']],
            ['Events', $totals['events']], ['Jobs', $totals['jobs']],
            ['News', $totals['news']], ['Surveys', $totals['surveys']],
        ] as [$label, $value])
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="description-block">
                    <h5 class="description-header">{{ number_format($value) }}</h5>
                    <span class="description-text">{{ strtoupper($label) }}</span>
                </div>
            </div>
        @endforeach
    </div>
@endsection
