<?php

namespace Nanovision\LaravelWebCron;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Nanovision\SignedCache\SignedCache;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class CronController
{
    public function __invoke(Request $request): Response
    {
        $authorizer = config('laravel-web-cron.authorizer');
        abort_unless(is_string($authorizer) && is_subclass_of($authorizer, RunAuthorizer::class), 404);

        $cookie = config('laravel-web-cron.compatibility_cookie');
        $provided = $_COOKIE[$cookie['name']] ?? null;
        abort_unless(is_string($provided) && $provided === $cookie['value'] && app($authorizer)->allows($request), 404);

        $filter = $request->has('filter') ? ($request->input('filter') ?? '') : null;
        abort_unless($filter === null || is_string($filter), 400);

        $reportCookie = config('laravel-web-cron.report_cookie');
        $showReport = SignedCache::check($reportCookie['name'], $reportCookie['max_age_seconds']);
        $output = new BufferedOutput();
        $schedule = null;
        $ignoreUserAbort = ignore_user_abort(true);
        ob_start();
        $request->attributes->set(self::class, true);

        try {
            $request->attributes->remove(config('laravel-web-cron.request_log_attribute'));

            if ($filter !== null) {
                // withSchedule callbacks run when the Artisan application is first initialized.
                Artisan::all();
                $schedule = app(Schedule::class);
                app()->instance(Schedule::class, new FilteredSchedule($schedule, $filter));
            }

            $status = Artisan::call('schedule:run', [], $output) === 0 ? 200 : 500;
        } catch (Throwable $exception) {
            report($exception);
            $status = 500;
            $showReport = false;
        } finally {
            $request->attributes->remove(self::class);
            $directOutput = ob_get_clean();
            if ($schedule !== null) {
                app()->instance(Schedule::class, $schedule);
            }
            ignore_user_abort((bool) $ignoreUserAbort);
        }

        return response(
            $showReport ? $output->fetch() . $directOutput : '',
            $status,
            ['Content-Type' => 'text/plain; charset=UTF-8'],
        );
    }
}
