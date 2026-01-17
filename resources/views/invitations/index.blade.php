@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Invitations</h2>
        <a href="{{ route('invitations.create') }}" class="btn btn-primary">Send Invitation</a>
    </div>

    @if($invitations->isEmpty())
        <div class="alert alert-info">No invitations found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Role</th>
                        @if(auth()->user()->isSuperAdmin())
                            <th>Company</th>
                        @endif
                        <th>Invited By</th>
                        <th>Status</th>
                        <th>Expires At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invitations as $invitation)
                        <tr>
                            <td>{{ $invitation->email }}</td>
                            <td><span class="badge bg-info">{{ ucfirst($invitation->role) }}</span></td>
                            @if(auth()->user()->isSuperAdmin())
                                <td>{{ $invitation->company->name }}</td>
                            @endif
                            <td>{{ $invitation->inviter->name }}</td>
                            <td>
                                @if($invitation->isExpired())
                                    <span class="badge bg-danger">Expired</span>
                                @elseif($invitation->isAccepted())
                                    <span class="badge bg-success">Accepted</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>{{ $invitation->expires_at->format('M d, Y H:i') }}</td>
                            <td>
                                <form action="{{ route('invitations.destroy', $invitation) }}" method="POST" class="d-inline">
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
        {{ $invitations->links() }}
    @endif
</div>
@endsection
