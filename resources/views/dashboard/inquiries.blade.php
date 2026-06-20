@extends('layouts.dashboard')

@section('title', 'Inquiries')

@section('content')
    <div class="dash__head">
        <div>
            <h1>Inquiries</h1>
            <p class="muted">Messages submitted through property pages.</p>
        </div>
    </div>

    @if ($inquiries->isEmpty())
        <div class="panel empty">
            <h3>No inquiries yet</h3>
            <p>When visitors submit the contact form, their messages will appear here.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>From</th>
                        <th>Property</th>
                        <th>Message</th>
                        <th>Received</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inquiries as $inquiry)
                        <tr>
                            <td>
                                <strong>{{ $inquiry->name }}</strong>
                                <div class="muted" style="font-size:.82rem">{{ $inquiry->email }}@if($inquiry->phone) · {{ $inquiry->phone }}@endif</div>
                            </td>
                            <td>
                                @if ($inquiry->property)
                                    <a href="{{ route('properties.show', $inquiry->property) }}" target="_blank" style="color:var(--brand)">{{ $inquiry->property->title }}</a>
                                @else
                                    <span class="muted">General</span>
                                @endif
                            </td>
                            <td style="max-width:340px">{{ \Illuminate\Support\Str::limit($inquiry->message, 110) }}</td>
                            <td class="muted" style="white-space:nowrap">{{ $inquiry->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>{{ $inquiries->links('partials.pagination') }}</div>
    @endif
@endsection
