<?php

namespace App\Models\Website;

use App\Models\Concerns\TenantAwareConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    use TenantAwareConnection;

    protected $table = 'site_settings';

    private const JSON_COLS = [
        'stats', 'theme_colors', 'website_theme', 'hero_minis',
        'why_features', 'about_timeline', 'core_values', 'admissions_steps',
        'admissions_requirements', 'contact_subjects', 'footer_programs',
    ];

    protected $fillable = [
        'site_name','tagline','hero_title','hero_subtitle','stats',
        'about_text','mission','vision','history','core_values','admissions_info',
        'contact_email','contact_phone','address','map_embed_url',
        'facebook','twitter','instagram','youtube','logo_path','theme_colors','website_theme',
        'hero_bg_type','hero_bg_image','hero_bg_video_url',
        'hero_bg_solid_color','hero_gradient_from','hero_gradient_to',
        'hero_gradient_via','hero_gradient_angle','hero_overlay_opacity','hero_layout',
        'hero_bg_images','hero_slide_texts',
        'nav_brand_sub','nav_enroll_text','nav_portal_text',
        'hero_panel_title','hero_panel_subtitle','hero_minis','hero_eyebrow',
        'hero_cta_primary_text','hero_cta_secondary_text',
        'why_eyebrow','why_title','why_subtitle','why_features',
        'programs_eyebrow','programs_title','programs_subtitle',
        'testimonials_eyebrow','testimonials_title','testimonials_subtitle',
        'blog_eyebrow','blog_title','blog_subtitle',
        'events_eyebrow','events_title','events_subtitle',
        'cta_title','cta_subtitle','cta_primary_text','cta_secondary_text',
        'about_eyebrow','about_mv_title','about_story_title','about_story_text',
        'about_timeline','about_cta_title','about_cta_subtitle',
        'admissions_eyebrow','admissions_title','admissions_subtitle',
        'admissions_steps_eyebrow','admissions_steps','admissions_requirements',
        'office_hours','contact_subjects',
        'footer_site_name','footer_tagline','footer_programs','footer_nav_title',
        'footer_programs_title','footer_apply_text','footer_contact_title',
        'footer_address','footer_phone','footer_email','footer_office_hours',
        'footer_portal_text','footer_copyright',
        'footer_privacy_text','footer_privacy_url',
        'footer_terms_text','footer_terms_url',
        'footer_support_text','footer_support_url',
        'staff_eyebrow','staff_title','staff_subtitle',
        'academics_hero_title','academics_hero_subtitle',
        'academics_eyebrow','academics_section_title','academics_section_subtitle',
        'academics_empty_text','academics_apply_btn','academics_contact_btn',
        'academics_curriculum_label','academics_highlights_label','academics_schedule_label',
        'academics_cta_text','academics_cta_btn1_text','academics_cta_btn2_text','academics_cta_btn3_text',
        'report_card_orientation',
        'portal_intro_title','portal_intro_subtitle',
        'portal_student_title','portal_student_desc',
        'portal_teacher_title','portal_teacher_desc',
        'portal_staff_title','portal_staff_desc',
        'portal_parent_title','portal_parent_desc','portal_help_text',
        'about_hero_title','about_hero_subtitle','about_mv_subtitle',
        'core_values_title','core_values_subtitle',
        'admissions_hero_title','admissions_hero_subtitle',
        'admissions_req_title','admissions_req_subtitle',
        'nav_home_text','nav_about_text','nav_academics_text','nav_admissions_text',
        'nav_blog_text','nav_events_text','nav_gallery_text','nav_staff_text','nav_contact_text',
        // New fields for redesigned pages
        'about_seo_title','about_seo_desc','about_hero_image',
        'academics_seo_title','academics_seo_desc','academics_section_eyebrow',
        'admissions_seo_title','admissions_seo_desc','admissions_cta_title','admissions_cta_subtitle','admissions_apply_btn',
        'contact_seo_title','contact_seo_desc',
        'contact_hero_title','contact_hero_subtitle','contact_eyebrow',
        'contact_info_title','contact_info_subtitle',
        'contact_form_title','contact_form_subtitle','contact_submit_text',
        'contact_phone_label','contact_email_label','contact_address_label',
        'faq_applications_open','faq_age_groups','faq_process_duration','faq_scholarships','faq_visit',
        // All previously hardcoded strings — now fully editable
        // Home page
        'home_page_title','home_news_badge','home_read_more_text','home_explore_text',
        'home_view_all_programs_text','home_prog_badge_text','home_enroll_label',
        // Announcement bar (separate from tagline)
        'announcement_text',
        // Page hero background images
        'about_hero_image','academics_hero_image','admissions_hero_image','contact_hero_image',
        // Per-page hero overlay opacity (0-100)
        'about_hero_overlay','academics_hero_overlay','admissions_hero_overlay','contact_hero_overlay',
        // Home hero: multiple background images (JSON array)
        'hero_bg_images',
        // About page
        'about_mission_card_title','about_vision_card_title',
        'about_history_eyebrow','about_story_eyebrow','about_values_eyebrow',
        'about_apply_btn_text','about_contact_btn_text',
        // Academics page
        'academics_prog_badge_text','academics_details_btn','academics_less_btn',
        'academics_open_enrolment','academics_level_prefix',
        // Admissions page
        'admissions_faq_eyebrow','admissions_faq_title','admissions_faq_subtitle',
        'admissions_info_panel_title',
        // Contact page form labels
        'contact_name_label','contact_email_field_label','contact_phone_field_label',
        'contact_subject_label','contact_message_label','contact_subject_placeholder',
    ];

    // No $casts — JSON decoded manually to avoid Eloquent array_diff_key crash
    protected $casts = [];

    /**
     * Override syncOriginal so $original always holds raw strings from DB.
     * This prevents array_diff_key() TypeError when Eloquent compares
     * $attributes (may have array from manual decode) vs $original (raw string).
     */
    public function syncOriginal()
    {
        $this->original = $this->attributes;
        return $this;
    }

    // ── Safe JSON decoder ────────────────────────────────────────────────────
    public static function decodeJson(mixed $raw): ?array
    {
        if (is_array($raw) && !empty($raw)) return $raw;
        if (!is_string($raw) || $raw === '' || $raw === 'null') return null;
        $v = json_decode($raw, true);
        if (is_string($v)) $v = json_decode($v, true);
        return (is_array($v) && !empty($v)) ? $v : null;
    }

    // ── Defaults ─────────────────────────────────────────────────────────────
    public static function defaultTheme(): array
    {
        return [
            'primary'      => '#e9a422',
            'secondary'    => '#0a1f44',
            'accent'       => '#0891b2',
            'text'         => '#3a3830',
            'bg'           => '#ffffff',
            'navBg'        => '#0a1f44',
            'adminPrimary' => '#D4A017',
            'adminNav'     => '#0B1121',
        ];
    }

    public static function defaultWebsiteTheme(): array
    {
        return [
            'primary'   => '#e9a422',
            'secondary' => '#0a1f44',
            'accent'    => '#0891b2',
            'text'      => '#3a3830',
            'bg'        => '#ffffff',
            'navBg'     => '#0a1f44',
        ];
    }

    // ── Singleton — original firstOrCreate approach restored ─────────────────
    public static function instance(): self
    {
        try {
            return static::firstOrCreate([], [
                'site_name'    => 'Kingdom Ministerial University College',
                'tagline'      => 'Raising Kingdom Leaders for the Nations',
                'hero_title'   => 'Raising Kingdom Leaders for a',
                'hero_subtitle'=> 'A premier ministerial institution dedicated to equipping men and women with the knowledge, character, and skills for effective Kingdom ministry.',
                'theme_colors' => json_encode(self::defaultTheme()),
            ]);
        } catch (\Throwable $e) {
            // If firstOrCreate fails (e.g. during boot), return empty model
            return new static();
        }
    }

    // ── getAttribute: JSON cols decoded, missing cols get fallbacks ───────────
    public function getAttribute($key)
    {
        if (in_array($key, self::JSON_COLS, true)) {
            return self::decodeJson($this->attributes[$key] ?? null);
        }
        if (array_key_exists($key, $this->attributes)) {
            return parent::getAttribute($key);
        }
        $fallback = $this->fallback($key);
        return $fallback !== null ? $fallback : parent::getAttribute($key);
    }

    private function fallback(string $key): mixed
    {
        static $f = [
            'nav_brand_sub'              => 'Education & Excellence',
            'nav_enroll_text'            => 'Enroll Now',
            'hero_panel_title'           => 'World-Class Education',
            'hero_panel_subtitle'        => 'Excellence in learning',
            'hero_cta_primary_text'      => 'Apply Now',
            'hero_cta_secondary_text'    => 'Learn More',
            'why_eyebrow'                => 'Why Choose Us',
            'why_title'                  => 'Where Every Child Comes First',
            'why_subtitle'               => 'We provide a safe, stimulating environment.',
            'programs_eyebrow'           => 'Our Programs',
            'programs_title'             => 'Programs Designed for Every Stage',
            'programs_subtitle'          => '',
            'testimonials_eyebrow'       => 'Parent Reviews',
            'testimonials_title'         => 'What Parents Say',
            'testimonials_subtitle'      => '',
            'blog_eyebrow'               => 'Latest News',
            'blog_title'                 => 'From Our Blog',
            'blog_subtitle'              => '',
            'events_eyebrow'             => 'School Calendar',
            'events_title'               => 'Upcoming Events',
            'events_subtitle'            => '',
            'cta_title'                  => 'Ready to Join Our Family?',
            'cta_subtitle'               => 'Applications are open.',
            'about_story_title'          => 'Our Story',
            'admissions_title'           => 'How to Apply',
            'admissions_subtitle'        => 'Simple enrollment process.',
            'office_hours'               => 'Mon – Fri: 7:00 AM – 5:00 PM',
            'staff_eyebrow'              => 'Meet the Team',
            'staff_title'                => 'Our Dedicated Educators',
            'staff_subtitle'             => 'Passionate professionals.',
            'academics_hero_title'       => 'Our <em>Academic Programs</em>',
            'academics_hero_subtitle'    => 'Designed for academic excellence.',
            'academics_eyebrow'          => 'What We Offer',
            'academics_section_title'    => 'Programs for Every Learner',
            'academics_section_subtitle' => 'Thoughtfully designed programs.',
            'academics_empty_text'       => 'Our programs are being updated. Check back soon!',
            'academics_apply_btn'        => 'Apply Now',
            'academics_contact_btn'      => 'Contact Us',
            'academics_curriculum_label' => 'Curriculum Overview',
            'academics_highlights_label' => 'Program Highlights',
            'academics_schedule_label'   => 'Schedule',
            'academics_cta_text'         => 'Ready to enroll? Spaces fill up fast.',
            'academics_cta_btn1_text'    => 'Apply Now',
            'academics_cta_btn2_text'    => 'Admissions Info',
            'academics_cta_btn3_text'    => 'Contact Us',
            'footer_site_name'           => null,
            'footer_tagline'             => '',
            'footer_nav_title'           => 'Navigation',
            'footer_programs_title'      => 'Programs',
            'footer_apply_text'          => 'Apply Online',
            'footer_contact_title'       => 'Contact',
            'footer_office_hours'        => 'Mon–Fri: 7:00 AM – 5:00 PM',
            'footer_portal_text'         => 'Staff Portals',
            'footer_copyright'           => 'All rights reserved.',
            'footer_privacy_text'        => 'Privacy Policy',
            'footer_terms_text'          => 'Terms of Use',
            'footer_support_text'        => 'Support',
            'portal_intro_title'         => 'Access Your Portals',
            'portal_intro_subtitle'      => 'Choose your portal below to log in',
            'portal_student_title'       => 'Student Portal',
            'portal_student_desc'        => 'Check results, attendance and fees',
            'portal_teacher_title'       => 'Teacher Portal',
            'portal_teacher_desc'        => 'Mark attendance and enter scores',
            'portal_staff_title'         => 'Staff Portal',
            'portal_staff_desc'          => 'For accountants, secretaries and heads',
            'portal_parent_title'        => 'Parent Portal',
            'portal_parent_desc'         => 'Monitor your child\'s progress',
            'portal_help_text'           => 'Need help? Contact your school administrator.',
            'about_hero_title'           => 'About Our School',
            'about_hero_subtitle'        => 'Our history, mission and values',
            'about_mv_subtitle'          => 'Our guiding principles',
            'core_values_title'          => 'Our Core Values',
            'core_values_subtitle'       => 'The principles that guide everything we do',
            'admissions_hero_title'      => 'Admissions',
            'admissions_hero_subtitle'   => 'Begin your journey with us',
            'admissions_req_title'       => 'Documents Needed',
            'admissions_req_subtitle'    => 'Please prepare the following documents',
            'nav_home_text'              => 'Home',
            'nav_about_text'             => 'About',
            'nav_academics_text'         => 'Academics',
            'nav_admissions_text'        => 'Admissions',
            'nav_blog_text'              => 'Blog',
            'nav_events_text'            => 'Events',
            'nav_gallery_text'           => 'Gallery',
            'nav_staff_text'             => 'Staff',
            'nav_contact_text'           => 'Contact',
            // All previously hardcoded strings
            'home_page_title'            => 'Welcome',
            'home_news_badge'            => 'News',
            'home_read_more_text'        => 'Read more',
            'home_explore_text'          => 'Explore',
            'home_view_all_programs_text'=> 'View All Programs',
            'home_prog_badge_text'       => 'Program',
            'home_enroll_label'          => 'Enrol Now',
            'about_mission_card_title'   => 'Our Mission',
            'about_vision_card_title'    => 'Our Vision',
            'about_history_eyebrow'      => 'Our History',
            'about_story_eyebrow'        => 'Our Story',
            'about_values_eyebrow'       => 'What We Stand For',
            'about_apply_btn_text'       => 'Apply Now',
            'about_contact_btn_text'     => 'Contact Us',
            'academics_prog_badge_text'  => 'Program',
            'academics_details_btn'      => 'Details',
            'academics_less_btn'         => 'Less',
            'academics_open_enrolment'   => 'Open enrolment',
            'academics_level_prefix'     => 'Level',
            'admissions_faq_eyebrow'     => 'FAQs',
            'admissions_faq_title'       => 'Frequently Asked Questions',
            'admissions_faq_subtitle'    => 'Everything you need to know about joining us.',
            'admissions_info_panel_title'=> 'Key Information',
            'contact_name_label'         => 'Your Name',
            'contact_email_field_label'  => 'Email Address',
            'contact_phone_field_label'  => 'Phone Number',
            'contact_subject_label'      => 'Subject',
            'contact_message_label'      => 'Message',
            'contact_subject_placeholder'=> 'Select a topic',
        ];
        return array_key_exists($key, $f) ? $f[$key] : null;
    }

    // ── Theme accessors ───────────────────────────────────────────────────────
    public function getThemeAttribute(): array
    {
        return array_merge(
            self::defaultTheme(),
            self::decodeJson($this->attributes['theme_colors'] ?? null) ?? []
        );
    }

    public function getWebsiteThemeAttribute(): array
    {
        $saved = self::decodeJson($this->attributes['website_theme'] ?? null);
        if (!empty($saved)) {
            // If navBg was never customised, the navbar follows the Secondary colour
            // so the nav always reflects the school's theme (not a hardcoded navy).
            if (!isset($saved['navBg']) || empty($saved['navBg'])) {
                $saved['navBg'] = $saved['secondary'] ?? '#0a1f44';
            }
            return array_merge(self::defaultWebsiteTheme(), $saved);
        }
        $legacy = self::decodeJson($this->attributes['theme_colors'] ?? null);
        if (!empty($legacy)) {
            $subset = array_intersect_key($legacy, array_flip(['primary','secondary','accent','text','bg','navBg']));
            if (empty($subset['navBg']) && !empty($subset['secondary'])) {
                $subset['navBg'] = $subset['secondary'];
            }
            if (!empty($subset)) return array_merge(self::defaultWebsiteTheme(), $subset);
        }
        return self::defaultWebsiteTheme();
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo_path) return null;
        if (filter_var($this->logo_path, FILTER_VALIDATE_URL)) return $this->logo_path;
        return Storage::disk('public')->url($this->logo_path);
    }
}
