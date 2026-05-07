<?php

namespace App\Modules\Shared\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;

trait SoftDeleteWithAudit
{
    use SoftDeletes;

    public static function bootSoftDeleteWithAudit(): void
    {
        static::deleting(function ($model) {
            activity()
                ->performedOn($model)
                ->withProperties(['restorable' => true])
                ->log('Soft deleted: ' . class_basename($model));
        });

        static::restoring(function ($model) {
            activity()
                ->performedOn($model)
                ->log('Restored: ' . class_basename($model));
        });
    }
}
