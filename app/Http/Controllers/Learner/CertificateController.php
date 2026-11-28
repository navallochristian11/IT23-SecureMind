<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CertificateController extends Controller
{
    public function __construct(private CertificateService $certificates) {}

    /** "My Certificates": earned certificates (with verification codes) and the ones still locked. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $topics = Topic::has('quiz')->with('quiz')->orderBy('id')->get();

        // Issue any certificate that was earned but not issued yet (e.g. data from before certificates were stored).
        foreach ($topics as $topic) {
            $this->certificates->issueTopicIfEarned($user, $topic);
        }

        $certificates = $user->certificates()->with('topic')->get()
            ->sortBy(fn ($c) => [$c->isProgram() ? 0 : 1, $c->topic_id])->values();

        return view('learn.certificates', [
            'certificates' => $certificates,
            'lockedTopics' => $topics->reject(fn ($t) => $certificates->contains('topic_id', $t->id))
                ->map(fn ($t) => ['topic' => $t, 'progress' => $user->topicProgress($t), 'passed' => $user->hasPassedQuiz($t)]),
            'hasProgram' => $certificates->contains(fn ($c) => $c->isProgram()),
        ]);
    }

    /** PDF certificate for a topic - only after all lessons are done AND the topic quiz is passed. */
    public function show(Request $request, Topic $topic): Response
    {
        $certificate = $this->certificates->issueTopicIfEarned($request->user(), $topic);

        if (! $certificate) {
            return redirect()->route('learn.topics.show', $topic)
                ->with('error', 'Complete all lessons and pass the quiz to unlock this certificate.');
        }

        return $this->certificates->stream($certificate);
    }
}
