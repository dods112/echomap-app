<?php

namespace App\Http\Controllers;

use App\Models\CampusLocation;
use App\Models\LocationStory;
use App\Models\Pin;
use App\Support\Geo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public const RADIUS = 60;   // meters that count as "at" a campus location
    private const MIN_STORY = 3;

    public function index(Request $request): JsonResponse
    {
        // Counts are computed from what THIS viewer may see; story eligibility uses PUBLIC memories only.
        $visible = Pin::visibleTo($request->user())->get(['id', 'lat', 'lng', 'visibility', 'created_at']);
        $public = $visible->where('visibility', 'Public');

        $rows = CampusLocation::orderBy('name')->get()->map(function (CampusLocation $l) use ($visible, $public) {
            $near = $visible->filter(fn ($p) => Geo::meters($l->lat, $l->lng, $p->lat, $p->lng) <= self::RADIUS);
            $pub = $public->filter(fn ($p) => Geo::meters($l->lat, $l->lng, $p->lat, $p->lng) <= self::RADIUS);

            return [
                'id' => $l->id, 'name' => $l->name, 'category' => $l->category, 'lat' => $l->lat, 'lng' => $l->lng,
                'count' => $near->count(),
                'public_count' => $pub->count(),
                'last' => $near->max('created_at')?->toIso8601String(),
                '_hash' => $pub->count() >= self::MIN_STORY ? hash('sha256', $pub->pluck('id')->sort()->implode(',')) : null,
            ];
        });

        $cached = LocationStory::whereIn('pins_hash', $rows->pluck('_hash')->filter()->all())->get()->keyBy('pins_hash');

        return response()->json($rows->map(function ($r) use ($cached) {
            $s = $r['_hash'] ? $cached->get($r['_hash']) : null;
            $r['story'] = $r['_hash'] ? ['title' => $s?->title, 'updated' => $s?->updated_at?->toIso8601String()] : null;
            unset($r['_hash']);

            return $r;
        })->values());
    }

    public function show(Request $request, CampusLocation $location): JsonResponse
    {
        $dLat = (self::RADIUS * 1.4) / 111000;
        $dLng = $dLat / max(0.2, cos(deg2rad($location->lat)));

        $near = Pin::visibleTo($request->user())->with('user:id,name')->withCount('comments')
            ->whereBetween('lat', [$location->lat - $dLat, $location->lat + $dLat])
            ->whereBetween('lng', [$location->lng - $dLng, $location->lng + $dLng])
            ->orderByDesc('created_at')->get()
            ->filter(fn ($p) => Geo::meters($location->lat, $location->lng, $p->lat, $p->lng) <= self::RADIUS)
            ->values();

        $page = max(1, (int) $request->query('page', 1));
        $per = 6;

        return response()->json([
            'id' => $location->id, 'name' => $location->name, 'category' => $location->category,
            'description' => $location->description, 'lat' => $location->lat, 'lng' => $location->lng,
            'public_count' => $near->where('visibility', 'Public')->count(),
            'visible_count' => $near->count(),
            'years' => $near->map(fn ($p) => $p->created_at->year)->unique()->sort()->values(),
            'memories' => $near->slice(($page - 1) * $per, $per)->map(fn ($p) => [
                'id' => $p->id, 'title' => $p->title, 'theme' => $p->theme, 'year' => $p->created_at->year,
                'author' => $p->user->name, 'comments_count' => $p->comments_count,
            ])->values(),
            'has_more' => $near->count() > $page * $per,
        ]);
    }
}