<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;

/**
 * Loads the 4 topics from database/seeders/content/*.php.
 * Each topic: 3 lessons + 1 follow-up review lesson, 1 quiz (5 questions x 4 choices), 2 scenarios.
 */
class TrainingContentSeeder extends Seeder
{
    private const TOPICS = ['phishing', 'social-engineering', 'unsafe-downloads', 'weak-authentication'];

    public function run(): void
    {
        foreach (self::TOPICS as $file) {
            $data = require __DIR__."/content/{$file}.php";

            $topic = Topic::create($data['topic']);

            // Regular lessons (order 1, 2, 3) + the follow-up review lesson.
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
                ]);
                foreach ($s['options'] as [$text, $isSafe, $feedback]) {
                    $scenario->options()->create(['option_text' => $text, 'is_safe' => $isSafe, 'feedback' => $feedback]);
                }
            }
        }
    }
}
