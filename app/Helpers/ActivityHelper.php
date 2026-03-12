<?php

use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\ActivityLogger;

if (! function_exists('logActivity')) {
    function logActivity(string $message, $model = null, array $properties = [], ?string $logName = null)
    {
        $defaultProperties = [
            'ip' => request()->ip(),
            'browser' => request()->header('User-Agent'),
        ];

        if ($model) {
            $modelAttributes = $model->toArray(); // ambil semua kolom model
            $properties = array_merge($defaultProperties, $modelAttributes, $properties);
        } else {
            $properties = array_merge($defaultProperties, $properties);
        }

        activity($logName ?? 'user')
            ->causedBy(Auth::user())
            ->performedOn($model)
            ->withProperties($properties)
            ->log($message);
    }
}
