<?php

namespace App\Console\Commands;

use App\Models\CampusLocation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportCampusLocations extends Command
{
    protected $signature = 'campus:import-locations {--radius=300 : Meters around the campus center} {--dry : List what would be imported without saving}';

    protected $description = 'Import named NEMSU campus places (buildings, offices, facilities, sports areas) from OpenStreetMap';

    public function handle(): int
    {
        $lat = config('campus.center.lat');
        $lng = config('campus.center.lng');
        $around = sprintf('(around:%d,%s,%s)', (int) $this->option('radius'), $lat, $lng);
        $query = '[out:json][timeout:30];('
            .'nwr["name"]["building"]'.$around.';'
            .'nwr["name"]["amenity"]'.$around.';'
            .'nwr["name"]["leisure"]'.$around.';'
            .'nwr["name"]["office"]'.$around.';'
            .'nwr["name"]["sport"]'.$around.';'
            .');out center tags;';

        $res = Http::asForm()->timeout(60)
            ->withHeaders(['User-Agent' => 'Echo-Map student project (NEMSU Tandag)'])
            ->post('https://overpass-api.de/api/interpreter', ['data' => $query]);

        if (! $res->successful()) {
            $this->error('OpenStreetMap request failed (HTTP '.$res->status().'). Try again in a minute.');

            return self::FAILURE;
        }

        $found = [];
        $seen = [];
        foreach ($res->json('elements', []) as $el) {
            $t = $el['tags'] ?? [];
            $name = trim($t['name'] ?? '');
            if ($name === '' || ($t['amenity'] ?? '') === 'university' || isset($t['shop']) || isset($t['tourism'])) {
                continue;
            }
            if (preg_match('/\b(store|boarding house|apartment|inn|resort|pension|lodge)\b/i', $name)) {
                continue;
            }
            $plat = $el['lat'] ?? ($el['center']['lat'] ?? null);
            $plng = $el['lon'] ?? ($el['center']['lon'] ?? null);
            $key = Str::lower($name);
            if ($plat === null || $plng === null || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $found[] = [
                'osm_id' => substr($el['type'], 0, 1).$el['id'],
                'name' => $name,
                'category' => $this->category($name, $t),
                'description' => isset($t['description']) ? Str::limit($t['description'], 400) : null,
                'lat' => round($plat, 7),
                'lng' => round($plng, 7),
            ];
        }

        if (! $found) {
            $this->warn('No places found. Try a larger area: php artisan campus:import-locations --radius=500');

            return self::SUCCESS;
        }

        usort($found, fn ($a, $b) => [$a['category'], $a['name']] <=> [$b['category'], $b['name']]);
        $this->table(['Name', 'Category'], array_map(fn ($f) => [$f['name'], $f['category']], $found));

        if ($this->option('dry')) {
            $this->info(count($found).' places found (dry run, nothing saved).');

            return self::SUCCESS;
        }

        foreach ($found as $f) {
            CampusLocation::updateOrCreate(['osm_id' => $f['osm_id']], $f);
        }
        $this->info(count($found).' campus locations saved.');

        return self::SUCCESS;
    }

    private function category(string $name, array $t): string
    {
        $leisure = $t['leisure'] ?? '';
        $amenity = $t['amenity'] ?? '';
        $isBuilding = (bool) preg_match('/\b(bldg|building)\b/i', $name);

        if (isset($t['sport']) || in_array($leisure, ['pitch', 'sports_centre', 'stadium', 'track', 'fitness_centre', 'swimming_pool'], true)
            || preg_match('/\b(court|oval|ground|track|field|gym|gymnasium|stadium|pool)\b/i', $name)) {
            return 'sports';
        }
        if (! $isBuilding && (isset($t['office']) || preg_match('/\b(department|dept|college|school|institute|office|center|centre|registrar|admission|council|ssg)\b/i', $name))) {
            return 'department';
        }
        if (in_array($amenity, ['library', 'canteen', 'restaurant', 'fast_food', 'cafe', 'food_court', 'parking', 'toilets', 'clinic', 'hospital', 'dormitory', 'shelter', 'place_of_worship'], true)
            || preg_match('/\b(library|canteen|dormitory|dormitories|guard|clinic|chapel|study shed|parking|cafeteria|laboratory|lab)\b/i', $name)) {
            return 'facility';
        }
        if (isset($t['building']) || $isBuilding || preg_match('/\bhall\b/i', $name)) {
            return 'building';
        }

        return 'other';
    }
}