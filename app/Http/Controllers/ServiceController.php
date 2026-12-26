<?php

namespace App\Http\Controllers;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;

class ServiceController extends Controller
{
    public function index()
    {
        $services = config('services_data');
        $site = config('site');

        $title = 'Website Development & Custom Software Services | NeuraCraft';
        $description = 'Website development, custom business software, SaaS portals, AI automation, and technical SEO built for speed and leads. Get a free audit.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('services'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setType('website');
        OpenGraph::setUrl(route('services'));
        OpenGraph::setSiteName($site['name']);
        OpenGraph::addImage(asset('images/projects/cxdynamiq.webp'));

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setImage(asset('images/projects/cxdynamiq.webp'));

        JsonLd::setType('CollectionPage');
        JsonLd::setTitle('NeuraCraft Services');
        JsonLd::setDescription($description);
        JsonLd::setUrl(route('services'));

        return view('pages.services', compact('services', 'site'));
    }

    public function show(string $slug)
    {
        $services = collect(config('services_data'));
        $service = $services->firstWhere('slug', $slug);
        abort_unless($service, 404);

        $site = config('site');
        $projects = collect(config('projects_data'));
        $relatedProjects = $projects->whereIn('slug', $service['related_projects'] ?? [])->values();
        $otherServices = $services->where('slug', '!=', $slug)->take(3)->values();

        $title = $service['title'] . ' — Service | NeuraCraft';
        $description = $service['summary'];

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('service.show', $slug));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setType('website');
        OpenGraph::setUrl(route('service.show', $slug));
        OpenGraph::setSiteName($site['name']);
        OpenGraph::addImage(asset('images/projects/cxdynamiq.webp'));

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setImage(asset('images/projects/cxdynamiq.webp'));

        JsonLd::setType('Service');
        JsonLd::setTitle($service['title']);
        JsonLd::setDescription($service['summary']);
        JsonLd::setUrl(route('service.show', $slug));
        JsonLd::addValue('provider', [
            '@type' => 'Organization',
            'name'  => $site['name'],
            'url'   => url('/'),
        ]);
        JsonLd::addValue('areaServed', 'Worldwide');

        return view('pages.service-detail', compact('service', 'relatedProjects', 'otherServices', 'site'));
    }
}
