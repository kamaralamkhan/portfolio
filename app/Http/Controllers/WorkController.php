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

        $title = 'Portfolio & Case Studies — Live Websites, SaaS & Automation | NeuraCraft';
        $description = 'Browse real client websites, Laravel & Next.js SaaS platforms, Python quant & Telegram automation tools, and open-source GitHub repositories built by NeuraCraft & Kamar Alam Khan.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('work'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(route('work'));
        OpenGraph::setSiteName($site['name']);

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);

        JsonLd::setType('CollectionPage');
        JsonLd::setTitle('NeuraCraft Work & Case Studies');
        JsonLd::setDescription($description);
        JsonLd::setUrl(route('work'));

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
        if (!empty($project['thumbnail'])) {
            OpenGraph::addImage(asset($project['thumbnail']));
        }

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);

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
