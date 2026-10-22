<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Scenario;
use App\Models\ScenarioAttempt;
use App\Services\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScenarioController extends Controller
{
    public function show(Request $request, Scenario $scenario): View
    {
        $scenario->load(['topic', 'options']);

        return view('learn.scenario', [
            'scenario' => $scenario,
            'previousAttempts' => $request->user()->scenarioAttempts()->where('scenario_id', $scenario->id)->count(),
        ]);
    }

    public function answer(Request $request, Scenario $scenario, TrainingService $training): RedirectResponse
    {
        $validated = $request->validate([
            'option_id' => ['required', Rule::exists('scenario_options', 'id')->where('scenario_id', $scenario->id)],
        ], [
            'option_id.required' => 'Please choose what you would do.',
        ]);

        $option = $scenario->options()->findOrFail($validated['option_id']);
        $attempt = $training->answerScenario($request->user(), $scenario, $option);

        return redirect()->route('learn.scenarios.result', $attempt);
    }

    /** Feedback page: was the choice safe or unsafe, and why. */
    public function result(Request $request, ScenarioAttempt $attempt): View
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        $attempt->load(['scenario.topic', 'scenario.options', 'option']);

        return view('learn.scenario-result', [
            'attempt' => $attempt,
            'scenario' => $attempt->scenario,
            'recommendation' => $request->user()->recommendations()->pending()
                ->where('topic_id', $attempt->scenario->topic_id)->first(),
        ]);
    }
}
