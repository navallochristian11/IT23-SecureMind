<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Signs a user out of their other devices (password changed or reset, account deactivated).
 * Works with the "database" session driver used by SecureMind; also rotates the
 * "remember me" token so remembered browsers must log in again.
 */
class UserSessions
{
    /** @return int number of other sessions that were ended */
    public static function endOtherSessions(User $user, ?string $keepSessionId = null): int
    {
        $user->forceFill(['remember_token' => Str::random(60)])->saveQuietly();

        if (config('session.driver') !== 'database') {
            return 0;
        }

        return DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->when($keepSessionId, fn ($q) => $q->where('id', '!=', $keepSessionId))
            ->delete();
    }
}
