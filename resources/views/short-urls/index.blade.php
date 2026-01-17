@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Short URLs</h2>
        @if(!auth()->user()->isSuperAdmin())
            <a href="{{ route('short-urls.create') }}" class="btn btn-primary">Create Short URL</a>
        @endif
    </div>

    @if($shortUrls->isEmpty())
        <div class="alert alert-info">No short URLs found.</div>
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
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                            <th>Created By</th>
                        @endif
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shortUrls as $url)
                        <tr>
                            <td><code>{{ $url->short_code }}</code></td>
                            <td class="text-truncate" style="max-width: 300px;">{{ $url->original_url }}</td>
                            <td>{{ $url->clicks }}</td>
                            @if(auth()->user()->isSuperAdmin())
                                <td>{{ $url->company->name }}</td>
                            @endif
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                <td>{{ $url->user->name }}</td>
                            @endif
                            <td>
                                @if($url->is_active && (!$url->expires_at || $url->expires_at->isFuture()))
                                    <span class="badge bg-success">Active</span>
                                @elseif($url->expires_at && $url->expires_at->isPast())
                                    <span class="badge bg-warning">Expired</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $url->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('short-urls.edit', $url) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('short-urls.destroy', $url) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $shortUrls->links() }}
    @endif
</div>
@endsection
