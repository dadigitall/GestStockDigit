<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserGuideController extends Controller
{
    public function index(): View
    {
        $markdown = File::get(base_path('docs/GUIDE_UTILISATEUR.md'));

        $sections = collect($this->extractSections($markdown));

        $quickLinks = [
            ['label' => 'Premiers pas', 'caption' => 'Connexion, navigation, tableau de bord', 'section' => '2', 'tone' => 'sky'],
            ['label' => 'Produits', 'caption' => 'Catalogue, variantes, catégories', 'section' => '3', 'tone' => 'emerald'],
            ['label' => 'Stocks', 'caption' => 'Niveaux, mouvements, inventaires', 'section' => '8', 'tone' => 'amber'],
            ['label' => 'Ventes', 'caption' => 'POS, gros, commandes, factures', 'section' => '13', 'tone' => 'rose'],
            ['label' => 'Achats', 'caption' => 'Approvisionnement et réceptions', 'section' => '20', 'tone' => 'cyan'],
            ['label' => 'Rapports', 'caption' => 'KPIs, analyses et exports', 'section' => '25', 'tone' => 'violet'],
        ];

        return view('guide.index', [
            'sections' => $sections,
            'toc' => $sections->map(fn (array $section) => [
                'number' => $section['number'],
                'title' => $section['title'],
                'slug' => $section['slug'],
                'search' => $section['search'],
            ])->values(),
            'quickLinks' => $quickLinks,
        ]);
    }

    /**
     * @return array<int, array{number: string, title: string, slug: string, body: string, html: string, search: string}>
     */
    private function extractSections(string $markdown): array
    {
        preg_match_all('/^##\s+(.+?)\R([\s\S]*?)(?=^##\s+|\z)/m', $markdown, $matches, PREG_SET_ORDER);

        return collect($matches)
            ->map(function (array $match): ?array {
                $heading = trim($match[1]);

                if (! preg_match('/^(\d+)\.\s+(.+)$/', $heading, $headingParts)) {
                    return null;
                }

                $number = $headingParts[1];
                $title = $headingParts[2];
                $body = trim($match[2]);
                $slug = "section-{$number}";

                return [
                    'number' => $number,
                    'title' => $title,
                    'slug' => $slug,
                    'body' => $body,
                    'html' => (string) Str::markdown($body, [
                        'html_input' => 'strip',
                        'allow_unsafe_links' => false,
                    ]),
                    'search' => $this->normalizeSearch("{$number} {$title} {$body}"),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function normalizeSearch(string $value): string
    {
        return Str::of($value)
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', ' ')
            ->squish()
            ->toString();
    }
}
