<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Magazine;
use App\Models\SiteSetting;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    /**
     * Generate dynamic sitemap.xml
     */
    public function sitemap(): Response
    {
        $siteUrl = url('/');
        $articles = Article::published()->latest('updated_at')->get();
        $magazines = Magazine::published()->latest('updated_at')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Static core routes
        $staticRoutes = [
            ['loc' => $siteUrl, 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => now()->toAtomString()],
            ['loc' => route('articles.index'), 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => now()->toAtomString()],
            ['loc' => route('magazines.index'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => route('about'), 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => now()->toAtomString()],
        ];

        foreach ($staticRoutes as $route) {
            $xml .= '<url>';
            $xml .= '<loc>'.htmlspecialchars($route['loc']).'</loc>';
            $xml .= '<lastmod>'.$route['lastmod'].'</lastmod>';
            $xml .= '<changefreq>'.$route['changefreq'].'</changefreq>';
            $xml .= '<priority>'.$route['priority'].'</priority>';
            $xml .= '</url>';
        }

        // Published Articles
        foreach ($articles as $article) {
            $xml .= '<url>';
            $xml .= '<loc>'.htmlspecialchars(route('articles.show', $article->slug)).'</loc>';
            $xml .= '<lastmod>'.($article->updated_at?->toAtomString() ?: now()->toAtomString()).'</lastmod>';
            $xml .= '<changefreq>monthly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        // Published Magazines
        foreach ($magazines as $magazine) {
            $xml .= '<url>';
            $xml .= '<loc>'.htmlspecialchars(route('magazines.show', $magazine->slug)).'</loc>';
            $xml .= '<lastmod>'.($magazine->updated_at?->toAtomString() ?: now()->toAtomString()).'</lastmod>';
            $xml .= '<changefreq>monthly</changefreq>';
            $xml .= '<priority>0.7</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    /**
     * Generate RSS feed (/rss.xml or /feed)
     */
    public function feed(): Response
    {
        $siteName = SiteSetting::get('site_name', 'Chitra Vidya');
        $schoolName = SiteSetting::get('school_name', 'SMK Pariwisata Triatma Jaya Badung');
        $siteUrl = url('/');

        $articles = Article::published()
            ->with(['category', 'user'])
            ->latest('published_at')
            ->take(20)
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">';
        $xml .= '<channel>';
        $xml .= '<title>'.htmlspecialchars($siteName.' - '.$schoolName).'</title>';
        $xml .= '<link>'.htmlspecialchars($siteUrl).'</link>';
        $xml .= '<description>'.htmlspecialchars('Media portal berita dan majalah sekolah digital resmi '.$schoolName).'</description>';
        $xml .= '<language>id</language>';
        $xml .= '<atom:link href="'.htmlspecialchars(route('rss.feed')).'" rel="self" type="application/rss+xml" />';
        $xml .= '<lastBuildDate>'.now()->toRssString().'</lastBuildDate>';

        foreach ($articles as $article) {
            $xml .= '<item>';
            $xml .= '<title>'.htmlspecialchars($article->title).'</title>';
            $xml .= '<link>'.htmlspecialchars(route('articles.show', $article->slug)).'</link>';
            $xml .= '<guid isPermaLink="true">'.htmlspecialchars(route('articles.show', $article->slug)).'</guid>';
            $xml .= '<description>'.htmlspecialchars($article->excerpt ?: Str::limit(strip_tags($article->body), 200)).'</description>';
            $xml .= '<pubDate>'.($article->published_at?->toRssString() ?: $article->created_at->toRssString()).'</pubDate>';
            if ($article->category) {
                $xml .= '<category>'.htmlspecialchars($article->category->name).'</category>';
            }
            if ($article->user) {
                $xml .= '<author>'.htmlspecialchars($article->user->email.' ('.$article->user->name.')').'</author>';
            }
            $xml .= '</item>';
        }

        $xml .= '</channel>';
        $xml .= '</rss>';

        return response($xml, 200, [
            'Content-Type' => 'application/rss+xml; charset=utf-8',
        ]);
    }
}
