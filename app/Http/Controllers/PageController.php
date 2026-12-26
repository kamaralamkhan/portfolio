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
        $title = 'About NeuraCraft & Kamar Alam Khan | Web & SaaS Agency';
        $description = 'Meet Kamar Alam Khan & NeuraCraft—IIT NPTEL, IBM & HackerRank certified full-stack engineers building websites and custom business software.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('about'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setType('website');
        OpenGraph::setUrl(route('about'));
        OpenGraph::setSiteName($site['name']);
        OpenGraph::addImage(asset('images/projects/kamar-portfolio.webp'));

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setImage(asset('images/projects/kamar-portfolio.webp'));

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
        $title = 'Website Development Pricing India (7 Days) | NeuraCraft';
        $description = 'Transparent website development packages in India starting at ₹14,999 with 7-day delivery, plus Growth, E-Commerce & custom business solutions.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('pricing'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setType('website');
        OpenGraph::setUrl(route('pricing'));
        OpenGraph::setSiteName($site['name']);
        OpenGraph::addImage(asset('images/projects/cxdynamiq.webp'));

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setImage(asset('images/projects/cxdynamiq.webp'));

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

    public function llms()
    {
        $site = config('site');
        $services = collect(config('services_data'))
            ->map(fn ($s) => "- [{$s['title']}](" . route('service.show', $s['slug']) . "): {$s['summary']}")
            ->implode("\n");
        $projects = collect(config('projects_data'))
            ->take(15)
            ->map(fn ($p) => "- [{$p['title']}](" . route('work.show', $p['slug']) . "): {$p['summary']}")
            ->implode("\n");

        $content = <<<TXT
# {$site['name']} — Website Development & Custom Business Solutions

> {$site['description']}

- Website: https://neuracraftagency.online/
- Founder: {$site['founder']['name']} ({$site['founder']['role']})
- Location: {$site['location']}
- Email: {$site['contact']['email']} | {$site['contact']['personal_email']}
- Phone / WhatsApp: {$site['contact']['phone']}
- GitHub: {$site['social']['github']}
- LinkedIn: {$site['social']['linkedin']}

## Core Services
{$services}

## India Pricing
- Starter (7-Day Express Launch): ₹14,999
- Growth (Multi-page + CMS + SEO): ₹34,999
- Business & E-Commerce (Custom Web App / Razorpay + Stripe): ₹64,999
- SaaS & AI Automation: Custom Proposal

## Selected Shipped Projects
{$projects}
TXT;

        return response($content . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
