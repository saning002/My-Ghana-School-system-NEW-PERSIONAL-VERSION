<?php

namespace App\Support;

use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Blade;

class ReportCardTemplateResolver
{
    /**
     * Resolve the HTML or Blade view for the current school's report card.
     *
     * Priority:
     * 1. Tenant custom HTML/Blade stored in central DB (`tenants.custom_report_card_html`) when `report_card_template === 'custom'`
     * 2. Per-school Blade file in `resources/views/pdf/tenants/{slug}/report_card_{key}.blade.php` or `report_card.blade.php`
     * 3. Tenant's `report_card_template` (`standard`, `basic`, `jhs`) or school `Setting::get('report_card_template')`
     */
    public static function renderHtml(array $data, string $defaultView = 'pdf.report_card'): string
    {
        $tenant     = app()->bound('tenant') ? app('tenant') : null;
        $tenantSlug = $tenant?->slug ?? session('tenant_slug');

        $templateKey = trim((string) ($tenant?->report_card_template ?? ''));
        if ($templateKey === '') {
            $templateKey = (string) Setting::get('report_card_template', 'standard');
        }

        // Auto-pick JHS template when grading preset is 'jhs' and no explicit override
        if ($templateKey === 'standard' && Setting::get('grading_preset', 'ghana_standard') === 'jhs') {
            $templateKey = 'jhs';
        }

        // 1. Custom HTML/Blade stored on the tenant record
        $customHtml = trim((string) ($tenant?->custom_report_card_html ?? ''));
        if ($templateKey === 'custom' && $customHtml !== '') {
            return Blade::render($customHtml, $data);
        }

        // 2. Per-school Blade file on disk (e.g. resources/views/pdf/tenants/{slug}/report_card.blade.php)
        if ($tenantSlug) {
            $slugViewSpecific = "pdf.tenants.{$tenantSlug}.report_card_{$templateKey}";
            if (view()->exists($slugViewSpecific)) {
                return view($slugViewSpecific, $data)->render();
            }
            $slugViewDefault = "pdf.tenants.{$tenantSlug}.report_card";
            if (view()->exists($slugViewDefault)) {
                return view($slugViewDefault, $data)->render();
            }
        }

        // 3. Built-in templates
        $view = match ($templateKey) {
            'basic' => 'pdf.report_card_basic',
            'jhs'   => 'pdf.report_card_jhs',
            default => $defaultView,
        };

        return view($view, $data)->render();
    }

    /**
     * Build a DomPDF instance using the resolved per-school template.
     */
    public static function loadPdf(array $data, string $defaultView = 'pdf.report_card', string $paper = 'a4', string $orientation = 'portrait')
    {
        $html = self::renderHtml($data, $defaultView);
        return Pdf::loadHTML($html)->setPaper($paper, $orientation);
    }
}
