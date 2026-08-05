<?php

namespace App\Http\Controllers\Article;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'limit'  => 'nullable|integer|min:1|max:50',
        ]);

        $limit = $request->limit ?? 10;
        $search = $request->search;

        $query = Article::with(['user:id,username,fullname,role', 'category'])->where('status', 'published')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate($limit);
        return response()->json([
            'message' => 'Get all articles success',
            'articles' => $articles
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $slug)
    {
        $article = Article::where('slug', $slug)->where('status', 'published')->with([
            'comments' => fn($q) => $q->where('is_approved', true),
            'category',
            'user:id,username,fullname,role'
        ])->first();
        $latestArticles = Article::where('status', 'published')->with(['user:id,username,fullname,role'])->orderByDesc('created_at')->take(3)->get(['id', 'user_id', 'title', 'slug', 'created_at', 'updated_at']);
        if (!$article) return response()->json([
            'message' => 'Article not found'
        ], 404);

        Visitor::create([
            'article_id' => $article->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'country' => $this->getCountry($request->ip()),
            'os' => $this->getOS($request->userAgent()),
            'browser' => $this->getBrowser($request->userAgent()),
            'referrer' => $request->headers->get('referer'),
        ]);

        return response()->json([
            'message' => 'Get article success',
            'article' => $article,
            'latest_articles' => $latestArticles
        ], 200);
    }

    private function getOS($userAgent)
    {
        if (!$userAgent) return null;
        $os_array = [
            '/windows nt 10/i'      =>  'Windows 10',
            '/windows nt 6.3/i'     =>  'Windows 8.1',
            '/windows nt 6.2/i'     =>  'Windows 8',
            '/windows nt 6.1/i'     =>  'Windows 7',
            '/macintosh|mac os x/i' =>  'Mac OS X',
            '/mac_powerpc/i'        =>  'Mac OS 9',
            '/linux/i'              =>  'Linux',
            '/ubuntu/i'             =>  'Ubuntu',
            '/iphone/i'             =>  'iPhone',
            '/ipod/i'               =>  'iPod',
            '/ipad/i'               =>  'iPad',
            '/android/i'            =>  'Android',
            '/blackberry/i'         =>  'BlackBerry',
            '/webos/i'              =>  'Mobile'
        ];
        foreach ($os_array as $regex => $value) {
            if (preg_match($regex, $userAgent)) return $value;
        }
        return 'Unknown OS';
    }

    private function getBrowser($userAgent)
    {
        if (!$userAgent) return null;
        $browser_array = [
            '/msie/i'       => 'Internet Explorer',
            '/firefox/i'    => 'Firefox',
            '/safari/i'     => 'Safari',
            '/chrome/i'     => 'Chrome',
            '/edge/i'       => 'Edge',
            '/opera/i'      => 'Opera',
            '/netscape/i'   => 'Netscape',
            '/maxthon/i'    => 'Maxthon',
            '/konqueror/i'  => 'Konqueror',
            '/mobile/i'     => 'Handheld Browser'
        ];
        foreach ($browser_array as $regex => $value) {
            if (preg_match($regex, $userAgent)) return $value;
        }
        return 'Unknown Browser';
    }

    private function getCountry($ip)
    {
        if (!$ip || $ip === '127.0.0.1' || $ip === '::1') {
            return 'Localhost';
        }

        try {
            $response = Http::timeout(2)->get("https://ipapi.co/{$ip}/country_name/");
            if ($response->successful() && !empty($response->body())) {
                return trim($response->body());
            }
        } catch (\Exception $e) {
            // Silently ignore exception to prevent breaking the response
        }

        return 'Unknown';
    }
}
