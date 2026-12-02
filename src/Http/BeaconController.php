<?php

namespace LaravelBeacon\Http;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

/**
 * /{path}/{key}     takes the site down and shows the maintenance page.
 * /{path}/{key}/up  brings it back up and redirects home.
 *
 * Both are idempotent. Any key mismatch is a plain 404.
 */
class BeaconController extends Controller
{
    public function __invoke(Request $request, string $key, ?string $action = null)
    {
        $expected = (string) config('beacon.key');

        abort_if(strlen($expected) < 32 || ! hash_equals($expected, $key), 404);

        if ($action === 'up') {
            if (app()->isDownForMaintenance()) {
                Artisan::call('up');
                Log::warning('Beacon: site brought up', ['ip' => $request->ip()]);
            }

            return redirect('/', 303)->header('Cache-Control', 'no-store, private');
        }

        $view = $this->view();
        $retry = (int) config('beacon.retry', 60);

        if (! app()->isDownForMaintenance()) {
            // The key doubles as the bypass path: visiting /{key} while down
            // sets a cookie that lets you browse the live site.
            Artisan::call('down', [
                '--secret' => $expected,
                '--render' => $view,
                '--retry' => $retry,
            ]);
            Log::warning('Beacon: site taken down', ['ip' => $request->ip()]);
        }

        return response()
            ->view($view, [], 503)
            ->header('Retry-After', (string) $retry)
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    private function view(): string
    {
        $view = (string) config('beacon.view');

        return $view !== '' && View::exists($view) ? $view : 'beacon::down';
    }
}
