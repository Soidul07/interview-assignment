<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\User;
use App\Http\Requests\StoreInvitationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class InvitationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!$request->user()->isSuperAdmin() && !$request->user()->isAdmin()) {
                abort(403, 'Unauthorized access.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $user = Auth::user();
        
        $invitations = Invitation::with(['company', 'inviter'])
            ->when($user->isAdmin(), function ($query) use ($user) {
                return $query->where('company_id', $user->company_id);
            })
            ->latest()
            ->paginate(20);
            
        return view('invitations.index', compact('invitations'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $companies = \App\Models\Company::all();
        } else {
            $companies = collect([$user->company]);
        }

        return view('invitations.create', compact('companies'));
    }

    public function store(StoreInvitationRequest $request)
    {
        $user = Auth::user();
        $companyId = $user->isSuperAdmin() ? $request->company_id : $user->company_id;

        Invitation::create([
            'email' => $request->email,
            'role' => $request->role,
            'company_id' => $companyId,
            'invited_by' => $user->id,
            'expires_at' => now()->addDays(7),
        ]);

        return redirect()->route('invitations.index')->with('success', 'Invitation created successfully!');
    }

    public function accept($token)
    {
        $invitation = Invitation::where('token', $token)->where('expires_at', '>', now())->firstOrFail();

        return view('auth.register-invited', compact('invitation'));
    }

    public function completeRegistration(Request $request, $token)
    {
        $invitation = Invitation::where('token', $token)->where('expires_at', '>', now())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $invitation->email,
            'password' => Hash::make($request->password),
            'role' => $invitation->role,
            'company_id' => $invitation->company_id,
        ]);

        $invitation->delete();

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Account created successfully!');
    }

    public function destroy(Invitation $invitation)
    {
        $this->authorize('delete', $invitation);
        $invitation->delete();
        return redirect()->route('invitations.index')->with('success', 'Invitation deleted successfully!');
    }
}
