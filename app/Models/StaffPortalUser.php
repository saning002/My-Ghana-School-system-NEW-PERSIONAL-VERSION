<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\TenantAwareConnection;

class StaffPortalUser extends Authenticatable
{
    use HasFactory, Notifiable;
    use TenantAwareConnection;

    protected $table = 'staff_portal_users';

    protected $fillable = [
        'full_name', 'email', 'password', 'role',
        'phone', 'is_active', 'church_branch_id',
    ];

    protected $hidden = ['password', 'remember_token'];
    protected $casts  = ['password' => 'hashed', 'is_active' => 'boolean'];

    public static array $roleLabels = [
        'accountant'  => 'Accountant',
        'headmaster'  => 'Headmaster',
        'headteacher' => 'Headteacher',
        'deputy'      => 'Deputy Head',
        'secretary'   => 'Secretary',
    ];

    public static array $allPermissions = [
        // ── Student Reports ───────────────────────────────────────────────────
        'student_reports'        => 'View Student Reports (Conduct & Personality)',
        'student_reports_edit'   => 'Fill In / Edit Student Reports',

        // ── Dashboard ─────────────────────────────────────────────────────────
        'dashboard'              => 'Dashboard Overview',

        // ── Students ──────────────────────────────────────────────────────────
        'students'               => 'View Students',
        'students_create'        => 'Add / Register Students',
        'students_edit'          => 'Edit Student Records',
        'students_delete'        => 'Delete Students',
        'students_approve'       => 'Approve Students (remove NEW badge)',
        'students_promote'       => 'Promote / Demote Students',
        'students_import'        => 'Bulk Import Students',
        'students_id_card'       => 'View / Print Student ID Cards',

        // ── Attendance ────────────────────────────────────────────────────────
        'attendance'             => 'View Attendance Records',
        'attendance_mark'        => 'Mark / Record Attendance',
        'attendance_edit'        => 'Edit Attendance Records',
        'attendance_import'      => 'Import Attendance from Excel',
        'attendance_reports'     => 'Download Attendance Reports',

        // ── Exams & Scores ────────────────────────────────────────────────────
        'exams'                  => 'View Exam Scores & Report Cards',
        'exams_enter'            => 'Enter / Edit Exam Scores',
        'exams_report_card'      => 'Generate & Download Report Cards',
        'exams_bulk_download'    => 'Bulk Download Report Cards',
        'exams_import'           => 'Import Scores from Excel',

        // ── Exam Questions (Teacher Uploads) ──────────────────────────────────
        'exam_questions'         => 'View Exam Question Documents',
        'exam_questions_approve' => 'Approve / Flag Exam Documents',
        'exam_questions_download'=> 'Download Exam Documents',
        'exam_questions_delete'  => 'Delete Exam Documents',

        // ── Fees & Payments ───────────────────────────────────────────────────
        'fees'                   => 'View Fees & Payments',
        'fees_record'            => 'Record Payments',
        'fees_edit'              => 'Edit / Delete Payment Records',
        'fees_daily'             => 'Daily Fee Collection',
        'fees_exemptions'        => 'Manage Fee Exemptions',
        'fees_reports'           => 'Download Financial Reports',

        // ── Reports ───────────────────────────────────────────────────────────
        'reports'                => 'View All Reports',
        'reports_academic'       => 'Academic / Transcript Reports',
        'reports_attendance'     => 'Attendance Summary Reports',
        'reports_financial'      => 'Financial Reports',
        'reports_export'         => 'Export Reports (PDF / Excel)',

        // ── Programs & Courses ────────────────────────────────────────────────
        'programs'               => 'View Programs',
        'programs_manage'        => 'Create / Edit / Delete Programs',
        'courses'                => 'View Courses',
        'courses_manage'         => 'Create / Edit / Delete Courses',

        // ── Lecturers / Teachers ──────────────────────────────────────────────
        'lecturers'              => 'View Lecturers / Teachers',
        'lecturers_manage'       => 'Add / Edit / Delete Lecturers',
        'lecturers_assign'       => 'Assign Lecturers to Courses',
        'class_teachers'         => 'Manage Class Teacher Assignments',

        // ── Scheme of Learning ────────────────────────────────────────────────
        'scheme_of_learning'     => 'View Scheme of Learning',
        'scheme_manage'          => 'Create / Edit / Delete Scheme Entries',
        'scheme_upload_pdf'      => 'Upload Scheme of Learning as PDF',

        // ── Timetable & Calendar ──────────────────────────────────────────────
        'timetable'              => 'View Timetable',
        'timetable_manage'       => 'Create / Edit Timetable Entries',
        'calendar'               => 'View School Calendar / Events',
        'calendar_manage'        => 'Add / Edit School Events',

        // ── Notifications ─────────────────────────────────────────────────────
        'notifications'               => 'View Notifications',
        'notifications_send'          => 'Send Notifications to Students',

        // ── Notifications (SMS) ───────────────────────────────────────────────
        'notifications_sms'           => 'Send SMS Notifications (uses credits)',

        // ── Attendance Alerts (Auto SMS to parents) ───────────────────────────
        'attendance_alerts'           => 'View Attendance Alert Settings',
        'attendance_alerts_manage'    => 'Configure Auto SMS Alerts to Parents',
        'message_templates'           => 'View Message Templates',
        'message_templates_manage'    => 'Create / Edit / Delete Message Templates',

        // ── Branches ──────────────────────────────────────────────────────────
        'branches_manage'        => 'Create / Edit / Delete Branches',

        // ── Work Monitoring ───────────────────────────────────────────────────
        'work_logs'              => 'View Teacher Work Logs',
        'work_logs_manage'       => 'Edit / Manage Work Logs',
        'work_logs_comment'      => 'Add Comments / Feedback to Work Logs',

        // ── Daily Fees ────────────────────────────────────────────────────────
        'daily_fees'             => 'Daily Fees Overview',
        'daily_fees_manage'      => 'Record / Edit Daily Fee Entries',
        'daily_fees_advance'     => 'View Advance Feeding Fee Payments',
        'daily_fees_advance_manage' => 'Record / Delete Advance Feeding Fee Payments',

        // ── Promotions ────────────────────────────────────────────────────────
        'promotions'             => 'View Promotion History',
        'promotions_manage'      => 'Bulk Promote / Repeat Students',

        // ── Academic Sessions ─────────────────────────────────────────────────
        'academic_sessions'      => 'View Academic Sessions & Periods',
        'academic_sessions_manage' => 'Create / Edit Academic Sessions',

        // ── Settings ──────────────────────────────────────────────────────────
        'settings'               => 'View Portal & School Settings',
        'settings_manage'        => 'Edit Portal Settings',

        // ── Fee Reminders ─────────────────────────────────────────────────────
        'fee_reminders'          => 'View Fee Reminder Logs',
        'fee_reminders_send'     => 'Send Fee Reminders (SMS / Email / WhatsApp)',

        // ── Term Fee Ledger ───────────────────────────────────────────────────
        'fees_term_ledger'       => 'View Term Fee Ledger',
        'fees_term_bills'        => 'Create / Manage Term Fee Bills',

        // ── Website CMS ───────────────────────────────────────────────────────
        'website'                => 'View School Website CMS',
        'website_manage'         => 'Edit Website Content (blog, events, gallery, staff)',
        'website_settings'       => 'Edit Website Settings & Theme',
        'website_applications'   => 'View & Manage Online Admissions',
        'website_messages'       => 'View Contact Messages',

        // ── Student Portal Settings ───────────────────────────────────────────
        'portal_settings'        => 'View Student Portal Settings',
        'portal_settings_manage' => 'Change Portal Mode & Theme',

        // ── Subscription & Credits ────────────────────────────────────────────
        'subscription'           => 'View Subscription & Credit Balance',

        // ── Admins Management ─────────────────────────────────────────────────
        'admins'                 => 'View School Administrators',
        'admins_manage'          => 'Create / Edit School Administrators',

        // ── Staff Portal Management ───────────────────────────────────────────
        'staff_portal_manage'    => 'Create / Edit / Delete Staff Portal Accounts',

        // ── Branches (view only) ──────────────────────────────────────────────
        'branches'               => 'View Branches',

        // ── Payment Records ───────────────────────────────────────────────────
        'payment_records'        => 'View & Print All Payment Records',

        // ── Exam Sheet / SBA ──────────────────────────────────────────────────
        'exams_sheet'            => 'View SBA / Exam Sheet',
        'exams_sheet_manage'     => 'Enter & Edit SBA Scores',
        'exams_sheet_export'     => 'Export SBA Sheet (Excel / PDF)',

        // ── Extended Reports ──────────────────────────────────────────────────
        'reports_hub'                => 'Reports Hub (all reports overview)',
        'reports_class_performance'  => 'Class Performance Report',
        'reports_transcript'         => 'Student Transcripts',
        'reports_fee_statement'      => 'Fee Statement Report',
        'reports_mark_submission'    => 'Mark Submission Status Report',
        'reports_student_academic'   => 'Individual Student Academic Report',
        'reports_student_performance'=> 'Student Performance Report',
        'reports_bulk_pdf'           => 'Bulk Download Reports (PDF)',
    ];

    /**
     * Permissions that are ON by default for ALL new staff accounts.
     * Admin can turn individual ones off after creation.
     */
    public static array $defaultPermissions = [
        'dashboard',
        'student_reports',
        'students',
        'attendance',
        'attendance_mark',
        'exams',
        'exams_report_card',
        'exam_questions',
        'exam_questions_approve',
        'fees',
        'programs',
        'courses',
        'lecturers',
        'scheme_of_learning',
        'timetable',
        'calendar',
        'notifications',
        'work_logs',
        'work_logs_comment',
        'daily_fees',
        'daily_fees_advance',
        'promotions',
        'academic_sessions',
    ];

    /**
     * Role-based permission presets.
     * When creating a new staff account, the admin can apply these as a starting point.
     */
    public static array $rolePresets = [
        'accountant' => [
            'dashboard',
            'students',
            'fees', 'fees_record', 'fees_edit', 'fees_daily', 'fees_exemptions', 'fees_reports',
            'daily_fees', 'daily_fees_manage',
            'fees_term_ledger', 'fees_term_bills',
            'fee_reminders', 'fee_reminders_send',
            'payment_records',
            'reports', 'reports_financial', 'reports_export',
            'reports_hub', 'reports_fee_statement', 'reports_student_performance',
            'reports_bulk_pdf',
            'subscription',
        ],
        'headmaster' => [
            'dashboard',
            'students', 'students_create', 'students_edit', 'students_approve', 'students_promote', 'students_id_card',
            'attendance', 'attendance_mark', 'attendance_edit', 'attendance_reports',
            'attendance_alerts', 'attendance_alerts_manage',
            'exams', 'exams_enter', 'exams_report_card', 'exams_bulk_download', 'exams_import',
            'exams_sheet', 'exams_sheet_manage', 'exams_sheet_export',
            'exam_questions', 'exam_questions_approve', 'exam_questions_download',
            'fees', 'fees_record', 'fees_reports',
            'daily_fees', 'daily_fees_manage',
            'fee_reminders', 'fee_reminders_send',
            'payment_records',
            'reports', 'reports_academic', 'reports_attendance', 'reports_financial', 'reports_export',
            'reports_hub', 'reports_class_performance', 'reports_transcript',
            'reports_fee_statement', 'reports_mark_submission', 'reports_student_academic',
            'reports_student_performance', 'reports_bulk_pdf',
            'programs', 'programs_manage',
            'courses', 'courses_manage',
            'lecturers', 'lecturers_manage', 'lecturers_assign', 'class_teachers',
            'scheme_of_learning', 'scheme_manage',
            'timetable', 'timetable_manage',
            'calendar', 'calendar_manage',
            'notifications', 'notifications_send', 'notifications_sms',
            'message_templates', 'message_templates_manage',
            'work_logs', 'work_logs_manage', 'work_logs_comment',
            'student_reports', 'student_reports_edit',
            'promotions', 'promotions_manage',
            'academic_sessions', 'academic_sessions_manage',
            'settings',
            'portal_settings',
            'admins',
            'branches',
            'subscription',
        ],
        'headteacher' => [
            'dashboard',
            'students', 'students_edit', 'students_approve', 'students_id_card',
            'attendance', 'attendance_mark', 'attendance_edit', 'attendance_reports',
            'exams', 'exams_enter', 'exams_report_card', 'exams_bulk_download',
            'exams_sheet', 'exams_sheet_manage', 'exams_sheet_export',
            'exam_questions', 'exam_questions_approve', 'exam_questions_download',
            'fees',
            'daily_fees',
            'reports', 'reports_academic', 'reports_attendance', 'reports_export',
            'reports_hub', 'reports_class_performance', 'reports_transcript',
            'reports_mark_submission', 'reports_student_academic', 'reports_student_performance',
            'reports_bulk_pdf',
            'programs',
            'courses',
            'lecturers', 'lecturers_manage', 'lecturers_assign', 'class_teachers',
            'scheme_of_learning', 'scheme_manage',
            'timetable', 'timetable_manage',
            'calendar', 'calendar_manage',
            'notifications', 'notifications_send',
            'work_logs', 'work_logs_comment',
            'student_reports', 'student_reports_edit',
            'promotions', 'promotions_manage',
            'academic_sessions',
        ],
        'deputy' => [
            'dashboard',
            'students', 'students_edit', 'students_approve', 'students_id_card',
            'attendance', 'attendance_mark', 'attendance_edit', 'attendance_reports',
            'exams', 'exams_report_card',
            'exams_sheet',
            'exam_questions', 'exam_questions_approve',
            'fees',
            'daily_fees',
            'reports', 'reports_academic', 'reports_attendance',
            'reports_hub', 'reports_class_performance', 'reports_student_academic',
            'programs',
            'courses',
            'lecturers', 'lecturers_assign', 'class_teachers',
            'scheme_of_learning',
            'timetable',
            'calendar',
            'notifications', 'notifications_send',
            'work_logs', 'work_logs_comment',
            'student_reports', 'student_reports_edit',
            'promotions',
            'academic_sessions',
        ],
        'secretary' => [
            'dashboard',
            'students', 'students_create', 'students_edit', 'students_id_card',
            'attendance', 'attendance_reports',
            'exams', 'exams_report_card',
            'fees', 'fees_record',
            'daily_fees', 'daily_fees_manage',
            'payment_records',
            'reports', 'reports_export',
            'reports_hub', 'reports_fee_statement',
            'programs',
            'courses',
            'lecturers',
            'timetable',
            'calendar', 'calendar_manage',
            'notifications',
            'academic_sessions',
            'website_applications', 'website_messages',
        ],
    ];

    public function permissions()
    {
        return $this->hasMany(StaffPortalPermission::class);
    }

    public function can_access(string $permission): bool
    {
        return $this->permissions()->where('permission', $permission)->exists();
    }

    public function syncPermissions(array $permissions): void
    {
        $this->permissions()->delete();
        foreach ($permissions as $perm) {
            if (array_key_exists($perm, self::$allPermissions)) {
                $this->permissions()->create(['permission' => $perm]);
            }
        }
    }

    /**
     * Grant the default set of permissions to a newly created staff account.
     * Called automatically when no explicit permission list is provided.
     */
    public function grantDefaultPermissions(): void
    {
        $this->syncPermissions(self::$defaultPermissions);
    }

    public function getPermissionListAttribute(): array
    {
        // Use eager-loaded relation if available, otherwise query
        if ($this->relationLoaded('permissions')) {
            return $this->permissions->pluck('permission')->toArray();
        }
        return $this->permissions()->pluck('permission')->toArray();
    }

    public function getRoleLabelAttribute(): string
    {
        return self::$roleLabels[$this->role] ?? ucfirst($this->role);
    }

    public function isBranchAdmin(): bool
    {
        return !is_null($this->church_branch_id);
    }

    public function isSuperAdmin(): bool
    {
        return false;
    }

    public function isLecturer(): bool
    {
        return false;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return null;
    }
}
