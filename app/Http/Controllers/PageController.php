<?php

namespace App\Http\Controllers;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class PageController extends Controller
{
    public function about()
    {
        $site = config('site');
        $title = 'About NeuraCraft & Kamar Alam Khan — Full-Stack Agency Studio';
        $description = 'Meet Kamar Alam Khan, Founder & Principal Architect at NeuraCraft. Explore experience across Tabish Sarosh & Associates, Onelogica, IBM, certifications, GitHub, and LinkedIn.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('about'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(route('about'));
        OpenGraph::setSiteName($site['name']);

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);

        JsonLd::setType('ProfilePage');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        JsonLd::setUrl(route('about'));
        JsonLd::addValue('mainEntity', [
            '@type'    => 'Person',
            'name'     => $site['founder']['name'],
            'jobTitle' => $site['founder']['role'],
            'worksFor' => ['@type' => 'Organization', 'name' => $site['name']],
            'sameAs'   => [
                $site['social']['github'],
                $site['social']['linkedin'],
                $site['social']['portfolio'],
            ],
        ]);

        return view('pages.about', compact('site'));
    }

    public function pricing()
    {
        $site = config('site');
        $title = 'Transparent India Pricing & 7-Day Starter Packages | NeuraCraft';
        $description = 'Clear project packages starting at ₹14,999 with 7-day express delivery for Starter websites, ₹34,999 Growth builds, ₹64,999 Business platforms, and custom SaaS/AI.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('pricing'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(route('pricing'));
        OpenGraph::setSiteName($site['name']);

        JsonLd::setType('WebPage');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        JsonLd::setUrl(route('pricing'));

        return view('pages.pricing', compact('site'));
    }

    public function privacy()
    {
        SEOMeta::setTitle('Privacy Policy — NeuraCraft');
        SEOMeta::setDescription('Privacy policy describing how NeuraCraft handles project enquiry submissions.');
        SEOMeta::setRobots('noindex, follow');

        return view('pages.privacy', ['site' => config('site')]);
    }

    public function terms()
    {
        SEOMeta::setTitle('Terms of Service — NeuraCraft');
        SEOMeta::setDescription('Terms of service for NeuraCraft Digital Agency.');
        SEOMeta::setRobots('noindex, follow');

        return view('pages.terms', ['site' => config('site')]);
    }

    public function sitemap()
    {
        $sitemap = Sitemap::create()
            ->add(Url::create(route('home'))->setPriority(1.0)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('services'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create(route('work'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('pricing'))->setPriority(0.85)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create(route('about'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create(route('contact'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));

        foreach (config('services_data') as $service) {
            $sitemap->add(
                Url::create(route('service.show', $service['slug']))
                    ->setPriority(0.85)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }

        foreach (config('projects_data') as $project) {
            $sitemap->add(
                Url::create(route('work.show', $project['slug']))
                    ->setPriority(0.75)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }

        return response($sitemap->render(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /storage/',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
