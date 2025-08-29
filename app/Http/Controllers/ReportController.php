<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetReportDetailsRequest;
use App\Http\Requests\GetReportsRequest;
use App\Http\Requests\MarkAllAsReadRequest;
use App\Http\Requests\SendReportRequest;
use App\Http\Resources\ReportDetailsResource;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    use ApiResponse;

    public function sendReport(SendReportRequest $sendReportRequest)
    {
        /** @var User $reporter */
        $reporter = Auth::user();
        $validatedData = $sendReportRequest->validated();
        $validatedData['user_id'] = $reporter->id;
        $validatedData['status'] = 'unread';
        $report = Report::create($validatedData);
        $report->load('user', 'lesson');
        return $this->apiResponse(
            null,
            'Report sent successfully.',
            201
        );
    }

    public function index(GetReportsRequest $getReportsRequest)
    {
        $perPage = $getReportsRequest->validated('per_page', 15);
        $reports = Report::query()
            ->with(['user', 'lesson'])
            ->latest()
            ->paginate($perPage);
        return $this->apiResponse(
            ReportResource::collection($reports),
            'Reports retrieved successfully.',
            200
        );

    }

    public function getReportDetails(GetReportDetailsRequest $getReportDetailsRequest)
    {
        $reportId = $getReportDetailsRequest->validated('report_id');
        /** @var Report|null $report */
        $report = Report::query()->find($reportId);
        if (!$report) {
            return $this->apiResponse(null,'Report not found.', 404);
        }
        if ($report->status === 'unread') {
            $report->update(['status' => 'read']);
        }
        $report->load('user', 'lesson');
        return $this->apiResponse(
            new ReportDetailsResource($report),
            'Report details retrieved successfully.',
            200
        );
    }


    public function markAllAsRead(MarkAllAsReadRequest $markAllAsReadRequest)
    {
        Report::query()->update(['status' => 'read']);
        return $this->apiResponse(
            null,
            'All reports marked as read successfully.',
            200
        );

    }


}
