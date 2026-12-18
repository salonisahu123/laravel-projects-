<?php

namespace App\Helpers;

use App\Models\Project;

class ProjectLockHelper
{
    public static function isLocked(Project $project): bool
    {
        return in_array($project->status, [
            'completed',
            'rejected',
        ]);
    }

    public static function message(Project $project): string
    {
        if ($project->status === 'completed') {
            return 'This project is completed and locked. Reopen the project to make changes.';
        }

        if ($project->status === 'rejected') {
            return 'This project is rejected and locked. Reopen the project to make changes.';
        }

        return 'This project is locked.';
    }
}