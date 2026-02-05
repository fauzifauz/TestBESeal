<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return response()->json(LeaveRequest::with('user')->get());
        }

        return response()->json($user->leaveRequests);
    }

    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $user = $request->user();
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $daysRequested = $startDate->diffInDays($endDate) + 1;

        if ($user->leave_quota < $daysRequested) {
            return response()->json(['error' => 'Insufficient leave quota'], 400);
        }

        $path = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
        }

        $leaveRequest = LeaveRequest::create([
            'user_id' => $user->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'attachment_path' => $path,
            'status' => 'pending',
        ]);

      
        $user->decrement('leave_quota', $daysRequested);

        return response()->json($leaveRequest, 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $leaveRequest = LeaveRequest::findOrFail($id);
        $oldStatus = $leaveRequest->status;
        $newStatus = $request->status;
        
        if ($oldStatus === $newStatus) {
             return response()->json($leaveRequest);
        }

        // Logic for quota refund if rejected (and previously deducted)
        if ($newStatus === 'rejected' && $oldStatus !== 'rejected') {
             $startDate = Carbon::parse($leaveRequest->start_date);
             $endDate = Carbon::parse($leaveRequest->end_date);
             $days = $startDate->diffInDays($endDate) + 1;
             
             $leaveRequest->user->increment('leave_quota', $days);
        }
        
        if ($newStatus === 'approved' && $oldStatus === 'rejected') {
             $startDate = Carbon::parse($leaveRequest->start_date);
             $endDate = Carbon::parse($leaveRequest->end_date);
             $days = $startDate->diffInDays($endDate) + 1;
             
             if ($leaveRequest->user->leave_quota < $days) {
                 return response()->json(['error' => 'User does not have enough quota to re-approve this request'], 400);
             }
             $leaveRequest->user->decrement('leave_quota', $days);
        }

        $leaveRequest->status = $newStatus;
        $leaveRequest->save();

        return response()->json($leaveRequest);
    }
}
