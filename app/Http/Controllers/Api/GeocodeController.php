<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GeocodeController extends Controller
{
    public function __invoke(Request $request)
    {
        $validated = $request->validate(['q' => ['required', 'string', 'min:3', 'max:120']]);
        try {
            $response = Http::acceptJson()->withHeaders(['User-Agent' => 'CargoTrace-UAS/1.0 (location search)'])->timeout(8)->retry(2, 200)
                ->get('https://nominatim.openstreetmap.org/search', ['q' => $validated['q'], 'format' => 'jsonv2', 'limit' => 5]);
        } catch (ConnectionException) {
            return response()->json(['message' => 'Layanan pencarian lokasi sementara tidak tersedia.'], 503);
        }

        if ($response->failed()) {
            return response()->json(['message' => 'Layanan pencarian lokasi sementara tidak tersedia.'], 503);
        }

        return response()->json(['provider' => 'OpenStreetMap Nominatim', 'attribution' => '© OpenStreetMap contributors', 'data' => collect($response->json())->map(fn ($place) => [
            'name' => $place['display_name'] ?? '', 'latitude' => (float) $place['lat'], 'longitude' => (float) $place['lon'], 'type' => $place['type'] ?? null,
        ])]);
    }
}
