<?php

namespace App\Http\Controllers;

use App\Models\Confirmation;
use App\Models\Report;
use Illuminate\Http\Request;

class ConfirmationController extends Controller
{
    public function store(Request $request, $reportId)
    {
        $report = Report::findOrFail($reportId);

        $confirmation = Confirmation::firstOrCreate([
            'report_id' => $reportId,
            'user_id' => auth()->id(),
        ]);

        // Update user reputation
        $report->user->increment('reputation_score', 1);

        return response()->json([
            'data' => $confirmation,
            'message' => 'Report confirmed',
        ], 201);
    }

    public function destroy($reportId)
    {
        $confirmation = Confirmation::where('report_id', $reportId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $confirmation->delete();

        return response()->json(['message' => 'Confirmation removed']);
    }
}
