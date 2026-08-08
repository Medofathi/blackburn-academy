<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\Category;

class HomeController extends Controller
{
    /*
     * Visual metadata for categories.
     * Keyed by lowercase category name so new categories created by
     * the admin automatically get an icon/colour if the name matches.
     * Falls back to a neutral grey icon for unknown categories.
     */
    private const CAT_META = [
        'accounting'              => ['icon' => 'bi-calculator-fill',               'color' => '#2563eb', 'bg' => '#dbeafe'],
        'finance'                 => ['icon' => 'bi-cash-stack',                    'color' => '#10b981', 'bg' => '#d1fae5'],
        'marketing'               => ['icon' => 'bi-megaphone-fill',                'color' => '#f59e0b', 'bg' => '#fef3c7'],
        'business management'     => ['icon' => 'bi-briefcase-fill',                'color' => '#8b5cf6', 'bg' => '#ede9fe'],
        'leadership'              => ['icon' => 'bi-people-fill',                   'color' => '#06b6d4', 'bg' => '#cffafe'],
        'artificial intelligence' => ['icon' => 'bi-cpu-fill',                      'color' => '#ec4899', 'bg' => '#fce7f3'],
        'microsoft excel'         => ['icon' => 'bi-file-earmark-spreadsheet-fill', 'color' => '#22c55e', 'bg' => '#dcfce7'],
        'entrepreneurship'        => ['icon' => 'bi-rocket-takeoff-fill',           'color' => '#f97316', 'bg' => '#ffedd5'],
    ];

    private const CAT_META_DEFAULT = ['icon' => 'bi-book-fill', 'color' => '#64748b', 'bg' => '#f1f5f9'];

    /**
     * Resolve icon/colour for a category row from the DB.
     */
    private function catMeta(array $cat): array
    {
        $key = strtolower(trim($cat['name'] ?? ''));
        return self::CAT_META[$key] ?? self::CAT_META_DEFAULT;
    }

    /* ── Pages ──────────────────────────────────────────────── */

    /**
     * Homepage
     */
    public function index(): void
    {
        /* ── Categories from DB ─────────────────────────────── */
        $categories = [];
        $catModel   = new Category();

        try {
            $dbCats = $catModel->withCourseCounts();

            foreach ($dbCats as $cat) {
                $meta         = $this->catMeta($cat);
                $categories[] = [
                    'id'           => $cat['id'],
                    'name'         => $cat['name'],
                    'slug'         => $cat['slug'] ?? strtolower(str_replace(' ', '-', $cat['name'])),
                    'course_count' => (int) ($cat['course_count'] ?? 0),
                    'icon'         => $meta['icon'],
                    'color'        => $meta['color'],
                    'bg'           => $meta['bg'],
                ];
            }
        } catch (\Throwable) {
            /* DB not ready yet — homepage still loads */
            $categories = [];
        }

        if (empty($categories)) {
            try {
                $dbCats = $catModel->all();
                foreach ($dbCats as $cat) {
                    $meta         = $this->catMeta($cat);
                    $categories[] = [
                        'id'           => $cat['id'],
                        'name'         => $cat['name'],
                        'slug'         => $cat['slug'] ?? strtolower(str_replace(' ', '-', $cat['name'])),
                        'course_count' => 0,
                        'icon'         => $meta['icon'],
                        'color'        => $meta['color'],
                        'bg'           => $meta['bg'],
                    ];
                }
            } catch (\Throwable) {
                // Still no categories
            }
        }

        /* ── All published courses from DB ─────────────────── */
        $courses = [];
        try {
            $courseModel = new Course();
            $dbCourses   = $courseModel->allPublished();

            foreach ($dbCourses as $course) {
                /* Resolve category meta for the card icon */
                $catName      = strtolower(trim($course['category_name'] ?? $course['category'] ?? ''));
                $meta         = self::CAT_META[$catName] ?? self::CAT_META_DEFAULT;
                $courses[]    = array_merge($course, [
                    'cat_icon'  => $meta['icon'],
                    'cat_color' => $meta['color'],
                    'cat_bg'    => $meta['bg'],
                ]);
            }
        } catch (\Throwable) {
            $courses = [];
        }

        if (empty($categories)) {
            $categories = $this->demoCategories();
        }

        if (empty($courses)) {
            $courses = $this->demoCourses();
        }

        $this->view('home/index', [
            'title'      => 'Blackburn Business Academy',
            'categories' => $categories,
            'courses'    => $courses,
            'page'       => 'home',
        ]);
    }

    /**
     * Demo categories for homepage fallback.
     */
    private function demoCategories(): array
    {
        $items = [
            'Accounting'              => 8,
            'Marketing'               => 12,
            'Finance'                 => 6,
            'Leadership'              => 4,
            'Artificial Intelligence' => 5,
            'Microsoft Excel'         => 7,
            'Entrepreneurship'        => 9,
            'Business Management'     => 6,
        ];

        $categories = [];
        foreach ($items as $name => $count) {
            $meta = $this->catMeta(['name' => $name]);
            $categories[] = [
                'id'           => 0,
                'name'         => $name,
                'slug'         => strtolower(str_replace(' ', '-', $name)),
                'course_count' => $count,
                'icon'         => $meta['icon'],
                'color'        => $meta['color'],
                'bg'           => $meta['bg'],
            ];
        }

        return $categories;
    }

    /**
     * Demo courses for homepage fallback.
     */
    private function demoCourses(): array
    {
        $demo = [
            ['id'=>1,'slug'=>'accounting-fundamentals','title'=>'Accounting Fundamentals','category_name'=>'Accounting','instructor_name'=>'Tim Blackburn','level'=>'Beginner','rating'=>4.9,'students'=>540,'lessons'=>45,'price'=>0],
            ['id'=>2,'slug'=>'financial-accounting','title'=>'Financial Accounting','category_name'=>'Finance','instructor_name'=>'Sarah Johnson','level'=>'Intermediate','rating'=>4.8,'students'=>430,'lessons'=>38,'price'=>49],
            ['id'=>3,'slug'=>'digital-marketing','title'=>'Digital Marketing Masterclass','category_name'=>'Marketing','instructor_name'=>'Michael Osei','level'=>'Beginner','rating'=>5.0,'students'=>620,'lessons'=>52,'price'=>59],
            ['id'=>4,'slug'=>'leadership-skills','title'=>'Leadership Skills','category_name'=>'Leadership','instructor_name'=>'Emma Clarke','level'=>'Advanced','rating'=>4.9,'students'=>280,'lessons'=>30,'price'=>39],
            ['id'=>5,'slug'=>'ai-for-business','title'=>'AI for Business','category_name'=>'Artificial Intelligence','instructor_name'=>'David Chen','level'=>'Beginner','rating'=>5.0,'students'=>750,'lessons'=>60,'price'=>79],
            ['id'=>6,'slug'=>'excel-mastery','title'=>'Microsoft Excel Mastery','category_name'=>'Microsoft Excel','instructor_name'=>'Tim Blackburn','level'=>'Beginner','rating'=>4.8,'students'=>890,'lessons'=>55,'price'=>0],
        ];

        foreach ($demo as &$course) {
            $catName = strtolower(trim($course['category_name'] ?? $course['category'] ?? ''));
            $meta    = self::CAT_META[$catName] ?? self::CAT_META_DEFAULT;
            $course = array_merge($course, [
                'cat_icon'  => $meta['icon'],
                'cat_color' => $meta['color'],
                'cat_bg'    => $meta['bg'],
            ]);
        }

        return $demo;
    }

    /**
     * Privacy Policy
     */
    public function privacy(): void
    {
        $this->view('home/privacy', ['title' => 'Privacy Policy']);
    }

    /**
     * Terms & Conditions
     */
    public function terms(): void
    {
        $this->view('home/terms', ['title' => 'Terms & Conditions']);
    }

    /**
     * FAQ
     */
    public function faq(): void
    {
        $this->view('home/faq', ['title' => 'Frequently Asked Questions']);
    }
}
