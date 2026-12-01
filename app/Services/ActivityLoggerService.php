<?php

namespace App\Services;

use App\Enums\ActivityType;
use App\Models\ActivityLog;

class ActivityLoggerService
{
    /**
     * @var array<string, mixed>
     */
    private array $properties = [];

    /**
     * Properties to be logged with the activity.
     *
     * @param  array<string, mixed>  $properties
     */
    public function withProperties(array $properties): self
    {
        $this->properties = $properties;

        return $this;
    }

    /**
     * Log an activity to the database.
     */
    public function log(ActivityType $type): void
    {
        ActivityLog::create([
            'type' => $type,
            'user_ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => $this->properties,
        ]);

        // The real-time facade reuses this instance, so don't leak properties into the next log.
        $this->properties = [];
    }

    /**
     * Get the number of times an activity was logged.
     */
    public function count(ActivityType $type): int
    {
        return ActivityLog::ofType($type)->count();
    }
}
