<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use App\Models\PayrollRequest;
use App\Models\Transaction;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $team = $user->team;

        if (!$team) {
            return redirect()->route('team.setup');
        }

        $teamMembers = $team->users;
        $payrollRequests = $team->payrollRequests()->with('user')->latest()->get();
        $transactions = $team->transactions()->latest()->take(10)->get();
        $budget = $team->budget;
        
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->where('date', Carbon::today())
            ->first();

        $pendingLeave = LeaveRequest::whereHas('user', function($q) use ($team) {
            $q->where('team_id', $team->id);
        })->where('status', 'pending')->count();

        return view('dashboard.dashboard', compact('teamMembers', 'payrollRequests', 'transactions', 'budget', 'todayAttendance', 'pendingLeave'));
    }

    public function payrollIndex()
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            $payrollRequests = $user->team->payrollRequests()->with('user')->latest()->get();
        } else {
            $payrollRequests = $user->payrollRequests()->latest()->get();
        }
        return view('dashboard.payroll', compact('payrollRequests'));
    }

    public function attendanceIndex()
    {
        $user = auth()->user();
        $attendances = Attendance::where('user_id', $user->id)->latest()->take(30)->get();
        return view('dashboard.attendance', compact('attendances'));
    }

    public function teamIndex()
    {
        $user = auth()->user();
        $teamMembers = $user->team->users;
        return view('dashboard.team', compact('teamMembers'));
    }

    // Attendance Logic
    public function clockIn(Request $request)
    {
        $user = auth()->user();
        $date = $request->attendance_date ? Carbon::parse($request->attendance_date) : Carbon::now();
        $now = Carbon::now();
        
        Attendance::updateOrCreate(
            ['user_id' => $user->id, 'date' => $date->toDateString()],
            ['clock_in' => $now->toTimeString(), 'status' => $now->hour > 9 ? 'late' : 'present']
        );

        return back()->with('success', 'Clocked in successfully!');
    }

    public function clockOut(Request $request)
    {
        $user = auth()->user();
        $date = $request->attendance_date ? Carbon::parse($request->attendance_date) : Carbon::now();
        $now = Carbon::now();
        
        Attendance::where('user_id', $user->id)
            ->where('date', $date->toDateString())
            ->update(['clock_out' => $now->toTimeString()]);

        return back()->with('success', 'Clocked out successfully!');
    }

    // Leave Logic
    public function leaveIndex()
    {
        $user = auth()->user();
        $leaves = LeaveRequest::where('user_id', $user->id)->latest()->get();
        if ($user->role === 'admin') {
            $allLeaves = LeaveRequest::with('user')->whereHas('user', function($q) use ($user) {
                $q->where('team_id', $user->team_id);
            })->latest()->get();
            return view('dashboard.leave', compact('leaves', 'allLeaves'));
        }
        return view('dashboard.leave', compact('leaves'));
    }

    public function requestLeave(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string'
        ]);

        LeaveRequest::create([
            'user_id' => auth()->id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Leave request submitted!');
    }

    // Finance Logic
    public function financeIndex()
    {
        $team = auth()->user()->team;
        $budget = $team->budget;
        $transactions = $team->transactions()->latest()->get();
        $payrollRequests = $team->payrollRequests()->with('user')->latest()->get();
        
        return view('dashboard.finance', compact('team', 'budget', 'transactions', 'payrollRequests'));
    }

    public function addBudget(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $request->validate(['amount' => 'required|numeric|min:1']);
        $team = auth()->user()->team;
        $team->increment('budget', $request->amount);
        Transaction::create([
            'team_id' => $team->id,
            'amount' => $request->amount,
            'type' => 'income',
            'description' => 'Budget Top-up'
        ]);
        return back()->with('success', 'Budget added successfully!');
    }

    public function updatePayrollDate(Request $request)
    {
        $request->validate(['payroll_date' => 'required|integer|min:1|max:31']);
        auth()->user()->team->update(['payroll_date' => $request->payroll_date]);
        return back()->with('success', 'Payroll date updated!');
    }

    public function requestPayroll(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'notes' => 'required|string|max:255',
            'payroll_date' => 'nullable|date',
        ]);

        $user = auth()->user();
        $team = $user->team;
        $date = $request->payroll_date ? Carbon::parse($request->payroll_date)->toDateString() : Carbon::now()->toDateString();
        
        PayrollRequest::create([
            'team_id' => $team->id,
            'user_id' => $user->id,
            'amount' => $request->amount,
            'status' => 'pending',
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Payout request submitted successfully!');
    }

    public function processPayroll(PayrollRequest $payrollRequest, $action)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        if ($action === 'approve' && $payrollRequest->status === 'pending') {
            $team = auth()->user()->team;
            
            if ($team->budget < $payrollRequest->amount) {
                return back()->with('error', 'Insufficient company budget for this payout.');
            }

            $team->decrement('budget', $payrollRequest->amount);

            Transaction::create([
                'team_id' => $team->id,
                'amount' => $payrollRequest->amount,
                'type' => 'expense',
                'description' => 'Payout: ' . $payrollRequest->user->name . ' - ' . $payrollRequest->notes
            ]);

            $payrollRequest->update(['status' => 'approved']);
            return back()->with('success', 'Payroll request approved and budget updated.');
        } else if ($action === 'reject' && $payrollRequest->status === 'pending') {
            $payrollRequest->update(['status' => 'rejected']);
            return back()->with('success', 'Payroll request rejected.');
        }

        return back();
    }

    public function processLeave(LeaveRequest $leaveRequest, $action)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $leaveRequest->update(['status' => $action === 'approve' ? 'approved' : 'rejected']);
        return back()->with('success', 'Attendance/Leave request ' . $action . 'd.');
    }

    // Profile Logic
    public function profileIndex()
    {
        return view('dashboard.profile', ['user' => auth()->user()]);
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = $request->only('name', 'email');
        
        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $user->update($data);
        return back()->with('success', 'Profile identity synchronized successfully!');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return back()->with('success', 'Avatar updated successfully!');
    }

    public function removeTeamMember(User $member)
    {
        if (auth()->user()->role !== 'admin' || auth()->user()->team_id !== $member->team_id || auth()->id() === $member->id) {
            abort(403);
        }
        
        $member->update(['team_id' => null, 'role' => 'client']);
        return back()->with('success', 'Partner removed from the team.');
    }
}
