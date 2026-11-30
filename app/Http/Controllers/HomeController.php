<?php

namespace App\Http\Controllers;

use App\Models\Pin;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function __invoke()
    {
        // The homepage is public: it only reads PUBLIC memories, and only as aggregates.
        $public = fn () => Pin::where('visibility', 'Public');

        $pinCount = $public()->count();
        $contributors = $public()->distinct()->count('user_id');
        $first = $public()->min('created_at');
        $last = $public()->max('created_at');
        $years = $first ? Carbon::parse($last)->year - Carbon::parse($first)->year + 1 : 0;

        // Map hotspots: approximate location + a count. No ids, titles, photos, text or authors.
        $hotspots = $public()->get(['lat', 'lng'])
            ->groupBy(fn ($p) => round($p->lat, 3).','.round($p->lng, 3))
            ->map(fn ($g) => ['lat' => round($g->avg('lat'), 5), 'lng' => round($g->avg('lng'), 5), 'count' => $g->count()])
            ->values()->take(80)->all();

        // Show only a story that already exists (cached). Never trigger AI generation from the homepage.
        $story = null;
        try {
            $sc = app(StoryController::class);
            $spot = collect($sc->spots()->getData(true))->filter(fn ($s) => ! empty($s['title']))->sortByDesc('count')->first();
            if ($spot && ($anchor = Pin::where('visibility', 'Public')->find($spot['id']))) {
                $d = $sc->show($anchor)->getData(true);
                if (! empty($d['enough'])) {
                    $story = ['place' => $anchor->place, 'title' => $d['title'], 'summary' => $d['summary'], 'count' => $d['count'], 'source' => $d['source']];
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        // Approved campus photos: drop files in public/images/campus/ and they are used automatically.
        $hero = file_exists(public_path('images/campus/hero.jpg')) ? asset('images/campus/hero.jpg') : null;
        $intro = file_exists(public_path('images/campus/intro.jpg')) ? asset('images/campus/intro.jpg') : null;

        return view('welcome', compact('pinCount', 'contributors', 'years', 'hotspots', 'story', 'hero', 'intro'));
    }
}