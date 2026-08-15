<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\SurveySet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SurveyController extends Controller
{
    public function index(Request $request): View
    {
        $alumni = $request->user();

        $surveys = SurveySet::availableTo($alumni)
            ->withCount('questions')
            ->latest('id')
            ->get();

        $completed = $alumni->surveyLogs()->pluck('survey_id')->all();

        return view('portal.surveys.index', [
            'surveys' => $surveys,
            'completed' => $completed,
        ]);
    }

    public function show(Request $request, SurveySet $survey): View|RedirectResponse
    {
        $alumni = $request->user();

        if ($alumni->hasCompletedSurvey($survey->id)) {
            return redirect()->route('portal.surveys.index')
                ->with('success', 'You have already completed that survey.');
        }

        if (! $survey->isOpen()) {
            return redirect()->route('portal.surveys.index')
                ->withErrors(['survey' => 'That survey has closed.']);
        }

        return view('portal.surveys.show', ['survey' => $survey->load('questions')]);
    }

    public function submit(Request $request, SurveySet $survey): RedirectResponse
    {
        $alumni = $request->user();

        if ($alumni->hasCompletedSurvey($survey->id)) {
            return redirect()->route('portal.surveys.index')
                ->with('success', 'You have already completed that survey.');
        }

        $survey->load('questions');

        // Build the rules from the survey definition so checkbox questions
        // accept arrays and everything else a scalar.
        $rules = [];
        foreach ($survey->questions as $question) {
            $key = "question_{$question->id}";
            $rules[$key] = $question->acceptsMultiple() ? ['nullable', 'array'] : ['nullable', 'string', 'max:5000'];
        }

        $answers = $request->validate($rules);
        $now = now()->format('Y-m-d H:i:s');

        DB::transaction(function () use ($survey, $alumni, $answers, $now) {
            foreach ($survey->questions as $question) {
                $value = $answers["question_{$question->id}"] ?? null;

                if (blank($value)) {
                    continue;
                }

                $survey->answers()->create([
                    'alumni_id' => $alumni->id,
                    'question_id' => $question->id,
                    'answer' => is_array($value) ? json_encode(array_values($value)) : $value,
                    'date_created' => $now,
                ]);
            }

            $survey->logs()->create([
                'alumni_id' => $alumni->id,
                'completion_date' => $now,
                'status' => 'done',
            ]);
        });

        return redirect()->route('portal.surveys.index')->with('success', 'Thanks for completing the survey.');
    }
}
