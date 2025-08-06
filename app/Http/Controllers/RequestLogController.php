<?php

namespace App\Http\Controllers;

use App\Models\RequestLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RequestLogController extends Controller
{
    /**
     * Display a listing of request logs.
     */
    public function index(Request $request): JsonResponse
    {
        $query = RequestLog::query();

        // Filter by status code
        if ($request->has('status_code')) {
            $query->byStatusCode($request->status_code);
        }

        // Filter by HTTP method
        if ($request->has('method')) {
            $query->byMethod($request->method);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->byDateRange($request->start_date, $request->end_date);
        }

        // Filter by URL (partial match)
        if ($request->has('url')) {
            $query->where('url', 'like', '%' . $request->url . '%');
        }

        // Filter by IP address
        if ($request->has('ip_address')) {
            $query->where('ip_address', $request->ip_address);
        }

        // Filter by user ID
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Sort by created_at (newest first by default)
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginate results
        $perPage = $request->get('per_page', 50);
        $logs = $query->paginate($perPage);

        return response()->json([
            'data' => $logs->items(),
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
            ],
        ]);
    }

    /**
     * Display the specified request log.
     */
    public function show(RequestLog $requestLog): JsonResponse
    {
        return response()->json([
            'data' => $requestLog->load('user'),
        ]);
    }

    /**
     * Get request log statistics.
     */
    public function stats(Request $request): JsonResponse
    {
        $query = RequestLog::query();

        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->byDateRange($request->start_date, $request->end_date);
        }

        $stats = [
            'total_requests' => $query->count(),
            'average_response_time' => round($query->avg('response_time_ms'), 2),
            'slowest_response_time' => $query->max('response_time_ms'),
            'fastest_response_time' => $query->min('response_time_ms'),
            'status_codes' => $query->selectRaw('status_code, COUNT(*) as count')
                ->groupBy('status_code')
                ->orderBy('count', 'desc')
                ->get(),
            'methods' => $query->selectRaw('method, COUNT(*) as count')
                ->groupBy('method')
                ->orderBy('count', 'desc')
                ->get(),
            'top_urls' => $query->selectRaw('url, COUNT(*) as count')
                ->groupBy('url')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
        ];

        return response()->json([
            'data' => $stats,
        ]);
    }

    /**
     * Clear all request logs.
     */
    public function clear(): JsonResponse
    {
        $deletedCount = RequestLog::count();
        RequestLog::truncate();

        return response()->json([
            'message' => "Cleared {$deletedCount} request log entries.",
        ]);
    }
}
