<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\ReportInterface;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Reports\EnrollmentSummaryReport;
use App\Reports\StudentCORReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    private function executeReport(ReportInterface $report, array $filters = []): array
    {
        return $report->generate($filters);
    }

    public function index(Request $request, EnrollmentSummaryReport $summaryReport): View
    {
        $data = $this->executeReport($summaryReport, [
            'semester' => $request->query('semester', ''),
        ]);

        return view('admin.reports.index', $data);
    }

    public function cor(Enrollment $enrollment, StudentCORReport $corReport): View
    {
        $data = $this->executeReport($corReport, [
            'enrollment_id' => $enrollment->id,
        ]);

        return view('admin.reports.cor', $data);
    }
}
