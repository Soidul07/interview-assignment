@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard</h2>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total URLs</h5>
                    <h2>{{ $stats['total_urls'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Clicks</h5>
                    <h2>{{ $stats['total_clicks'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Active URLs</h5>
                    <h2>{{ $stats['active_urls'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Today's Clicks</h5>
                    <h2>{{ $stats['today_clicks'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        @if(!auth()->user()->isSuperAdmin())
            <div class="col-md-4">
                <a href="{{ route('short-urls.create') }}" class="btn btn-primary btn-lg w-100">
                    Create Short URL
                </a>
            </div>
        @endif
        @can('invite-user')
            <div class="col-md-4">
                <a href="{{ route('invitations.create') }}" class="btn btn-success btn-lg w-100">
                    Invite User
                </a>
            </div>
        @endcan
        @if(auth()->user()->isSuperAdmin())
            <div class="col-md-4">
                <a href="{{ route('companies.create') }}" class="btn btn-info btn-lg w-100">
                    Create Company
                </a>
            </div>
        @endif
    </div>

    <h4 class="mb-3">Recent URLs</h4>
    @if($recentUrls->isEmpty())
        <div class="alert alert-info">No URLs found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Short Code</th>
                        <th>Original URL</th>
                        <th>Clicks</th>
                        @if(auth()->user()->isSuperAdmin())
                            <th>Company</th>
                        @endif
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentUrls as $url)
                        <tr>
                            <td><code>{{ $url->short_code }}</code></td>
                            <td class="text-truncate" style="max-width: 400px;">{{ $url->original_url }}</td>
                            <td>{{ $url->clicks }}</td>
                            @if(auth()->user()->isSuperAdmin())
                                <td>{{ $url->company->name }}</td>
                            @endif
                            <td>{{ $url->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
