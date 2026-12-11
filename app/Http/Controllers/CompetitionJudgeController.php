<?php

namespace App\Http\Controllers;

use App\Models\CompetitionJudge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CompetitionJudgeController extends Controller
{
    public function index(Request $request)
    {
        if (!Schema::hasTable('competition_judges')) {
            return $this->migrationRequired();
        }

        $scope = $request->validate($this->scopeRules($request));

        return response()->json([
            'judges' => $this->judgesForScope($scope['competition_type'], $scope['competition_key'])
                ->orderBy('judge_name')
                ->get(['id', 'judge_name']),
        ]);
    }

    public function store(Request $request)
    {
        if (!Schema::hasTable('competition_judges')) {
            return $this->migrationRequired();
        }

        $validated = $request->validate($this->scopeRules($request) + [
            'judge_name' => ['required', 'string', 'max:255'],
        ]);
        $judgeName = trim($validated['judge_name']);

        if ($judgeName === '') {
            return response()->json([
                'message' => 'Enter a judge name.',
            ], 422);
        }

        $query = $this->judgesForScope($validated['competition_type'], $validated['competition_key']);
        if ($query->where('judge_name', $judgeName)->exists()) {
            return response()->json([
                'message' => 'This judge is already added to this competition.',
            ], 409);
        }

        $isEvent = $validated['competition_type'] === 'event';
        $judge = CompetitionJudge::create([
            'competition_type' => $validated['competition_type'],
            'competition_year' => $isEvent ? null : $validated['competition_key'],
            'new_event_id' => $isEvent ? $validated['competition_key'] : null,
            'judge_name' => $judgeName,
        ]);

        return response()->json(['judge' => $judge], 201);
    }

    public function destroy(int $judgeId)
    {
        if (!Schema::hasTable('competition_judges')) {
            return $this->migrationRequired();
        }

        CompetitionJudge::findOrFail($judgeId)->delete();

        return response()->json(['success' => true]);
    }

    private function scopeRules(Request $request): array
    {
        $rules = [
            'competition_type' => ['required', 'in:water_rocket,art_competition,event'],
            'competition_key' => ['required', 'integer'],
        ];

        if ($request->input('competition_type') === 'event') {
            $rules['competition_key'][] = 'exists:new_event,id';
        } else {
            $rules['competition_key'][] = 'min:2025';
            $rules['competition_key'][] = 'max:9999';
        }

        return $rules;
    }

    private function judgesForScope(string $competitionType, int|string $competitionKey)
    {
        $query = CompetitionJudge::where('competition_type', $competitionType);

        return $competitionType === 'event'
            ? $query->where('new_event_id', $competitionKey)
            : $query->where('competition_year', $competitionKey);
    }

    private function migrationRequired()
    {
        return response()->json([
            'message' => 'Run the database migrations to enable competition judges.',
        ], 503);
    }
}
