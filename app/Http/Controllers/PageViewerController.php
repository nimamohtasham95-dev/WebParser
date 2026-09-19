<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\DomCrawler\Crawler;

class PageViewerController extends Controller
{
    public function form()
    {
        return view('page-viewer-form');
    }

    public function fetch(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);

        $url = $request->input('url');

        $host = parse_url($url, PHP_URL_HOST);
        $name = preg_replace('/\.[^.]+$/', '', $host);
        if(Cache::has($name)){
            [$title, $url, $bodyHtml,$crawler] = Cache::get($name);
            if (!Storage::exists($name)){
                Storage::put($name.".txt",$crawler);
            }

            return view('page-viewer-result', [
                'title' => $title,
                'url' => $url,
                'bodyHtml' => $bodyHtml ?? '',
            ]);
        }
        else{



            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; LaravelPageViewer/1.0)',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])->timeout(20)->get($url);

                if (! $response->successful()) {
                    return back()->with('error', "Failed to fetch the URL (HTTP {$response->status()})");
                }

                $html = $response->body();

                $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html);

                $crawler = new Crawler($html);

                    if (!Storage::exists($name)){
                        Storage::put($name.".txt",$crawler->text());
                    }

                $title = $crawler->filter('title')->count()
                    ? trim($crawler->filter('title')->text())
                    : parse_url($url, PHP_URL_HOST);



                $bodyHtml = null;
                foreach (['article', 'main', 'body'] as $selector) {
                    if ($crawler->filter($selector)->count()) {
                        $bodyHtml = $crawler->filter($selector)->first()->html();
                        break;
                    }
                }
                Cache::put($name,[$title,$url,$bodyHtml,$crawler->text()],Carbon::now()->addHour(5));
                return view('page-viewer-result', [
                    'title' => $title,
                    'url' => $url,
                    'bodyHtml' => $bodyHtml ?? '',
                ]);

            } catch (\Throwable $e) {
                return back()->with('error', "Error: {$e->getMessage()}");
            }


        }


    }
}
