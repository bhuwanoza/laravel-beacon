<?php

return [
    /*
     * The secret. 32+ characters, or the endpoint is disabled (every request 404s).
     * Generate one with: openssl rand -hex 24
     *
     * A fallback default is baked in below so projects work without any env.
     * OVERRIDE it per project by setting BEACON_KEY — the default is shared across
     * every install of this package and should not be relied on as truly secret.
     */
    'key' => env('BEACON_KEY', 'c4e8d8165016640b951e583b9224d4675008a76bd82e7bc4'),

    /*
     * URL prefix. The links become /{path}/{key} and /{path}/{key}/up.
     */
    'path' => env('BEACON_PATH', '_beacon'),

    /*
     * View shown to visitors while down. Falls back to the package's own
     * plain page when the app has no such view.
     */
    'view' => env('BEACON_VIEW', 'errors.503'),

    /*
     * Seconds sent in the Retry-After header while down.
     */
    'retry' => 60,

    /*
     * Requests per minute allowed to the endpoint, per IP.
     */
    'throttle' => 10,
];
