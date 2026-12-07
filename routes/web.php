<?php

use App\News;
use App\Page;
use App\PageType;
use App\Partner;
use App\Portfolio;
use App\Team;
use App\Thinking;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Home Page
Route::get('/', function () {
    $data["teams"] = Team::orderBy("order")->limit(6)->get();
    $data["teamsPage"] = Page::where("pagetype_id","1")->firstOrFail();

    $data["partners"] = Partner::where('name', 'not like', '%Finberg%')
        ->where('name', 'not like', '%Fiba%')
        ->orderBy("sort")
        ->get();

    $data["news"] = News::orderBy("created_at","desc")->limit(3)->get();
    $data["newsPage"] = Page::where("pagetype_id","2")->firstOrFail();

    $data["thinkingsPage"] = Page::where("pagetype_id","3")->firstOrFail();
    $data["notes"] = Thinking::limit(3)->orderBy("created_at","desc")->get();

    $data["portfolioPage"] = Page::where("pagetype_id","6")->firstOrFail();
    $data["portfolios"] = Portfolio::orderBy("sort")->get();

    return view('welcome', $data);
});

Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});

// Dynamic XML Sitemap for SEO
Route::get('/sitemap.xml', function () {
    $urls = [];
    $baseUrl = url('/');

    // 1. Add Home Page
    $urls[] = [
        'loc' => $baseUrl,
        'lastmod' => date('Y-m-d'),
        'changefreq' => 'daily',
        'priority' => '1.0'
    ];

    // 2. Fetch all pages from DB
    try {
        $pages = Page::all();
        foreach ($pages as $page) {
            if ($page->slug) {
                $urls[] = [
                    'loc' => $baseUrl . '/' . trim($page->slug, '/'),
                    'lastmod' => $page->updated_at ? $page->updated_at->format('Y-m-d') : date('Y-m-d'),
                    'changefreq' => 'weekly',
                    'priority' => '0.8'
                ];

                // Check page type to add child/detail pages
                if ($page->pagetype_id == 1) { // Teams
                    $teams = Team::all();
                    foreach ($teams as $team) {
                        if ($team->slug) {
                            $urls[] = [
                                'loc' => $baseUrl . '/' . trim($page->slug, '/') . '/' . trim($team->slug, '/'),
                                'lastmod' => $team->updated_at ? $team->updated_at->format('Y-m-d') : date('Y-m-d'),
                                'changefreq' => 'monthly',
                                'priority' => '0.6'
                            ];
                        }
                    }
                } elseif ($page->pagetype_id == 2) { // News
                    $news = News::all();
                    foreach ($news as $item) {
                        if ($item->slug) {
                            $urls[] = [
                                'loc' => $baseUrl . '/' . trim($page->slug, '/') . '/' . trim($item->slug, '/'),
                                'lastmod' => $item->updated_at ? \Carbon\Carbon::parse($item->updated_at)->format('Y-m-d') : date('Y-m-d'),
                                'changefreq' => 'monthly',
                                'priority' => '0.6'
                            ];
                        }
                    }
                } elseif ($page->pagetype_id == 3) { // Thinking
                    $thinkings = Thinking::all();
                    foreach ($thinkings as $item) {
                        $urls[] = [
                            'loc' => $baseUrl . '/' . trim($page->slug, '/') . '/' . $item->id,
                            'lastmod' => $item->updated_at ? \Carbon\Carbon::parse($item->updated_at)->format('Y-m-d') : date('Y-m-d'),
                            'changefreq' => 'monthly',
                            'priority' => '0.6'
                        ];
                    }
                } elseif ($page->pagetype_id == 6) { // Portfolio
                    $portfolios = Portfolio::all();
                    foreach ($portfolios as $portfolio) {
                        if ($portfolio->slug && strtolower($portfolio->slug) != 'easycep') {
                            $urls[] = [
                                'loc' => $baseUrl . '/' . trim($page->slug, '/') . '/' . trim($portfolio->slug, '/'),
                                'lastmod' => $portfolio->updated_at ? $portfolio->updated_at->format('Y-m-d') : date('Y-m-d'),
                                'changefreq' => 'monthly',
                                'priority' => '0.6'
                            ];
                        }
                    }
                }
            }
        }
    } catch (\Exception $e) {
        // Fallback or ignore DB errors gracefully
    }

    // 3. Build XML String
    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $url) {
        $xml .= '<url>';
        $xml .= '<loc>' . htmlspecialchars($url['loc']) . '</loc>';
        $xml .= '<lastmod>' . $url['lastmod'] . '</lastmod>';
        $xml .= '<changefreq>' . $url['changefreq'] . '</changefreq>';
        $xml .= '<priority>' . $url['priority'] . '</priority>';
        $xml .= '</url>';
    }
    $xml .= '</urlset>';

    return response($xml, 200, [
        'Content-Type' => 'application/xml'
    ]);
});

// Cache Clearing Route for Remote Deployment
Route::get('/clear-cache', function() {
    \Illuminate\Support\Facades\Artisan::call('view:clear');
    \Illuminate\Support\Facades\Artisan::call('route:clear');
    \Illuminate\Support\Facades\Artisan::call('cache:clear');
    return "Cache cleared successfully!";
});

// Old Static HTML Redirects (301)
Route::permanentRedirect('/index.html', '/');
Route::permanentRedirect('/global-partnerships.html', '/');

// Pages With Detail
Route::get('/{slug}/{secondSlug?}',function ($slug,$secondSlug = null){
    $data["secondSlug"] = $secondSlug;
    $data["page"] = Page::where("slug",$slug)->firstOrFail();

    $data["enPageContent"] = Page::where("id",$data["page"]->id)->firstOrFail();

    if ($data["page"]["pagetype_id"] != ''){
        $data["page_type"] = PageType::Where("id",$data["page"]["pagetype_id"])->firstOrFail();
    }else{
        $data["page_type"] = null;
    }

    if ($secondSlug == null){
        /*if ("/".app()->getLocale()."/".$data["page"]->getTranslatedAttribute("slug") != $_SERVER["SCRIPT_URL"]){
            return redirect("/".app()->getLocale()."/".$data["page"]->getTranslatedAttribute("slug"));
            exit();
        }*/
    }else{

    }

    // Alt Sayfaları İçerik

    // Teams
    if ($data["page_type"]->id == 1){
        if ($secondSlug == null){
            $data["items"] = Team::orderBy("order")->get();
        }else{
            $data["item"] = Team::where("slug",$secondSlug)->with(["notes","presentations","talks"])->firstOrFail();
            $data["thinkingsPage"] = Page::where("pagetype_id","3")->firstOrFail();

            if (url()->previous() != url()->current()){
                $data["previousUrl"] = url()->previous();
            }else{
                $data["previousUrl"] = url("/") . "/" . $data["page"]->slug;
            }
        }
    }
    // News
    elseif ($data["page_type"]->id == 2){
        if ($secondSlug == null){
            $data["items"] = News::orderBy("created_at","desc")->get();
        }else{
            $data["item"] = News::where("slug",$secondSlug)->firstOrFail();

            if (url()->previous() != url()->current()){
                $data["previousUrl"] = url()->previous();
            }else{
                $data["previousUrl"] = url("/") . "/" . $data["page"]->slug;
            }
        }
    }

    // Thinking
    elseif ($data["page_type"]->id == 3){
        if ($secondSlug == null){
            $data["items"] = Thinking::where("type",1)->orderBy("created_at","desc")->get();
            $data["category"] = "notes";
        }elseif($secondSlug=="notes" OR $secondSlug=="presentations" OR $secondSlug=="talks"){
            switch ($secondSlug) {
                case 'notes':
                    $data["items"] = Thinking::where("type",1)->orderBy("created_at","desc")->get();
                    break;
                case 'presentations':
                    $data["items"] = Thinking::where("type",2)->orderBy("created_at","desc")->get();
                    break;
                case 'talks':
                    $data["items"] = Thinking::where("type",3)->orderBy("created_at","desc")->get();
                    break;
                default:
                    break;
            }
            $data["category"] = $secondSlug;
            $data["secondSlug"] = null;
        }else{
            $data["item"] = Thinking::where("id",$secondSlug)->with("getEditor")->firstOrFail();
            $data["teamsPage"] = Page::where("pagetype_id","1")->firstOrFail();

            if (url()->previous() != url()->current()){
                $data["previousUrl"] = url()->previous();
            }else{
                $data["previousUrl"] = url("/") . "/" . $data["page"]->slug;
            }
        }
    }

    // Portfolio
    elseif ($data["page_type"]->id == 6){
        if ($secondSlug == null){
            $data["items"] = Portfolio::orderBy("sort")->get();
        }else{
            if (strtolower($secondSlug) == 'easycep') {
                return redirect('/portfolio', 301);
            }
            $data["item"] = Portfolio::where("slug",$secondSlug)->firstOrFail();

            if (url()->previous() != url()->current()){
                $data["previousUrl"] = url()->previous();
            }else{
                $data["previousUrl"] = url("/") . "/" . $data["page"]->slug;
            }
        }
    }

    return view("page",$data);
});
