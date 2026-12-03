<?php

namespace App\Resources\Handlers;

use App\Resources\Helpers\ImageHelper;
use App\Resources\Helpers\YouTubeHelper;
use App\Resources\ResourceResponse;
use Illuminate\Support\Facades\Cache;

class Youtubes
{
    public function getResourceList(): array
    {
        return [];
    }

    public function resolve(string $keyword): ?ResourceResponse
    {
        // 匹配 @channelName-videos 或 @channelName-streams
        if (preg_match('/^@([\w.-]+)-(videos|streams)$/', $keyword, $matches)) {
            return $this->resolveChannel($matches[1], $matches[2]);
        }

        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=|video\/|shorts\/|live\/))([\w-]{11,})/', $keyword, $matches)) {
            $vid = $matches[1];

            try {
                $videoInfo = YouTubeHelper::getVideoInfo($vid);
                $title = $videoInfo->snippet->title;
                $description = $videoInfo->snippet->description;
                $thumbnails = $videoInfo->snippet->thumbnails->medium->url
                    ?? ImageHelper::youtubeThumbnail($vid);

                $videoUrl = config('x-resources.youtube_share_video')."/tmpshare/{$vid}";
                $mp3 = config('x-resources.r2_share_audio')."/tmpshare/{$vid}.m4a";

                $videoData = ResourceResponse::link([
                    'url' => $videoUrl,
                    'title' => $title,
                    'description' => $description,
                    'image' => $thumbnails,
                ], [
                    'metric' => 'youtube',
                    'keyword' => $vid,
                    'type' => 'video',
                ]);

                $audioData = ResourceResponse::music([
                    'url' => $mp3,
                    'title' => $title,
                    'description' => $description,
                    'image' => $thumbnails,
                ], [
                    'metric' => 'youtube',
                    'keyword' => $vid,
                    'type' => 'audio',
                ]);

                $videoData->addition = ResourceResponse::text(
                    ['content' => config('x-resources.youtube_video_guide_text')],
                    [],
                    ResourceResponse::text(['content' => "tmpshare/{$vid}"]),
                );
                $audioData->addition = $videoData;

                $key = 'youtube-vids-need-download';
                $value = Cache::get($key, []);
                array_unshift($value, $vid);
                Cache::put($key, array_unique($value));

                return $audioData;
            } catch (\Exception $e) {
                return null;
            }
        }

        return null;
    }

    private function resolveChannel(string $channelName, string $listType): ?ResourceResponse
    {
        try {
            $items = YouTubeHelper::scrapeChannel($channelName, $listType);

            if (empty($items)) {
                return null;
            }

            $item = YouTubeHelper::buildChannelResponse($items[0]['videoId'], $items[0]['title'], $channelName);

            $videoData = ResourceResponse::link(
                $item['addition']['data'],
                $item['addition']['statistics']
            );

            $audioData = ResourceResponse::music(
                $item['data'],
                $item['statistics']
            );

            $audioData->addition = $videoData;

            return $audioData;
        } catch (\Exception $e) {
            return null;
        }
    }
}
