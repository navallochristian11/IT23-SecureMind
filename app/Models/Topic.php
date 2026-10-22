<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Topic extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'icon'];

    /** Use the slug in URLs: /learn/topics/phishing */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('is_followup')->orderBy('order');
    }

    /** Normal lessons (count toward progress and certificates). */
    public function regularLessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->where('is_followup', false)->orderBy('order');
    }

    /** Review lessons recommended after a missed quiz / unsafe scenario choice. */
    public function followupLessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->where('is_followup', true)->orderBy('order');
    }

    /** Each topic has one assessment quiz. */
    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function scenarios(): HasMany
    {
        return $this->hasMany(Scenario::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }
}
