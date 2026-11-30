<?php

namespace App\Http\Controllers;

use App\Models\Pin;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscoverController extends Controller
{
    private const PER_PAGE = 8;

    public function __invoke(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $viewer = $request->user();

        $rows = Pin::with('user:id,name')->withCount('comments')->visibleTo($viewer)
            ->latest()->latest('id')
            ->skip(($page - 1) * self::PER_PAGE)->take(self::PER_PAGE + 1)->get();

        $payload = [
            'recent' => $rows->take(self::PER_PAGE)->map(fn ($p) => [
                'id' => $p->id, 'title' => $p->title, 'place' => $p->place, 'theme' => $p->theme,
                'year' => $p->created_at->year, 'author' => $p->user->name, 'comments_count' => $p->comments_count,
            ])->values(),
            'has_more' => $rows->count() > self::PER_PAGE,
        ];

        if ($page === 1) {
            $top = Pin::visibleTo($viewer)->selectRaw('user_id, COUNT(*) as total')->groupBy('user_id')->orderByDesc('total')->limit(8)->get();
            $names = User::whereIn('id', $top->pluck('user_id'))->pluck('name', 'id');
            $payload['contributors'] = $top->map(fn ($c) => ['name' => $names[$c->user_id] ?? 'Member', 'count' => (int) $c->total])->values();
        }

        return response()->json($payload);
    }
}