<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    protected function logActivity(string $action, ?Model $subject = null, ?array $properties = null): void
    {
        ActivityLog::log($action, $subject, $properties);
    }

    protected function logCreation(Model $subject): void
    {
        $this->logActivity('created', $subject, $subject->toArray());
    }

    protected function logUpdate(Model $subject, array $old): void
    {
        $changes = $subject->getChanges();
        $this->logActivity('updated', $subject, ['old' => $old, 'changes' => $changes]);
    }

    protected function logDeletion(Model $subject): void
    {
        $this->logActivity('deleted', $subject, $subject->toArray());
    }
}
