<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

trait DownloadsCommonsImages
{
    protected function searchCommonsImages(
        string $keyword,
        int $limit = 20
    ): array {

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'BadmintonSportsShopSeeder/1.0'
            ])->timeout(30)->get(
                'https://commons.wikimedia.org/w/api.php',
                [
                    'action' => 'query',
                    'format' => 'json',
                    'generator' => 'search',
                    'gsrsearch' => $keyword,
                    'gsrnamespace' => 6,
                    'gsrlimit' => $limit,
                    'prop' => 'imageinfo',
                    'iiprop' => 'url|extmetadata',
                    'iiurlwidth' => 800,
                ]
            );

            if (!$response->successful()) {
                return [];
            }

            $pages = $response->json('query.pages', []);

            $images = [];

            foreach ($pages as $page) {
                $info = $page['imageinfo'][0] ?? null;

                if (!$info || empty($info['thumburl'])) {
                    continue;
                }

                $images[] = [
                    'url' => $info['thumburl'],
                    'source' => $info['descriptionurl'] ?? '',
                    'artist' => strip_tags(
                        $info['extmetadata']['Artist']['value'] ?? ''
                    ),
                    'license' => strip_tags(
                        $info['extmetadata']['LicenseShortName']['value'] ?? ''
                    ),
                    'license_url' =>
                        $info['extmetadata']['LicenseUrl']['value'] ?? '',
                ];
            }

            return $images;

        } catch (Throwable $e) {
            $this->command?->warn(
                "Image search failed: {$keyword}"
            );

            return [];
        }
    }

    protected function downloadCommonsImage(
        array $image,
        string $filename
    ): ?string {

        try {
            $response = Http::timeout(40)->get($image['url']);

            if (!$response->successful()) {
                return null;
            }

            $contentType = strtolower(
                explode(';', $response->header('Content-Type') ?? '')[0]
            );

            $extension = match ($contentType) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
                default => 'jpg',
            };

            $path = $filename . '.' . $extension;

            Storage::disk('public')->put(
                $path,
                $response->body()
            );

            // Save image attribution and license information
            $creditFile = 'image-credits.json';

            $credits = Storage::disk('public')->exists($creditFile)
                ? json_decode(
                    Storage::disk('public')->get($creditFile),
                    true
                )
                : [];

            $credits[$path] = [
                'source' => $image['source'],
                'artist' => $image['artist'],
                'license' => $image['license'],
                'license_url' => $image['license_url'],
            ];

            Storage::disk('public')->put(
                $creditFile,
                json_encode(
                    $credits,
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                )
            );

            return $path;

        } catch (Throwable $e) {
            $this->command?->warn(
                "Image download failed: {$filename}"
            );

            return null;
        }
    }
}
