<?php

namespace App\Http\Controllers;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;

class WorkController extends Controller
{
    public function index()
    {
        $projects = config('projects_data');
        $site = config('site');

        $title = 'Web Development & SaaS Portfolio | NeuraCraft';
        $description = 'Explore 26+ live websites, SaaS portals, and custom business automation builds by NeuraCraft & Kamar Alam Khan. View case studies & live work.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('work'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setType('website');
        OpenGraph::setUrl(route('work'));
        OpenGraph::setSiteName($site['name']);
        OpenGraph::addImage(asset('images/projects/tabish-sarosh.webp'));

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setImage(asset('images/projects/tabish-sarosh.webp'));

        JsonLd::setType('CollectionPage');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        JsonLd::setUrl(route('work'));
        JsonLd::addValue('mainEntity', [
            '@type'           => 'ItemList',
            'numberOfItems'   => count($projects),
            'itemListElement' => collect($projects)->take(12)->values()->map(fn ($p, $i) => [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $p['title'],
                'url'      => route('work.show', $p['slug']),
            ])->all(),
        ]);

        return view('pages.work', compact('projects', 'site'));
    }

    public function show(string $slug)
    {
        $projects = collect(config('projects_data'));
        $project = $projects->firstWhere('slug', $slug);
        abort_unless($project, 404);

        $site = config('site');
        $relatedProjects = $projects
            ->where('slug', '!=', $slug)
            ->where('category', $project['category'])
            ->take(3)
            ->values();

        if ($relatedProjects->count() < 3) {
            $relatedProjects = $projects->where('slug', '!=', $slug)->take(3)->values();
        }

        $title = $project['title'] . ' — Case Study | NeuraCraft';
        $description = $project['summary'];

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('work.show', $slug));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(route('work.show', $slug));
        OpenGraph::setSiteName($site['name']);
        $ogImg = !empty($project['thumbnail']) ? asset($project['thumbnail']) : asset('images/projects/cxdynamiq.webp');
        OpenGraph::addImage($ogImg);

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setImage($ogImg);

        JsonLd::setType('CreativeWork');
        JsonLd::setTitle($project['title']);
        JsonLd::setDescription($project['summary']);
        JsonLd::setUrl(route('work.show', $slug));
        JsonLd::addValue('creator', [
            '@type' => 'Organization',
            'name'  => $site['name'],
            'url'   => url('/'),
        ]);

        return view('pages.work-detail', compact('project', 'relatedProjects', 'site'));
    }
}
