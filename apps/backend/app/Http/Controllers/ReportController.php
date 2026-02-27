<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportMedia;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['user', 'ward', 'media']);

        if ($request->has('ward_id')) {
            $query->where('ward_id', $request->ward_id);
        }

        if ($request->has('language')) {
            $query->where('original_language', $request->language);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($reports);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ward_id' => 'required|exists:wards,id',
            'original_language' => 'required|in:zu,xh,en',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'audio' => 'nullable|file|mimes:webm,mp3,wav|max:10240',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $report = Report::create([
                'user_id' => auth()->id(),
                'ward_id' => $request->ward_id,
                'original_language' => $request->original_language,
                'title' => $request->title,
                'body' => $request->body,
                'status' => 'citizen',
            ]);

            // Handle audio transcription
            if ($request->hasFile('audio')) {
                $audioPath = $request->file('audio')->store('audio', 'public');
                
                ReportMedia::create([
                    'report_id' => $report->id,
                    'type' => 'audio',
                    'url' => Storage::url($audioPath),
                ]);

                // Trigger AI transcription
                $this->triggerAITranscription($report, $audioPath);
            }

            // Handle images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $imagePath = $image->store('images', 'public');
                    
                    ReportMedia::create([
                        'report_id' => $report->id,
                        'type' => 'image',
                        'url' => Storage::url($imagePath),
                    ]);
                }
            }

            // Check for breaking news
            $this->checkBreakingNews($request->ward_id);

            // Audit log
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'report_created',
                'model_type' => Report::class,
                'model_id' => $report->id,
                'ip_address' => $request->ip(),
            ]);

            DB::commit();

            return response()->json([
                'data' => $report->load(['user', 'ward', 'media']),
                'message' => 'Report submitted successfully',
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create report'], 500);
        }
    }

    public function show($id)
    {
        $report = Report::with(['user', 'ward', 'media'])->findOrFail($id);
        return response()->json(['data' => $report]);
    }

    public function updateStatus(Request $request, $id)
    {
        if (!auth()->user()->isEditor() && !auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:citizen,developing,verified,disputed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $report = Report::findOrFail($id);
        $oldStatus = $report->status;
        $report->status = $request->status;
        $report->save();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'report_status_updated',
            'model_type' => Report::class,
            'model_id' => $report->id,
            'changes' => ['old_status' => $oldStatus, 'new_status' => $request->status],
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'data' => $report,
            'message' => 'Report status updated',
        ]);
    }

    private function triggerAITranscription($report, $audioPath)
    {
        try {
            $aiServiceUrl = config('services.ai.url');
            
            Http::post("{$aiServiceUrl}/transcribe", [
                'report_id' => $report->id,
                'audio_path' => $audioPath,
                'language' => $report->original_language,
            ]);
        } catch (\Exception $e) {
            \Log::error('AI transcription failed: ' . $e->getMessage());
        }
    }

    private function checkBreakingNews($wardId)
    {
        $thirtyMinutesAgo = now()->subMinutes(30);
        
        $recentReportsCount = Report::where('ward_id', $wardId)
            ->where('created_at', '>=', $thirtyMinutesAgo)
            ->count();

        if ($recentReportsCount >= 3) {
            \Log::info("Breaking news detected in ward {$wardId}: {$recentReportsCount} reports in 30 minutes");
            // Trigger notification system here
        }
    }
}
