<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\InboxEmail;
use App\Models\Topic;
use Illuminate\Database\Seeder;

/**
 * Loads the 4 topics from database/seeders/content/*.php, the phishing inbox emails and the final exam.
 * Each topic: 4 lessons + 1 follow-up review lesson, 1 quiz (10 questions x 4 choices, 5 of them
 * image-based), and 4 simulated scenarios. Images live in public/images/training/.
 */
class TrainingContentSeeder extends Seeder
{
    private const TOPICS = ['phishing', 'social-engineering', 'unsafe-downloads', 'weak-authentication'];

    public function run(): void
    {
        foreach (self::TOPICS as $file) {
            $data = require __DIR__."/content/{$file}.php";

            $topic = Topic::create($data['topic']);

            // Regular lessons (order 1, 2, 3, ...) + the follow-up review lesson.
            foreach ($data['lessons'] as $i => $lesson) {
                $topic->lessons()->create($lesson + ['order' => $i + 1, 'is_followup' => false]);
            }
            $topic->lessons()->create($data['followup'] + ['order' => count($data['lessons']) + 1, 'is_followup' => true]);

            // Quiz -> questions -> choices
            $quiz = $topic->quiz()->create(['title' => $data['quiz']['title'], 'passing_score' => 70]);
            foreach ($data['quiz']['questions'] as $q) {
                $question = $quiz->questions()->create([
                    'question_text' => $q['question'],
                    'explanation' => $q['explanation'],
                    'image_path' => $q['image'] ?? null,
                    'image_alt' => $q['image_alt'] ?? null,
                ]);
                foreach ($q['choices'] as $i => $text) {
                    $question->choices()->create(['choice_text' => $text, 'is_correct' => $i === $q['correct']]);
                }
            }

            // Scenarios -> options
            foreach ($data['scenarios'] as $s) {
                $scenario = $topic->scenarios()->create([
                    'title' => $s['title'],
                    'scenario_type' => $s['type'],
                    'setup_content' => $s['content'],
                    'image_path' => $s['image'] ?? null,
                    'image_alt' => $s['image_alt'] ?? null,
                ]);
                foreach ($s['options'] as [$text, $isSafe, $feedback]) {
                    $scenario->options()->create(['option_text' => $text, 'is_safe' => $isSafe, 'feedback' => $feedback]);
                }
            }
        }

        // Phishing inbox simulation
        $topicIds = Topic::pluck('id', 'slug');
        foreach (require __DIR__.'/content/inbox.php' as $i => $email) {
            InboxEmail::create(collect($email)->except('topic')->all() + [
                'topic_id' => $topicIds[$email['topic']],
                'order' => $i + 1,
            ]);
        }

        // Final assessment exam (questions are drawn from the topic quizzes above)
        Exam::create([
            'title' => 'SecureMind Final Assessment Exam',
            'description' => 'A timed exam with random questions from every topic, many based on screenshots of realistic attacks. Pass it to earn the Security Awareness Program certificate.',
            'questions_per_topic' => 5,
            'passing_score' => 75,
            'time_limit_minutes' => 30,
            'is_active' => true,
        ]);
    }
}
