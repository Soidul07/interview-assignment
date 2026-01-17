@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ $company->name }}</h2>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Total Users</h5>
                    <h2>{{ $stats['total_users'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Active Users</h5>
                    <h2>{{ $stats['active_users'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Total URLs</h5>
                    <h2>{{ $stats['total_urls'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Total Clicks</h5>
                    <h2>{{ $stats['total_clicks'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Company Details</div>
        <div class="card-body">
            <p><strong>Slug:</strong> {{ $company->slug }}</p>
            <p><strong>Description:</strong> {{ $company->description ?? 'N/A' }}</p>
            <p><strong>Website:</strong> 
                @if($company->website)
                    <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a>
                @else
                    N/A
                @endif
            </p>
            <p><strong>Status:</strong> 
                @if($company->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </p>
        </div>
    </div>
</div>
@endsection
