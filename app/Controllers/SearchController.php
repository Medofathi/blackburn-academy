<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\Category;

class SearchController extends Controller
{
    /**
     * Global search across courses, categories, and site content
     */
    public function index(): void
    {
        $query = trim($this->request->get('q', ''));
        
        if ($query === '') {
            $this->view('search/index', [
                'title'      => 'Search',
                'query'      => '',
                'results'    => [],
                'totalCount' => 0,
            ]);
            return;
        }

        $results = [
            'courses'    => [],
            'categories' => [],
            'pages'      => [],
        ];

        // Search courses
        try {
            $courseModel = new Course();
            $courses     = $courseModel->search($query);
            
            foreach ($courses as $course) {
                $results['courses'][] = [
                    'title'       => $course['title'] ?? '',
                    'description' => $course['description'] ?? '',
                    'url'         => BASE_URL . '/course?slug=' . urlencode($course['slug'] ?? ''),
                    'type'        => 'Course',
                    'meta'        => $course['category_name'] ?? 'Uncategorized',
                    'icon'        => 'bi-play-circle-fill',
                ];
            }
        } catch (\Throwable) {
            // DB error — skip courses
        }

        // Search categories
        try {
            $categoryModel = new Category();
            $categories    = $categoryModel->search($query);
            
            foreach ($categories as $cat) {
                $results['categories'][] = [
                    'title'       => $cat['name'] ?? '',
                    'description' => $cat['description'] ?? '',
                    'url'         => BASE_URL . '/courses?category=' . urlencode($cat['slug'] ?? ''),
                    'type'        => 'Category',
                    'meta'        => ($cat['course_count'] ?? 0) . ' courses',
                    'icon'        => 'bi-grid-fill',
                ];
            }
        } catch (\Throwable) {
            // DB error — skip categories
        }

        // Search static pages (hardcoded content search)
        $pages = $this->searchPages($query);
        foreach ($pages as $page) {
            $results['pages'][] = $page;
        }

        // Count total results
        $totalCount = count($results['courses']) + count($results['categories']) + count($results['pages']);

        $this->view('search/index', [
            'title'      => 'Search: ' . htmlspecialchars($query),
            'query'      => $query,
            'results'    => $results,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Search static pages by keywords
     */
    private function searchPages(string $query): array
    {
        $query = strtolower($query);
        $pages = [];

        // Define searchable pages with keywords
        $searchablePages = [
            [
                'title'       => 'About Us',
                'description' => 'Learn about Blackburn Business Academy, our mission, vision, and team.',
                'url'         => BASE_URL . '/about',
                'keywords'    => ['about', 'mission', 'vision', 'team', 'blackburn', 'academy', 'who we are', 'our story'],
            ],
            [
                'title'       => 'Contact Us',
                'description' => 'Get in touch with us for inquiries, support, or partnership opportunities.',
                'url'         => BASE_URL . '/contact',
                'keywords'    => ['contact', 'email', 'phone', 'address', 'support', 'help', 'get in touch'],
            ],
            [
                'title'       => 'FAQ',
                'description' => 'Frequently asked questions about courses, enrollment, and certificates.',
                'url'         => BASE_URL . '/faq',
                'keywords'    => ['faq', 'questions', 'help', 'how to', 'enrollment', 'certificate', 'payment'],
            ],
            [
                'title'       => 'All Courses',
                'description' => 'Browse our complete catalog of professional business courses.',
                'url'         => BASE_URL . '/courses',
                'keywords'    => ['courses', 'catalog', 'browse', 'all courses', 'learning'],
            ],
            [
                'title'       => 'Categories',
                'description' => 'Explore courses by category: Accounting, Finance, Marketing, and more.',
                'url'         => BASE_URL . '/categories',
                'keywords'    => ['categories', 'topics', 'subjects', 'accounting', 'finance', 'marketing', 'leadership'],
            ],
        ];

        foreach ($searchablePages as $page) {
            // Check if query matches title
            if (str_contains(strtolower($page['title']), $query)) {
                $pages[] = [
                    'title'       => $page['title'],
                    'description' => $page['description'],
                    'url'         => $page['url'],
                    'type'        => 'Page',
                    'meta'        => '',
                    'icon'        => 'bi-file-text-fill',
                ];
                continue;
            }

            // Check if query matches keywords
            foreach ($page['keywords'] as $keyword) {
                if (str_contains($keyword, $query) || str_contains($query, $keyword)) {
                    $pages[] = [
                        'title'       => $page['title'],
                        'description' => $page['description'],
                        'url'         => $page['url'],
                        'type'        => 'Page',
                        'meta'        => '',
                        'icon'        => 'bi-file-text-fill',
                    ];
                    break; // Only add once per page
                }
            }
        }

        return $pages;
    }
}
