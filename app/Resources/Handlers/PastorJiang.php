<?php

namespace App\Resources\Handlers;

use App\Resources\Helpers\ImageHelper;
use App\Resources\ResourceResponse;
use Illuminate\Support\Facades\Http;

class PastorJiang
{
    public function getResourceList(): array
    {
        return [
            ['keyword' => '900', 'title' => '最新更新'],
        ];
    }

    public function resolve(string $keyword): ?ResourceResponse
    {
        if ($keyword == 900) {
            $who = '@jiangyongliu';
            $url = config('x-resources.r2_pub_domain')."/{$who}/streams.json";

            return $this->fetchVideoData($url, $who, $keyword);
        }

        return null;
    }

    private function fetchVideoData(string $url, string $who, string $keywordId): ?ResourceResponse
    {
        try {
            $json = collect(Http::get($url)->json('entries', []))
                ->filter(fn (array $entry): bool => ! empty($entry['id']))
                ->sortByDesc(fn (array $entry): int => (int) ($entry['timestamp'] ?? 0))
                ->first();

            if (! $json) {
                return null;
            }

            $vid = $json['id'];

            $audioData = $this->buildMediaData('music', $who, $vid, $json, $keywordId, 'audio');

            $audioData->addition = ResourceResponse::videoGuide("{$who}/{$vid}");

            return $audioData;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function buildMediaData($type, $who, $vid, $json, $keywordId, $statisticsType): ResourceResponse
    {
        $isVideo = ($type === 'link');
        $urlBase = $isVideo ? config('x-resources.r2_share_video') : config('x-resources.r2_share_audio');
        $extension = $isVideo ? 'mp4' : 'm4a';

        $image = ImageHelper::youtubeThumbnail($vid);

        $data = [
            'url' => $urlBase."/{$who}/{$vid}.{$extension}",
            'title' => $json['title'],
            'description' => '江涌流牧师的频道',
            'vid' => $vid,
        ];

        $statistics = [
            'metric' => class_basename(__CLASS__),
            'keyword' => $keywordId,
            'type' => $statisticsType,
        ];

        return $isVideo ? ResourceResponse::link($data, $statistics) : ResourceResponse::music($data, $statistics);
    }
}
