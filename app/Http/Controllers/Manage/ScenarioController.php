<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Concerns\StoresTrainingImages;
use App\Http\Controllers\Controller;
use App\Models\Scenario;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Scenarios are edited together with their 2-4 answer options. */
class ScenarioController extends Controller
{
    use StoresTrainingImages;

    private const MAX_OPTIONS = 4;

    public function index(Request $request): View
    {
        $scenarios = Scenario::with('topic')
            ->withCount(['options', 'attempts'])
            ->withCount(['attempts as unsafe_count' => fn ($q) => $q->where('is_safe', false)])
            ->when($request->topic_id, fn ($q, $id) => $q->where('topic_id', $id))
            ->orderBy('topic_id')
            ->paginate(15)->withQueryString();

        return view('manage.scenarios.index', ['scenarios' => $scenarios, 'topics' => Topic::orderBy('id')->get()]);
    }

    public function create(Request $request): View
    {
        return view('manage.scenarios.form', [
            'scenario' => new Scenario(['topic_id' => $request->topic_id, 'scenario_type' => 'email']),
            'options' => [],
            'topics' => Topic::orderBy('id')->get(),
            'maxOptions' => self::MAX_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['scenario']['image_path'] = $this->handleImageUpload($request, null);

        $scenario = DB::transaction(function () use ($data) {
            $scenario = Scenario::create($data['scenario']);
            foreach ($data['options'] as $option) {
                $scenario->options()->create($option);
            }

            return $scenario;
        });

        return redirect()->route('manage.scenarios.show', $scenario)->with('success', 'Scenario created.');
    }

    /** Preview exactly what learners will see. */
    public function show(Scenario $scenario): View
    {
        return view('manage.scenarios.show', ['scenario' => $scenario->load(['topic', 'options'])]);
    }

    public function edit(Scenario $scenario): View
    {
        return view('manage.scenarios.form', [
            'scenario' => $scenario,
            'options' => $scenario->options()->orderBy('id')->get()->toArray(),
            'topics' => Topic::orderBy('id')->get(),
            'maxOptions' => self::MAX_OPTIONS,
        ]);
    }

    public function update(Request $request, Scenario $scenario): RedirectResponse
    {
        $data = $this->validated($request);
        $data['scenario']['image_path'] = $this->handleImageUpload($request, $scenario->image_path);

        DB::transaction(function () use ($data, $scenario) {
            $scenario->update($data['scenario']);

            $keptIds = [];
            foreach ($data['options'] as $option) {
                $existing = isset($option['id']) ? $scenario->options()->find($option['id']) : null;
                unset($option['id']);

                if ($existing) {
                    $existing->update($option);
                    $keptIds[] = $existing->id;
                } else {
                    $keptIds[] = $scenario->options()->create($option)->id;
                }
            }

            // Options the trainer cleared are removed.
            $scenario->options()->whereNotIn('id', $keptIds)->delete();
        });

        return redirect()->route('manage.scenarios.show', $scenario)->with('success', 'Scenario updated.');
    }

    public function destroy(Scenario $scenario): RedirectResponse
    {
        $this->deleteUploadedImage($scenario->image_path);
        $scenario->delete();

        return redirect()->route('manage.scenarios.index')->with('success', 'Scenario deleted.');
    }

    /** Validate the scenario + its options. Empty option rows are ignored. */
    private function validated(Request $request): array
    {
        $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'title' => ['required', 'string', 'max:255'],
            'scenario_type' => ['required', Rule::in(array_keys(Scenario::TYPES))],
            'setup_content' => ['required', 'string'],
            'options' => ['required', 'array', 'max:'.self::MAX_OPTIONS],
            'options.*.id' => ['nullable', 'integer'],
            'options.*.option_text' => ['nullable', 'string', 'max:255'],
            'options.*.feedback' => ['nullable', 'required_with:options.*.option_text', 'string', 'max:1000'],
            ...$this->imageRules(),
        ], [
            'options.*.feedback.required_with' => 'Write feedback explaining why this option is safe or unsafe.',
            'image.mimes' => 'Upload a JPG, PNG, WEBP or GIF image (SVG files are not allowed for security reasons).',
        ]);

        $options = collect($request->input('options', []))
            ->filter(fn ($o) => filled($o['option_text'] ?? null))
            ->map(fn ($o) => [
                'id' => $o['id'] ?? null,
                'option_text' => $o['option_text'],
                'feedback' => $o['feedback'],
                'is_safe' => ! empty($o['is_safe']),
            ])->values();

        if ($options->count() < 2) {
            throw ValidationException::withMessages(['options' => 'Add at least 2 answer options.']);
        }
        if (! $options->contains('is_safe', true)) {
            throw ValidationException::withMessages(['options' => 'At least one option must be marked as the safe choice.']);
        }

        return [
            'scenario' => $request->only(['topic_id', 'title', 'scenario_type', 'setup_content', 'image_alt']),
            'options' => $options->all(),
        ];
    }
}
