<?php

namespace App\Http\Controllers;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;

class HomeController extends Controller
{
    public function index()
    {
        $site = config('site');
        $services = config('services_data');
        $projects = config('projects_data');

        $title = 'NeuraCraft — Digital Agency & Full-Stack Studio | Web, SaaS & AI Automation';
        $description = 'NeuraCraft (led by Kamar Alam Khan) builds high-converting websites, Laravel & Next.js SaaS platforms, Python/AI automations, and technical SEO systems. 7-day starter launch from ₹14,999.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::addKeyword([
            'digital agency India',
            'web development agency Delhi',
            'Laravel agency India',
            'SaaS development agency',
            'Python automation developer',
            '7 day website development India',
            'Kamar Alam Khan',
            'NeuraCraft',
        ]);
        SEOMeta::setCanonical(url('/'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setType('website');
        OpenGraph::setUrl(url('/'));
        OpenGraph::setSiteName($site['name']);
        OpenGraph::addImage(asset('images/projects/cxdynamiq.webp'));

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setImage(asset('images/projects/cxdynamiq.webp'));

        JsonLd::setType('Organization');
        JsonLd::setTitle($site['name']);
        JsonLd::setDescription($site['description']);
        JsonLd::setUrl(url('/'));
        JsonLd::addValue('alternateName', $site['legal_name']);
        JsonLd::addValue('email', $site['contact']['email']);
        JsonLd::addValue('telephone', $site['contact']['phone_raw']);
        JsonLd::addValue('foundingDate', $site['founded']);
        JsonLd::addValue('areaServed', 'Worldwide');
        JsonLd::addValue('founder', [
            '@type'  => 'Person',
            'name'   => $site['founder']['name'],
            'url'    => route('about'),
            'sameAs' => [
                $site['social']['github'],
                $site['social']['linkedin'],
                $site['social']['portfolio'],
            ],
        ]);
        JsonLd::addValue('sameAs', [
            $site['social']['github'],
            $site['social']['linkedin'],
            $site['social']['portfolio'],
        ]);

        return view('pages.home', [
            'site'     => $site,
            'services' => $services,
            'projects' => $projects,
        ]);
    }
}
