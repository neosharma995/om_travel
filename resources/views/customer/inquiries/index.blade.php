@extends('layouts.customer')

@section('title', 'My Inquiries')
@section('page_title', 'My Inquiries')

@section('content')
    {{-- Native Mobile App View --}}
    <div class="m-only m-acc-page">
        <div class="m-acc-head">
            <h2 class="m-acc-heading">Support &amp; Inquiries</h2>
            <a href="{{ route('contact.create') }}" class="m-acc-cta-pill">+ New Inquiry</a>
        </div>

        <div class="m-acc-list">
            @forelse ($inquiries as $inquiry)
                <article class="m-acc-card">
                    <div class="m-acc-card-top m-acc-card-top--no-thumb">
                        <div class="m-acc-card-info">
                            <div class="m-acc-title-row">
                                <h3>{{ $inquiry->subject }}</h3>
                                <span class="badge {{ $inquiry->status === 'replied' ? 'badge-success' : ($inquiry->status === 'new' ? 'badge-warning' : 'badge-neutral') }}">
                                    {{ ucfirst($inquiry->status) }}
                                </span>
                            </div>
                            <p class="m-acc-msg">{{ \Illuminate\Support\Str::limit($inquiry->message, 140) }}</p>
                        </div>
                    </div>

                    <div class="m-acc-card-foot m-acc-card-foot--slim">
                        <span class="m-acc-date">Sent {{ $inquiry->created_at->format('M d, Y') }}</span>
                    </div>
                </article>
            @empty
                <div class="m-acc-empty">
                    <h3>No inquiries yet</h3>
                    <p>Need a custom itinerary or travel help? Send us a message anytime.</p>
                    <a href="{{ route('contact.create') }}" class="m-acc-cta-pill">Send Inquiry</a>
                </div>
            @endforelse
        </div>

        @if ($inquiries->hasPages())
            <div class="m-acc-pagination">{{ $inquiries->links() }}</div>
        @endif
    </div>

    <div class="panel-card m-hide-mobile">
        <div class="panel-header">
            <h2 class="panel-title">Support &amp; Custom Trip Inquiries</h2>
            <a href="{{ route('contact.create') }}" class="btn btn-primary btn-sm">+ New Inquiry</a>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Sent</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inquiries as $inquiry)
                        <tr>
                            <td><strong>{{ $inquiry->subject }}</strong></td>
                            <td style="max-width: 460px;">{{ \Illuminate\Support\Str::limit($inquiry->message, 120) }}</td>
                            <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                            <td>
                                <span class="badge {{ $inquiry->status === 'replied' ? 'badge-success' : ($inquiry->status === 'new' ? 'badge-warning' : 'badge-neutral') }}">
                                    {{ $inquiry->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">You have not submitted any inquiries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $inquiries->links() }}
    </div>
@endsection
