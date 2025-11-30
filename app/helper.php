<?php

if (! function_exists('getServices')) {
    function getServices()
    {
        // If the Service model isn't available (autoload not ready), return an empty collection
        if (! class_exists(\App\Models\Service::class)) {
            return collect([]);
        }

        // Use fully-qualified class to avoid issues with use/import ordering
        return \App\Models\Service::orderBy('title', 'ASC')->where('status', 1)->get();
    }
}
