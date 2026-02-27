<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DisputeController extends Controller
{
    public function store(Request $request, $reportId)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $report = Report::findOrFail($reportId);

        $dispute = Dispute::firstOrCreate(
            [
                'report_id' => $reportId,
                'user_id' => auth()->id(),
            ],
            [
                'reason' => $request->reason,
            ]
        );

        // Update user reputation
        $report->user->decrement('reputation_score', 1);

        return response()->json([
            'data' => $dispute,
            'message' => 'Report disputed',
        ], 201);
    }

    public function destroy($reportId)
    {
        $dispute = Dispute::where('report_id', $reportId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $dispute->delete();

        return response()->json(['message' => 'Dispute removed']);
    }
}
