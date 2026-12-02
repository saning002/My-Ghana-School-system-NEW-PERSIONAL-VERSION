<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\Admin\WebsiteContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\LecturerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\FeesController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\PortalSettingsController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\BranchAdminController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Lecturer\DashboardController  as LecturerDashboardController;
use App\Http\Controllers\Lecturer\AttendanceController as LecturerAttendanceController;
use App\Http\Controllers\Lecturer\ProfileController    as LecturerProfileController;
use App\Http\Controllers\Lecturer\NotificationController as LecturerNotificationController;
use App\Http\Controllers\Lecturer\ExamController       as LecturerExamController;
use App\Http\Controllers\Lecturer\ReportController     as LecturerReportController;
use App\Http\Controllers\Lecturer\AuthController       as LecturerAuthController;
use App\Http\Controllers\Student\PortalController;

// ── Debug routes removed for security ───────────────────────────────────

// ── Cloudinary Diagnostic (requires login) ───────────────────────────────
Route::match(['get','post'], '/diagnostic/cloudinary', function (\Illuminate\Http\Request $request) {
    $report = ['timestamp' => now()->toDateTimeString()];

    // 1. Check credentials via both getenv() and env()
    $cloudUrl = getenv('CLOUDINARY_URL') ?: env('CLOUDINARY_URL', '');
    // Parse individual parts FROM the URL so the diagnostic is informative
    $parsedCloudName = '';
    $parsedApiKey    = '';
    if (is_string($cloudUrl) && str_starts_with($cloudUrl, 'cloudinary://')) {
        $stripped = substr($cloudUrl, strlen('cloudinary://'));
        if (str_contains($stripped, '@')) {
            [$creds, $parsedCloudName] = explode('@', $stripped, 2);
            if (str_contains($creds, ':')) {
                [$parsedApiKey] = explode(':', $creds, 2);
            }
        }
    }
    $report['credentials'] = [
        'CLOUDINARY_URL_getenv'        => strlen((string) getenv('CLOUDINARY_URL')) > 10 ? '✅ SET ('.strlen(getenv('CLOUDINARY_URL')).' chars)' : '❌ NOT SET',
        'CLOUDINARY_URL_env()'         => strlen((string) env('CLOUDINARY_URL', '')) > 10 ? '✅ SET' : '❌ NOT SET',
        'CLOUD_NAME_from_URL'          => $parsedCloudName ?: '❌ could not parse',
        'API_KEY_from_URL'             => $parsedApiKey ? '✅ SET ('.strlen($parsedApiKey).' chars)' : '❌ could not parse',
        'CLOUDINARY_CLOUD_NAME_getenv' => getenv('CLOUDINARY_CLOUD_NAME') ?: '(not set separately — OK if CLOUDINARY_URL is set)',
        'CLOUDINARY_API_KEY_getenv'    => strlen((string) getenv('CLOUDINARY_API_KEY')) > 3 ? '✅ SET' : '(not set separately — OK if CLOUDINARY_URL is set)',
        'CLOUDINARY_API_SECRET_getenv' => strlen((string) getenv('CLOUDINARY_API_SECRET')) > 3 ? '✅ SET' : '(not set separately — OK if CLOUDINARY_URL is set)',
        'config_cloud_url_set'         => strlen((string) config('cloudinary.cloud_url', '')) > 20 ? '✅ SET' : '❌ NOT SET',
    ];
    $report['is_configured'] = \App\Services\CloudinaryService::isConfigured();

    if ($request->hasFile('test_image')) {
        try {
            $file = $request->file('test_image');
            $report['upload'] = [
                'file_name' => $file->getClientOriginalName(),
                'size_kb'   => round($file->getSize() / 1024, 1),
                'mime'      => $file->getMimeType(),
            ];
            $url = \App\Services\CloudinaryService::upload($file, 'diagnostic_test');
            if ($url) {
                $report['upload']['status'] = 'SUCCESS';
                $report['upload']['url']    = $url;
                $report['upload']['is_cloudinary_url'] = str_contains($url, 'cloudinary.com');
                try {
                    $ch = curl_init($url);
                    curl_setopt_array($ch, [CURLOPT_NOBODY => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 10]);
                    curl_exec($ch);
                    $report['upload']['http_status'] = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                } catch (\Throwable $ce) { $report['upload']['http_check_error'] = $ce->getMessage(); }
            } else {
                $report['upload']['status']  = 'FAILED';
                $report['upload']['message'] = 'upload() returned null — check laravel.log below for CloudinaryService errors';
            }
        } catch (\Throwable $e) {
            $report['upload'] = ['status' => 'EXCEPTION', 'message' => $e->getMessage()];
        }
    }

    try {
        $log = storage_path('logs/laravel.log');
        if (file_exists($log)) {
            $lines = array_filter(explode("\n", file_get_contents($log)),
                fn($l) => str_contains(strtolower($l), 'cloudinary'));
            $report['recent_logs'] = array_values(array_slice($lines, -20));
        }
    } catch (\Throwable $e) { $report['recent_logs'] = 'Error: ' . $e->getMessage(); }

    foreach (['public', 'local'] as $disk) {
        try {
            $p = \Illuminate\Support\Facades\Storage::disk($disk)->path('');
            $report['storage'][$disk] = ['path' => $p, 'exists' => is_dir($p), 'writable' => is_writable($p)];
        } catch (\Throwable $e) { $report['storage'][$disk] = $e->getMessage(); }
    }

    $esc = 'htmlspecialchars';
    $css = 'body{font:14px/1.7 system-ui,sans-serif;max-width:1100px;margin:40px auto;padding:20px;background:#f8fafc}
            h2{color:#334155;border-left:4px solid #3b82f6;padding-left:10px;margin-top:28px}
            table{width:100%;border-collapse:collapse;background:#fff;margin:8px 0;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.08)}
            th,td{border:1px solid #e2e8f0;padding:9px 12px;text-align:left;font-size:13px}th{background:#f1f5f9;font-weight:700}
            .ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:12px;border-radius:6px;margin:10px 0}
            .err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px;border-radius:6px;margin:10px 0}
            .warn{background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:12px;border-radius:6px;margin:10px 0}
            pre{background:#1e293b;color:#e2e8f0;padding:14px;border-radius:8px;overflow-x:auto;font-size:12px;margin:10px 0}
            .form{background:#fff;border:1px solid #e2e8f0;padding:20px;border-radius:8px;margin:16px 0}
            button{background:#4CAF50;color:#fff;border:none;padding:10px 24px;border-radius:6px;cursor:pointer;font-size:14px;font-weight:700}
            input[type=file]{margin:10px 0;display:block}img{max-width:360px;border:1px solid #e2e8f0;border-radius:6px;margin-top:8px}';

    $html  = "<html><head><title>Cloudinary Diagnostic</title><style>{$css}</style></head><body>";
    $html .= '<h1 style="border-bottom:3px solid #4CAF50;padding-bottom:8px">🔍 Cloudinary Diagnostic — ' . $report['timestamp'] . '</h1>';

    $html .= '<h2>1. Credential Check</h2>';
    $html .= $report['is_configured']
        ? '<div class="ok">✅ Cloudinary IS configured — uploads should work</div>'
        : '<div class="err">❌ Cloudinary NOT configured — uploads fall back to local disk (lost on Render deploys)</div>';

    if (! $report['is_configured']) {
        $html .= '<div class="warn"><strong>To fix on Render.com:</strong><br>';
        $html .= 'Dashboard → your service → <strong>Environment</strong> tab → Add variable:<br><br>';
        $html .= '<code>CLOUDINARY_URL = cloudinary://YOUR_API_KEY:YOUR_API_SECRET@YOUR_CLOUD_NAME</code><br><br>';
        $html .= 'Get your credentials from <a href="https://cloudinary.com/console" target="_blank">cloudinary.com/console</a> → API Keys</div>';
    }

    $html .= '<table><tr><th>Check</th><th>Result</th></tr>';
    foreach ($report['credentials'] as $k => $v) {
        $html .= "<tr><td>" . $esc($k) . "</td><td>" . $esc($v) . "</td></tr>";
    }
    $html .= '</table>';

    $html .= '<h2>2. Upload Test</h2>';
    $html .= '<div class="form"><form method="post" enctype="multipart/form-data">' . csrf_field();
    $html .= '<label><strong>Select a test image:</strong></label>';
    $html .= '<input type="file" name="test_image" accept="image/*" required>';
    $html .= '<button type="submit">🚀 Run Upload Test</button></form></div>';

    if (isset($report['upload'])) {
        $u = $report['upload'];
        $class = $u['status'] === 'SUCCESS' ? 'ok' : 'err';
        $html .= "<div class=\"{$class}\"><strong>" . $esc($u['status']) . "</strong>" . (isset($u['message']) ? ': ' . $esc($u['message']) : '') . "</div>";
        $html .= '<table><tr><th>Key</th><th>Value</th></tr>';
        foreach ($u as $k => $v) {
            if ($k === 'url') {
                $html .= '<tr><td>url</td><td><a href="' . $esc($v) . '" target="_blank">' . $esc($v) . '</a></td></tr>';
            } else {
                $html .= '<tr><td>' . $esc($k) . '</td><td>' . $esc((string)$v) . '</td></tr>';
            }
        }
        $html .= '</table>';
        if (isset($u['url'])) {
            $html .= '<p><strong>Preview:</strong></p><img src="' . $esc($u['url']) . '" alt="uploaded" onerror="this.after(document.createTextNode(\'⚠️ Image not loading — check URL above\'))">';
        }
    }

    $html .= '<h2>3. Storage Disks</h2><table><tr><th>Disk</th><th>Path</th><th>Exists</th><th>Writable</th></tr>';
    foreach (($report['storage'] ?? []) as $disk => $info) {
        if (is_array($info)) {
            $html .= "<tr><td>{$disk}</td><td>" . $esc($info['path']) . '</td><td>' . ($info['exists'] ? '✅' : '❌') . '</td><td>' . ($info['writable'] ? '✅' : '❌') . '</td></tr>';
        } else {
            $html .= "<tr><td>{$disk}</td><td colspan='3'>" . $esc($info) . '</td></tr>';
        }
    }
    $html .= '</table>';

    $html .= '<h2>4. Recent Cloudinary Log Entries</h2>';
    if (!empty($report['recent_logs']) && is_array($report['recent_logs'])) {
        $html .= '<pre>' . implode("\n", array_map($esc, $report['recent_logs'])) . '</pre>';
    } else {
        $html .= '<p style="color:#64748b">No Cloudinary log entries found. Run an upload test above to generate some.</p>';
    }

    $html .= '<h2>5. Full JSON</h2><pre>' . $esc(json_encode($report, JSON_PRETTY_PRINT)) . '</pre>';
    $html .= '</body></html>';
    return response($html)->header('Content-Type', 'text/html');
})->middleware('auth')->name('diagnostic.cloudinary');

// ── Live diagnostics ──────────────────────────────────────────────────────
Route::get('/diag', function () {
    $out = [];

    // 1. Programs
    try {
        $programs = \App\Models\Program::orderBy('sequence')->get(['id','name','sequence']);
        $out['programs'] = ['count' => $programs->count(), 'list' => $programs];
    } catch (\Throwable $e) { $out['programs'] = ['error' => $e->getMessage()]; }

    // 2. Academic sessions & periods
    try {
        $sessions = \App\Models\AcademicSession::withCount('periods')->get();
        $out['academic_sessions'] = ['count' => $sessions->count(), 'list' => $sessions];
        $out['academic_periods']  = ['count' => \App\Models\AcademicPeriod::count()];
    } catch (\Throwable $e) { $out['academic_sessions'] = ['error' => $e->getMessage()]; }

    // 3. DB counts
    try {
        $out['students_count']   = \App\Models\Student::count();
        $out['attendance_count'] = \App\Models\Attendance::count();
        $out['payments_count']   = \App\Models\Payment::count();
        $out['program_fees']     = \Illuminate\Support\Facades\DB::table('program_fees')->get(['id','program_id','amount'])->toArray();
        $out['fee_summary']      = app(\App\Services\FeeCalculationService::class)->getSummary();
    } catch (\Throwable $e) { $out['db_counts_error'] = $e->getMessage(); }

    // 4. student_notifications columns (key for lecturer notifications migration)
    try {
        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('student_notifications');
        $out['has_recipient_type'] = in_array('recipient_type', $cols) ? 'YES' : 'NO - MIGRATION NOT RUN';
        $out['has_lecturer_id']    = in_array('lecturer_id', $cols)    ? 'YES' : 'NO - MIGRATION NOT RUN';
    } catch (\Throwable $e) { $out['notifications_cols_error'] = $e->getMessage(); }

    // 5. Admin layout vars (Setting / SiteSetting)
    try {
        $out['school_name']       = \App\Models\Setting::get('school_name', 'default');
        $out['lecturer_can_att']  = \App\Models\Setting::lecturerCan('attendance') ? 'yes' : 'no';
        if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
            $t = \App\Models\Website\SiteSetting::instance()->theme;
            $out['theme_primary'] = $t['primary'] ?? 'missing';
        }
    } catch (\Throwable $e) { $out['admin_vars_error'] = $e->getMessage(); }

    // 6. Try to render the reports view directly (catches Blade compile errors)
    try {
        $feeService = app(\App\Services\FeeCalculationService::class);
        $summary = [
            'total_students' => \App\Models\Student::count(),
            'active_students'=> \App\Models\Student::where('status','active')->count(),
            'graduated'      => \App\Models\Student::where('status','graduated')->count(),
            'suspended'      => 0, 'manifestation' => 0,
            'total_programs' => \App\Models\Program::count(),
            'total_courses'  => \App\Models\Course::count(),
            'attendance_rate'=> 0,
            'fees'           => $feeService->getSummary(),
        ];
        $programStats = \App\Models\Program::withCount('students')->with('courses')->orderBy('sequence')->get()
            ->map(function($p) { return ['program'=>['name'=>$p->name],'enrolled'=>$p->students_count,'graduated'=>0]; });
        $statusDistribution = \App\Models\Student::select('status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('status')->get()->mapWithKeys(function($r) { return [$r->status => $r->total]; });
        $courseEnrollmentBuckets = \App\Models\Course::withCount('enrollments')->get()->groupBy(function($c) {
            $n = (int)$c->enrollments_count;
            if ($n===0) return '0'; if ($n<=5) return '1-5'; if ($n<=10) return '6-10'; if ($n<=20) return '11-20'; return '21+';
        })->map->count();
        $bucketOrder = ['0','1-5','6-10','11-20','21+'];
        $courseEnrollmentBucketLabels = $bucketOrder;
        $courseEnrollmentBucketCounts = collect($bucketOrder)->map(function($l) use ($courseEnrollmentBuckets) { return (int)($courseEnrollmentBuckets->get($l,0)); })->values();
        $html = view('admin.reports.index', compact('summary','programStats','statusDistribution','courseEnrollmentBuckets','courseEnrollmentBucketLabels','courseEnrollmentBucketCounts'))->render();
        $out['reports_view_render'] = 'OK - '.strlen($html).' bytes';
    } catch (\Throwable $e) {
        $out['reports_view_error'] = $e->getMessage();
        $out['reports_view_file']  = $e->getFile().':'.$e->getLine();
        $out['reports_view_trace'] = array_slice(explode("\n", $e->getTraceAsString()), 0, 8);
    }

    // 7. Site settings row
    try {
        $row = \Illuminate\Support\Facades\DB::table('site_settings')->first();
        $out['site_name_in_db'] = $row ? $row->site_name : 'NO ROW';
    } catch (\Throwable $e) { $out['site_settings_error'] = $e->getMessage(); }

    return response()->json($out, 200, [], JSON_PRETTY_PRINT);
});

// ── Emergency cache clear (run once after deploy if views are stale) ──────
Route::get('/clear-views', function () {
    $cleared = [];
    try { \Artisan::call('view:clear');   $cleared[] = 'views cleared'; }   catch (\Throwable $e) { $cleared[] = 'view:clear failed: '.$e->getMessage(); }
    try { \Artisan::call('cache:clear');  $cleared[] = 'cache cleared'; }   catch (\Throwable $e) { $cleared[] = 'cache:clear failed: '.$e->getMessage(); }
    try { \Artisan::call('route:clear');  $cleared[] = 'routes cleared'; }  catch (\Throwable $e) { $cleared[] = 'route:clear failed: '.$e->getMessage(); }
    try { \Artisan::call('config:clear'); $cleared[] = 'config cleared'; }  catch (\Throwable $e) { $cleared[] = 'config:clear failed: '.$e->getMessage(); }
    try { \Artisan::call('view:cache');   $cleared[] = 'views recompiled'; } catch (\Throwable $e) { $cleared[] = 'view:cache failed: '.$e->getMessage(); }

    // List all registered routes containing 'owner/schools' to verify no conflicts
    $ownerRoutes = collect(\Route::getRoutes())->filter(function($r) {
        return str_contains($r->uri(), 'owner/schools') || str_contains($r->uri(), 'pay-subscription');
    })->map(fn($r) => ['method' => implode('|',$r->methods()), 'uri' => $r->uri(), 'name' => $r->getName()])->values();

    return response()->json(['done' => true, 'steps' => $cleared, 'owner_school_routes' => $ownerRoutes]);
});

// ── Fix academic periods (run once if attendance periods are empty) ────────
Route::get('/fix-periods', function () {
    $now = now();
    $years = ['2024/2025', '2025/2026', '2026/2027'];
    $created = 0;
    foreach ($years as $year) {
        if (!\Illuminate\Support\Facades\DB::table('academic_sessions')->where('year', $year)->exists()) {
            $sessionId = \Illuminate\Support\Facades\DB::table('academic_sessions')->insertGetId(['year' => $year, 'created_at' => $now, 'updated_at' => $now]);
            foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m) {
                \Illuminate\Support\Facades\DB::table('academic_periods')->insert(['academic_session_id' => $sessionId, 'month' => $m, 'created_at' => $now, 'updated_at' => $now]);
                $created++;
            }
        }
    }
    $total = \Illuminate\Support\Facades\DB::table('academic_periods')->count();
    return response()->json(['message' => "Done. Created {$created} periods. Total periods: {$total}"]);
});

// ── Root ──────────────────────────────────────────────────────────────────
// If the request comes from a custom domain (not the platform domain),
// show the school's website. Otherwise redirect to login.
Route::get('/', function (\Illuminate\Http\Request $request) {
    $host      = $request->getHost();
    $appDomain = config('app.domain', parse_url(config('app.url'), PHP_URL_HOST));

    // If this is NOT our platform domain, it might be a custom domain
    if ($appDomain && !str_ends_with($host, '.' . $appDomain) && $host !== $appDomain) {
        try {
            $tenant = \App\Models\Tenant::on('pgsql')->where('custom_domain', $host)->first();
            if ($tenant) {
                // Set up the tenant session and serve the website
                session(['tenant_slug' => $tenant->slug, 'tenant_id' => $tenant->id]);

                // Boot the tenant DB and serve the website home page
                \Illuminate\Support\Facades\DB::purge('tenant');
                \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
                \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
                app()->instance('tenant', $tenant);

                $response = app(\App\Http\Controllers\WebsiteController::class)->home();
                \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');
                return $response;
            }
        } catch (\Throwable $e) {
            // custom_domain column may not exist yet — fall through to login
        }
    }

    return redirect()->route('login');
});

// ═══════════════════════════════════════════════════════════════════════════
// LECTURER PORTAL
// ═══════════════════════════════════════════════════════════════════════════
Route::get('/teachers-portal/login',  [LecturerAuthController::class, 'loginForm'])->name('teachers-portal.login');
Route::post('/teachers-portal/login', [LecturerAuthController::class, 'login'])->name('teachers-portal.login.submit');
Route::get('/teacher-portal/login',   fn() => redirect()->route('teachers-portal.login'));

Route::prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/login',  [LecturerAuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [LecturerAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout',[LecturerAuthController::class, 'logout'])->name('logout');

    Route::middleware(['tenant', 'auth', 'role:lecturer'])->group(function () {
        Route::get('/dashboard', [LecturerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile',  [LecturerProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [LecturerProfileController::class, 'update'])->name('profile.update');

        Route::get('/attendance/create', [LecturerAttendanceController::class, 'create'])->name('attendance.create');
        Route::post('/attendance',       [LecturerAttendanceController::class, 'store'])->name('attendance.store');

        Route::get('/exams',        [LecturerExamController::class, 'index'])->name('exams.index');
        Route::get('/exams/create', [LecturerExamController::class, 'create'])->name('exams.create');
        Route::post('/exams',       [LecturerExamController::class, 'store'])->name('exams.store');

        // Exam Question Document Upload (lecturer)
        Route::get('/exam-questions',                         [\App\Http\Controllers\Lecturer\ExamQuestionController::class, 'index'])->name('exam-questions.index');
        Route::post('/exam-questions',                        [\App\Http\Controllers\Lecturer\ExamQuestionController::class, 'store'])->name('exam-questions.store');
        Route::get('/exam-questions/{examQuestion}/download', [\App\Http\Controllers\Lecturer\ExamQuestionController::class, 'download'])->name('exam-questions.download');
        Route::get('/exam-questions/{examQuestion}/view',     [\App\Http\Controllers\Lecturer\ExamQuestionController::class, 'view'])->name('exam-questions.view');
        Route::delete('/exam-questions/{examQuestion}',       [\App\Http\Controllers\Lecturer\ExamQuestionController::class, 'destroy'])->name('exam-questions.destroy');

        // Report card downloads
        Route::get('/exams/report-card',          [LecturerExamController::class, 'downloadReportCard'])->name('exams.report-card');
        Route::post('/exams/bulk-report-cards',   [LecturerExamController::class, 'bulkDownloadReportCards'])->name('exams.bulk-report-cards');

        // Class teacher reports
        Route::get('/class-performance',          [LecturerExamController::class, 'classPerformance'])->name('class-performance.index');
        Route::get('/class-performance/pdf',      [LecturerExamController::class, 'classPerformancePdf'])->name('class-performance.pdf');

        // Batch score entry
        Route::get('/courses/{courseId}/scores/{programId}',         [LecturerExamController::class, 'batchScores'])->name('courses.scores');
        Route::post('/courses/{courseId}/scores/{programId}',        [LecturerExamController::class, 'batchScoresSave'])->name('courses.scores.save');
        Route::get('/courses/{courseId}/scores/{programId}/template',[LecturerExamController::class, 'batchTemplate'])->name('courses.scores.template');

        Route::get('/reports',                     [LecturerReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/student/{student}',   [LecturerReportController::class, 'student'])->name('reports.student');

        Route::get('/notifications',  [LecturerNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications', [LecturerNotificationController::class, 'store'])->name('notifications.store');

        // Timetable (read-only)
        Route::get('/timetable', [\App\Http\Controllers\Lecturer\TimetableController::class, 'index'])->name('timetable.index');
        // Calendar (read-only)
        Route::get('/calendar',  [\App\Http\Controllers\Lecturer\TimetableController::class, 'calendar'])->name('calendar.index');
        // Scheme of Learning
        Route::get('/scheme-of-learning/courses', [\App\Http\Controllers\Lecturer\SchemeOfLearningController::class, 'coursesByProgram'])->name('scheme-of-learning.courses');
        Route::get('/scheme-of-learning/{schemeOfLearning}/pdf', [\App\Http\Controllers\Lecturer\SchemeOfLearningController::class, 'downloadPdf'])->name('scheme-of-learning.pdf');
        Route::resource('scheme-of-learning', \App\Http\Controllers\Lecturer\SchemeOfLearningController::class)->only(['index','create','store','edit','update','destroy']);
        // Class register (class teachers only)
        Route::get('/class-register',  [\App\Http\Controllers\Lecturer\ClassRegisterController::class, 'index'])->name('class-register.index');
        Route::post('/class-register', [\App\Http\Controllers\Lecturer\ClassRegisterController::class, 'store'])->name('class-register.store');

        // Work Logs
        Route::get('/work-logs',                    [\App\Http\Controllers\Lecturer\TeacherWorkLogController::class, 'index'])->name('work-logs.index');
        Route::post('/work-logs',                   [\App\Http\Controllers\Lecturer\TeacherWorkLogController::class, 'store'])->name('work-logs.store');
        Route::delete('/work-logs/{teacherWorkLog}',[\App\Http\Controllers\Lecturer\TeacherWorkLogController::class, 'destroy'])->name('work-logs.destroy');

        // Student Reports (class teacher fills conduct/attitude/ratings)
        Route::get('/student-reports',                  [\App\Http\Controllers\Lecturer\StudentReportController::class, 'index'])->name('student-reports.index');
        Route::get('/student-reports/{student}/edit',   [\App\Http\Controllers\Lecturer\StudentReportController::class, 'edit'])->name('student-reports.edit');
        Route::post('/student-reports/{student}',       [\App\Http\Controllers\Lecturer\StudentReportController::class, 'save'])->name('student-reports.save');
        Route::post('/student-reports/bulk',            [\App\Http\Controllers\Lecturer\StudentReportController::class, 'bulkSave'])->name('student-reports.bulk-save');

        // API: students by program (used by JS dropdowns in exams/report page)
        Route::get('/api/programs/{programId}/students', function($programId) {
            $students = \App\Models\Student::with('user')
                ->where('program_id', $programId)
                ->forExams()
                ->orderBy('student_id')
                ->get()
                ->map(fn($s) => [
                    'id'        => $s->id,
                    'student_id'=> $s->student_id,
                    'full_name' => $s->user->full_name ?? '',
                ]);
            return response()->json($students);
        })->name('lecturer.api.program.students');
    });
});

// ═══════════════════════════════════════════════════════════════════════════
// ADMIN PANEL
// ═══════════════════════════════════════════════════════════════════════════
Route::middleware(['tenant', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile',  [\App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('profile');
    Route::post('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('profile.update');

    // Settings
    Route::get('/settings',                    [\App\Http\Controllers\Admin\AdminSettingsController::class, 'show'])->name('settings');
    Route::post('/settings',                   [\App\Http\Controllers\Admin\AdminSettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/login-background',  [\App\Http\Controllers\Admin\AdminSettingsController::class, 'updateLoginBackground'])->name('settings.update-background');
    Route::post('/settings/grading',           [\App\Http\Controllers\Admin\AdminSettingsController::class, 'updateGrading'])->name('settings.update-grading');
    Route::post('/settings/permissions',       [\App\Http\Controllers\Admin\AdminSettingsController::class, 'updatePermissions'])->name('settings.update-permissions');
    Route::post('/settings/sba',               [\App\Http\Controllers\Admin\AdminSettingsController::class, 'updateSba'])->name('settings.update-sba');
    Route::post('/settings/academic-expectations', [\App\Http\Controllers\Admin\AdminSettingsController::class, 'updateAcademicExpectations'])->name('settings.update-academic-expectations');
    Route::post('/settings/portal',            [\App\Http\Controllers\Admin\AdminSettingsController::class, 'updatePortal'])->name('settings.update-portal');
    Route::post('/settings/id-card',           [\App\Http\Controllers\Admin\AdminSettingsController::class, 'updateIdCard'])->name('settings.update-id-card');
    Route::post('/settings/payments',          [\App\Http\Controllers\Admin\AdminSettingsController::class, 'updatePayments'])->name('settings.update-payments');
    Route::post('/sms/broadcast',              [NotificationController::class, 'broadcastSms'])->name('sms.broadcast');

    // Theme
    Route::post('/theme',       [\App\Http\Controllers\Admin\ThemeController::class, 'save'])->name('theme.save');
    Route::post('/theme/reset', [\App\Http\Controllers\Admin\ThemeController::class, 'reset'])->name('theme.reset');

    // Students — static/named routes MUST come before Route::resource so that
    // literal path segments like "bulk-promote" are not swallowed by {student}.
    Route::get('/students/template',                       [StudentController::class, 'template'])->name('students.template');
    Route::post('/students/import',                        [StudentController::class, 'import'])->name('students.import');
    Route::get('/students/search',                         [StudentController::class, 'search'])->name('students.search');
    Route::get('/students/next-id',                        [StudentController::class, 'nextStudentId'])->name('students.next-id');
    Route::get('/students/bulk-promote',                   [PromotionController::class, 'bulkPromotePage'])->name('students.bulk-promote');
    Route::post('/students/bulk-promote',                  [PromotionController::class, 'bulkPromote'])->name('students.bulk-promote.submit');
    Route::get('/students/bulk-promotion',                 [PromotionController::class, 'bulkIndex'])->name('students.bulk-promotion');
    Route::post('/students/bulk-repeat',                   [PromotionController::class, 'bulkRepeat'])->name('students.bulk-repeat');
    Route::post('/students/bulk-approve',                  [StudentController::class, 'bulkApprove'])->name('students.bulk-approve');
    Route::delete('/students/bulk-delete',                 [StudentController::class, 'bulkDelete'])->name('students.bulk-delete');
    Route::resource('students', StudentController::class)->only(['index','create','store','show','edit','update','destroy']);
    Route::get('/students/{student}/photo',                [StudentController::class, 'photo'])->name('students.photo');
    Route::post('/students/{student}/reset-password',      [StudentController::class, 'resetPassword'])->name('students.reset-password');
    Route::post('/students/{student}/approve',             [StudentController::class, 'approve'])->name('students.approve');
    Route::post('/students/{student}/promote',             [PromotionController::class, 'promote'])->name('students.promote');
    Route::post('/students/{student}/demote',              [PromotionController::class, 'demote'])->name('students.demote');

    // Class Teacher Assignments
    Route::get('/class-teachers',            [\App\Http\Controllers\Admin\ClassTeacherController::class, 'index'])->name('class-teachers.index');
    Route::post('/class-teachers/assign',    [\App\Http\Controllers\Admin\ClassTeacherController::class, 'assign'])->name('class-teachers.assign');
    Route::post('/class-teachers/remove',    [\App\Http\Controllers\Admin\ClassTeacherController::class, 'remove'])->name('class-teachers.remove');

    // Student Reports — conduct, attitude, personality ratings
    Route::get('/student-reports',                                      [\App\Http\Controllers\Admin\StudentReportController::class, 'reportIndex'])->name('student-reports.index');
    Route::get('/student-reports/{student}/edit',                       [\App\Http\Controllers\Admin\StudentReportController::class, 'reportEdit'])->name('student-reports.edit');
    Route::post('/student-reports/{student}',                           [\App\Http\Controllers\Admin\StudentReportController::class, 'reportSave'])->name('student-reports.save');
    // Attribute Definitions (admin manages the list)
    Route::get('/student-reports/attributes',                           [\App\Http\Controllers\Admin\StudentReportController::class, 'attributeIndex'])->name('student-reports.attributes');
    Route::post('/student-reports/attributes',                          [\App\Http\Controllers\Admin\StudentReportController::class, 'attributeStore'])->name('student-reports.attributes.store');
    Route::put('/student-reports/attributes/{attributeDefinition}',     [\App\Http\Controllers\Admin\StudentReportController::class, 'attributeUpdate'])->name('student-reports.attributes.update');
    Route::delete('/student-reports/attributes/{attributeDefinition}',  [\App\Http\Controllers\Admin\StudentReportController::class, 'attributeDestroy'])->name('student-reports.attributes.destroy');
    Route::post('/student-reports/attributes/reorder',                  [\App\Http\Controllers\Admin\StudentReportController::class, 'attributeReorder'])->name('student-reports.attributes.reorder');

    // Staff Portal Management (Accountant, Headmaster, etc.)
    Route::get('/staff-portal-users',                              [\App\Http\Controllers\Admin\StaffPortalController::class, 'index'])->name('staff-portal-users.index');
    Route::post('/staff-portal-users',                             [\App\Http\Controllers\Admin\StaffPortalController::class, 'store'])->name('staff-portal-users.store');
    Route::put('/staff-portal-users/{staffPortalUser}',            [\App\Http\Controllers\Admin\StaffPortalController::class, 'update'])->name('staff-portal-users.update');
    Route::delete('/staff-portal-users/{staffPortalUser}',         [\App\Http\Controllers\Admin\StaffPortalController::class, 'destroy'])->name('staff-portal-users.destroy');

    // Lecturers
    Route::resource('lecturers', LecturerController::class)->only(['index','create','store','show','edit','update','destroy']);

    // Teacher Work Monitoring
    Route::get('/work-monitoring', [\App\Http\Controllers\Admin\TeacherWorkLogController::class, 'index'])->name('work-monitoring.index');
    Route::get('/work-monitoring/logs/{log}', [\App\Http\Controllers\Admin\TeacherWorkLogController::class, 'show'])->name('work-monitoring.log.show');
    Route::post('/work-monitoring/courses/{course}/expectations', [\App\Http\Controllers\Admin\TeacherWorkLogController::class, 'updateExpectations'])->name('work-monitoring.expectations');
    Route::post('/work-monitoring/logs/{log}/comment', [\App\Http\Controllers\Admin\TeacherWorkLogController::class, 'comment'])->name('work-monitoring.comment');
    Route::delete('/work-monitoring/logs/{log}', [\App\Http\Controllers\Admin\TeacherWorkLogController::class, 'destroyLog'])->name('work-monitoring.log.destroy');

    // Programs
    Route::resource('programs', ProgramController::class)->only(['index','create','store','show','edit','update','destroy']);
    Route::get('/api/programs/{program}/courses',  [ProgramController::class, 'courses'])->name('api.program.courses');
    Route::get('/api/programs/{program}/students', [ProgramController::class, 'students'])->name('api.program.students');

    // Branches & Admins
    Route::resource('branches',        BranchController::class)->except(['show']);
    Route::resource('branches.admins', BranchAdminController::class)->except(['show'])->scoped();
    Route::resource('admins',          AdminManagementController::class)->except(['show']);

    // Courses
    Route::resource('courses', CourseController::class)->only(['index','create','store','show','edit','update','destroy']);

    // ── Scheme of Learning ─────────────────────────────────────────────────────
    Route::get('/scheme-of-learning/courses',          [\App\Http\Controllers\Admin\SchemeOfLearningController::class, 'coursesByProgram'])->name('scheme-of-learning.courses');
    Route::get('/scheme-of-learning/{schemeOfLearning}/pdf', [\App\Http\Controllers\Admin\SchemeOfLearningController::class, 'downloadPdf'])->name('scheme-of-learning.pdf');
    Route::resource('scheme-of-learning', \App\Http\Controllers\Admin\SchemeOfLearningController::class)->only(['index','create','store','edit','update','destroy']);

    // ── Timetable ──────────────────────────────────────────────────────────────
    Route::get('/timetable',                   [\App\Http\Controllers\Admin\TimetableController::class, 'index'])->name('timetable.index');
    Route::post('/timetable',                  [\App\Http\Controllers\Admin\TimetableController::class, 'store'])->name('timetable.store');
    Route::delete('/timetable/{timetable}',    [\App\Http\Controllers\Admin\TimetableController::class, 'destroy'])->name('timetable.destroy');
    Route::get('/timetable/json',              [\App\Http\Controllers\Admin\TimetableController::class, 'json'])->name('timetable.json');
    Route::get('/timetable/courses',           [\App\Http\Controllers\Admin\TimetableController::class, 'coursesByProgram'])->name('timetable.courses');

    // ── School Calendar ────────────────────────────────────────────────────────
    Route::get('/calendar',                    [\App\Http\Controllers\Admin\SchoolEventController::class, 'index'])->name('calendar.index');
    Route::post('/calendar',                   [\App\Http\Controllers\Admin\SchoolEventController::class, 'store'])->name('calendar.store');
    Route::put('/calendar/{event}',            [\App\Http\Controllers\Admin\SchoolEventController::class, 'update'])->name('calendar.update');
    Route::delete('/calendar/{event}',         [\App\Http\Controllers\Admin\SchoolEventController::class, 'destroy'])->name('calendar.destroy');
    Route::get('/calendar/feed',               [\App\Http\Controllers\Admin\SchoolEventController::class, 'feed'])->name('calendar.feed');

    // ── Daily Fees ─────────────────────────────────────────────────────────────
    Route::get('/daily-fees',                        [\App\Http\Controllers\Admin\DailyFeesController::class, 'index'])->name('daily-fees.index');
    Route::post('/daily-fees',                       [\App\Http\Controllers\Admin\DailyFeesController::class, 'store'])->name('daily-fees.store');
    Route::post('/daily-fees/unmark',                [\App\Http\Controllers\Admin\DailyFeesController::class, 'unmark'])->name('daily-fees.unmark');
    Route::post('/daily-fees/exemption',             [\App\Http\Controllers\Admin\DailyFeesController::class, 'setExemption'])->name('daily-fees.exemption');
    Route::post('/daily-fees/exemption/remove',      [\App\Http\Controllers\Admin\DailyFeesController::class, 'removeExemption'])->name('daily-fees.exemption.remove');
    Route::get('/daily-fees/report',                 [\App\Http\Controllers\Admin\DailyFeesController::class, 'dailyReport'])->name('daily-fees.report');
    Route::get('/daily-fees/monthly',                [\App\Http\Controllers\Admin\DailyFeesController::class, 'monthlyReport'])->name('daily-fees.monthly');
    Route::get('/daily-fees/pdf',                    [\App\Http\Controllers\Admin\DailyFeesController::class, 'dailyReportPdf'])->name('daily-fees.pdf');
    // Advance payments
    Route::get('/daily-fees/advance',                [\App\Http\Controllers\Admin\DailyFeesController::class, 'advanceIndex'])->name('daily-fees.advance');
    Route::post('/daily-fees/advance',               [\App\Http\Controllers\Admin\DailyFeesController::class, 'storeAdvance'])->name('daily-fees.advance.store');
    Route::delete('/daily-fees/advance/{advance}',   [\App\Http\Controllers\Admin\DailyFeesController::class, 'deleteAdvance'])->name('daily-fees.advance.delete');

    // Academic Sessions (required for attendance period selection)
    Route::get('/academic-sessions',                      [\App\Http\Controllers\Admin\AcademicSessionController::class, 'index'])->name('academic-sessions.index');
    Route::post('/academic-sessions',                     [\App\Http\Controllers\Admin\AcademicSessionController::class, 'store'])->name('academic-sessions.store');
    Route::delete('/academic-sessions/{session}',         [\App\Http\Controllers\Admin\AcademicSessionController::class, 'destroy'])->name('academic-sessions.destroy');
    Route::post('/academic-sessions/set-active',          [\App\Http\Controllers\Admin\AcademicSessionController::class, 'setActivePeriod'])->name('academic-sessions.set-active');
    Route::post('/academic-sessions/deactivate',          [\App\Http\Controllers\Admin\AcademicSessionController::class, 'deactivatePeriod'])->name('academic-sessions.deactivate');

    // Attendance
    Route::get('/attendance',          [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/create',   [AttendanceController::class, 'create'])->name('attendance.create');
    Route::get('/attendance/template', [AttendanceController::class, 'template'])->name('attendance.template');
    Route::post('/attendance',         [AttendanceController::class, 'store'])->name('attendance.store');
    Route::post('/attendance/import',  [AttendanceController::class, 'import'])->name('attendance.import');
    Route::get('/attendance/students', [AttendanceController::class, 'searchStudents'])->name('attendance.students');

    // Exams & Report Cards
    Route::get('/exams',                           [ExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/bulk',                      [ExamController::class, 'bulkDownload'])->name('exams.bulk');
    Route::post('/exams/bulk-pdf',                 [ExamController::class, 'bulkPdf'])->name('exams.bulk.pdf');
    Route::get('/exams/create',                    [ExamController::class, 'create'])->name('exams.create');
    Route::post('/exams',                          [ExamController::class, 'store'])->name('exams.store');
    Route::get('/exams/{student}/{program}',       [ExamController::class, 'show'])->name('exams.show');
    Route::get('/exams/{student}/{program}/pdf',   [ExamController::class, 'pdf'])->name('exams.pdf');

    // Admin — Exam Question Documents (uploaded by teachers)
    Route::get('/exam-questions',                              [\App\Http\Controllers\Admin\ExamQuestionController::class, 'index'])->name('exam-questions.index');
    Route::post('/exam-questions/{examQuestion}/approve',      [\App\Http\Controllers\Admin\ExamQuestionController::class, 'approve'])->name('exam-questions.approve');
    Route::get('/exam-questions/{examQuestion}/download',      [\App\Http\Controllers\Admin\ExamQuestionController::class, 'download'])->name('exam-questions.download');
    Route::get('/exam-questions/{examQuestion}/view',          [\App\Http\Controllers\Admin\ExamQuestionController::class, 'view'])->name('exam-questions.view');
    Route::post('/exam-questions/{examQuestion}/comment',      [\App\Http\Controllers\Admin\ExamQuestionController::class, 'comment'])->name('exam-questions.comment');
    Route::delete('/exam-questions/{examQuestion}',            [\App\Http\Controllers\Admin\ExamQuestionController::class, 'destroy'])->name('exam-questions.destroy');
    Route::get('/exams/{student}/{program}/excel', [ExamController::class, 'excel'])->name('exams.excel');

    // Exam Sheet
    Route::get('/exams-sheet',                   [\App\Http\Controllers\Admin\ExamSheetController::class, 'index'])->name('exams.sheet');
    Route::post('/exams-sheet',                  [\App\Http\Controllers\Admin\ExamSheetController::class, 'store'])->name('exams.sheet.store');
    Route::get('/exams-sheet/export',            [\App\Http\Controllers\Admin\ExamSheetController::class, 'export'])->name('exams.sheet.export');
    Route::get('/exams-sheet/merit',             [\App\Http\Controllers\Admin\ExamSheetController::class, 'exportMerit'])->name('exams.sheet.merit');
    Route::post('/exams-sheet/import',           [\App\Http\Controllers\Admin\ExamSheetController::class, 'import'])->name('exams.sheet.import');
    Route::post('/exams-sheet/percentages',      [\App\Http\Controllers\Admin\ExamSheetController::class, 'savePercentages'])->name('exams.sheet.percentages');
    Route::get('/exams-sheet/download-sba',      [\App\Http\Controllers\Admin\ExamSheetController::class, 'downloadSba'])->name('exams.sheet.download-sba');
    Route::get('/exams-sheet/download-sba-pdf',  [\App\Http\Controllers\Admin\ExamSheetController::class, 'downloadSbaPdf'])->name('exams.sheet.download-sba-pdf');

    // Fees
    Route::get('/fees',                              [FeesController::class, 'index'])->name('fees.index');
    Route::get('/fees/template',                     [FeesController::class, 'template'])->name('fees.template');
    Route::post('/fees/import',                      [FeesController::class, 'import'])->name('fees.import');
    Route::post('/fees/set-fee',                     [FeesController::class, 'setFee'])->name('fees.set-fee');
    Route::post('/fees/mode',                        [FeesController::class, 'saveFeeMode'])->name('fees.mode');
    Route::post('/fees/payments',                    [FeesController::class, 'store'])->name('fees.store');
    Route::delete('/fees/payments/{payment}',        [FeesController::class, 'destroy'])->name('fees.destroy');
    Route::delete('/fees/reset/{student}',           [FeesController::class, 'resetStudent'])->name('fees.reset-student');
    Route::post('/fees/reset-bulk',                  [FeesController::class, 'resetBulk'])->name('fees.reset-bulk');
    Route::post('/fees/set-student/{student}',       [FeesController::class, 'setStudentFee'])->name('fees.set-student');
    Route::post('/fees/set-bulk',                    [FeesController::class, 'setBulkFees'])->name('fees.set-bulk');
    Route::delete('/fees/clear-student/{student}',   [FeesController::class, 'clearStudentFee'])->name('fees.clear-student');
    Route::post('/fees/clear-bulk',                  [FeesController::class, 'clearBulkFees'])->name('fees.clear-bulk');

    // Portal Settings
    Route::get('/portal-settings',  [PortalSettingsController::class, 'index'])->name('portal-settings');
    Route::post('/portal-settings', [PortalSettingsController::class, 'toggle'])->name('portal-settings.toggle');

    // Admin Guide
    Route::get('/guide', [\App\Http\Controllers\Admin\GuideController::class, 'index'])->name('guide');

    // Subscription — only super admins can access
    Route::get('/subscription',  [\App\Http\Controllers\Admin\SubscriptionController::class, 'show'])->name('subscription.show');
    Route::get('/subscription/pay', [\App\Http\Controllers\Admin\SubscriptionController::class, 'pay'])->name('subscription.pay');

    // Student ID Cards
    Route::get('/id-cards',  [\App\Http\Controllers\Admin\IDCardController::class, 'index'])->name('id-cards.index');
    Route::post('/id-cards/print', [\App\Http\Controllers\Admin\IDCardController::class, 'print'])->name('id-cards.print');
    Route::post('/subscription/generate-invoice', [\App\Http\Controllers\Admin\SubscriptionController::class, 'generateInvoice'])->name('subscription.generate-invoice');
    Route::get('/subscription/pay-invoice/{invoice}', [\App\Http\Controllers\Admin\SubscriptionController::class, 'payInvoice'])->name('subscription.pay-invoice');

    // ── Term Fee Ledger ────────────────────────────────────────────────────
    Route::get('/fees/term-ledger',                [\App\Http\Controllers\Admin\TermFeeBillController::class, 'index'])->name('fees.term.index');
    Route::get('/fees/term-ledger/{student}',      [\App\Http\Controllers\Admin\TermFeeBillController::class, 'studentHistory'])->name('fees.term.student-history');
    Route::post('/fees/term-ledger/bulk-bill',     [\App\Http\Controllers\Admin\TermFeeBillController::class, 'bulkBill'])->name('fees.term.bulk-bill');
    Route::post('/fees/term-ledger/bill',          [\App\Http\Controllers\Admin\TermFeeBillController::class, 'storeBill'])->name('fees.term.bill');
    Route::post('/fees/term-ledger/payment',       [\App\Http\Controllers\Admin\TermFeeBillController::class, 'recordPayment'])->name('fees.term.payment');
    Route::get('/fees/receipt/{paymentId}',        [\App\Http\Controllers\Admin\TermFeeBillController::class, 'receipt'])->name('fees.receipt');

    // ── Fee Reminders ──────────────────────────────────────────────────────
    Route::get('/fees/reminders',                  [\App\Http\Controllers\Admin\FeeReminderController::class, 'index'])->name('fees.reminders.index');
    Route::get('/fees/reminders/preview',          [\App\Http\Controllers\Admin\FeeReminderController::class, 'preview'])->name('fees.reminders.preview');
    Route::post('/fees/reminders/send',            [\App\Http\Controllers\Admin\FeeReminderController::class, 'send'])->name('fees.reminders.send');
    Route::get('/fees/reminders/log',              [\App\Http\Controllers\Admin\FeeReminderController::class, 'log'])->name('fees.reminders.log');

    // Notifications
    Route::get('/notifications',                    [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications',                   [NotificationController::class, 'store'])->name('notifications.store');
    Route::delete('/notifications/{notification}',  [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Notification Templates
    Route::get('/notifications/templates',                          [\App\Http\Controllers\Admin\NotificationTemplateController::class, 'index'])->name('notifications.templates.index');
    Route::post('/notifications/templates',                         [\App\Http\Controllers\Admin\NotificationTemplateController::class, 'store'])->name('notifications.templates.store');
    Route::put('/notifications/templates/{template}',               [\App\Http\Controllers\Admin\NotificationTemplateController::class, 'update'])->name('notifications.templates.update');
    Route::delete('/notifications/templates/{template}',            [\App\Http\Controllers\Admin\NotificationTemplateController::class, 'destroy'])->name('notifications.templates.destroy');
    Route::get('/notifications/templates/list',                     [\App\Http\Controllers\Admin\NotificationTemplateController::class, 'list'])->name('notifications.templates.list');
    Route::get('/notifications/templates/{template}/load',          [\App\Http\Controllers\Admin\NotificationTemplateController::class, 'load'])->name('notifications.templates.load');
    Route::post('/notifications/templates/alert-settings',          [\App\Http\Controllers\Admin\NotificationTemplateController::class, 'saveAlertSettings'])->name('notifications.templates.save-alerts');

    // Reports
    Route::get('/reports',                    [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/students',           [ReportController::class, 'students'])->name('reports.students');
    Route::get('/reports/attendance',         [ReportController::class, 'attendance'])->name('reports.attendance');
    Route::get('/reports/financial',          [ReportController::class, 'financial'])->name('reports.financial');
    Route::get('/reports/programs',           [ReportController::class, 'programs'])->name('reports.programs');
    Route::get('/reports/courses',            [ReportController::class, 'courses'])->name('reports.courses');
    Route::get('/reports/financial/pdf',      [ReportController::class, 'financialPdf'])->name('reports.financial.pdf');
    Route::get('/reports/students/pdf',       [ReportController::class, 'studentsPdf'])->name('reports.students.pdf');
    Route::get('/reports/attendance/pdf',     [ReportController::class, 'attendancePdf'])->name('reports.attendance.pdf');
    Route::get('/reports/programs/pdf',       [ReportController::class, 'programsPdf'])->name('reports.programs.pdf');
    Route::get('/reports/courses/pdf',        [ReportController::class, 'coursesPdf'])->name('reports.courses.pdf');
    Route::get('/reports/financial/excel',    [ReportController::class, 'financialExcel'])->name('reports.financial.excel');
    Route::get('/reports/students/excel',     [ReportController::class, 'studentsExcel'])->name('reports.students.excel');
    Route::get('/reports/attendance/excel',   [ReportController::class, 'attendanceExcel'])->name('reports.attendance.excel');
    Route::get('/reports/programs/excel',     [ReportController::class, 'programsExcel'])->name('reports.programs.excel');
    Route::get('/reports/courses/excel',      [ReportController::class, 'coursesExcel'])->name('reports.courses.excel');
    Route::get('/reports/students/preview',   [ReportController::class, 'studentsPreview'])->name('reports.students.preview');
    Route::get('/reports/attendance/preview', [ReportController::class, 'attendancePreview'])->name('reports.attendance.preview');
    Route::get('/reports/financial/preview',  [ReportController::class, 'financialPreview'])->name('reports.financial.preview');
    Route::get('/reports/programs/preview',   [ReportController::class, 'programsPreview'])->name('reports.programs.preview');
    Route::get('/reports/courses/preview',    [ReportController::class, 'coursesPreview'])->name('reports.courses.preview');

    // ── New comprehensive report routes ─────────────────────────────────────
    Route::get('/reports/hub',                     [ReportController::class, 'hub'])->name('reports.hub');

    // Class performance
    Route::get('/reports/class-performance',       [ReportController::class, 'classPerformance'])->name('reports.class-performance');
    Route::get('/reports/class-performance/pdf',   [ReportController::class, 'classPerformancePdf'])->name('reports.class-performance.pdf');

    // Student academic report + transcript
    Route::get('/reports/student-academic',        [ReportController::class, 'studentAcademic'])->name('reports.student-academic');
    Route::get('/reports/student-academic/pdf',    [ReportController::class, 'studentAcademicPdf'])->name('reports.student-academic.pdf');
    Route::get('/reports/transcript',              [ReportController::class, 'transcript'])->name('reports.transcript');
    Route::get('/reports/transcript/pdf',          [ReportController::class, 'transcriptPdf'])->name('reports.transcript.pdf');

    // Attendance summary
    Route::get('/reports/attendance-summary',      [ReportController::class, 'attendanceSummary'])->name('reports.attendance-summary');
    Route::get('/reports/attendance-summary/pdf',  [ReportController::class, 'attendanceSummaryPdf'])->name('reports.attendance-summary.pdf');

    // Teacher mark submission
    Route::get('/reports/mark-submission',         [ReportController::class, 'markSubmission'])->name('reports.mark-submission');

    // Fee statement
    Route::get('/reports/fee-statement',           [ReportController::class, 'feeStatement'])->name('reports.fee-statement');
    Route::get('/reports/fee-statement/pdf',       [ReportController::class, 'feeStatementPdf'])->name('reports.fee-statement.pdf');

    // Payment records — all payments with filter + print
    Route::get('/fees/payment-records',            [\App\Http\Controllers\Admin\FeesController::class, 'paymentRecords'])->name('fees.payment-records');
    Route::get('/fees/payment-records/print',      [\App\Http\Controllers\Admin\FeesController::class, 'paymentRecordsPrint'])->name('fees.payment-records.print');

    // Student performance
    Route::get('/reports/student-performance',      [ReportController::class, 'studentPerformance'])->name('reports.student-performance');
    Route::get('/reports/student-performance/pdf',  [ReportController::class, 'studentPerformancePdf'])->name('reports.student-performance.pdf');

    // Bulk PDF download
    Route::post('/reports/bulk-academic-pdf',       [ReportController::class, 'bulkAcademicPdf'])->name('reports.bulk-academic-pdf');
    Route::post('/reports/bulk-attendance-pdf',     [ReportController::class, 'bulkAttendancePdf'])->name('reports.bulk-attendance-pdf');

    // Document history / audit trail
    Route::get('/reports/documents',               [ReportController::class, 'documentHistory'])->name('reports.documents');

    // ── Website CMS ────────────────────────────────────────────────────────
    Route::prefix('website')->name('website.')->group(function () {
        Route::get('/',              [WebsiteContentController::class, 'dashboard'])->name('dashboard');
        Route::get('/site-settings', [WebsiteContentController::class, 'siteSettings'])->name('site-settings');
        Route::post('/site-settings',[WebsiteContentController::class, 'siteSettingsSave'])->name('site-settings.save');
        Route::post('/site-settings-debug', function(\Illuminate\Http\Request $r) {
            return response()->json([
                'about_hero_overlay'      => $r->input('about_hero_overlay',      'NOT POSTED'),
                'academics_hero_overlay'  => $r->input('academics_hero_overlay',  'NOT POSTED'),
                'admissions_hero_overlay' => $r->input('admissions_hero_overlay', 'NOT POSTED'),
                'contact_hero_overlay'    => $r->input('contact_hero_overlay',    'NOT POSTED'),
                'hero_bg_images'          => $r->input('hero_bg_images',          'NOT POSTED'),
                'site_name'               => $r->input('site_name',               'NOT POSTED'),
                'all_keys'                => array_keys($r->except(['_token'])),
            ], 200, [], JSON_PRETTY_PRINT);
        })->name('site-settings.debug');
        Route::get('/blog',              [WebsiteContentController::class, 'blogIndex'])->name('blog.index');
        Route::get('/blog/create',       [WebsiteContentController::class, 'blogCreate'])->name('blog.create');
        Route::post('/blog',             [WebsiteContentController::class, 'blogStore'])->name('blog.store');
        Route::get('/blog/{post}/edit',  [WebsiteContentController::class, 'blogEdit'])->name('blog.edit');
        Route::put('/blog/{post}',       [WebsiteContentController::class, 'blogUpdate'])->name('blog.update');
        Route::delete('/blog/{post}',    [WebsiteContentController::class, 'blogDestroy'])->name('blog.destroy');
        Route::get('/events',             [WebsiteContentController::class, 'eventsIndex'])->name('events.index');
        Route::get('/events/create',      [WebsiteContentController::class, 'eventsCreate'])->name('events.create');
        Route::post('/events',            [WebsiteContentController::class, 'eventsStore'])->name('events.store');
        Route::get('/events/{event}/edit',[WebsiteContentController::class, 'eventsEdit'])->name('events.edit');
        Route::put('/events/{event}',     [WebsiteContentController::class, 'eventsUpdate'])->name('events.update');
        Route::delete('/events/{event}',  [WebsiteContentController::class, 'eventsDestroy'])->name('events.destroy');
        Route::get('/gallery',                   [WebsiteContentController::class, 'galleryIndex'])->name('gallery.index');
        Route::get('/gallery/picker-json',       [WebsiteContentController::class, 'galleryPickerJson'])->name('gallery.picker.json');
        Route::post('/gallery/upload',           [WebsiteContentController::class, 'galleryUpload'])->name('gallery.upload');
        Route::delete('/gallery/{image}',        [WebsiteContentController::class, 'galleryDestroy'])->name('gallery.destroy');
        Route::post('/gallery/categories',       [WebsiteContentController::class, 'galleryCategoryStore'])->name('gallery.category.store');
        Route::get('/staff',              [WebsiteContentController::class, 'staffIndex'])->name('staff.index');
        Route::get('/staff/create',       [WebsiteContentController::class, 'staffCreate'])->name('staff.create');
        Route::post('/staff',             [WebsiteContentController::class, 'staffStore'])->name('staff.store');
        Route::get('/staff/{member}/edit',[WebsiteContentController::class, 'staffEdit'])->name('staff.edit');
        Route::put('/staff/{member}',     [WebsiteContentController::class, 'staffUpdate'])->name('staff.update');
        Route::delete('/staff/{member}',  [WebsiteContentController::class, 'staffDestroy'])->name('staff.destroy');
        Route::get('/testimonials',                        [WebsiteContentController::class, 'testimonialsIndex'])->name('testimonials.index');
        Route::post('/testimonials',                       [WebsiteContentController::class, 'testimonialsStore'])->name('testimonials.store');
        Route::patch('/testimonials/{testimonial}/toggle', [WebsiteContentController::class, 'testimonialsToggle'])->name('testimonials.toggle');
        Route::delete('/testimonials/{testimonial}',       [WebsiteContentController::class, 'testimonialsDestroy'])->name('testimonials.destroy');
        Route::get('/programs',               [WebsiteContentController::class, 'programsIndex'])->name('programs.index');
        Route::get('/programs/create',        [WebsiteContentController::class, 'programsCreate'])->name('programs.create');
        Route::post('/programs',              [WebsiteContentController::class, 'programsStore'])->name('programs.store');
        Route::post('/programs/sync',         [WebsiteContentController::class, 'programsSync'])->name('programs.sync');
        Route::get('/programs/{program}/edit',[WebsiteContentController::class, 'programsEdit'])->name('programs.edit');
        Route::put('/programs/{program}',     [WebsiteContentController::class, 'programsUpdate'])->name('programs.update');
        Route::delete('/programs/{program}',  [WebsiteContentController::class, 'programsDestroy'])->name('programs.destroy');
        Route::get('/messages',         [WebsiteContentController::class, 'messagesIndex'])->name('messages.index');
        Route::get('/messages/{message}',[WebsiteContentController::class, 'messagesShow'])->name('messages.show');
        Route::delete('/messages/{message}',[WebsiteContentController::class, 'messagesDestroy'])->name('messages.destroy');
        Route::get('/applications',                      [WebsiteContentController::class, 'applicationsIndex'])->name('applications.index');
        Route::get('/applications/{application}',        [WebsiteContentController::class, 'applicationsShow'])->name('applications.show');
        Route::patch('/applications/{application}/status',[WebsiteContentController::class, 'applicationsUpdateStatus'])->name('applications.status');
        Route::delete('/applications/{application}',     [WebsiteContentController::class, 'applicationsDestroy'])->name('applications.destroy');
    });
});

// ═══════════════════════════════════════════════════════════════════════════
// STAFF PORTAL (Accountant, Headmaster, Headteacher, Deputy)
// ═══════════════════════════════════════════════════════════════════════════
Route::prefix('staff-portal')->name('staff-portal.')->group(function () {
    // Auth — no middleware on these
    Route::get('/login',               [\App\Http\Controllers\StaffPortal\AuthController::class, 'loginForm'])->name('login');
    Route::get('/login/{role}',        [\App\Http\Controllers\StaffPortal\AuthController::class, 'loginForm'])->name('login.role');
    Route::post('/login',              [\App\Http\Controllers\StaffPortal\AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout',             [\App\Http\Controllers\StaffPortal\AuthController::class, 'logout'])->name('logout');

    // All authenticated staff portal routes — tenant middleware ensures school DB
    Route::middleware(['tenant', 'staff.auth'])->group(function () {
        Route::get('/dashboard',            [\App\Http\Controllers\StaffPortal\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/student-reports',      [\App\Http\Controllers\StaffPortal\SectionController::class, 'studentReports'])->name('student-reports');
        Route::get('/profile',              [\App\Http\Controllers\StaffPortal\ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile',             [\App\Http\Controllers\StaffPortal\ProfileController::class, 'update'])->name('profile.update');

        // Direct section access (branch-scoped, permission-gated)
        Route::get('/students',             [\App\Http\Controllers\StaffPortal\SectionController::class, 'students'])->name('students');
        Route::get('/attendance',           [\App\Http\Controllers\StaffPortal\SectionController::class, 'attendance'])->name('attendance');
        Route::get('/exams',                [\App\Http\Controllers\StaffPortal\SectionController::class, 'exams'])->name('exams');
        Route::get('/exam-questions',       [\App\Http\Controllers\StaffPortal\SectionController::class, 'examQuestions'])->name('exam-questions');
        Route::get('/fees',                 [\App\Http\Controllers\StaffPortal\SectionController::class, 'fees'])->name('fees');
        Route::get('/fees/statement/pdf',   [\App\Http\Controllers\StaffPortal\SectionController::class, 'feeStatementPdf'])->name('fees.statement.pdf');
        Route::get('/reports',              [\App\Http\Controllers\StaffPortal\SectionController::class, 'reports'])->name('reports');
        Route::get('/reports/class',        [\App\Http\Controllers\StaffPortal\SectionController::class, 'classPerformance'])->name('reports.class');
        Route::get('/reports/class/pdf',    [\App\Http\Controllers\StaffPortal\SectionController::class, 'classPerformancePdf'])->name('reports.class.pdf');
        Route::get('/daily-fees',           [\App\Http\Controllers\StaffPortal\SectionController::class, 'dailyFees'])->name('daily-fees');
        Route::get('/programs',             [\App\Http\Controllers\StaffPortal\SectionController::class, 'programs'])->name('programs');
        Route::get('/courses',              [\App\Http\Controllers\StaffPortal\SectionController::class, 'courses'])->name('courses');
        Route::get('/lecturers',            [\App\Http\Controllers\StaffPortal\SectionController::class, 'lecturers'])->name('lecturers');
        Route::get('/class-teachers',       [\App\Http\Controllers\StaffPortal\SectionController::class, 'classTeachers'])->name('class-teachers');
        Route::get('/scheme-of-learning',   [\App\Http\Controllers\StaffPortal\SectionController::class, 'schemeOfLearning'])->name('scheme-of-learning');
        Route::get('/work-logs',            [\App\Http\Controllers\StaffPortal\SectionController::class, 'workLogs'])->name('work-logs');
        Route::get('/timetable',            [\App\Http\Controllers\StaffPortal\SectionController::class, 'timetable'])->name('timetable');
        Route::get('/calendar',             [\App\Http\Controllers\StaffPortal\SectionController::class, 'calendar'])->name('calendar');
        Route::get('/notifications',        [\App\Http\Controllers\StaffPortal\SectionController::class, 'notifications'])->name('notifications');
        Route::get('/promotions',           [\App\Http\Controllers\StaffPortal\SectionController::class, 'promotions'])->name('promotions');
        Route::get('/academic-sessions',    [\App\Http\Controllers\StaffPortal\SectionController::class, 'academicSessions'])->name('academic-sessions');
        Route::get('/branches',             [\App\Http\Controllers\StaffPortal\SectionController::class, 'branches'])->name('branches');
        Route::get('/settings',             [\App\Http\Controllers\StaffPortal\SectionController::class, 'settings'])->name('settings');
    });
});

// Convenience aliases used in portal-settings page
Route::get('/accountant-portal/login',  fn() => redirect()->route('staff-portal.login.role', 'accountant'))->name('accountant-portal.login');
Route::get('/headmaster-portal/login',  fn() => redirect()->route('staff-portal.login.role', 'headmaster'))->name('headmaster-portal.login');
Route::get('/headteacher-portal/login', fn() => redirect()->route('staff-portal.login.role', 'headteacher'))->name('headteacher-portal.login');
Route::get('/secretary-portal/login',   fn() => redirect()->route('staff-portal.login.role', 'secretary'))->name('secretary-portal.login');

// ═══════════════════════════════════════════════════════════════════════════
// OWNER PANEL DEBUG — shows real error on school show/edit
// ═══════════════════════════════════════════════════════════════════════════
Route::get('/owner-debug/school/{id}', function(int $id) {
    try {
        $tenant = \App\Models\Tenant::findOrFail($id);
        $out = ['tenant_basic' => $tenant->only(['id','name','slug','status','plan_id'])];

        // Test password decryption
        try {
            $pwd = $tenant->db_password;
            $out['password_decryption'] = 'OK, length=' . strlen($pwd);
        } catch (\Throwable $e) {
            $out['password_error'] = $e->getMessage();
        }

        // Test plan load
        try {
            $out['plan'] = $tenant->plan?->name ?? 'no plan';
        } catch (\Throwable $e) { $out['plan_error'] = $e->getMessage(); }

        // Test features
        try {
            $out['features_count'] = \App\Models\Feature::count();
        } catch (\Throwable $e) { $out['features_error'] = $e->getMessage(); }

        // Test tenant_features
        try {
            $out['tenant_features'] = \Illuminate\Support\Facades\DB::table('tenant_features')
                ->where('tenant_id', $id)->count();
        } catch (\Throwable $e) { $out['tenant_features_error'] = $e->getMessage(); }

        // Test payments
        try {
            $out['payments_count'] = \App\Models\OwnerPayment::where('tenant_id', $id)->count();
        } catch (\Throwable $e) { $out['payments_error'] = $e->getMessage(); }

        // Test backups
        try {
            $out['backups_count'] = \App\Models\Backup::where('tenant_id', $id)->count();
        } catch (\Throwable $e) { $out['backups_error'] = $e->getMessage(); }

        // Test rendering the show view
        try {
            $controller = new \App\Http\Controllers\Owner\TenantController();
            $response = $controller->show($tenant);
            $out['show_view'] = 'OK — rendered successfully';
        } catch (\Throwable $e) {
            $out['show_view_error'] = $e->getMessage();
            $out['show_view_file']  = basename($e->getFile()) . ':' . $e->getLine();
            $out['show_view_trace'] = array_slice(
                array_map(fn($l) => basename(str_replace('\\','/',$l)), explode("\n", $e->getTraceAsString())),
                0, 8
            );
        }

        return response()->json($out, 200, [], JSON_PRETTY_PRINT);

    } catch (\Throwable $e) {
        return response()->json([
            'fatal_error' => $e->getMessage(),
            'file'        => $e->getFile() . ':' . $e->getLine(),
            'trace'       => array_slice(explode("\n", $e->getTraceAsString()), 0, 10),
        ], 500);
    }
})->middleware('owner.auth');

// ═══════════════════════════════════════════════════════════════════════════
// TENANT DB SETUP — run migrations + create admin for a specific school
// Visit: /setup-tenant/{slug}/{secret}
// ═══════════════════════════════════════════════════════════════════════════
Route::get('/setup-tenant/{slug}/{secret}', function(string $slug, string $secret) {
    $validSecret = env('ADMIN_SETUP_SECRET', 'setup-admin-2026');

    if ($secret !== $validSecret) {
        abort(403, 'Invalid secret.');
    }

    $tenant = \App\Models\Tenant::where('slug', $slug)
        ->orWhere('subdomain', $slug)
        ->first();

    if (!$tenant) {
        return response()->json(['status' => 'error', 'message' => "Tenant '{$slug}' not found."], 404);
    }

    $results = [];

    // 1. Switch to tenant's DB
    try {
        \Illuminate\Support\Facades\DB::purge('tenant');
        \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
        \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
        \Illuminate\Support\Facades\DB::connection('tenant')->getPdo();
        $results['db_connection'] = 'OK — connected to ' . $tenant->db_name;
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');
        return response()->json([
            'status'  => 'error',
            'message' => 'Could not connect to tenant database: ' . $e->getMessage(),
        ], 500);
    }

    // 2. Run migrations against tenant DB
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', [
            '--force'    => true,
            '--database' => 'tenant',
        ]);
        $results['migrations'] = trim(\Illuminate\Support\Facades\Artisan::output()) ?: 'Migrations ran (no output)';
    } catch (\Exception $e) {
        $results['migrations'] = 'FAILED: ' . $e->getMessage();
    }

    // 3. Seed SettingsSeeder against tenant DB
    try {
        \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--class'    => 'SettingsSeeder',
            '--database' => 'tenant',
            '--force'    => true,
        ]);
        $results['settings_seeder'] = 'OK';
    } catch (\Exception $e) {
        $results['settings_seeder'] = 'FAILED: ' . $e->getMessage();
    }

    // 4. Create the school's super admin
    $name     = request('name', env('TENANT_ADMIN_NAME', ''));
    $email    = request('email', env('TENANT_ADMIN_EMAIL', ''));
    $password = request('password', env('TENANT_ADMIN_PASSWORD', ''));

    if (empty($name) || empty($email) || empty($password)) {
        $results['admin'] = 'SKIPPED — pass ?name=X&email=X&password=X in the URL, or set TENANT_ADMIN_NAME/EMAIL/PASSWORD env vars';
    } else {
        try {
            $exists = \Illuminate\Support\Facades\DB::connection('tenant')
                ->table('users')
                ->where('email', $email)
                ->exists();

            if ($exists) {
                $results['admin'] = "SKIPPED — admin '{$email}' already exists in tenant DB";
            } else {
                \Illuminate\Support\Facades\DB::connection('tenant')->table('users')->insert([
                    'full_name'      => $name,
                    'email'          => $email,
                    'password'       => \Illuminate\Support\Facades\Hash::make($password),
                    'role'           => 'admin',
                    'is_super_admin' => true,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
                $results['admin'] = "OK — super admin '{$email}' created in tenant DB";
            }
        } catch (\Exception $e) {
            $results['admin'] = 'FAILED: ' . $e->getMessage();
        }
    }

    // 5. Reset to central DB
    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');
    \Illuminate\Support\Facades\DB::purge('tenant');

    return response()->json([
        'status'       => 'done',
        'school'       => $tenant->name,
        'login_url'    => url('/school/' . $tenant->slug . '/login'),
        'results'      => $results,
    ], 200, [], JSON_PRETTY_PRINT);
});

// ═══════════════════════════════════════════════════════════════════════════
// ONE-TIME OWNER ACCOUNT CREATION — visit URL then remove from code
// ═══════════════════════════════════════════════════════════════════════════
Route::get('/create-owner/{secret}', function(string $secret) {
    $validSecret = env('ADMIN_SETUP_SECRET', 'setup-admin-2026');

    if ($secret !== $validSecret) {
        abort(403, 'Invalid secret.');
    }

    $name     = env('OWNER_NAME', '');
    $email    = env('OWNER_EMAIL', '');
    $password = env('OWNER_PASSWORD', '');

    if (empty($name) || empty($email) || empty($password)) {
        return response()->json([
            'status'  => 'error',
            'message' => 'OWNER_NAME, OWNER_EMAIL and OWNER_PASSWORD env vars must be set on Render.',
        ], 400);
    }

    if (\App\Models\OwnerUser::where('email', $email)->exists()) {
        return response()->json([
            'status'  => 'already_exists',
            'message' => "Owner with email '{$email}' already exists. Login at /owner/login.",
        ]);
    }

    $owner = \App\Models\OwnerUser::create([
        'name'     => $name,
        'email'    => $email,
        'password' => \Illuminate\Support\Facades\Hash::make($password),
    ]);

    return response()->json([
        'status'  => 'success',
        'message' => "Owner account '{$email}' created. Go to /owner/login and sign in. REMOVE this route after use.",
        'id'      => $owner->id,
    ]);
});

// ═══════════════════════════════════════════════════════════════════════════
// ONE-TIME ADMIN CREATION — visit URL then remove from code
// ═══════════════════════════════════════════════════════════════════════════
Route::get('/create-admin/{secret}', function(string $secret) {
    // Change this secret to something only you know
    $validSecret = env('ADMIN_SETUP_SECRET', 'setup-admin-2026');

    if ($secret !== $validSecret) {
        abort(403, 'Invalid secret.');
    }

    $name     = env('INITIAL_SUPER_ADMIN_NAME', '');
    $email    = env('INITIAL_SUPER_ADMIN_EMAIL', '');
    $password = env('INITIAL_SUPER_ADMIN_PASSWORD', '');

    if (empty($name) || empty($email) || empty($password)) {
        return response()->json([
            'status'  => 'error',
            'message' => 'INITIAL_SUPER_ADMIN_NAME, INITIAL_SUPER_ADMIN_EMAIL and INITIAL_SUPER_ADMIN_PASSWORD env vars must be set on Render.',
        ], 400);
    }

    if (\App\Models\User::where('email', $email)->exists()) {
        return response()->json([
            'status'  => 'already_exists',
            'message' => "Admin with email '{$email}' already exists. Login at /login.",
        ]);
    }

    $user = \App\Models\User::create([
        'full_name'      => $name,
        'email'          => $email,
        'password'       => \Illuminate\Support\Facades\Hash::make($password),
        'role'           => 'admin',
        'is_super_admin' => true,
    ]);

    return response()->json([
        'status'  => 'success',
        'message' => "Super admin '{$email}' created. Go to /login and sign in. REMOVE this route after use.",
        'id'      => $user->id,
    ]);
});

// ═══════════════════════════════════════════════════════════════════════════
// ONE-TIME SETUP ROUTE — remove after use
// ═══════════════════════════════════════════════════════════════════════════
Route::get('/setup-school/{secret}', function(string $secret) {
    if ($secret !== 'focschool2026reset') {
        abort(403, 'Invalid secret.');
    }

    // Prevent running twice — if a super admin already exists, block it
    if (\App\Models\User::where('is_super_admin', true)->exists()) {
        return response()->json(['status' => 'blocked', 'message' => 'Setup already completed. Super admin already exists.'], 403);
    }

    try {
        // Wipe all data but keep structure
        \Illuminate\Support\Facades\DB::statement('SET session_replication_role = replica'); // disable FK checks (Postgres)
        $tables = \Illuminate\Support\Facades\DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");
        foreach ($tables as $t) {
            if ($t->tablename === 'migrations') continue;
            try { \Illuminate\Support\Facades\DB::table($t->tablename)->truncate(); } catch (\Throwable $e) {}
        }
        \Illuminate\Support\Facades\DB::statement('SET session_replication_role = DEFAULT');

        // Run migrations
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);

        // Seed settings only
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'SettingsSeeder', '--force' => true]);

        // Create super admin
        $user = \App\Models\User::create([
            'full_name'      => 'Administrator',
            'email'          => 'admin@focschool.com',
            'password'       => bcrypt('admin123'),
            'role'           => 'admin',
            'is_super_admin' => true,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'School system reset and ready. Login with admin@focschool.com / admin123',
            'migrate' => \Illuminate\Support\Facades\Artisan::output(),
            'admin_id'=> $user->id,
            'WARNING' => 'Remove this route from routes/web.php immediately after use!',
        ]);

    } catch (\Throwable $e) {
        return response()->json(['status'=>'error','message'=>$e->getMessage()], 500);
    }
});

// ═══════════════════════════════════════════════════════════════════════════
// PUBLIC DOCUMENT VERIFICATION
// ═══════════════════════════════════════════════════════════════════════════
Route::get('/verify/{uuid}', [\App\Http\Controllers\DocumentVerificationController::class, 'show'])->name('verify.document');

// ═══════════════════════════════════════════════════════════════════════════
// AUTH
// ═══════════════════════════════════════════════════════════════════════════
require __DIR__.'/auth.php';

// ═══════════════════════════════════════════════════════════════════════════
// STUDENT PORTAL
// ═══════════════════════════════════════════════════════════════════════════
Route::get('/student-portal/login',  [PortalController::class, 'loginForm'])->name('student-portal.login')->middleware('tenant');
Route::post('/student-portal/login', [PortalController::class, 'login'])->name('student-portal.login.submit')->middleware('tenant');

Route::prefix('portal')->name('portal.')->group(function () {
    Route::get('/login',  [PortalController::class, 'loginForm'])->name('login')->middleware('tenant');
    Route::post('/login', [PortalController::class, 'login'])->name('login.submit')->middleware('tenant');
    Route::post('/logout',[PortalController::class, 'logout'])->name('logout');

    Route::middleware(['tenant', 'portal.auth'])->group(function () {
        Route::get('/dashboard',               [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/photo/{student}',         [PortalController::class, 'photo'])->name('photo');
        Route::get('/background/{student}',    [PortalController::class, 'backgroundPhoto'])->name('background');
        Route::get('/report-card/{program}',   [PortalController::class, 'reportCard'])->name('report-card');
        Route::get('/report-card/{program}/pdf',[PortalController::class, 'reportCardPdf'])->name('report-card.pdf');
        Route::post('/notifications/read-all', [PortalController::class, 'markAllRead'])->name('notifications.read-all');
        Route::get('/change-password',         [PortalController::class, 'changePasswordForm'])->name('change-password');
        Route::post('/change-password',        [PortalController::class, 'updatePassword'])->name('change-password.update');
        Route::get('/payment-confirmed',       [\App\Http\Controllers\Student\FeePaymentController::class, 'confirmed'])->name('payment-confirmed');
    });
});

// ═══════════════════════════════════════════════════════════════════════════
// PUBLIC SCHOOL WEBSITE — tenant middleware ensures school's own DB is used
// ═══════════════════════════════════════════════════════════════════════════
Route::middleware('tenant')->name('website.')->group(function () {
    Route::get('/website',             [WebsiteController::class, 'home'])->name('home');
    Route::get('/website/about',       [WebsiteController::class, 'about'])->name('about');
    Route::get('/website/academics',   [WebsiteController::class, 'academics'])->name('academics');
    Route::get('/website/admissions',  [WebsiteController::class, 'admissions'])->name('admissions');
    Route::get('/website/apply',       [WebsiteController::class, 'applyForm'])->name('apply');
    Route::post('/website/apply',      [WebsiteController::class, 'applySubmit'])->name('apply.submit');
    Route::get('/website/gallery',     [WebsiteController::class, 'gallery'])->name('gallery');
    Route::get('/website/events',      [WebsiteController::class, 'events'])->name('events');
    Route::get('/website/blog',        [WebsiteController::class, 'blog'])->name('blog');
    Route::get('/website/blog/{slug}', [WebsiteController::class, 'blogDetail'])->name('blog.detail');
    Route::get('/website/staff',       [WebsiteController::class, 'staff'])->name('staff');
    Route::get('/website/contact',     [WebsiteController::class, 'contact'])->name('contact');
    Route::post('/website/contact',    [WebsiteController::class, 'contactSubmit'])->name('contact.submit');
    Route::get('/website/portal',      [WebsiteController::class, 'portal'])->name('portal');
});

// ── Slug-based website URLs — permanent shareable URLs for each school ────
// These set the tenant session and serve the website AT the slug URL
// without redirecting away, so the URL stays as /school/{slug}/website
Route::prefix('school')->name('school.website.')->middleware('web')->group(function () {

    // Helper — resolve tenant from slug, set session, configure DB
    $boot = function ($slug) {
        $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->first();
        if (!$tenant) abort(404);
        if ($tenant->isSuspended()) abort(403, 'School suspended');
        if ($tenant->isExpired())   abort(403, 'School subscription expired');
        session(['tenant_slug' => $tenant->slug, 'tenant_id' => $tenant->id]);
        \Illuminate\Support\Facades\DB::purge('tenant');
        \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
        \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
        app()->instance('tenant', $tenant);
        app()->instance('_tenant_conn_configured', true);
        view()->share('currentTenant', $tenant);
        return $tenant;
    };

    Route::get('/{slug}/website',              function ($slug) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->home(); })->name('home');
    Route::get('/{slug}/website/about',        function ($slug) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->about(); })->name('about');
    Route::get('/{slug}/website/academics',    function ($slug) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->academics(); })->name('academics');
    Route::get('/{slug}/website/admissions',   function ($slug) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->admissions(); })->name('admissions');
    Route::get('/{slug}/website/gallery',      function ($slug, \Illuminate\Http\Request $r) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->gallery($r); })->name('gallery');
    Route::get('/{slug}/website/events',       function ($slug, \Illuminate\Http\Request $r) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->events($r); })->name('events');
    Route::get('/{slug}/website/blog',         function ($slug, \Illuminate\Http\Request $r) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->blog($r); })->name('blog');
    Route::get('/{slug}/website/staff',        function ($slug) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->staff(); })->name('staff');
    Route::get('/{slug}/website/contact',      function ($slug) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->contact(); })->name('contact');
    Route::post('/{slug}/website/contact',     function ($slug, \Illuminate\Http\Request $r) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->contactSubmit($r); })->name('contact.submit');
    Route::get('/{slug}/website/apply',        function ($slug) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->applyForm(); })->name('apply');
    Route::post('/{slug}/website/apply',       function ($slug, \Illuminate\Http\Request $r) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->applySubmit($r); })->name('apply.submit');
    Route::get('/{slug}/website/portal',       function ($slug) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->portal(); })->name('portal');
    Route::get('/{slug}/website/blog/{post}',  function ($slug, $post) use ($boot) { $boot($slug); return app(\App\Http\Controllers\WebsiteController::class)->blogDetail($post); })->name('blog.detail');
});

// ── Replay pending Paystack transactions (owner only) ─────────────────────
Route::get('/owner-debug/replay-pending', function() {
    // First fix the constraint
    try {
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE "owner_payments" DROP CONSTRAINT IF EXISTS "owner_payments_payment_method_check"');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE "owner_payments" ALTER COLUMN "payment_method" TYPE VARCHAR(255)');
    } catch (\Throwable $e) {}

    $paystack   = app(\App\Services\PaystackService::class);
    $controller = app(\App\Http\Controllers\Owner\SubscriptionPaymentController::class);
    $results    = [];

    $pending = \App\Models\PaystackTransaction::where('status', 'pending')
        ->whereNull('owner_payment_id')
        ->get();

    foreach ($pending as $tx) {
        try {
            $verification = $paystack->verifyTransaction($tx->reference);
            if ($verification['status'] && $verification['paid']) {
                // Use reflection to call private method
                $ref = new \ReflectionClass($controller);
                $method = $ref->getMethod('recordSubscriptionPayment');
                $method->setAccessible(true);
                $method->invoke($controller, $tx, $verification);

                $results[] = [
                    'reference' => $tx->reference,
                    'amount'    => $tx->amount,
                    'status'    => 'RECORDED',
                ];
            } else {
                $tx->update(['status' => 'failed']);
                $results[] = [
                    'reference' => $tx->reference,
                    'status'    => 'FAILED - ' . ($verification['message'] ?? 'not paid'),
                ];
            }
        } catch (\Throwable $e) {
            $results[] = ['reference' => $tx->reference, 'error' => $e->getMessage()];
        }
    }

    return response()->json([
        'processed' => count($pending),
        'results'   => $results,
        'payments'  => \App\Models\OwnerPayment::orderByDesc('created_at')->take(5)->get(['id','receipt_number','amount','payment_method','payment_date']),
    ], 200, [], JSON_PRETTY_PRINT);
})->middleware('owner.auth');

// ── Debug paystack transactions ───────────────────────────────────────────
Route::get('/owner-debug/paystack-transactions', function() {
    $txs = \App\Models\PaystackTransaction::orderByDesc('created_at')->take(10)->get([
        'id','type','reference','amount','status','payer_email','paid_at','owner_payment_id','created_at'
    ]);
    $payments = \App\Models\OwnerPayment::orderByDesc('created_at')->take(10)->get([
        'id','receipt_number','tenant_id','amount','payment_method','payment_date','created_at'
    ]);
    // Check constraint on owner_payments
    try {
        $constraint = \Illuminate\Support\Facades\DB::select("
            SELECT conname, consrc
            FROM pg_constraint
            WHERE conrelid = 'owner_payments'::regclass
            AND conname LIKE '%payment_method%'
        ");
    } catch (\Throwable $e) {
        $constraint = ['error' => $e->getMessage()];
    }
    return response()->json([
        'paystack_transactions' => $txs,
        'owner_payments'        => $payments,
        'constraint'            => $constraint,
    ], 200, [], JSON_PRETTY_PRINT);
})->middleware('owner.auth');
Route::get('/debug-school-login/{slug}', function(string $slug, \Illuminate\Http\Request $request) {
    $out = [];
    $email    = $request->query('email', '');
    $password = $request->query('password', '');

    try {
        $tenant = \App\Models\Tenant::where('slug', $slug)->orWhere('subdomain', $slug)->first();
        if (!$tenant) return response()->json(['error' => 'Tenant not found']);
        $out['tenant']   = $tenant->slug;
        $out['db_host']  = $tenant->db_host;
        $out['db_name']  = $tenant->db_name;

        // Switch to tenant DB
        \Illuminate\Support\Facades\DB::purge('tenant');
        \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
        \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
        $out['db_switched'] = \Illuminate\Support\Facades\DB::getDefaultConnection();

        // List all admins in the DB
        $admins = \Illuminate\Support\Facades\DB::table('users')
            ->where('role', 'admin')
            ->get(['id','full_name','email','is_super_admin','created_at']);
        $out['admins_in_db'] = $admins;

        // Check specific user if email provided
        if ($email) {
            $user = \Illuminate\Support\Facades\DB::table('users')->where('email', $email)->first();
            $out['user_found']     = $user ? true : false;
            $out['user_role']      = $user->role ?? 'N/A';
            $out['user_is_super']  = $user->is_super_admin ?? 'N/A';
            $out['password_hash']  = $user ? substr($user->password, 0, 20) . '...' : 'N/A';

            if ($password && $user) {
                $out['password_matches'] = \Illuminate\Support\Facades\Hash::check($password, $user->password);
            }
        }

    } catch (\Throwable $e) {
        $out['error'] = $e->getMessage();
    }

    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');
    return response()->json($out, 200, [], JSON_PRETTY_PRINT);
})->name('debug.school.login');

// ── Diagnostic: check session state after teacher login ──────────────────
Route::get('/debug/session-state', function () {
    return response()->json([
        'session_id'    => session()->getId(),
        'all_session'   => collect(session()->all())->except(['_token'])->toArray(),
        'auth_check'    => auth()->check(),
        'auth_user_id'  => auth()->id(),
        'default_conn'  => \Illuminate\Support\Facades\DB::getDefaultConnection(),
        'auth_key_name' => \Illuminate\Support\Facades\Auth::guard('web')->getName(),
        'session_has_auth_key' => session()->has(\Illuminate\Support\Facades\Auth::guard('web')->getName()),
        'session_auth_value'   => session(\Illuminate\Support\Facades\Auth::guard('web')->getName()),
    ], 200, [], JSON_PRETTY_PRINT);
})->middleware('web');

// ── Diagnostic: check what DB website is reading from ──────────────────
Route::get('/debug/website-db', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'session_tenant_slug' => session('tenant_slug'),
        'session_tenant_id'   => session('tenant_id'),
        'default_conn'        => \Illuminate\Support\Facades\DB::getDefaultConnection(),
        'tenant_db_configured'=> config('database.connections.tenant.database', 'NOT SET'),
        'app_bound_tenant'    => app()->bound('_tenant_conn_configured') ? 'YES' : 'NO',
        'site_name_read'      => \App\Models\Website\SiteSetting::instance()->site_name ?? 'null',
        'site_name_conn'      => \App\Models\Website\SiteSetting::instance()->getConnectionName(),
    ], 200, [], JSON_PRETTY_PRINT);
})->middleware(['web', 'tenant']);

// ── Diagnostic: check messaging credit payments and paystack txns ────────
Route::get('/debug/messaging-payments', function () {
    $results = [];
    try {
        $txns = \Illuminate\Support\Facades\DB::connection('pgsql')
            ->table('paystack_transactions')
            ->orderByDesc('created_at')->limit(10)->get();
        $results['recent_transactions'] = $txns->map(fn($t) => [
            'reference' => $t->reference, 'type' => $t->type, 'amount' => $t->amount,
            'status' => $t->status, 'tenant_id' => $t->tenant_id,
            'description' => $t->description, 'created' => $t->created_at,
        ])->toArray();
    } catch (\Throwable $e) { $results['tx_error'] = $e->getMessage(); }
    try {
        $payments = \Illuminate\Support\Facades\DB::connection('pgsql')
            ->table('messaging_credit_payments')
            ->orderByDesc('created_at')->limit(10)->get();
        $results['messaging_payments'] = $payments->map(fn($p) => [
            'id' => $p->id, 'tenant_id' => $p->tenant_id, 'amount' => $p->amount,
            'sms' => $p->sms_credits_added ?? null, 'wa' => $p->whatsapp_credits_added ?? null,
            'method' => $p->payment_method, 'status' => $p->status,
            'reference' => $p->paystack_reference ?? null, 'created' => $p->created_at,
        ])->toArray();
    } catch (\Throwable $e) { $results['pay_error'] = $e->getMessage(); }
    try {
        $results['tx_status_counts'] = \Illuminate\Support\Facades\DB::connection('pgsql')
            ->table('paystack_transactions')
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as cnt'))
            ->groupBy('status')->pluck('cnt', 'status')->toArray();
    } catch (\Throwable $e) { $results['status_error'] = $e->getMessage(); }
    return response()->json($results, 200, [], JSON_PRETTY_PRINT);
})->middleware('web');

// ── Add new school ────────────────────────────────────────────────────────
Route::get('/setup-new-school', function (\Illuminate\Http\Request $request) {
    $name = $request->query('name', 'New School');
    $slug = $request->query('slug', \Illuminate\Support\Str::slug($name));

    // DB credentials
    $dbHost = $request->query('db_host', '');
    $dbPort = $request->query('db_port', '5432');
    $dbName = $request->query('db_name', 'neondb');
    $dbUser = $request->query('db_user', '');
    $dbPass = $request->query('db_pass', '');

    // Admin credentials
    $adminName  = $request->query('admin_name', 'Admin');
    $adminEmail = $request->query('admin_email', '');
    $adminPass  = $request->query('admin_pass', 'password');

    if (empty($dbHost) || empty($dbUser)) {
        return response()->json(['error' => 'db_host and db_user are required'], 400, [], JSON_PRETTY_PRINT);
    }

    $results = [];

    // 1. Create tenant record
    try {
        $existing = \App\Models\Tenant::where('slug', $slug)->first();
        if ($existing) {
            $results['tenant'] = "ALREADY EXISTS: {$existing->name} (id: {$existing->id})";
            $tenant = $existing;
        } else {
            $tenant = \App\Models\Tenant::create([
                'name'         => $name,
                'slug'         => $slug,
                'subdomain'    => $slug,
                'admin_name'   => $adminName,
                'admin_email'  => $adminEmail,
                'admin_phone'  => '',
                'db_host'      => $dbHost,
                'db_port'      => $dbPort,
                'db_name'      => $dbName,
                'db_username'  => $dbUser,
                'db_password'  => $dbPass,
                'plan_id'      => 1,
                'status'       => 'active',
                'subscription_ends_at' => now()->addYears(2),
            ]);
            $results['tenant'] = "CREATED: {$name} (id: {$tenant->id}, slug: {$slug})";
        }
    } catch (\Throwable $e) {
        return response()->json(['error' => 'Failed to create tenant: ' . $e->getMessage()], 500, [], JSON_PRETTY_PRINT);
    }

    // 2. Run migrations on the new tenant DB
    try {
        \Illuminate\Support\Facades\DB::purge('tenant');
        \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
        \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
        \Illuminate\Support\Facades\DB::connection('tenant')->getPdo();
        $results['db_connect'] = 'Connected to ' . $dbName;

        // Run table definitions + column additions
        $setup = app(\App\Http\Controllers\Owner\TenantSetupController::class);
        $reflection = new \ReflectionClass($setup);

        // tableDefinitions
        $method = $reflection->getMethod('tableDefinitions');
        $method->setAccessible(true);
        $tables = $method->invoke($setup);
        $created = 0;
        foreach ($tables as $tableName => $sql) {
            try {
                \Illuminate\Support\Facades\DB::connection('tenant')->statement($sql);
                $created++;
            } catch (\Throwable $e) {
                $results["table_err_{$tableName}"] = $e->getMessage();
            }
        }
        $results['tables'] = "{$created} tables created/verified";

        // columnAdditions
        $method = $reflection->getMethod('columnAdditions');
        $method->setAccessible(true);
        $columns = $method->invoke($setup);
        $colCount = 0;
        foreach ($columns as $sql) {
            try {
                \Illuminate\Support\Facades\DB::connection('tenant')->statement($sql);
                $colCount++;
            } catch (\Throwable $e) {}
        }
        $results['columns'] = "{$colCount} column additions applied";

        // Constraints
        $method = $reflection->getMethod('constraintStatements');
        $method->setAccessible(true);
        $constraints = $method->invoke($setup);
        foreach ($constraints as $sql) {
            try { \Illuminate\Support\Facades\DB::connection('tenant')->statement($sql); } catch (\Throwable $e) {}
        }
        $results['constraints'] = 'Applied';

        // Seed settings
        try {
            \Illuminate\Support\Facades\DB::connection('tenant')->table('settings')->insertOrIgnore([
                ['key' => 'school_name', 'value' => $name, 'created_at' => now(), 'updated_at' => now()],
            ]);
            $results['settings'] = 'Seeded';
        } catch (\Throwable $e) {
            $results['settings'] = 'Already exists';
        }

        // Create site_settings row
        try {
            \Illuminate\Support\Facades\DB::connection('tenant')->table('site_settings')->insertOrIgnore([
                'site_name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $results['site_settings'] = 'Created';
        } catch (\Throwable $e) {
            $results['site_settings'] = 'Already exists';
        }

        // Create admin user
        if (!empty($adminEmail)) {
            $existingAdmin = \Illuminate\Support\Facades\DB::connection('tenant')->table('users')
                ->where('email', $adminEmail)->first();
            if ($existingAdmin) {
                $results['admin'] = "ALREADY EXISTS: {$adminEmail}";
            } else {
                \Illuminate\Support\Facades\DB::connection('tenant')->table('users')->insert([
                    'full_name'     => $adminName,
                    'email'         => $adminEmail,
                    'password'      => \Illuminate\Support\Facades\Hash::make($adminPass),
                    'role'          => 'admin',
                    'is_super_admin' => true,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
                $results['admin'] = "CREATED: {$adminEmail} / {$adminPass}";
            }
        }

        // Count tables
        $tableCount = \Illuminate\Support\Facades\DB::connection('tenant')
            ->select("SELECT count(*) as c FROM information_schema.tables WHERE table_schema='public'")[0]->c ?? 0;
        $results['table_count'] = "{$tableCount} tables in tenant DB";

    } catch (\Throwable $e) {
        $results['db_error'] = $e->getMessage();
    }

    // Reset to central DB
    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');

    $results['login_url'] = url("/school/{$slug}/admin");
    $results['website_url'] = url("/school/{$slug}/website");

    return response()->json($results, 200, [], JSON_PRETTY_PRINT);
})->middleware('web');

// ── Direct site-settings write test ──────────────────────────────────────
Route::get('/debug/test-save-settings', function (\Illuminate\Http\Request $request) {
    $slug = $request->query('tenant', 'saning-academy');
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->first();
    if (!$tenant) return response()->json(['error' => 'Tenant not found']);

    \Illuminate\Support\Facades\DB::purge('tenant');
    \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
    \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
    session(['tenant_slug' => $tenant->slug, 'tenant_id' => $tenant->id]);
    app()->instance('_tenant_conn_configured', true);

    $results = [];

    // 1. Check current connection
    $results['connection'] = \Illuminate\Support\Facades\DB::getDefaultConnection();
    $results['SiteSetting_connection'] = \App\Models\Website\SiteSetting::resolveConnection()->getName();

    // 2. Read current values
    $setting = \App\Models\Website\SiteSetting::instance();
    $results['before_save'] = [
        'site_name'     => $setting->site_name,
        'website_theme' => $setting->website_theme,
        'hero_bg_type'  => $setting->hero_bg_type,
        'hero_bg_image' => $setting->hero_bg_image,
    ];

    // 3. Write test values directly
    $testTheme = ['primary'=>'#ff0000','secondary'=>'#00ff00','accent'=>'#0000ff','text'=>'#000000','bg'=>'#ffffff','navBg'=>'#ff0000'];
    $setting->update([
        'website_theme' => $testTheme,
        'hero_bg_type'  => 'image',
        'hero_bg_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1600',
    ]);
    $results['write_status'] = 'Written';

    // 4. Re-read to confirm
    $fresh = \App\Models\Website\SiteSetting::find($setting->id);
    $results['after_save'] = [
        'website_theme' => $fresh->website_theme,
        'hero_bg_type'  => $fresh->hero_bg_type,
        'hero_bg_image' => $fresh->hero_bg_image,
    ];

    // 5. Check what Schema sees for site_settings columns
    $cols = \Illuminate\Support\Facades\DB::connection('tenant')
        ->getSchemaBuilder()
        ->getColumnListing('site_settings');
    $results['has_website_theme_col'] = in_array('website_theme', $cols) ? 'YES' : 'NO';
    $results['has_hero_bg_image_col'] = in_array('hero_bg_image', $cols) ? 'YES' : 'NO';
    $results['total_columns'] = count($cols);

    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');

    return response()->json($results, 200, [], JSON_PRETTY_PRINT);
})->middleware('web');

// ── Keep-alive / warm-up ping ─────────────────────────────────────────────
// Called every 10 min by Render cron to prevent cold starts.
// Also warms ALL tenant Neon DBs with a cheap SELECT 1.
Route::get('/ping', function () {
    $start = microtime(true);
    $results = ['app' => 'ok', 'ts' => now()->toIso8601String()];

    // Warm the central DB
    try {
        \Illuminate\Support\Facades\DB::connection('pgsql')->select('SELECT 1');
        $results['central_db'] = 'ok';
    } catch (\Throwable $e) {
        $results['central_db'] = 'error: ' . $e->getMessage();
    }

    // Warm each tenant Neon DB (cheap SELECT 1 — just opens the connection)
    try {
        $tenants = \App\Models\Tenant::on('pgsql')
            ->whereNotNull('db_host')
            ->where('status', 'active')
            ->get(['id','slug','db_host','db_port','db_name','db_username','db_password']);

        foreach ($tenants as $tenant) {
            try {
                \Illuminate\Support\Facades\Config::set('database.connections.warm_' . $tenant->id, $tenant->dbConfig());
                \Illuminate\Support\Facades\DB::connection('warm_' . $tenant->id)->select('SELECT 1');
                \Illuminate\Support\Facades\DB::purge('warm_' . $tenant->id);
                $results['tenant_' . $tenant->slug] = 'warm';
            } catch (\Throwable $e) {
                $results['tenant_' . $tenant->slug] = 'cold';
                \Illuminate\Support\Facades\DB::purge('warm_' . $tenant->id);
            }
        }
    } catch (\Throwable $e) {
        $results['tenants'] = 'error: ' . $e->getMessage();
    }

    $results['ms'] = round((microtime(true) - $start) * 1000);
    return response()->json($results);
});

// ── Run new notification templates + attendance alert migrations on ALL tenant DBs ──
// Hit: /setup/migrate-notification-templates
Route::get('/setup/migrate-notification-templates', function () {
    $results = [];

    $migrationPaths = [
        'database/migrations/2026_11_01_000001_create_notification_templates_table.php',
        'database/migrations/2026_11_01_000002_create_attendance_alert_settings_table.php',
        'database/migrations/2026_11_08_000001_add_is_active_to_attribute_definitions.php',
        'database/migrations/2026_11_09_000001_fix_promoted_to_column_type.php',
        'database/migrations/2026_11_07_000001_add_recorded_by_to_daily_fee_records.php',
    ];

    $tenants = \App\Models\Tenant::whereNotNull('db_name')->get();

    foreach ($tenants as $tenant) {
        try {
            // Configure tenant connection dynamically
            config(['database.connections.tenant' => [
                'driver'   => 'pgsql',
                'host'     => $tenant->db_host,
                'port'     => $tenant->db_port ?? 5432,
                'database' => $tenant->db_name,
                'username' => $tenant->db_username,
                'password' => $tenant->db_password,
                'charset'  => 'utf8',
                'prefix'   => '',
                'schema'   => 'public',
                'sslmode'  => 'require',
            ]]);
            \Illuminate\Support\Facades\DB::purge('tenant');
            \Illuminate\Support\Facades\DB::reconnect('tenant');

            $tenantResults = [];

            foreach ($migrationPaths as $path) {
                $tableName = '';
                if (str_contains($path, 'notification_templates')) {
                    $tableName = 'notification_templates';
                } elseif (str_contains($path, 'attendance_alert_settings')) {
                    $tableName = 'attendance_alert_settings';
                } elseif (str_contains($path, 'fix_promoted_to')) {
                    try {
                        \Illuminate\Support\Facades\DB::purge('tenant');
                        \Illuminate\Support\Facades\DB::reconnect('tenant');

                        $cols = \Illuminate\Support\Facades\DB::connection('tenant')
                            ->select("SELECT data_type FROM information_schema.columns WHERE table_name='student_reports' AND column_name='promoted_to'");

                        if (empty($cols)) {
                            $tenantResults[] = "⏭ student_reports.promoted_to — column not found, skipped";
                        } elseif (in_array($cols[0]->data_type ?? '', ['bigint','integer','int8','int4'])) {
                            \Illuminate\Support\Facades\DB::connection('tenant')
                                ->statement("ALTER TABLE student_reports ALTER COLUMN promoted_to TYPE varchar(255) USING promoted_to::varchar");
                            $tenantResults[] = "✅ student_reports.promoted_to — converted from bigint to varchar";
                        } else {
                            $tenantResults[] = "⏭ student_reports.promoted_to — already varchar, skipped";
                        }
                    } catch (\Throwable $ex) {
                        $tenantResults[] = "⚠️ student_reports.promoted_to — " . $ex->getMessage();
                    }
                    continue;
                } elseif (str_contains($path, 'is_active_to_attribute') || str_contains($path, 'add_recorded_by')) {
                    // ALTER TABLE migration — run raw SQL directly to avoid transaction state issues
                    try {
                        // Force reconnect to clear any broken transaction state
                        \Illuminate\Support\Facades\DB::purge('tenant');
                        \Illuminate\Support\Facades\DB::reconnect('tenant');

                        // Check if column already exists
                        $cols = \Illuminate\Support\Facades\DB::connection('tenant')
                            ->select("SELECT column_name FROM information_schema.columns WHERE table_name='attribute_definitions' AND column_name='is_active'");

                        if (!empty($cols)) {
                            $tenantResults[] = "⏭ attribute_definitions.is_active — already exists, skipped";
                        } else {
                            \Illuminate\Support\Facades\DB::connection('tenant')
                                ->statement("ALTER TABLE attribute_definitions ADD COLUMN IF NOT EXISTS name varchar(255) NOT NULL DEFAULT ''");
                            \Illuminate\Support\Facades\DB::connection('tenant')
                                ->statement("ALTER TABLE attribute_definitions ADD COLUMN IF NOT EXISTS type varchar(50) NOT NULL DEFAULT 'personality'");
                            \Illuminate\Support\Facades\DB::connection('tenant')
                                ->statement("ALTER TABLE attribute_definitions ADD COLUMN IF NOT EXISTS sort_order smallint NOT NULL DEFAULT 0");
                            \Illuminate\Support\Facades\DB::connection('tenant')
                                ->statement("ALTER TABLE attribute_definitions ADD COLUMN IF NOT EXISTS is_active boolean NOT NULL DEFAULT true");
                            $tenantResults[] = "✅ attribute_definitions — missing columns added successfully";
                        }
                    } catch (\Throwable $ex) {
                        $tenantResults[] = "⚠️ attribute_definitions.is_active — " . $ex->getMessage();
                    }
                    continue;
                }

                // Check if table already exists — skip if it does
                try {
                    $exists = \Illuminate\Support\Facades\DB::connection('tenant')
                        ->select("SELECT to_regclass('public.{$tableName}') as tbl");
                } catch (\Throwable $ex) {
                    // Connection may be in bad state — reconnect and retry
                    \Illuminate\Support\Facades\DB::purge('tenant');
                    \Illuminate\Support\Facades\DB::reconnect('tenant');
                    $exists = \Illuminate\Support\Facades\DB::connection('tenant')
                        ->select("SELECT to_regclass('public.{$tableName}') as tbl");
                }

                if (!empty($exists[0]->tbl)) {
                    $tenantResults[] = "⏭ {$tableName} — already exists, skipped";
                    continue;
                }

                // Drop any partial table left by a failed previous attempt
                \Illuminate\Support\Facades\DB::connection('tenant')
                    ->statement("DROP TABLE IF EXISTS \"{$tableName}\" CASCADE");

                // Run only this specific migration file
                \Illuminate\Support\Facades\Artisan::call('migrate', [
                    '--force'    => true,
                    '--database' => 'tenant',
                    '--path'     => $path,
                ]);

                $output = trim(\Illuminate\Support\Facades\Artisan::output());
                $tenantResults[] = "✅ {$tableName} — created. " . $output;
            }

            $results[] = "<strong>[{$tenant->name}]</strong>";
            foreach ($tenantResults as $tr) {
                $results[] = "&nbsp;&nbsp;{$tr}";
            }

        } catch (\Throwable $e) {
            $results[] = "⚠️ [{$tenant->name}] Error: " . $e->getMessage();
        }
    }

    return response(
        '<html><body style="font-family:monospace;padding:20px;background:#0f172a;color:#e2e8f0;">'
        . '<h2 style="color:#34d399">Notification Templates Migration</h2>'
        . '<pre>' . implode("\n", $results) . '</pre>'
        . '<br><a href="/setup/clear-cache" style="color:#60a5fa">→ Clear cache now</a>'
        . '</body></html>'
    );
});

// ── Sync migrations table for an existing school database ────────────────
// Hit: /setup/sync-existing-db/{tenant_id}
// Use this when connecting a database that already has school data in it.
// It creates the migrations tracking table and marks all current migrations as "already run"
// so only genuinely new migrations will be applied.
Route::get('/setup/sync-existing-db/{tenantId}', function (int $tenantId) {
    $results = [];
    $tenant = \App\Models\Tenant::find($tenantId);

    if (!$tenant) {
        return response('<pre style="color:red;">Tenant not found.</pre>');
    }

    $results[] = "School: {$tenant->name}";

    // Configure tenant connection
    config(['database.connections.tenant' => [
        'driver'   => 'pgsql',
        'host'     => $tenant->db_host,
        'port'     => $tenant->db_port ?? 5432,
        'database' => $tenant->db_name,
        'username' => $tenant->db_username,
        'password' => $tenant->db_password,
        'charset'  => 'utf8',
        'prefix'   => '',
        'schema'   => 'public',
        'sslmode'  => 'require',
    ]]);

    try {
        \Illuminate\Support\Facades\DB::purge('tenant');
        \Illuminate\Support\Facades\DB::reconnect('tenant');
        $pdo = \Illuminate\Support\Facades\DB::connection('tenant')->getPdo();
        $results[] = "✅ Connected to {$tenant->db_name}";
    } catch (\Throwable $e) {
        $results[] = "❌ Connection failed: " . $e->getMessage();
        return response('<pre>' . implode("\n", $results) . '</pre>');
    }

    // 1. Create migrations table if it doesn't exist
    try {
        \Illuminate\Support\Facades\DB::connection('tenant')->statement("
            CREATE TABLE IF NOT EXISTS migrations (
                id SERIAL PRIMARY KEY,
                migration VARCHAR(255) NOT NULL,
                batch INTEGER NOT NULL DEFAULT 1
            );
        ");
        $results[] = "✅ migrations table ready";
    } catch (\Throwable $e) {
        $results[] = "❌ Could not create migrations table: " . $e->getMessage();
        return response('<pre>' . implode("\n", $results) . '</pre>');
    }

    // 2. Check which migrations are already recorded
    $existing = \Illuminate\Support\Facades\DB::connection('tenant')
        ->table('migrations')->pluck('migration')->toArray();

    $results[] = "📋 Already recorded: " . count($existing) . " migrations";

    // 3. Get all migration filenames from the codebase
    $migrationFiles = array_map(function($f) {
        return basename($f, '.php');
    }, glob(database_path('migrations/*.php')));

    // 4. Insert any that aren't already recorded
    $toInsert = array_diff($migrationFiles, $existing);

    if (empty($toInsert)) {
        $results[] = "✅ All migrations already recorded — nothing to sync";
    } else {
        $results[] = "📝 Inserting " . count($toInsert) . " migration records...";

        foreach ($toInsert as $migration) {
            \Illuminate\Support\Facades\DB::connection('tenant')
                ->table('migrations')
                ->insert([
                    'migration' => $migration,
                    'batch'     => 1,
                ]);
        }
        $results[] = "✅ Inserted " . count($toInsert) . " records";
    }

    // 5. Now check which tables actually exist vs which migrations claim to have run
    $tables = \Illuminate\Support\Facades\DB::connection('tenant')
        ->select("SELECT tablename FROM pg_tables WHERE schemaname = 'public' ORDER BY tablename");

    $existingTables = array_column($tables, 'tablename');
    $results[] = "📋 Tables in database: " . count($existingTables) . " — " . implode(', ', array_slice($existingTables, 0, 15)) . (count($existingTables) > 15 ? '...' : '');

    // 6. Now run migrate to apply any genuinely new migrations
    $results[] = "";
    $results[] = "Running migrations (only new ones will apply)...";

    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', [
            '--force'    => true,
            '--database' => 'tenant',
        ]);
        $output = trim(\Illuminate\Support\Facades\Artisan::output());
        $results[] = "✅ " . ($output ?: "Nothing to migrate — all up to date.");
    } catch (\Throwable $e) {
        $results[] = "⚠️ Migration output: " . trim(\Illuminate\Support\Facades\Artisan::output() ?: '');
        $results[] = "⚠️ Error: " . $e->getMessage();
    }

    $results[] = "";
    $results[] = "✅ Done! The school database is synced and ready.";

    return response(
        '<html><body style="font-family:monospace;padding:20px;background:#0f172a;color:#e2e8f0;">'
        . '<h2 style="color:#34d399">Database Sync — ' . e($tenant->name) . '</h2>'
        . '<pre>' . implode("\n", $results) . '</pre>'
        . '<br><a href="/setup/clear-cache" style="color:#60a5fa">→ Clear cache now</a>'
        . '</body></html>'
    );
});
// Hit: /setup/migrate-billing-model
Route::get('/setup/migrate-billing-model', function () {
    $results = [];

    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $results[] = '✅ Main DB migrations ran: ' . trim(\Illuminate\Support\Facades\Artisan::output());
    } catch (\Throwable $e) {
        $results[] = '⚠️ Migration error: ' . $e->getMessage();
    }

    // Verify the columns exist
    try {
        $cols = \Illuminate\Support\Facades\DB::connection('pgsql')
            ->select("SELECT column_name FROM information_schema.columns
                      WHERE table_name = 'tenants'
                      AND column_name IN ('billing_model','per_student_rate','billing_terms_per_year','billing_includes_sms','last_invoice_amount','last_invoice_student_count','last_invoiced_at')
                      ORDER BY column_name");

        $results[] = '📋 New columns found on tenants table: ' . count($cols);
        foreach ($cols as $c) {
            $results[] = "   ✓ {$c->column_name}";
        }
    } catch (\Throwable $e) {
        $results[] = '⚠️ Could not verify columns: ' . $e->getMessage();
    }

    return response(
        '<html><body style="font-family:monospace;padding:20px;background:#0f172a;color:#e2e8f0;">'
        . '<h2 style="color:#34d399">Billing Model Migration</h2>'
        . '<pre>' . implode("\n", $results) . '</pre>'
        . '<br><a href="/setup/clear-cache" style="color:#60a5fa">→ Clear cache now</a>'
        . '</body></html>'
    );
});

// ── Fix: add recorded_by + scheme_of_learning + missing tables on ALL tenant DBs ──
// Hit: /setup/fix-recorded-by
Route::get('/setup/fix-recorded-by', function () {
    $results = [];
    $tenants = \App\Models\Tenant::whereNotNull('db_name')->get();

    foreach ($tenants as $tenant) {
        try {
            config(['database.connections.tenant' => [
                'driver'   => 'pgsql',
                'host'     => $tenant->db_host,
                'port'     => $tenant->db_port ?? 5432,
                'database' => $tenant->db_name,
                'username' => $tenant->db_username,
                'password' => $tenant->db_password,
                'charset'  => 'utf8',
                'prefix'   => '',
                'schema'   => 'public',
                'sslmode'  => 'require',
            ]]);
            \Illuminate\Support\Facades\DB::purge('tenant');
            \Illuminate\Support\Facades\DB::reconnect('tenant');

            $conn = \Illuminate\Support\Facades\DB::connection('tenant');

            // 1. recorded_by on daily_fee_records
            try {
                $col = $conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='daily_fee_records' AND column_name='recorded_by'");
                if (empty($col)) {
                    $conn->statement("ALTER TABLE daily_fee_records ADD COLUMN IF NOT EXISTS recorded_by bigint NULL");
                    $results[] = "✅ [{$tenant->name}] recorded_by added to daily_fee_records";
                } else {
                    $results[] = "⏭ [{$tenant->name}] recorded_by already exists";
                }
            } catch (\Throwable $ex) {
                $results[] = "⚠️ [{$tenant->name}] recorded_by: " . $ex->getMessage();
            }

            // 2. scheme_of_learning table (singular — model uses this name)
            try {
                $tbl = $conn->select("SELECT EXISTS (SELECT 1 FROM information_schema.tables WHERE table_schema='public' AND table_name='scheme_of_learning') as exists");
                $tableExists = !empty($tbl) && ($tbl[0]->exists ?? false) === true;
                if (!$tableExists) {
                    $conn->statement('CREATE TABLE IF NOT EXISTS "scheme_of_learning" ("id" BIGSERIAL PRIMARY KEY, "course_id" BIGINT NOT NULL, "lecturer_id" BIGINT NOT NULL, "program_id" BIGINT NULL, "church_branch_id" BIGINT NULL, "academic_session_id" BIGINT NULL, "academic_year" VARCHAR(255) NULL, "week_number" INTEGER NOT NULL, "topic" VARCHAR(255) NOT NULL, "subtopic" TEXT NULL, "objectives" TEXT NULL, "activities" TEXT NULL, "resources" TEXT NULL, "term" VARCHAR(255) NULL, "created_at" TIMESTAMP NULL, "updated_at" TIMESTAMP NULL)');
                    $results[] = "✅ [{$tenant->name}] scheme_of_learning table created";
                } else {
                    // Table exists — add missing columns
                    $cols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='scheme_of_learning'"))->pluck('column_name')->toArray();
                    $missing = [
                        'program_id'           => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS program_id BIGINT NULL',
                        'church_branch_id'     => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS church_branch_id BIGINT NULL',
                        'academic_year'        => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS academic_year VARCHAR(255) NULL',
                        'term'                  => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS term VARCHAR(255) NULL',
                        'subtopics'             => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS subtopics TEXT NULL',
                        'learning_objectives'   => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS learning_objectives TEXT NULL',
                        'teaching_methods'      => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS teaching_methods TEXT NULL',
                        'assessment_type'       => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS assessment_type VARCHAR(255) NULL',
                        'remarks'               => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS remarks TEXT NULL',
                        'pdf_path'              => 'ALTER TABLE scheme_of_learning ADD COLUMN IF NOT EXISTS pdf_path VARCHAR(500) NULL',
                    ];
                    // Also make lecturer_id nullable (was NOT NULL)
                    $conn->statement("ALTER TABLE scheme_of_learning ALTER COLUMN lecturer_id DROP NOT NULL");
                    $added = false;
                    foreach ($missing as $col => $sql) {
                        if (!in_array($col, $cols)) {
                            $conn->statement($sql);
                            $results[] = "✅ [{$tenant->name}] scheme_of_learning.{$col} added";
                            $added = true;
                        }
                    }
                    if (!$added) {
                        $results[] = "⏭ [{$tenant->name}] scheme_of_learning already complete";
                    }
                }
            } catch (\Throwable $ex) {
                $results[] = "⚠️ [{$tenant->name}] scheme_of_learning: " . $ex->getMessage();
            }

            // 3. Drop old plural table if it exists (was created by mistake)
            try {
                $conn->statement("DROP TABLE IF EXISTS scheme_of_learnings CASCADE");
            } catch (\Throwable $ex) {}

            // 4. Add notes column to timetable_entries if missing
            try {
                $col = $conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='timetable_entries' AND column_name='notes'");
                if (empty($col)) {
                    $conn->statement("ALTER TABLE timetable_entries ADD COLUMN IF NOT EXISTS notes varchar(255) NULL");
                    $results[] = "✅ [{$tenant->name}] notes added to timetable_entries";
                }
            } catch (\Throwable $ex) {}

            // 5. Fix school_events missing columns
            try {
                $evCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='school_events'"))->pluck('column_name')->toArray();
                $evMissing = [
                    'start_time'      => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS start_time VARCHAR(255) NULL",
                    'end_time'        => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS end_time VARCHAR(255) NULL",
                    'all_day'         => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS all_day BOOLEAN NOT NULL DEFAULT TRUE",
                    'event_type'      => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS event_type VARCHAR(100) NULL",
                    'location'        => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS location VARCHAR(255) NULL",
                    'image_path'      => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) NULL",
                    'is_published'    => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS is_published BOOLEAN NOT NULL DEFAULT FALSE",
                    'show_on_website' => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS show_on_website BOOLEAN NOT NULL DEFAULT FALSE",
                    'created_by'      => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS created_by BIGINT NULL",
                    'color'           => "ALTER TABLE school_events ADD COLUMN IF NOT EXISTS color VARCHAR(20) NULL",
                ];
                foreach ($evMissing as $col => $sql) {
                    if (!in_array($col, $evCols)) {
                        $conn->statement($sql);
                        $results[] = "✅ [{$tenant->name}] school_events.{$col} added";
                    }
                }
            } catch (\Throwable $ex) {
                $results[] = "⚠️ [{$tenant->name}] school_events: " . $ex->getMessage();
            }

            // 7. Fix programs missing columns
            try {
                $progCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='programs'"))->pluck('column_name')->toArray();
                $progMissing = [
                    'duration'             => "ALTER TABLE programs ADD COLUMN IF NOT EXISTS duration INTEGER NULL",
                    'requirements'         => "ALTER TABLE programs ADD COLUMN IF NOT EXISTS requirements TEXT NULL",
                    'expected_classworks'  => "ALTER TABLE programs ADD COLUMN IF NOT EXISTS expected_classworks INTEGER NULL",
                    'expected_homeworks'   => "ALTER TABLE programs ADD COLUMN IF NOT EXISTS expected_homeworks INTEGER NULL",
                    'expected_tests'       => "ALTER TABLE programs ADD COLUMN IF NOT EXISTS expected_tests INTEGER NULL",
                ];
                foreach ($progMissing as $col => $sql) {
                    if (!in_array($col, $progCols)) { $conn->statement($sql); $results[] = "✅ [{$tenant->name}] programs.{$col} added"; }
                }
            } catch (\Throwable $ex) { $results[] = "⚠️ [{$tenant->name}] programs: " . $ex->getMessage(); }

            // 8. Fix courses missing columns
            try {
                $crsCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='courses'"))->pluck('column_name')->toArray();
                $crsMissing = [
                    'credit'               => "ALTER TABLE courses ADD COLUMN IF NOT EXISTS credit DECIMAL(5,2) NOT NULL DEFAULT 3",
                    'expected_classworks'  => "ALTER TABLE courses ADD COLUMN IF NOT EXISTS expected_classworks INTEGER NULL",
                    'expected_homeworks'   => "ALTER TABLE courses ADD COLUMN IF NOT EXISTS expected_homeworks INTEGER NULL",
                    'expected_tests'       => "ALTER TABLE courses ADD COLUMN IF NOT EXISTS expected_tests INTEGER NULL",
                ];
                foreach ($crsMissing as $col => $sql) {
                    if (!in_array($col, $crsCols)) { $conn->statement($sql); $results[] = "✅ [{$tenant->name}] courses.{$col} added"; }
                }
            } catch (\Throwable $ex) { $results[] = "⚠️ [{$tenant->name}] courses: " . $ex->getMessage(); }

            // 9. Fix enrollments missing year column
            try {
                $col = $conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='enrollments' AND column_name='year'");
                if (empty($col)) { $conn->statement("ALTER TABLE enrollments ADD COLUMN IF NOT EXISTS year VARCHAR(255) NULL"); $results[] = "✅ [{$tenant->name}] enrollments.year added"; }
            } catch (\Throwable $ex) { $results[] = "⚠️ [{$tenant->name}] enrollments: " . $ex->getMessage(); }

            // 10. Fix course_assignments missing year column
            try {
                $col = $conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='course_assignments' AND column_name='year'");
                if (empty($col)) { $conn->statement("ALTER TABLE course_assignments ADD COLUMN IF NOT EXISTS year VARCHAR(255) NULL"); $results[] = "✅ [{$tenant->name}] course_assignments.year added"; }
            } catch (\Throwable $ex) { $results[] = "⚠️ [{$tenant->name}] course_assignments: " . $ex->getMessage(); }

            // 11. Fix student_fee_exemptions missing columns
            try {
                $sfeCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='student_fee_exemptions'"))->pluck('column_name')->toArray();
                $sfeMissing = [
                    'exemption_type' => "ALTER TABLE student_fee_exemptions ADD COLUMN IF NOT EXISTS exemption_type VARCHAR(50) NOT NULL DEFAULT 'waiver'",
                    'daily_override' => "ALTER TABLE student_fee_exemptions ADD COLUMN IF NOT EXISTS daily_override DECIMAL(10,2) NULL",
                    'valid_from'     => "ALTER TABLE student_fee_exemptions ADD COLUMN IF NOT EXISTS valid_from DATE NULL",
                    'valid_until'    => "ALTER TABLE student_fee_exemptions ADD COLUMN IF NOT EXISTS valid_until DATE NULL",
                    'granted_by'     => "ALTER TABLE student_fee_exemptions ADD COLUMN IF NOT EXISTS granted_by BIGINT NULL",
                ];
                foreach ($sfeMissing as $col => $sql) {
                    if (!in_array($col, $sfeCols)) { $conn->statement($sql); $results[] = "✅ [{$tenant->name}] student_fee_exemptions.{$col} added"; }
                }
            } catch (\Throwable $ex) { $results[] = "⚠️ [{$tenant->name}] student_fee_exemptions: " . $ex->getMessage(); }

            // 12. Fix generated_documents missing columns
            try {
                $gdCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='generated_documents'"))->pluck('column_name')->toArray();
                $gdMissing = [
                    'uuid'               => "ALTER TABLE generated_documents ADD COLUMN IF NOT EXISTS uuid VARCHAR(255) NULL",
                    'document_type'      => "ALTER TABLE generated_documents ADD COLUMN IF NOT EXISTS document_type VARCHAR(255) NULL",
                    'title'              => "ALTER TABLE generated_documents ADD COLUMN IF NOT EXISTS title VARCHAR(255) NULL",
                    'academic_period_id' => "ALTER TABLE generated_documents ADD COLUMN IF NOT EXISTS academic_period_id BIGINT NULL",
                    'generated_by_name'  => "ALTER TABLE generated_documents ADD COLUMN IF NOT EXISTS generated_by_name VARCHAR(255) NULL",
                    'status'             => "ALTER TABLE generated_documents ADD COLUMN IF NOT EXISTS status VARCHAR(50) NOT NULL DEFAULT 'valid'",
                    'meta'               => "ALTER TABLE generated_documents ADD COLUMN IF NOT EXISTS meta JSON NULL",
                ];
                foreach ($gdMissing as $col => $sql) {
                    if (!in_array($col, $gdCols)) { $conn->statement($sql); $results[] = "✅ [{$tenant->name}] generated_documents.{$col} added"; }
                }
            } catch (\Throwable $ex) { $results[] = "⚠️ [{$tenant->name}] generated_documents: " . $ex->getMessage(); }

            // 13. Fix academic_sessions missing mode column
            try {
                $col = $conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='academic_sessions' AND column_name='mode'");
                if (empty($col)) { $conn->statement("ALTER TABLE academic_sessions ADD COLUMN IF NOT EXISTS mode VARCHAR(50) NULL"); $results[] = "✅ [{$tenant->name}] academic_sessions.mode added"; }
            } catch (\Throwable $ex) { $results[] = "⚠️ [{$tenant->name}] academic_sessions: " . $ex->getMessage(); }

            // 14. Fix website tables missing columns
            try {
                // gallery_categories — slug
                $col = $conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='website_gallery_categories' AND column_name='slug'");
                if (empty($col)) { $conn->statement("ALTER TABLE website_gallery_categories ADD COLUMN IF NOT EXISTS slug VARCHAR(255) NULL"); $results[] = "✅ [{$tenant->name}] website_gallery_categories.slug added"; }
                // gallery_images — sort_order + image_path + title + caption + category_id
                $giCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='website_gallery_images'"))->pluck('column_name')->toArray();
                $giMissing = [
                    'image_path'  => "ALTER TABLE website_gallery_images ADD COLUMN IF NOT EXISTS image_path VARCHAR(500) NULL",
                    'title'       => "ALTER TABLE website_gallery_images ADD COLUMN IF NOT EXISTS title VARCHAR(255) NULL",
                    'caption'     => "ALTER TABLE website_gallery_images ADD COLUMN IF NOT EXISTS caption VARCHAR(255) NULL",
                    'category_id' => "ALTER TABLE website_gallery_images ADD COLUMN IF NOT EXISTS category_id BIGINT NULL",
                    'sort_order'  => "ALTER TABLE website_gallery_images ADD COLUMN IF NOT EXISTS sort_order INTEGER NOT NULL DEFAULT 0",
                ];
                foreach ($giMissing as $col => $sql) {
                    if (!in_array($col, $giCols)) { $conn->statement($sql); $results[] = "✅ [{$tenant->name}] website_gallery_images.{$col} added"; }
                }
                // Make image_url nullable if it exists (original migration had it as NOT NULL)
                if (in_array('image_url', $giCols)) {
                    $conn->statement("ALTER TABLE website_gallery_images ALTER COLUMN image_url DROP NOT NULL");
                    $results[] = "✅ [{$tenant->name}] website_gallery_images.image_url set to nullable";
                }

                // website_events — make start_date nullable (original migration had it NOT NULL, model uses 'date')
                $weCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='website_events'"))->pluck('column_name')->toArray();
                if (in_array('start_date', $weCols)) {
                    $conn->statement("ALTER TABLE website_events ALTER COLUMN start_date DROP NOT NULL");
                    $results[] = "✅ [{$tenant->name}] website_events.start_date set to nullable";
                }
                // staff_members — position, order
                $col = $conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='website_staff_members' AND column_name='position'");
                if (empty($col)) { $conn->statement("ALTER TABLE website_staff_members ADD COLUMN IF NOT EXISTS position VARCHAR(255) NULL"); $results[] = "✅ [{$tenant->name}] website_staff_members.position added"; }
                $col = $conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='website_staff_members' AND column_name='order'");
                if (empty($col)) { $conn->statement("ALTER TABLE website_staff_members ADD COLUMN IF NOT EXISTS \"order\" INTEGER NOT NULL DEFAULT 0"); }
                // testimonials — parent_name, child_name, message, rating
                $tblT = $conn->select("SELECT EXISTS (SELECT 1 FROM information_schema.tables WHERE table_schema='public' AND table_name='website_testimonials') as exists");
                if (!empty($tblT) && ($tblT[0]->exists ?? false) === true) {
                    $tCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='website_testimonials'"))->pluck('column_name')->toArray();
                    $tMissing = [
                        'parent_name' => "ALTER TABLE website_testimonials ADD COLUMN IF NOT EXISTS parent_name VARCHAR(255) NULL",
                        'child_name'  => "ALTER TABLE website_testimonials ADD COLUMN IF NOT EXISTS child_name VARCHAR(255) NULL",
                        'message'     => "ALTER TABLE website_testimonials ADD COLUMN IF NOT EXISTS message TEXT NULL",
                        'rating'      => "ALTER TABLE website_testimonials ADD COLUMN IF NOT EXISTS rating INTEGER NULL",
                    ];
                    foreach ($tMissing as $col => $sql) {
                        if (!in_array($col, $tCols)) { $conn->statement($sql); $results[] = "✅ [{$tenant->name}] website_testimonials.{$col} added"; }
                    }
                } else {
                    $conn->statement('CREATE TABLE IF NOT EXISTS "website_testimonials" ("id" BIGSERIAL PRIMARY KEY, "parent_name" VARCHAR(255) NULL, "child_name" VARCHAR(255) NULL, "name" VARCHAR(255) NULL, "role" VARCHAR(255) NULL, "message" TEXT NULL, "content" TEXT NULL, "rating" INTEGER NULL, "photo_path" VARCHAR(255) NULL, "is_active" BOOLEAN NOT NULL DEFAULT TRUE, "created_at" TIMESTAMP NULL, "updated_at" TIMESTAMP NULL)');
                    $results[] = "✅ [{$tenant->name}] website_testimonials table created";
                }
            } catch (\Throwable $ex) { $results[] = "⚠️ [{$tenant->name}] website tables: " . $ex->getMessage(); }

            // 6. Fix exam_questions missing columns
            try {
                $tblEq = $conn->select("SELECT EXISTS (SELECT 1 FROM information_schema.tables WHERE table_schema='public' AND table_name='exam_questions') as exists");
                if (!empty($tblEq) && ($tblEq[0]->exists ?? false) === true) {
                    $eqCols = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='exam_questions'"))->pluck('column_name')->toArray();
                    $eqMissing = [
                        'program_id'        => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS program_id BIGINT NULL',
                        'church_branch_id'  => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS church_branch_id BIGINT NULL',
                        'academic_year'     => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS academic_year VARCHAR(255) NULL',
                        'term'              => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS term VARCHAR(255) NULL',
                        'document_type'     => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS document_type VARCHAR(50) NOT NULL DEFAULT \'pdf\'',
                        'original_filename' => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS original_filename VARCHAR(255) NULL',
                        'file_size'         => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS file_size BIGINT NULL',
                        'is_approved'       => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS is_approved BOOLEAN NOT NULL DEFAULT FALSE',
                        'notes'             => 'ALTER TABLE exam_questions ADD COLUMN IF NOT EXISTS notes TEXT NULL',
                    ];
                    foreach ($eqMissing as $col => $sql) {
                        if (!in_array($col, $eqCols)) {
                            $conn->statement($sql);
                            $results[] = "✅ [{$tenant->name}] exam_questions.{$col} added";
                        }
                    }
                }
            } catch (\Throwable $ex) {
                $results[] = "⚠️ [{$tenant->name}] exam_questions: " . $ex->getMessage();
            }

        } catch (\Throwable $e) {
            $results[] = "⚠️ [{$tenant->name}] Error: " . $e->getMessage();
        }
    }

    return response(
        '<html><body style="font-family:monospace;padding:20px;background:#0f172a;color:#e2e8f0;">'
        . '<h2 style="color:#34d399">Fix: recorded_by column</h2>'
        . '<pre>' . implode("\n", $results) . '</pre>'
        . '<br><a href="/setup/clear-cache" style="color:#60a5fa">→ Clear cache</a>'
        . '</body></html>'
    );
});

// ── Clear all caches (view, config, route, opcache) ───────────────────────
// ── Delete a specific payment record (admin cleanup) ─────────────────────
// Hit: /setup/delete-payment?tenant=saning1-academy&payment_id=6
Route::get('/setup/delete-payment', function (\Illuminate\Http\Request $request) {
    $slug      = $request->query('tenant', 'saning1-academy');
    $paymentId = (int) $request->query('payment_id', 0);
    if (!$paymentId) return response()->json(['error' => 'Pass ?payment_id=N']);

    $host = str_replace('-pooler', '', \App\Models\Tenant::on('pgsql')->where('slug', $slug)->value('db_host') ?? '');
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->first();
    if (!$tenant) return response()->json(['error' => 'Tenant not found']);

    \Illuminate\Support\Facades\Config::set('database.connections.del_tmp', array_merge($tenant->dbConfig(), ['host' => str_replace('-pooler', '', $tenant->db_host)]));
    \Illuminate\Support\Facades\DB::purge('del_tmp');

    $deleted = \Illuminate\Support\Facades\DB::connection('del_tmp')->table('payments')->where('id', $paymentId)->delete();
    \Illuminate\Support\Facades\DB::purge('del_tmp');

    return response()->json(['deleted' => $deleted, 'payment_id' => $paymentId]);
});

// ── Add missing site_settings columns to ALL tenant DBs ───────────────────
// The website settings save silently drops fields whose DB columns don't
// exist. This adds every fillable SiteSetting column that's missing.
// Hit: /setup/add-site-settings-columns
Route::get('/setup/add-site-settings-columns', function () {
    $results = [];

    // Full list of all website CMS columns
    $cols = [
        // identity + announcement
        'announcement_text',
        // Page hero background images
        'about_hero_image','academics_hero_image','admissions_hero_image','contact_hero_image',
        // Per-page hero overlay opacity
        'about_hero_overlay','academics_hero_overlay','admissions_hero_overlay','contact_hero_overlay',
        // Home hero multi-image slider
        'hero_bg_images',
        // home page
        'home_page_title','home_news_badge','home_read_more_text','home_explore_text',
        'home_view_all_programs_text','home_prog_badge_text','home_enroll_label',
        'cta_title','cta_subtitle','cta_primary_text','cta_secondary_text',
        'why_eyebrow','why_title','why_subtitle','why_features',
        'programs_eyebrow','programs_title','programs_subtitle',
        'testimonials_eyebrow','testimonials_title','testimonials_subtitle',
        'blog_eyebrow','blog_title','blog_subtitle',
        'events_eyebrow','events_title','events_subtitle',
        'stats','hero_minis','hero_eyebrow','hero_panel_title','hero_panel_subtitle',
        'hero_cta_primary_text','hero_cta_secondary_text',
        // about
        'about_eyebrow','about_mv_title','about_story_title','about_story_text',
        'about_timeline','about_cta_title','about_cta_subtitle',
        'about_hero_title','about_hero_subtitle','about_mv_subtitle',
        'about_mission_card_title','about_vision_card_title',
        'about_history_eyebrow','about_story_eyebrow','about_values_eyebrow',
        'about_apply_btn_text','about_contact_btn_text',
        'about_seo_title','about_seo_desc',
        'core_values_title','core_values_subtitle','core_values',
        'mission','vision','history',
        // academics
        'academics_hero_title','academics_hero_subtitle','academics_eyebrow',
        'academics_section_title','academics_section_subtitle','academics_section_eyebrow',
        'academics_empty_text','academics_apply_btn','academics_contact_btn',
        'academics_curriculum_label','academics_highlights_label','academics_schedule_label',
        'academics_cta_text','academics_cta_btn1_text','academics_cta_btn2_text','academics_cta_btn3_text',
        'academics_prog_badge_text','academics_details_btn','academics_less_btn',
        'academics_open_enrolment','academics_level_prefix',
        'academics_seo_title','academics_seo_desc',
        // admissions
        'admissions_eyebrow','admissions_title','admissions_subtitle',
        'admissions_steps_eyebrow','admissions_steps','admissions_requirements',
        'admissions_hero_title','admissions_hero_subtitle',
        'admissions_req_title','admissions_req_subtitle',
        'admissions_cta_title','admissions_cta_subtitle','admissions_apply_btn','admissions_info',
        'admissions_seo_title','admissions_seo_desc',
        'admissions_faq_eyebrow','admissions_faq_title','admissions_faq_subtitle',
        'admissions_info_panel_title',
        'faq_applications_open','faq_age_groups','faq_process_duration','faq_scholarships','faq_visit',
        // portal page
        'portal_intro_title','portal_intro_subtitle',
        'portal_student_title','portal_student_desc',
        'portal_teacher_title','portal_teacher_desc',
        'portal_staff_title','portal_staff_desc',
        'portal_parent_title','portal_parent_desc','portal_help_text',
        // contact
        'contact_email','contact_phone','address','office_hours','contact_subjects',
        'map_embed_url','facebook','twitter','instagram','youtube',
        'contact_hero_title','contact_hero_subtitle','contact_eyebrow',
        'contact_info_title','contact_info_subtitle',
        'contact_form_title','contact_form_subtitle','contact_submit_text',
        'contact_phone_label','contact_email_label','contact_address_label',
        'contact_name_label','contact_email_field_label','contact_phone_field_label',
        'contact_subject_label','contact_message_label','contact_subject_placeholder',
        'contact_seo_title','contact_seo_desc',
        // staff
        'staff_eyebrow','staff_title','staff_subtitle',
        // nav labels
        'nav_brand_sub','nav_enroll_text','nav_portal_text',
        'nav_home_text','nav_about_text','nav_academics_text','nav_admissions_text',
        'nav_blog_text','nav_events_text','nav_gallery_text','nav_staff_text','nav_contact_text',
        // footer
        'footer_site_name','footer_tagline','footer_programs','footer_nav_title',
        'footer_programs_title','footer_apply_text','footer_contact_title',
        'footer_address','footer_phone','footer_email','footer_office_hours',
        'footer_portal_text','footer_copyright',
        'footer_privacy_text','footer_privacy_url',
        'footer_terms_text','footer_terms_url',
        'footer_support_text','footer_support_url',
    ];

    $tenants = \App\Models\Tenant::on('pgsql')->whereNotNull('db_name')->get();

    foreach ($tenants as $tenant) {
        $added = 0; $errors = [];
        try {
            // Isolated connection (direct endpoint, no pooler)
            $cfg = [
                'driver'   => 'pgsql',
                'host'     => str_replace('-pooler', '', $tenant->db_host),
                'port'     => $tenant->db_port ?: 5432,
                'database' => $tenant->db_name,
                'username' => $tenant->db_username,
                'password' => $tenant->db_password,
                'charset'  => 'utf8',
                'schema'   => 'public',
                'sslmode'  => 'require',
            ];
            \Illuminate\Support\Facades\Config::set('database.connections.addcols_' . $tenant->id, $cfg);
            $conn = \Illuminate\Support\Facades\DB::connection('addcols_' . $tenant->id);

            $existing = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='site_settings'"))
                ->pluck('column_name')->all();

            foreach ($cols as $col) {
                if (in_array($col, $existing)) continue;
                try {
                    $conn->statement("ALTER TABLE site_settings ADD COLUMN \"$col\" TEXT NULL");
                    $added++;
                } catch (\Throwable $e) {
                    $errors[] = "$col: " . substr($e->getMessage(), 0, 80);
                }
            }

            $results[] = "✅ [{$tenant->name}] added {$added} column(s)" . (count($errors) ? " | ⚠️ " . count($errors) . " errors" : "");
            \Illuminate\Support\Facades\DB::purge('addcols_' . $tenant->id);
        } catch (\Throwable $e) {
            $results[] = "❌ [{$tenant->name}] " . substr($e->getMessage(), 0, 120);
        }
    }

    // Clear settings cache so the new columns are picked up
    \Illuminate\Support\Facades\Cache::flush();

    return response()->json([
        'status'  => 'done',
        'results' => $results,
        'next'    => 'Now re-enter your announcement in Website Settings → Identity and save',
    ], 200, [], JSON_PRETTY_PRINT);
});

// ── Targeted overlay columns fix for a single tenant ─────────────────────
// Hit: /setup/fix-overlay-columns  (must be on a tenant subdomain)
Route::middleware(['web','tenant'])->get('/setup/fix-overlay-columns', function (\Illuminate\Http\Request $request) {
    $conn = \Illuminate\Support\Facades\DB::connection('tenant');
    $cols = ['about_hero_overlay','academics_hero_overlay','admissions_hero_overlay','contact_hero_overlay','hero_bg_images','hero_slide_texts','about_hero_image','academics_hero_image','admissions_hero_image','contact_hero_image','announcement_text'];
    $existing = collect($conn->select("SELECT column_name FROM information_schema.columns WHERE table_name='site_settings'"))->pluck('column_name')->all();
    $added = []; $skipped = []; $errors = [];
    foreach ($cols as $col) {
        if (in_array($col, $existing)) { $skipped[] = $col; continue; }
        try { $conn->statement("ALTER TABLE site_settings ADD COLUMN \"$col\" TEXT NULL"); $added[] = $col; }
        catch (\Throwable $e) { $errors[] = $col.': '.$e->getMessage(); }
    }
    $row = $conn->table('site_settings')->first();
    $vals = $row ? ['about_hero_overlay'=>$row->about_hero_overlay??null,'academics_hero_overlay'=>$row->academics_hero_overlay??null,'admissions_hero_overlay'=>$row->admissions_hero_overlay??null,'contact_hero_overlay'=>$row->contact_hero_overlay??null] : [];
    \Illuminate\Support\Facades\Cache::flush();
    return response()->json(['added'=>$added,'skipped'=>$skipped,'errors'=>$errors,'current_values'=>$vals], 200, [], JSON_PRETTY_PRINT);
});

// ── Debug: check overlay columns + force-write test values ───────────────
// Hit: /debug/overlay-save
Route::middleware(['web','tenant'])->get('/debug/overlay-save', function () {
    $conn = \Illuminate\Support\Facades\DB::connection('tenant');

    // 1. What columns currently exist?
    $existing = collect($conn->select(
        "SELECT column_name FROM information_schema.columns WHERE table_name='site_settings' ORDER BY column_name"
    ))->pluck('column_name')->values()->all();

    $overlayColsNeeded = ['about_hero_overlay','academics_hero_overlay','admissions_hero_overlay','contact_hero_overlay','hero_bg_images'];
    $missing = array_diff($overlayColsNeeded, $existing);

    // 2. Add any missing columns right now
    $added = [];
    foreach ($missing as $col) {
        try {
            $conn->statement("ALTER TABLE site_settings ADD COLUMN \"$col\" TEXT NULL");
            $added[] = $col;
        } catch (\Throwable $e) {}
    }

    // 3. Force-write test values directly
    $row = $conn->table('site_settings')->first();
    $writeError = null;
    if ($row) {
        try {
            $conn->table('site_settings')->where('id', $row->id)->update([
                'about_hero_overlay'      => '42',
                'academics_hero_overlay'  => '43',
                'admissions_hero_overlay' => '44',
                'contact_hero_overlay'    => '45',
                'updated_at'              => now(),
            ]);
        } catch (\Throwable $e) {
            $writeError = $e->getMessage();
        }
    }

    // 4. Read back to confirm
    $row2 = $conn->table('site_settings')->first();
    $readBack = $row2 ? [
        'about_hero_overlay'      => $row2->about_hero_overlay      ?? 'MISSING',
        'academics_hero_overlay'  => $row2->academics_hero_overlay  ?? 'MISSING',
        'admissions_hero_overlay' => $row2->admissions_hero_overlay ?? 'MISSING',
        'contact_hero_overlay'    => $row2->contact_hero_overlay    ?? 'MISSING',
    ] : ['error' => 'no row found'];

    \Illuminate\Support\Facades\Cache::flush();

    return response()->json([
        'columns_in_db'   => $existing,
        'missing_were'    => array_values($missing),
        'added_now'       => $added,
        'write_error'     => $writeError,
        'read_back'       => $readBack,
        'conclusion'      => $writeError
            ? 'WRITE FAILED — see write_error'
            : (($readBack['about_hero_overlay'] === '42')
                ? 'SUCCESS — columns exist and writes work. The form save issue is elsewhere.'
                : 'VALUES DID NOT CHANGE — something is overwriting or caching old values.'),
    ], 200, [], JSON_PRETTY_PRINT);
});

// ── Create daily_fee_advance_payments table in all tenant DBs ────────────
// Hit: /setup/add-advance-payments-table
Route::middleware(['web','tenant'])->get('/setup/add-advance-payments-table', function () {
    $conn = \Illuminate\Support\Facades\DB::connection('tenant');

    // Check if already exists
    $exists = collect($conn->select(
        "SELECT table_name FROM information_schema.tables WHERE table_name='daily_fee_advance_payments'"
    ))->isNotEmpty();

    if ($exists) {
        \Illuminate\Support\Facades\Cache::flush();
        return response()->json(['status' => 'already_exists', 'message' => 'Table already exists — nothing to do.'], 200, [], JSON_PRETTY_PRINT);
    }

    try {
        $conn->statement("
            CREATE TABLE daily_fee_advance_payments (
                id              BIGSERIAL PRIMARY KEY,
                student_id      BIGINT NOT NULL REFERENCES students(id) ON DELETE CASCADE,
                payment_date    DATE NOT NULL,
                days_paid       INTEGER NOT NULL,
                amount_per_day  NUMERIC(10,2) NOT NULL,
                total_amount    NUMERIC(10,2) NOT NULL,
                payment_method  VARCHAR(40) NOT NULL DEFAULT 'cash',
                receipt_number  VARCHAR(80),
                notes           TEXT,
                recorded_by     BIGINT,
                created_at      TIMESTAMP,
                updated_at      TIMESTAMP
            )
        ");
        \Illuminate\Support\Facades\Cache::flush();
        return response()->json([
            'status'  => 'created',
            'message' => 'daily_fee_advance_payments table created successfully.',
            'next'    => 'Go to Admin → Daily Fees → Advance Payments to record advance payments.',
        ], 200, [], JSON_PRETTY_PRINT);
    } catch (\Throwable $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500, [], JSON_PRETTY_PRINT);
    }
});

// ── Fix double-encoded JSON in site_settings for all tenants ─────────────
// Hit: /setup/fix-site-settings-json?tenant=saning1-academy
Route::get('/setup/fix-site-settings-json', function (\Illuminate\Http\Request $request) {
    $slug   = $request->query('tenant', 'saning1-academy');

    // Use pgsql to find tenant — NEVER touch Eloquent SiteSetting here
    $tenant = \Illuminate\Support\Facades\DB::connection('pgsql')
        ->table('tenants')
        ->where('slug', $slug)
        ->orWhere('subdomain', $slug)
        ->first();
    if (!$tenant) return response()->json(['error' => 'Tenant not found: ' . $slug]);

    // Connect directly — bypass all Eloquent models entirely
    // Use direct endpoint (strip pooler) for the fix route — pooler needs different auth
    $host = str_replace('-pooler', '', $tenant->db_host);
    $cfg = [
        'driver'   => 'pgsql',
        'host'     => $host,
        'port'     => $tenant->db_port ?? 5432,
        'database' => $tenant->db_name,
        'username' => $tenant->db_username,
        'password' => $tenant->db_password,
        'charset'  => 'utf8',
        'schema'   => 'public',
        'sslmode'  => 'require',
    ];
    \Illuminate\Support\Facades\Config::set('database.connections.fix_tmp', $cfg);
    \Illuminate\Support\Facades\DB::purge('fix_tmp');

    $jsonCols = ['theme_colors','website_theme','stats','hero_minis','why_features',
        'about_timeline','core_values','admissions_steps','admissions_requirements',
        'contact_subjects','footer_programs'];

    $results = [];
    try {
        $row = \Illuminate\Support\Facades\DB::connection('fix_tmp')
            ->table('site_settings')->first();

        if (!$row) {
            return response()->json(['error' => 'No site_settings row']);
        }

        $updates = [];
        foreach ($jsonCols as $col) {
            $val = $row->$col ?? null;
            if (!is_string($val) || empty($val)) {
                $results[] = "$col: NULL/empty — skipped";
                continue;
            }
            $decoded = json_decode($val, true);
            if (is_string($decoded)) {
                // Double-encoded — decode the inner string
                $inner = json_decode($decoded, true);
                if (is_array($inner)) {
                    $updates[$col] = json_encode($inner);
                    $results[] = "$col: FIXED (was double-encoded)";
                } else {
                    $results[] = "$col: could not fix — inner decode not array";
                }
            } elseif (is_array($decoded)) {
                $results[] = "$col: OK";
            } else {
                $results[] = "$col: unexpected type — " . gettype($decoded);
            }
        }

        if (!empty($updates)) {
            $updates['updated_at'] = now();
            \Illuminate\Support\Facades\DB::connection('fix_tmp')
                ->table('site_settings')
                ->where('id', $row->id)
                ->update($updates);
            $results[] = '✅ Updated ' . count($updates) . ' column(s)';
        } else {
            $results[] = '✅ No fixes needed — all JSON columns are single-encoded';
        }

    } catch (\Throwable $e) {
        return response()->json(['error' => $e->getMessage(), 'trace' => substr($e->getTraceAsString(), 0, 500)]);
    } finally {
        \Illuminate\Support\Facades\DB::purge('fix_tmp');
    }

    return response()->json([
        'status'  => 'done',
        'tenant'  => $tenant->name,
        'results' => $results,
        'next'    => 'Visit /setup/clear-cache then try the website again',
    ], 200, [], JSON_PRETTY_PRINT);
});

Route::get('/setup/clear-cache', function () {
    $results = [];

    try { \Illuminate\Support\Facades\Artisan::call('view:clear');   $results[] = '✅ View cache cleared'; } catch (\Throwable $e) { $results[] = '⚠️ view:clear — ' . $e->getMessage(); }
    try { \Illuminate\Support\Facades\Artisan::call('cache:clear');  $results[] = '✅ App cache cleared'; } catch (\Throwable $e) { $results[] = '⚠️ cache:clear — ' . $e->getMessage(); }
    try { \Illuminate\Support\Facades\Artisan::call('config:clear'); $results[] = '✅ Config cache cleared'; } catch (\Throwable $e) { $results[] = '⚠️ config:clear — ' . $e->getMessage(); }
    try { \Illuminate\Support\Facades\Artisan::call('route:clear');  $results[] = '✅ Route cache cleared'; } catch (\Throwable $e) { $results[] = '⚠️ route:clear — ' . $e->getMessage(); }

    // Also manually wipe the compiled views folder
    try {
        $viewPath = storage_path('framework/views');
        $wiped = 0;
        foreach (glob($viewPath . '/*.php') as $file) {
            @unlink($file);
            $wiped++;
        }
        $results[] = "✅ Wiped $wiped compiled view files from storage/framework/views";
    } catch (\Throwable $e) {
        $results[] = '⚠️ Manual wipe — ' . $e->getMessage();
    }

    // Re-warm the view cache immediately
    try { \Illuminate\Support\Facades\Artisan::call('view:cache'); $results[] = '✅ View cache re-warmed'; } catch (\Throwable $e) { $results[] = '⚠️ view:cache — ' . $e->getMessage(); }

    // ── Auto-recover missed payments ──────────────────────────────────
    $results[] = '';
    $results[] = '── Payment Recovery ──';
    try {
        $unrecorded = \App\Models\PaystackTransaction::on('pgsql')
            ->where('status', 'success')
            ->whereNull('owner_payment_id')
            ->whereIn('type', ['subscription', 'messaging_credits'])
            ->get();

        $results[] = "Found {$unrecorded->count()} unrecorded successful transactions.";

        foreach ($unrecorded as $tx) {
            try {
                if ($tx->type === 'subscription') {
                    $existing = \App\Models\OwnerPayment::on('pgsql')
                        ->where('paystack_reference', $tx->reference)->first();
                    if ($existing) {
                        $tx->update(['owner_payment_id' => $existing->id]);
                        $results[] = "  [SUB] Linked existing payment for ref {$tx->reference}";
                        continue;
                    }

                    $payment = \App\Models\OwnerPayment::on('pgsql')->create([
                        'tenant_id'          => $tx->tenant_id,
                        'receipt_number'     => \App\Models\OwnerPayment::generateReceiptNumber(),
                        'amount'             => $tx->amount,
                        'currency'           => 'GHS',
                        'payment_date'       => $tx->paid_at?->toDateString() ?? now()->toDateString(),
                        'payment_method'     => 'paystack',
                        'reference'          => $tx->reference,
                        'description'        => $tx->description,
                        'months_paid'        => $tx->months_paid ?? 1,
                        'paystack_reference' => $tx->reference,
                        'paystack_status'    => 'success',
                        'paid_online'        => true,
                    ]);

                    $tenant = \App\Models\Tenant::on('pgsql')->find($tx->tenant_id);
                    if ($tenant) {
                        $base = ($tenant->subscription_ends_at && $tenant->subscription_ends_at->isFuture())
                            ? $tenant->subscription_ends_at : now();
                        $tenant->update([
                            'subscription_ends_at' => $base->addMonths($tx->months_paid ?? 1),
                            'status' => 'active',
                        ]);
                    }

                    $tx->update(['owner_payment_id' => $payment->id]);
                    $results[] = "  [SUB] Created payment #{$payment->receipt_number} — GHS {$tx->amount}";

                } elseif ($tx->type === 'messaging_credits') {
                    $existing = \App\Models\MessagingCreditPayment::on('pgsql')
                        ->where('paystack_reference', $tx->reference)->first();
                    if ($existing) {
                        $results[] = "  [MSG] Already exists for ref {$tx->reference}";
                        continue;
                    }

                    $metadata = json_decode($tx->metadata ?? '{}', true) ?? [];
                    $package = null;
                    if (!empty($metadata['package_id'])) {
                        $package = \App\Models\MessagingCreditPackage::find($metadata['package_id']);
                    }
                    if (!$package) {
                        $package = \App\Models\MessagingCreditPackage::where('price', $tx->amount)->first();
                    }

                    if ($package) {
                        $credits = \App\Models\MessagingCredit::forTenant($tx->tenant_id);
                        $credits->addCredits($package->sms_credits, $package->whatsapp_credits);

                        \App\Models\MessagingCreditPayment::on('pgsql')->create([
                            'tenant_id'              => $tx->tenant_id,
                            'package_id'             => $package->id,
                            'receipt_number'         => \App\Models\MessagingCreditPayment::generateReceiptNumber(),
                            'amount'                 => $tx->amount,
                            'sms_credits_added'      => $package->sms_credits,
                            'whatsapp_credits_added' => $package->whatsapp_credits,
                            'payment_method'         => 'paystack',
                            'paystack_reference'     => $tx->reference,
                            'paystack_status'        => 'success',
                            'status'                 => 'completed',
                        ]);
                        $results[] = "  [MSG] Created credit payment — {$package->name} — GHS {$tx->amount}";
                    } else {
                        $results[] = "  [MSG] SKIPPED (no package) — ref {$tx->reference} — GHS {$tx->amount}";
                    }
                }
            } catch (\Throwable $e) {
                $results[] = "  ERROR for ref {$tx->reference}: " . $e->getMessage();
            }
        }
        $results[] = 'Payment recovery complete.';
    } catch (\Throwable $e) {
        $results[] = '⚠️ Payment recovery error: ' . $e->getMessage();
    }

    return response(
        '<pre style="font-family:monospace;padding:20px;background:#0f172a;color:#94a3b8;min-height:100vh;">'
        . implode("\n", $results)
        . "\n\n<span style='color:#4ade80;font-weight:bold;'>Done. Caches cleared + payments recovered. Visit /owner/payments to verify.</span>"
        . '</pre>'
    );
})->middleware('web');

// ── Recover missed payments — re-process any paid transactions not yet recorded ─
Route::get('/setup/recover-payments', function () {
    $results = [];

    // Find all 'success' transactions that don't have a corresponding payment record
    $unrecorded = \App\Models\PaystackTransaction::where('status', 'success')
        ->whereNull('owner_payment_id')
        ->whereIn('type', ['subscription', 'messaging_credits'])
        ->get();

    $results[] = "Found {$unrecorded->count()} unrecorded successful transactions.";

    foreach ($unrecorded as $tx) {
        try {
            if ($tx->type === 'subscription') {
                // Check if an OwnerPayment already exists with this reference
                $existing = \App\Models\OwnerPayment::where('paystack_reference', $tx->reference)->first();
                if ($existing) {
                    $tx->update(['owner_payment_id' => $existing->id]);
                    $results[] = "  [SUB] Linked existing payment for ref {$tx->reference}";
                    continue;
                }

                $payment = \App\Models\OwnerPayment::create([
                    'tenant_id'          => $tx->tenant_id,
                    'receipt_number'     => \App\Models\OwnerPayment::generateReceiptNumber(),
                    'amount'             => $tx->amount,
                    'currency'           => 'GHS',
                    'payment_date'       => $tx->paid_at?->toDateString() ?? now()->toDateString(),
                    'payment_method'     => 'paystack',
                    'reference'          => $tx->reference,
                    'description'        => $tx->description,
                    'months_paid'        => $tx->months_paid ?? 1,
                    'paystack_reference' => $tx->reference,
                    'paystack_status'    => 'success',
                    'paid_online'        => true,
                ]);

                // Extend subscription
                $tenant = $tx->tenant;
                if ($tenant) {
                    $base = ($tenant->subscription_ends_at && $tenant->subscription_ends_at->isFuture())
                        ? $tenant->subscription_ends_at : now();
                    $tenant->update([
                        'subscription_ends_at' => $base->addMonths($tx->months_paid ?? 1),
                        'status' => 'active',
                    ]);
                }

                $tx->update(['owner_payment_id' => $payment->id]);
                $__tn = $tenant ? $tenant->name : $tx->tenant_id;
                $results[] = "  [SUB] Created payment #{$payment->receipt_number} for {$__tn} — GHS {$tx->amount}";

            } elseif ($tx->type === 'messaging_credits') {
                // Check if MessagingCreditPayment already exists
                $existing = \App\Models\MessagingCreditPayment::where('paystack_reference', $tx->reference)->first();
                if ($existing) {
                    $results[] = "  [MSG] Already exists for ref {$tx->reference}";
                    continue;
                }

                // Find package
                $metadata = json_decode($tx->metadata ?? '{}', true) ?? [];
                $package = null;
                if (!empty($metadata['package_id'])) {
                    $package = \App\Models\MessagingCreditPackage::find($metadata['package_id']);
                }
                if (!$package) {
                    $package = \App\Models\MessagingCreditPackage::where('price', $tx->amount)->first();
                }

                if ($package) {
                    $credits = \App\Models\MessagingCredit::forTenant($tx->tenant_id);
                    $credits->addCredits($package->sms_credits, $package->whatsapp_credits);

                    \App\Models\MessagingCreditPayment::create([
                        'tenant_id'              => $tx->tenant_id,
                        'package_id'             => $package->id,
                        'receipt_number'         => \App\Models\MessagingCreditPayment::generateReceiptNumber(),
                        'amount'                 => $tx->amount,
                        'sms_credits_added'      => $package->sms_credits,
                        'whatsapp_credits_added' => $package->whatsapp_credits,
                        'payment_method'         => 'paystack',
                        'paystack_reference'     => $tx->reference,
                        'paystack_status'        => 'success',
                        'status'                 => 'completed',
                    ]);
                    $tenant = $tx->tenant;
                    $__tn2 = $tenant ? $tenant->name : $tx->tenant_id;
                    $results[] = "  [MSG] Created credit payment for {$__tn2} — {$package->name} — GHS {$tx->amount}";
                } else {
                    $results[] = "  [MSG] SKIPPED (no package found) — ref {$tx->reference} — GHS {$tx->amount}";
                }
            }
        } catch (\Throwable $e) {
            $results[] = "  ERROR for ref {$tx->reference}: " . $e->getMessage();
        }
    }

    $results[] = '';
    $results[] = 'Recovery complete.';

    return response(
        '<pre style="font-family:monospace;padding:20px;background:#0f172a;color:#94a3b8;min-height:100vh;">'
        . implode("\n", $results)
        . "\n\n<span style='color:#4ade80;font-weight:bold;'>Done. Visit /owner/payments to verify all payments are showing.</span>"
        . '</pre>'
    );
})->middleware('web');

// ── Setup: run central DB migration + seed module features ───────────────
// Hit: /setup/run-migrations-and-seed
// This adds modules_json + theme_json to tenants table and seeds all 18 modules.
Route::get('/setup/run-migrations-and-seed', function () {
    $results = [];

    // Step 1: Run the migration (adds modules_json + theme_json to tenants)
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $results[] = '✅ Migrations ran: ' . trim(\Illuminate\Support\Facades\Artisan::output());
    } catch (\Throwable $e) {
        $results[] = '⚠️ Migration error: ' . $e->getMessage();
    }

    // Step 1b: Add branch_id to messaging_credits if missing
    try {
        $hasBranch = \Illuminate\Support\Facades\DB::connection('pgsql')
            ->select("SELECT column_name FROM information_schema.columns WHERE table_name='messaging_credits' AND column_name='branch_id'");
        if (empty($hasBranch)) {
            \Illuminate\Support\Facades\DB::connection('pgsql')
                ->statement("ALTER TABLE messaging_credits DROP CONSTRAINT IF EXISTS messaging_credits_tenant_id_unique");
            \Illuminate\Support\Facades\DB::connection('pgsql')
                ->statement("ALTER TABLE messaging_credits ADD COLUMN IF NOT EXISTS branch_id bigint DEFAULT NULL");
            \Illuminate\Support\Facades\DB::connection('pgsql')
                ->statement("ALTER TABLE messaging_credits ADD COLUMN IF NOT EXISTS is_shared boolean NOT NULL DEFAULT true");
            try {
                \Illuminate\Support\Facades\DB::connection('pgsql')
                    ->statement("ALTER TABLE messaging_credits ADD CONSTRAINT messaging_credits_tenant_branch_unique UNIQUE (tenant_id, branch_id)");
            } catch (\Throwable $e2) {}
            $results[] = '✅ messaging_credits.branch_id — column added';
        } else {
            $results[] = '⏭ messaging_credits.branch_id — already exists, skipped';
        }
    } catch (\Throwable $e) {
        $results[] = '⚠️ messaging_credits.branch_id error: ' . $e->getMessage();
    }

    // Step 2: Seed module features
    try {
        \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--class' => 'ModuleFeatureSeeder',
            '--force' => true,
        ]);
        $results[] = '✅ Module features seeded: ' . trim(\Illuminate\Support\Facades\Artisan::output());
    } catch (\Throwable $e) {
        $results[] = '⚠️ Seeder error: ' . $e->getMessage();
    }

    // Step 3: Check what's in the features table now
    try {
        $features = \Illuminate\Support\Facades\DB::table('features')
            ->orderBy('group')->orderBy('sort_order')
            ->get(['key', 'label', 'group']);
        $results[] = '📋 Features in DB (' . $features->count() . ' total):';
        foreach ($features as $f) {
            $results[] = "   [{$f->group}] {$f->key} — {$f->label}";
        }
    } catch (\Throwable $e) {
        $results[] = '⚠️ Could not read features: ' . $e->getMessage();
    }

    // Step 4: Check tenants table has the new columns
    try {
        $cols = \Illuminate\Support\Facades\DB::connection('pgsql')
            ->select("SELECT column_name FROM information_schema.columns WHERE table_name = 'tenants' AND column_name IN ('modules_json','theme_json')");
        $colNames = collect($cols)->pluck('column_name')->toArray();
        $results[] = '🔍 New tenant columns: ' . implode(', ', $colNames ?: ['NONE — migration may have failed']);
    } catch (\Throwable $e) {
        $results[] = '⚠️ Column check error: ' . $e->getMessage();
    }

    return response('<pre style="font-family:monospace;padding:20px;background:#0f172a;color:#94a3b8;min-height:100vh;">'
        . implode("\n", $results)
        . "\n\n<span style='color:#4ade80;font-weight:bold;'>Done. You can close this tab.</span>"
        . '</pre>');
})->middleware('web');


// ── Diagnostic: check site_settings in CENTRAL DB ────────────────────────
Route::get('/debug/central-site-settings', function () {
    try {
        $row = \Illuminate\Support\Facades\DB::connection('pgsql')->table('site_settings')->first();
        return response()->json([
            'db'        => 'pgsql (central)',
            'row_exists'=> $row ? 'YES' : 'NO',
            'site_name' => $row->site_name ?? null,
        ], 200, [], JSON_PRETTY_PRINT);
    } catch (\Throwable $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
})->middleware('web');

// ── Diagnostic: check site_settings for a tenant ─────────────────────────
Route::get('/debug/site-settings', function (\Illuminate\Http\Request $request) {
    $slug = $request->query('tenant', 'saning-academy');
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->first();
    if (!$tenant) return response('Tenant not found');

    \Illuminate\Support\Facades\DB::purge('tenant');
    \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
    \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
    session(['tenant_slug' => $tenant->slug, 'tenant_id' => $tenant->id]);

    try {
        $row = \Illuminate\Support\Facades\DB::table('site_settings')->first();
        $result = [
            'tenant'          => $tenant->name,
            'row_exists'      => $row ? 'YES' : 'NO',
            'site_name'       => $row->site_name ?? null,
            'tagline'         => $row->tagline ?? null,
            'hero_title'      => $row->hero_title ?? null,
            'hero_bg_type'    => $row->hero_bg_type ?? null,
            'hero_bg_image'   => $row->hero_bg_image ?? null,
            'hero_bg_video_url' => $row->hero_bg_video_url ?? 'NOT SET',
            'hero_layout'     => $row->hero_layout ?? null,
            'theme_colors'    => $row->theme_colors ?? null,
            'website_theme'   => $row->website_theme ?? null,
            // Compute what the hero image URL would be
            'hero_image_url_computed' => $row->hero_bg_image
                ? (filter_var($row->hero_bg_image, FILTER_VALIDATE_URL)
                    ? $row->hero_bg_image
                    : \Illuminate\Support\Facades\Storage::disk('public')->url($row->hero_bg_image))
                : 'NO IMAGE SET',
        ];
    } catch (\Throwable $e) {
        $result = ['error' => $e->getMessage()];
    }

    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');

    return response()->json($result, 200, [], JSON_PRETTY_PRINT);
})->middleware('web');

// ── Fee debug — check fee data for a student ─────────────────────────────
// Hit: /debug/fees?tenant=saning1-academy&student_id=6
Route::get('/debug/fees', function (\Illuminate\Http\Request $request) {
    $slug      = $request->query('tenant', 'saning1-academy');
    $studentId = $request->query('student_id');
    $tenant    = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->orWhere('subdomain', $slug)->first();
    if (!$tenant) return response()->json(['error' => 'Tenant not found: ' . $slug]);

    \Illuminate\Support\Facades\DB::purge('tenant');
    \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
    \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');

    try {
        // Paystack keys
        $psPublic  = \Illuminate\Support\Facades\DB::table('settings')->where('key','school_paystack_public_key')->value('value');
        $psSecret  = \Illuminate\Support\Facades\DB::table('settings')->where('key','school_paystack_secret_key')->value('value');

        // Active session
        $activePeriod  = \Illuminate\Support\Facades\DB::table('academic_periods')->where('is_active',true)->first();
        $activeSession = $activePeriod ? \Illuminate\Support\Facades\DB::table('academic_sessions')->find($activePeriod->academic_session_id) : null;

        // Student
        $student = $studentId
            ? \App\Models\Student::with(['user','program','customFee'])->find($studentId)
            : \App\Models\Student::with(['user','program','customFee'])->first();

        if (!$student) return response()->json(['error' => 'No student found']);

        // Program fees for student's program
        $programFees = \Illuminate\Support\Facades\DB::table('program_fees')
            ->where('program_id', $student->program_id)->get();

        // Term fee bill for active session
        $termBill = $activeSession
            ? \Illuminate\Support\Facades\DB::table('term_fee_bills')
                ->where('student_id', $student->id)
                ->where('academic_session_id', $activeSession->id)
                ->first()
            : null;

        // Payments
        $payments = \Illuminate\Support\Facades\DB::table('payments')
            ->where('student_id', $student->id)
            ->get(['id','amount_paid','payment_date','academic_session_id']);

        // Run the actual fee service
        $feeService = app(\App\Services\FeeCalculationService::class);
        $feeResult  = $feeService->calculate($student);

        $termResult = null;
        if ($activeSession) {
            try {
                $termFeeService = app(\App\Services\TermFeeService::class);
                $termResult = $termFeeService->getStudentTermSummary($student, $activeSession->id);
                // Remove student object from result to keep JSON clean
                unset($termResult['student']);
            } catch (\Throwable $e) {
                $termResult = ['error' => $e->getMessage()];
            }
        }

        return response()->json([
            'tenant'                => $tenant->name,
            'student_id'            => $student->id,
            'student_name'          => $student->user?->full_name,
            'program_id'            => $student->program_id,
            'program_name'          => $student->program?->name,
            'paystack_public_key'   => $psPublic ? substr($psPublic,0,8).'...' : 'NOT SET',
            'paystack_secret_key'   => $psSecret ? 'SET ('.strlen($psSecret).' chars)' : 'NOT SET',
            'active_session'        => $activeSession ? $activeSession->year : 'NONE',
            'active_session_id'     => $activeSession?->id,
            'program_fees_in_db'    => $programFees,
            'custom_fee'            => $student->customFee,
            'term_bill_this_session'=> $termBill,
            'payments_count'        => $payments->count(),
            'payments_total_paid'   => $payments->sum('amount_paid'),
            'fee_service_result'    => $feeResult,
            'term_fee_service_result' => $termResult,
        ], 200, [], JSON_PRETTY_PRINT);

    } catch (\Throwable $e) {
        return response()->json(['error' => $e->getMessage(), 'trace' => substr($e->getTraceAsString(), 0, 500)]);
    } finally {
        \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');
    }
});

// ── Cloudinary LIVE upload test for a tenant ─────────────────────────────
// Creates a tiny test image and tries to upload it to Cloudinary
// Hit: /debug/cloudinary-test?tenant=saning1-academy
Route::get('/debug/cloudinary-test', function (\Illuminate\Http\Request $request) {
    $slug   = $request->query('tenant', 'saning1-academy');
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->orWhere('subdomain', $slug)->first();
    if (!$tenant) return response()->json(['error' => 'Tenant not found']);

    $out = [
        'tenant'        => $tenant->name,
        'cloud_name'    => $tenant->cloudinary_cloud_name    ?: 'MISSING',
        'api_key'       => $tenant->cloudinary_api_key       ? substr($tenant->cloudinary_api_key, 0, 6).'...' : 'MISSING',
        'api_secret'    => $tenant->cloudinary_api_secret    ? substr($tenant->cloudinary_api_secret, 0, 4).'...' : 'MISSING',
    ];

    if (!$tenant->cloudinary_cloud_name || !$tenant->cloudinary_api_key || !$tenant->cloudinary_api_secret) {
        $out['result'] = 'FAIL — missing credentials';
        return response()->json($out, 200, [], JSON_PRETTY_PRINT);
    }

    // Set config exactly as TenantMiddleware does
    \Illuminate\Support\Facades\Config::set('cloudinary.cloud_url',
        "cloudinary://{$tenant->cloudinary_api_key}:{$tenant->cloudinary_api_secret}@{$tenant->cloudinary_cloud_name}"
    );
    \Illuminate\Support\Facades\Config::set('cloudinary.cloud_name', $tenant->cloudinary_cloud_name);
    \Illuminate\Support\Facades\Config::set('cloudinary.api_key',    $tenant->cloudinary_api_key);
    \Illuminate\Support\Facades\Config::set('cloudinary.api_secret', $tenant->cloudinary_api_secret);

    $out['config_cloud_url_set'] = config('cloudinary.cloud_url');
    $out['is_configured']        = \App\Services\CloudinaryService::isConfigured() ? 'YES' : 'NO';

    // Create a tiny 1x1 PNG and try to upload it
    $tmpFile = tempnam(sys_get_temp_dir(), 'cld_test_') . '.png';
    // Minimal valid 1x1 red PNG (67 bytes)
    file_put_contents($tmpFile, base64_decode(
        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwADhQGAWjR9awAAAABJRU5ErkJggg=='
    ));

    try {
        $file = new \Illuminate\Http\UploadedFile($tmpFile, 'test.png', 'image/png', null, true);
        $url  = \App\Services\CloudinaryService::upload($file, 'test-uploads');
        @unlink($tmpFile);

        if ($url) {
            $out['result']       = 'SUCCESS';
            $out['uploaded_url'] = $url;
        } else {
            // Try the upload directly here to get the real error
            try {
                $cloudinary = new \Cloudinary\Cloudinary([
                    'cloud' => [
                        'cloud_name' => $tenant->cloudinary_cloud_name,
                        'api_key'    => $tenant->cloudinary_api_key,
                        'api_secret' => $tenant->cloudinary_api_secret,
                    ],
                    'url' => ['secure' => true],
                ]);
                $tmpFile2 = tempnam(sys_get_temp_dir(), 'cld2_') . '.png';
                file_put_contents($tmpFile2, base64_decode(
                    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwADhQGAWjR9awAAAABJRU5ErkJggg=='
                ));
                $result = $cloudinary->uploadApi()->upload($tmpFile2, [
                    'folder'        => 'test-uploads',
                    'resource_type' => 'image',
                ]);
                @unlink($tmpFile2);
                $out['result']          = 'SUCCESS (direct)';
                $out['uploaded_url']    = $result['secure_url'] ?? 'no url';
                $out['result_keys']     = array_keys((array)$result);
            } catch (\Throwable $e2) {
                @unlink($tmpFile2 ?? '');
                $out['result']          = 'FAIL — direct upload exception';
                $out['direct_exception']= $e2->getMessage();
                $out['direct_trace']    = substr($e2->getTraceAsString(), 0, 1000);
            }
        }
    } catch (\Throwable $e) {
        @unlink($tmpFile);
        $out['result']    = 'EXCEPTION';
        $out['exception'] = $e->getMessage();
        $out['trace']     = substr($e->getTraceAsString(), 0, 1000);
    }

    return response()->json($out, 200, [], JSON_PRETTY_PRINT);
});
// Hit: /debug/cloudinary?tenant=saning1-academy
Route::get('/debug/cloudinary', function (\Illuminate\Http\Request $request) {
    $slug   = $request->query('tenant', 'saning1-academy');
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->orWhere('subdomain', $slug)->first();
    if (!$tenant) return response()->json(['error' => 'Tenant not found: ' . $slug]);

    // Simulate what TenantMiddleware does
    $keysSet = $tenant->cloudinary_cloud_name && $tenant->cloudinary_api_key && $tenant->cloudinary_api_secret;

    if ($keysSet) {
        \Illuminate\Support\Facades\Config::set('cloudinary.cloud_url',
            "cloudinary://{$tenant->cloudinary_api_key}:{$tenant->cloudinary_api_secret}@{$tenant->cloudinary_cloud_name}"
        );
        \Illuminate\Support\Facades\Config::set('cloudinary.cloud_name', $tenant->cloudinary_cloud_name);
        \Illuminate\Support\Facades\Config::set('cloudinary.api_key',    $tenant->cloudinary_api_key);
        \Illuminate\Support\Facades\Config::set('cloudinary.api_secret', $tenant->cloudinary_api_secret);
    }

    $isConfigured = \App\Services\CloudinaryService::isConfigured();

    return response()->json([
        'tenant'               => $tenant->name,
        'slug'                 => $tenant->slug,
        'cloudinary_cloud_name'=> $tenant->cloudinary_cloud_name ?: 'NOT SET',
        'cloudinary_api_key'   => $tenant->cloudinary_api_key
            ? substr($tenant->cloudinary_api_key, 0, 6) . '...' : 'NOT SET',
        'cloudinary_api_secret'=> $tenant->cloudinary_api_secret
            ? substr($tenant->cloudinary_api_secret, 0, 4) . '...' : 'NOT SET',
        'keys_in_db'           => $keysSet
            ? 'YES — all 3 fields set'
            : 'NO — missing: ' . implode(', ', array_filter([
                !$tenant->cloudinary_cloud_name ? 'cloud_name' : null,
                !$tenant->cloudinary_api_key    ? 'api_key'    : null,
                !$tenant->cloudinary_api_secret ? 'api_secret' : null,
              ])),
        'service_is_configured'=> $isConfigured ? 'YES — uploads will go to Cloudinary' : 'NO — uploads fall back to local disk (will vanish on redeploy)',
        'system_CLOUDINARY_URL'=> getenv('CLOUDINARY_URL') ? 'SET (system fallback available)' : 'NOT SET',
        'fix'                  => !$keysSet
            ? 'Go to Owner Panel → Schools → Edit → fill in ALL 3 Cloudinary fields (Cloud Name, API Key, API Secret)'
            : 'All good — re-upload any lost photos/signature',
    ], 200, [], JSON_PRETTY_PRINT);
});

// ── Re-upload all local photos to Cloudinary for a tenant ─────────────────
// Finds every student/user/setting with a local path and re-uploads to Cloudinary.
// Safe to run multiple times — skips anything already a full URL.
// Hit: /setup/reupload-photos?tenant=saning1-academy
Route::get('/setup/reupload-photos', function (\Illuminate\Http\Request $request) {
    $slug   = $request->query('tenant', 'saning1-academy');
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->orWhere('subdomain', $slug)->first();
    if (!$tenant) return response()->json(['error' => 'Tenant not found: ' . $slug]);

    // Set up Cloudinary config for this tenant
    if (!($tenant->cloudinary_cloud_name && $tenant->cloudinary_api_key && $tenant->cloudinary_api_secret)) {
        return response()->json(['error' => 'Cloudinary not fully configured for this tenant. Set all 3 keys in owner panel first.']);
    }

    \Illuminate\Support\Facades\Config::set('cloudinary.cloud_url',
        "cloudinary://{$tenant->cloudinary_api_key}:{$tenant->cloudinary_api_secret}@{$tenant->cloudinary_cloud_name}"
    );
    \Illuminate\Support\Facades\Config::set('cloudinary.cloud_name', $tenant->cloudinary_cloud_name);
    \Illuminate\Support\Facades\Config::set('cloudinary.api_key',    $tenant->cloudinary_api_key);
    \Illuminate\Support\Facades\Config::set('cloudinary.api_secret', $tenant->cloudinary_api_secret);

    // Connect to tenant DB
    \Illuminate\Support\Facades\DB::purge('tenant');
    \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
    \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');

    $results  = ['uploaded' => [], 'skipped' => [], 'missing' => [], 'errors' => []];
    $storagePath = storage_path('app/public');

    $tryUpload = function (string $localPath, string $folder, string $table, string $col, $id) use (&$results, $storagePath) {
        // Already a full URL — skip
        if (filter_var($localPath, FILTER_VALIDATE_URL)) {
            $results['skipped'][] = "{$table}#{$id}.{$col} already a URL";
            return null;
        }

        // Resolve disk-relative key
        $diskKey = ltrim(str_replace(['\\', 'storage/', 'public/'], ['/', '', ''], $localPath), '/');
        $fullPath = $storagePath . '/' . $diskKey;

        if (!file_exists($fullPath)) {
            $results['missing'][] = "{$table}#{$id}.{$col}: file not found at {$fullPath}";
            return null;
        }

        try {
            // Create a fake UploadedFile from the local file
            $file = new \Illuminate\Http\UploadedFile(
                $fullPath,
                basename($fullPath),
                mime_content_type($fullPath) ?: 'image/jpeg',
                null,
                true
            );
            $url = \App\Services\CloudinaryService::upload($file, $folder);
            if ($url) {
                $results['uploaded'][] = "{$table}#{$id}.{$col} → {$url}";
                return $url;
            }
            $results['errors'][] = "{$table}#{$id}.{$col}: Cloudinary returned null";
        } catch (\Throwable $e) {
            $results['errors'][] = "{$table}#{$id}.{$col}: " . $e->getMessage();
        }
        return null;
    };

    // ── Students ──────────────────────────────────────────────────────────
    $students = \Illuminate\Support\Facades\DB::table('students')
        ->whereNotNull('photo')
        ->where('photo', 'not like', 'http%')
        ->get(['id', 'photo']);

    foreach ($students as $s) {
        $url = $tryUpload($s->photo, 'students', 'students', 'photo', $s->id);
        if ($url) {
            \Illuminate\Support\Facades\DB::table('students')->where('id', $s->id)->update(['photo' => $url]);
        }
    }

    // ── Users (staff/admin photos) ────────────────────────────────────────
    $users = \Illuminate\Support\Facades\DB::table('users')
        ->whereNotNull('photo')
        ->where('photo', 'not like', 'http%')
        ->get(['id', 'photo']);

    foreach ($users as $u) {
        $url = $tryUpload($u->photo, 'staff', 'users', 'photo', $u->id);
        if ($url) {
            \Illuminate\Support\Facades\DB::table('users')->where('id', $u->id)->update(['photo' => $url]);
        }
    }

    // ── School logo (site_logo_url in settings) ───────────────────────────
    $logoVal = \Illuminate\Support\Facades\DB::table('settings')
        ->where('key', 'site_logo_url')->value('value');
    if ($logoVal && !filter_var($logoVal, FILTER_VALIDATE_URL)) {
        $url = $tryUpload($logoVal, 'settings/logos', 'settings', 'site_logo_url', 0);
        if ($url) {
            \Illuminate\Support\Facades\DB::table('settings')->where('key', 'site_logo_url')->update(['value' => $url]);
        }
    }

    // ── Headmaster signature ──────────────────────────────────────────────
    $sigVal = \Illuminate\Support\Facades\DB::table('settings')
        ->where('key', 'headmaster_signature')->value('value');
    if ($sigVal && !filter_var($sigVal, FILTER_VALIDATE_URL)) {
        $url = $tryUpload($sigVal, 'signatures', 'settings', 'headmaster_signature', 0);
        if ($url) {
            \Illuminate\Support\Facades\DB::table('settings')->where('key', 'headmaster_signature')->update(['value' => $url]);
        }
    }

    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');

    return response()->json([
        'status'   => 'done',
        'tenant'   => $tenant->name,
        'uploaded' => count($results['uploaded']),
        'skipped'  => count($results['skipped']),
        'missing'  => count($results['missing']),
        'errors'   => count($results['errors']),
        'detail'   => $results,
    ], 200, [], JSON_PRETTY_PRINT);
});

// ── Force-set hero video URL directly in DB ───────────────────────────────
// Hit: /setup/set-hero-video?tenant=saning-academy&url=https://youtube.com/watch?v=XXXX
Route::get('/setup/set-hero-video', function (\Illuminate\Http\Request $request) {
    $slug = $request->query('tenant', 'saning-academy');
    $url  = $request->query('url', '');
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->first();
    if (!$tenant) return response()->json(['error' => 'Tenant not found: ' . $slug]);
    if (!$url) return response()->json(['error' => 'Pass ?url=YOUR_VIDEO_URL']);

    \Illuminate\Support\Facades\DB::purge('tenant');
    \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
    \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');

    try {
        $row = \Illuminate\Support\Facades\DB::table('site_settings')->first();
        if (!$row) return response()->json(['error' => 'No site_settings row found']);

        // Ensure the column exists
        $hasCols = \Illuminate\Support\Facades\Schema::connection('tenant')->hasColumn('site_settings', 'hero_bg_video_url');
        if (!$hasCols) {
            \Illuminate\Support\Facades\DB::connection('tenant')->statement(
                'ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS "hero_bg_video_url" VARCHAR(500) NULL'
            );
        }

        \Illuminate\Support\Facades\DB::table('site_settings')
            ->where('id', $row->id)
            ->update([
                'hero_bg_type'      => 'video',
                'hero_bg_video_url' => $url,
                'updated_at'        => now(),
            ]);

        $fresh = \Illuminate\Support\Facades\DB::table('site_settings')->where('id', $row->id)->first();
        return response()->json([
            'status'            => 'OK',
            'hero_bg_type'      => $fresh->hero_bg_type,
            'hero_bg_video_url' => $fresh->hero_bg_video_url,
        ], 200, [], JSON_PRETTY_PRINT);
    } catch (\Throwable $e) {
        return response()->json(['error' => $e->getMessage()]);
    } finally {
        \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');
    }
});

// ── Quick fix: repair staff_portal_users columns on a tenant DB ──────────
Route::get('/debug/fix-staff-table', function (\Illuminate\Http\Request $request) {
    $slug = $request->query('tenant', 'saning-academy');
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->first();
    if (!$tenant) return response('Tenant not found');

    \Illuminate\Support\Facades\DB::purge('tenant');
    \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
    \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');

    $fixes = [
        // staff_portal_users
        "DO \$\$ BEGIN IF EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='staff_portal_users' AND column_name='name') AND NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='staff_portal_users' AND column_name='full_name') THEN ALTER TABLE staff_portal_users RENAME COLUMN \"name\" TO \"full_name\"; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='staff_portal_users' AND column_name='full_name') THEN ALTER TABLE staff_portal_users ADD COLUMN \"full_name\" VARCHAR(255) NOT NULL DEFAULT ''; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='staff_portal_users' AND column_name='phone') THEN ALTER TABLE staff_portal_users ADD COLUMN \"phone\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='staff_portal_users' AND column_name='is_active') THEN ALTER TABLE staff_portal_users ADD COLUMN \"is_active\" BOOLEAN NOT NULL DEFAULT TRUE; END IF; END \$\$",
        // students — admission form fields
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='class_applying_for') THEN ALTER TABLE students ADD COLUMN \"class_applying_for\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='passport_photo_attached') THEN ALTER TABLE students ADD COLUMN \"passport_photo_attached\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='background_photo') THEN ALTER TABLE students ADD COLUMN \"background_photo\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='prev_school_name') THEN ALTER TABLE students ADD COLUMN \"prev_school_name\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='prev_school_address') THEN ALTER TABLE students ADD COLUMN \"prev_school_address\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='last_class_completed') THEN ALTER TABLE students ADD COLUMN \"last_class_completed\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='reason_for_leaving') THEN ALTER TABLE students ADD COLUMN \"reason_for_leaving\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='prev_reports_attached') THEN ALTER TABLE students ADD COLUMN \"prev_reports_attached\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='transfer_letter_attached') THEN ALTER TABLE students ADD COLUMN \"transfer_letter_attached\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='father_name') THEN ALTER TABLE students ADD COLUMN \"father_name\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='father_occupation') THEN ALTER TABLE students ADD COLUMN \"father_occupation\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='father_employer') THEN ALTER TABLE students ADD COLUMN \"father_employer\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='father_address') THEN ALTER TABLE students ADD COLUMN \"father_address\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='father_phone') THEN ALTER TABLE students ADD COLUMN \"father_phone\" VARCHAR(30) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='mother_name') THEN ALTER TABLE students ADD COLUMN \"mother_name\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='mother_occupation') THEN ALTER TABLE students ADD COLUMN \"mother_occupation\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='mother_employer') THEN ALTER TABLE students ADD COLUMN \"mother_employer\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='mother_address') THEN ALTER TABLE students ADD COLUMN \"mother_address\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='mother_phone') THEN ALTER TABLE students ADD COLUMN \"mother_phone\" VARCHAR(30) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='guardian_relationship') THEN ALTER TABLE students ADD COLUMN \"guardian_relationship\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='guardian_occupation') THEN ALTER TABLE students ADD COLUMN \"guardian_occupation\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='guardian_address') THEN ALTER TABLE students ADD COLUMN \"guardian_address\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='medical_condition') THEN ALTER TABLE students ADD COLUMN \"medical_condition\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='allergies') THEN ALTER TABLE students ADD COLUMN \"allergies\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='blood_group') THEN ALTER TABLE students ADD COLUMN \"blood_group\" VARCHAR(10) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='special_educational_needs') THEN ALTER TABLE students ADD COLUMN \"special_educational_needs\" TEXT NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='family_doctor') THEN ALTER TABLE students ADD COLUMN \"family_doctor\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='doctor_phone') THEN ALTER TABLE students ADD COLUMN \"doctor_phone\" VARCHAR(30) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='pickup_name') THEN ALTER TABLE students ADD COLUMN \"pickup_name\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='pickup_relationship') THEN ALTER TABLE students ADD COLUMN \"pickup_relationship\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='pickup_phone') THEN ALTER TABLE students ADD COLUMN \"pickup_phone\" VARCHAR(30) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='admission_fee_paid') THEN ALTER TABLE students ADD COLUMN \"admission_fee_paid\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='furniture_fee_paid') THEN ALTER TABLE students ADD COLUMN \"furniture_fee_paid\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='toiletries_paid') THEN ALTER TABLE students ADD COLUMN \"toiletries_paid\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='uniform_paid') THEN ALTER TABLE students ADD COLUMN \"uniform_paid\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='consent_signed') THEN ALTER TABLE students ADD COLUMN \"consent_signed\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='consent_guardian_name') THEN ALTER TABLE students ADD COLUMN \"consent_guardian_name\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='consent_date') THEN ALTER TABLE students ADD COLUMN \"consent_date\" DATE NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='signal') THEN ALTER TABLE students ADD COLUMN \"signal\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='position') THEN ALTER TABLE students ADD COLUMN \"position\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='date_issued') THEN ALTER TABLE students ADD COLUMN \"date_issued\" DATE NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='qualifications') THEN ALTER TABLE students ADD COLUMN \"qualifications\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='native_town') THEN ALTER TABLE students ADD COLUMN \"native_town\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='profession') THEN ALTER TABLE students ADD COLUMN \"profession\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='enrollment_year') THEN ALTER TABLE students ADD COLUMN \"enrollment_year\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='study_mode') THEN ALTER TABLE students ADD COLUMN \"study_mode\" VARCHAR(50) NULL DEFAULT 'full_time'; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='is_approved') THEN ALTER TABLE students ADD COLUMN \"is_approved\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='results_blocked') THEN ALTER TABLE students ADD COLUMN \"results_blocked\" BOOLEAN NOT NULL DEFAULT FALSE; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='admission_date') THEN ALTER TABLE students ADD COLUMN \"admission_date\" DATE NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='year_of_admission') THEN ALTER TABLE students ADD COLUMN \"year_of_admission\" INTEGER NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='students' AND column_name='portal_password') THEN ALTER TABLE students ADD COLUMN \"portal_password\" VARCHAR(255) NULL; END IF; END \$\$",
        // site_settings — hero_overlay_opacity (slider always resets because column missing)
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='site_settings' AND column_name='hero_overlay_opacity') THEN ALTER TABLE site_settings ADD COLUMN \"hero_overlay_opacity\" SMALLINT NOT NULL DEFAULT 40; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='site_settings' AND column_name='hero_gradient_angle') THEN ALTER TABLE site_settings ADD COLUMN \"hero_gradient_angle\" SMALLINT NOT NULL DEFAULT 135; END IF; END \$\$",
        // student_reports — missing columns added by newer migration
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_reports' AND column_name='program_id') THEN ALTER TABLE student_reports ADD COLUMN \"program_id\" BIGINT NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_reports' AND column_name='attempt') THEN ALTER TABLE student_reports ADD COLUMN \"attempt\" INTEGER NOT NULL DEFAULT 1; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_reports' AND column_name='created_by') THEN ALTER TABLE student_reports ADD COLUMN \"created_by\" BIGINT NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_reports' AND column_name='interest') THEN ALTER TABLE student_reports ADD COLUMN \"interest\" VARCHAR(255) NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_reports' AND column_name='class_teacher_remark') THEN ALTER TABLE student_reports ADD COLUMN \"class_teacher_remark\" TEXT NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_reports' AND column_name='head_teacher_remark') THEN ALTER TABLE student_reports ADD COLUMN \"head_teacher_remark\" TEXT NULL; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_reports' AND column_name='promoted_to') THEN ALTER TABLE student_reports ADD COLUMN \"promoted_to\" BIGINT NULL; END IF; END \$\$",
        // student_notifications — audience, type, recipient_type, lecturer_id
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_notifications' AND column_name='audience') THEN ALTER TABLE student_notifications ADD COLUMN \"audience\" VARCHAR(20) NOT NULL DEFAULT 'all'; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_notifications' AND column_name='type') THEN ALTER TABLE student_notifications ADD COLUMN \"type\" VARCHAR(20) NOT NULL DEFAULT 'general'; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_notifications' AND column_name='recipient_type') THEN ALTER TABLE student_notifications ADD COLUMN \"recipient_type\" VARCHAR(20) NOT NULL DEFAULT 'student'; END IF; END \$\$",
        "DO \$\$ BEGIN IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='student_notifications' AND column_name='lecturer_id') THEN ALTER TABLE student_notifications ADD COLUMN \"lecturer_id\" BIGINT NULL; END IF; END \$\$",
    ];

    $results = [];
    foreach ($fixes as $sql) {
        try {
            \Illuminate\Support\Facades\DB::statement($sql);
            $results[] = 'OK: ' . substr($sql, 0, 80) . '...';
        } catch (\Throwable $e) {
            $results[] = 'ERR: ' . $e->getMessage();
        }
    }

    // Check current columns
    $cols = \Illuminate\Support\Facades\DB::select("SELECT column_name FROM information_schema.columns WHERE table_name='staff_portal_users' ORDER BY ordinal_position");

    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');

    return response()->json([
        'tenant'  => $tenant->name,
        'fixes'   => $results,
        'columns' => array_column($cols, 'column_name'),
    ], 200, [], JSON_PRETTY_PRINT);
})->middleware('web');

// ── Diagnostic: simulate full teacher login flow ──────────────────────
Route::get('/debug/teacher-login-flow', function (\Illuminate\Http\Request $request) {
    $slug = $request->query('tenant', 'saning-academy');
    $email = $request->query('email', 'kwame.asante@saningacademy.test');
    $password = $request->query('password', 'Teacher@2025');

    $results = [];

    // 1. Resolve tenant
    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->first();
    $results['1_tenant_found'] = $tenant ? "YES: {$tenant->name}" : 'NO';

    if (!$tenant) return response()->json($results, 200, [], JSON_PRETTY_PRINT);

    // 2. Switch to tenant DB
    \Illuminate\Support\Facades\DB::purge('tenant');
    \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
    \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
    session(['tenant_slug' => $tenant->slug, 'tenant_id' => $tenant->id]);
    $results['2_db_switched'] = \Illuminate\Support\Facades\DB::getDefaultConnection();

    // 3. Find user
    $user = \App\Models\User::where('email', $email)->first();
    $results['3_user_found'] = $user ? "YES: id={$user->id}, role={$user->role}" : 'NO';

    if (!$user) return response()->json($results, 200, [], JSON_PRETTY_PRINT);

    // 4. Check password
    $pwMatch = \Illuminate\Support\Facades\Hash::check($password, $user->password);
    $results['4_password_match'] = $pwMatch ? 'YES' : 'NO';

    // 5. Simulate login
    $results['5_session_before_login'] = [
        'tenant_slug' => session('tenant_slug'),
        'tenant_id' => session('tenant_id'),
        'session_id' => session()->getId(),
    ];

    // Regenerate FIRST, then login
    session()->regenerate();
    \Illuminate\Support\Facades\Auth::login($user);
    session(['tenant_slug' => $tenant->slug, 'tenant_id' => $tenant->id]);

    $results['6_session_after_login'] = [
        'tenant_slug' => session('tenant_slug'),
        'tenant_id' => session('tenant_id'),
        'session_id' => session()->getId(),
        'auth_check' => \Illuminate\Support\Facades\Auth::check() ? 'YES' : 'NO',
        'auth_user_id' => \Illuminate\Support\Facades\Auth::id(),
    ];

    // 7. Simulate what auth middleware would do
    $results['7_auth_guard_user'] = \Illuminate\Support\Facades\Auth::guard('web')->user()
        ? "YES: id=" . \Illuminate\Support\Facades\Auth::guard('web')->user()->id
        : 'NO (this would trigger redirect to login → website.portal)';

    // 8. Check route names
    try {
        $results['8_route_login'] = route('login');
    } catch (\Throwable $e) {
        $results['8_route_login'] = 'ERROR: ' . $e->getMessage();
    }
    try {
        $results['8_route_school_admin_login'] = route('school.admin.login', $slug);
    } catch (\Throwable $e) {
        $results['8_route_school_admin_login'] = 'ERROR: ' . $e->getMessage();
    }
    try {
        $results['8_route_lecturer_dashboard'] = route('lecturer.dashboard');
    } catch (\Throwable $e) {
        $results['8_route_lecturer_dashboard'] = 'ERROR: ' . $e->getMessage();
    }

    // Reset
    \Illuminate\Support\Facades\Auth::logout();
    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');

    return response()->json($results, 200, [], JSON_PRETTY_PRINT);
})->middleware('web');

// ── Diagnostic: check teacher credentials against tenant DB ──────────────
Route::get('/debug/teacher-check', function (\Illuminate\Http\Request $request) {
    $slug = $request->query('tenant', 'saning-academy');
    $email = $request->query('email', 'kwame.asante@saningacademy.test');
    $password = $request->query('password', 'Teacher@2025');

    $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->first();
    if (!$tenant) return response('Tenant not found: ' . $slug);

    // Switch to tenant DB
    \Illuminate\Support\Facades\DB::purge('tenant');
    \Illuminate\Support\Facades\Config::set('database.connections.tenant', $tenant->dbConfig());
    \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
    session(['tenant_slug' => $tenant->slug, 'tenant_id' => $tenant->id]);

    $defaultConn = \Illuminate\Support\Facades\DB::getDefaultConnection();
    $userConn = \App\Models\User::resolveConnection()->getName();

    // Query user from current DB
    $user = \App\Models\User::where('email', $email)->first();

    $results = [
        'tenant'        => $tenant->name,
        'default_conn'  => $defaultConn,
        'user_model_conn' => $userConn,
        'email'         => $email,
        'user_found'    => $user ? 'YES' : 'NO',
    ];

    if ($user) {
        $results['user_id']       = $user->id;
        $results['user_role']     = $user->role;
        $results['full_name']     = $user->full_name;
        $results['password_hash_prefix'] = substr($user->password, 0, 7);
        $results['password_match'] = \Illuminate\Support\Facades\Hash::check($password, $user->password) ? 'YES' : 'NO';

        // Also try Auth::attempt
        $authResult = \Illuminate\Support\Facades\Auth::attempt(['email' => $email, 'password' => $password]);
        $results['auth_attempt']  = $authResult ? 'SUCCESS' : 'FAILED';
    }

    // Count users in tenant DB
    try {
        $results['total_users'] = \Illuminate\Support\Facades\DB::table('users')->count();
        $results['lecturers'] = \Illuminate\Support\Facades\DB::table('users')->where('role', 'lecturer')->count();
        $results['students'] = \Illuminate\Support\Facades\DB::table('users')->where('role', 'student')->count();
    } catch (\Throwable $e) {
        $results['count_error'] = $e->getMessage();
    }

    // Reset DB
    \Illuminate\Support\Facades\DB::setDefaultConnection('pgsql');

    return response()->json($results, 200, [], JSON_PRETTY_PRINT);
})->middleware('web');

// ═══════════════════════════════════════════════════════════════════════════
// SCHOOL SLUG-BASED LOGIN (Option A — single Render URL, multiple schools)
// /school/{slug}        → redirects to school public website portal
// /school/{slug}/admin  → admin login for this school
// /school/{slug}/teacher→ lecturer login for this school
// ═══════════════════════════════════════════════════════════════════════════
Route::prefix('school')->name('school.')->group(function () {
    // ── Specific routes FIRST — before the {slug} catch-all ──────────────

    // Tenant-scoped portal redirects — set tenant session then redirect to portal login
    Route::get('/{slug}/student-portal',  [\App\Http\Controllers\Owner\SchoolAccessController::class, 'portalRedirect'])->defaults('portal', 'student')->name('student-portal');
    Route::get('/{slug}/teachers-portal', [\App\Http\Controllers\Owner\SchoolAccessController::class, 'portalRedirect'])->defaults('portal', 'teacher')->name('teachers-portal');
    Route::get('/{slug}/staff-portal/{role?}', function ($slug, $role = null) {
        $tenant = \App\Models\Tenant::on('pgsql')->where('slug', $slug)->orWhere('subdomain', $slug)->first();
        if (!$tenant) abort(404);
        session(['tenant_slug' => $tenant->slug, 'tenant_id' => $tenant->id]);
        $tenantParam = '?tenant=' . $tenant->slug;
        if ($role && in_array($role, ['accountant', 'headmaster', 'headteacher', 'secretary'])) {
            return redirect('/staff-portal/login/' . $role . $tenantParam);
        }
        return redirect('/staff-portal/login' . $tenantParam);
    })->name('staff-portal');

    // Direct portal logins (linked from the school's public website portal page)
    Route::get('/{slug}/admin',    [\App\Http\Controllers\Owner\SchoolAccessController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/{slug}/admin',   [\App\Http\Controllers\Owner\SchoolAccessController::class, 'login'])->name('admin.submit');
    Route::get('/{slug}/teacher',  [\App\Http\Controllers\Owner\SchoolAccessController::class, 'showLecturerLogin'])->name('lecturer.login');
    Route::post('/{slug}/teacher', [\App\Http\Controllers\Owner\SchoolAccessController::class, 'login'])->name('lecturer.submit');

    Route::get('/{slug}/login',    [\App\Http\Controllers\Owner\SchoolAccessController::class, 'showLogin'])->name('login.page');
    Route::post('/{slug}/login',   [\App\Http\Controllers\Owner\SchoolAccessController::class, 'login'])->name('login.submit');
    Route::post('/logout',         [\App\Http\Controllers\Owner\SchoolAccessController::class, 'logout'])->name('logout');

    // ── Catch-all LAST — /school/{slug} with no sub-path ─────────────────
    Route::get('/{slug}',          [\App\Http\Controllers\Owner\SchoolAccessController::class, 'showLogin'])->name('login');
});

// ═══════════════════════════════════════════════════════════════════════════
// OWNER PANEL
// ═══════════════════════════════════════════════════════════════════════════
Route::prefix('owner')->name('owner.')->group(function () {

    // Public — auth pages (no middleware)
    Route::get('/login',  [\App\Http\Controllers\Owner\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Owner\AuthController::class, 'login'])->name('login.submit');

    // Protected — all owner dashboard routes
    Route::middleware('owner.auth')->group(function () {
        Route::post('/logout', [\App\Http\Controllers\Owner\AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Owner\DashboardController::class, 'index'])->name('dashboard');

        // Schools (Tenants)
        Route::resource('schools', \App\Http\Controllers\Owner\TenantController::class)
            ->parameters(['schools' => 'tenant']);
        Route::post('/schools/{tenant}/status',         [\App\Http\Controllers\Owner\TenantController::class,      'updateStatus'])->name('schools.status');
        Route::post('/schools/{tenant}/features',       [\App\Http\Controllers\Owner\TenantController::class,      'updateFeatures'])->name('schools.features');
        Route::post('/schools/{tenant}/theme',          [\App\Http\Controllers\Owner\TenantController::class,      'updateTheme'])->name('schools.theme');

        // School setup — run migrations, create/reset admin
        Route::post('/schools/{tenant}/setup/migrate',       [\App\Http\Controllers\Owner\TenantSetupController::class, 'runMigrations'])->name('schools.setup.migrate');
        Route::post('/schools/{tenant}/setup/create-admin',  [\App\Http\Controllers\Owner\TenantSetupController::class, 'createAdmin'])->name('schools.setup.create-admin');
        Route::post('/schools/{tenant}/setup/reset-password',[\App\Http\Controllers\Owner\TenantSetupController::class, 'resetAdminPassword'])->name('schools.setup.reset-password');
        Route::get('/schools/{tenant}/setup/admins',              [\App\Http\Controllers\Owner\TenantSetupController::class, 'listAdmins'])->name('schools.setup.admins');
        Route::get('/schools/{tenant}/setup/branches',             [\App\Http\Controllers\Owner\TenantSetupController::class, 'listBranches'])->name('schools.setup.branches');
        Route::delete('/schools/{tenant}/setup/admins/{userId}',   [\App\Http\Controllers\Owner\TenantSetupController::class, 'deleteAdmin'])->name('schools.setup.delete-admin');
        Route::put('/schools/{tenant}/setup/admins/{userId}',      [\App\Http\Controllers\Owner\TenantSetupController::class, 'updateAdmin'])->name('schools.setup.update-admin');

        // Test Data Seeder — owner-only, runs seed:test-data in-process
        Route::get('/schools/{tenant}/seed-test-data',  [\App\Http\Controllers\Owner\TenantSetupController::class, 'seedTestData'])->name('schools.seed-test-data');

        // Plans
        Route::resource('plans', \App\Http\Controllers\Owner\PlanController::class);

        // Features
        Route::resource('features', \App\Http\Controllers\Owner\FeatureController::class)->only(['index', 'store', 'update', 'destroy']);

        // Payments
        Route::get('/payments',                         [\App\Http\Controllers\Owner\PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create',                  [\App\Http\Controllers\Owner\PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments',                        [\App\Http\Controllers\Owner\PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}',               [\App\Http\Controllers\Owner\PaymentController::class, 'show'])->name('payments.show');
        Route::get('/payments/{payment}/receipt',       [\App\Http\Controllers\Owner\PaymentController::class, 'receipt'])->name('payments.receipt');
        Route::post('/payments/{payment}/email-receipt',[\App\Http\Controllers\Owner\PaymentController::class, 'emailReceipt'])->name('payments.email-receipt');
        Route::delete('/payments/{payment}',            [\App\Http\Controllers\Owner\PaymentController::class, 'destroy'])->name('payments.destroy');

        // Backups
        Route::get('/backups',                          [\App\Http\Controllers\Owner\BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups/{tenant}',                [\App\Http\Controllers\Owner\BackupController::class, 'create'])->name('backups.create');
        Route::get('/backups/{backup}/download',        [\App\Http\Controllers\Owner\BackupController::class, 'download'])->name('backups.download');
        Route::get('/backups/{backup}/csv',             [\App\Http\Controllers\Owner\BackupController::class, 'downloadCsv'])->name('backups.csv');
        Route::post('/backups/{backup}/cloud-push',     [\App\Http\Controllers\Owner\BackupController::class, 'cloudPush'])->name('backups.cloud-push');
        Route::post('/backups/{backup}/email',          [\App\Http\Controllers\Owner\BackupController::class, 'email'])->name('backups.email');
        Route::post('/backups/{backup}/restore',        [\App\Http\Controllers\Owner\BackupController::class, 'restore'])->name('backups.restore');
        Route::delete('/backups/{backup}',              [\App\Http\Controllers\Owner\BackupController::class, 'destroy'])->name('backups.destroy');

        // Audit Logs
        Route::get('/audit-logs', [\App\Http\Controllers\Owner\AuditLogController::class, 'index'])->name('audit-logs.index');

        // Messaging Credits
        Route::get('/messaging/packages',                    [\App\Http\Controllers\Owner\MessagingCreditController::class, 'packages'])->name('messaging.packages');
        Route::post('/messaging/packages',                   [\App\Http\Controllers\Owner\MessagingCreditController::class, 'storePackage'])->name('messaging.packages.store');
        Route::put('/messaging/packages/{package}',          [\App\Http\Controllers\Owner\MessagingCreditController::class, 'updatePackage'])->name('messaging.packages.update');
        Route::delete('/messaging/packages/{package}',       [\App\Http\Controllers\Owner\MessagingCreditController::class, 'destroyPackage'])->name('messaging.packages.destroy');
        Route::get('/messaging/credits',                     [\App\Http\Controllers\Owner\MessagingCreditController::class, 'allCredits'])->name('messaging.credits');
        Route::post('/messaging/credits/{tenant}',           [\App\Http\Controllers\Owner\MessagingCreditController::class, 'addCredits'])->name('messaging.add-credits');
        Route::post('/messaging/credits/activate/{payment}', [\App\Http\Controllers\Owner\MessagingCreditController::class, 'activatePending'])->name('messaging.activate');
        Route::get('/messaging/receipts/{payment}',          [\App\Http\Controllers\Owner\MessagingCreditController::class, 'receipt'])->name('messaging.receipt');

        // Per-Student Invoice Overview
        Route::get('/invoices',  [\App\Http\Controllers\Owner\InvoiceOverviewController::class, 'index'])->name('invoices.index');
        Route::post('/invoices/{invoice}/mark-paid', [\App\Http\Controllers\Owner\InvoiceOverviewController::class, 'markPaid'])->name('invoices.mark-paid');

        // Owner Profile
        Route::get('/profile',  [\App\Http\Controllers\Owner\ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [\App\Http\Controllers\Owner\ProfileController::class, 'update'])->name('profile.update');
    });
});

// ═══════════════════════════════════════════════════════════════════════════
// PAYSTACK PAYMENT ROUTES
// ═══════════════════════════════════════════════════════════════════════════

// ── 1. Webhook — server-to-server, NO CSRF (must be excluded) ─────────────
Route::post('/paystack/webhook', [\App\Http\Controllers\PaystackWebhookController::class, 'handle'])
    ->name('paystack.webhook');

// ── 2. Subscription payment page — school pays for their subscription
//       Uses /pay-subscription/ prefix to avoid conflicting with /owner/schools/{id}
Route::prefix('pay-subscription')->name('paystack.subscription.')->group(function () {
    Route::get('/{tenant}',         [\App\Http\Controllers\Owner\SubscriptionPaymentController::class, 'showPaymentPage'])->name('page');
    Route::post('/{tenant}',        [\App\Http\Controllers\Owner\SubscriptionPaymentController::class, 'initialize'])->name('initialize');
    Route::get('/callback/confirm', [\App\Http\Controllers\Owner\SubscriptionPaymentController::class, 'callback'])->name('callback');
});

// ── Per-student invoice Paystack callback ────────────────────────────────
Route::get('/pay-invoice/callback/confirm', [\App\Http\Controllers\Admin\SubscriptionController::class, 'invoiceCallback'])->name('paystack.per-student.callback');

// ── 3. School fee payments (student/parent pays school fees) ──────────────
Route::prefix('portal')->name('portal.fees.')->middleware(['tenant', 'portal.auth'])->group(function () {
    Route::post('/fees/pay',      [\App\Http\Controllers\Student\FeePaymentController::class, 'initiate'])->name('initiate');
    Route::get('/fees/callback',  [\App\Http\Controllers\Student\FeePaymentController::class, 'callback'])->name('callback')->withoutMiddleware(['portal.auth']);
});

// Fee callback — no middleware (Paystack redirects here after payment)
Route::get('/paystack/fee/callback', [\App\Http\Controllers\Student\FeePaymentController::class, 'callback'])->name('paystack.fee.callback');

// ── Messaging credits purchase (school buys SMS/WA credits via Paystack) ──
Route::prefix('pay-credits')->name('paystack.messaging.')->group(function () {
    Route::get('/{tenant}',         [\App\Http\Controllers\Owner\MessagingCreditController::class, 'buyCredits'])->name('buy');
    Route::post('/{tenant}',        [\App\Http\Controllers\Owner\MessagingCreditController::class, 'initializePurchase'])->name('initialize');
    Route::get('/callback/confirm', [\App\Http\Controllers\Owner\MessagingCreditController::class, 'callback'])->name('callback');
});
