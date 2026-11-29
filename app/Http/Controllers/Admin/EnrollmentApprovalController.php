<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Enrollment;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EnrollmentApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $enrollments = Enrollment::with(['user', 'items.course', 'approvedBy.user'])
            ->where('status', '!=', Enrollment::STATUS_DRAFT)
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function approve(Enrollment $enrollment, EnrollmentService $service): RedirectResponse
    {
        $admin = Admin::where('user_id', Auth::id())->firstOrFail();

        try {
            $service->approveEnrollment($enrollment, $admin);
            return back()->with('success', "Enrollment #{$enrollment->id} approved.");
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Enrollment $enrollment, EnrollmentService $service): RedirectResponse
    {
        $admin = Admin::where('user_id', Auth::id())->firstOrFail();

        try {
            $service->cancelEnrollment($enrollment, $admin);
            return back()->with('success', "Enrollment #{$enrollment->id} cancelled.");
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
