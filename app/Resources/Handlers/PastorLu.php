<?php

namespace App\Resources\Handlers;

use App\Resources\Helpers\YouTubeHelper;
use App\Resources\ResourceResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PastorLu
{
    private const CHANNEL_NAME = 'pastorpaulqiankunlu618';

    public function getResourceList(): array
    {
        return [
            ['keyword' => '801', 'title' => '卢牧师每日圣经金句'],
            ['keyword' => '808', 'title' => '卢牧师带你读新约'],
        ];
    }

    public function resolve(string $keyword): ?ResourceResponse
    {
        $offset = substr($keyword, 3) ?: 0;
        $baseKeyword = substr($keyword, 0, 3);

        return match ($baseKeyword) {
            '801' => $this->getDailyMessage(),
            '808' => $this->getNewTestamentReading($offset),
            default => null,
        };
    }

    private function getDailyMessage(): ?ResourceResponse
    {
        try {
            $data = $this->getDailyData();
            if (! $data) {
                return null;
            }

            $vid = $data['data']['vid'];

            // Create audio version
            $m4a = config('x-resources.r2_share_audio').'/@pastorpaulqiankunlu618/'.$vid.'.m4a';
            $audioResponse = ResourceResponse::music([
                'url' => $m4a,
                'title' => $data['data']['title'],
                'description' => $data['data']['description'],
                'image' => $data['data']['image'],
                'vid' => $vid,
            ], [
                'metric' => 'PastorLu',
                'keyword' => '801',
                'type' => 'audio',
            ]);

            $appUrl = "https://app.51chat.net/videos/@pastorpaulqiankunlu618/{$vid}?f=xla";

            $data['data']['url'] = $appUrl;
            $videoResponse = ResourceResponse::link(
                $data['data'],
                [
                    'metric' => 'PastorLu',
                    'keyword' => '801',
                    'type' => 'xla',
                ]
            );

            $appText = "复制本消息到「永不止息」手机App 中允许粘贴打开\n资源地址：ybzx://videos/@pastorpaulqiankunlu618/$vid?f=xla \nApp下载地址： https://app.51chat.net";

            $data['data']['url'] = config('x-resources.r2_share_video').'/@pastorpaulqiankunlu618/'.$vid.'.mp4';
            $mp4Response = ResourceResponse::link(
                $data['data'],
                [
                    'metric' => 'PastorLu',
                    'keyword' => '801',
                    'type' => 'video',
                ]
            );

            $videoResponse->addition = ResourceResponse::text(['content' => $appText], [], $mp4Response);
            $audioResponse->addition = $videoResponse;

            return $audioResponse;

        } catch (\Exception $e) {
            return null;
        }
    }

    private function getNewTestamentReading(string $offset): ?ResourceResponse
    {
        try {
            $day = now()->setTimezone('Asia/Shanghai')->format('md');

            // 验证 $offset 是否为有效的月日格式
            if ($offset && strtotime("2025{$offset}") !== false) {
                $day = $offset;
            }

            $url = config('x-resources.r2_share_audio').'/luNT.json';
            $json = Http::get($url)->json();

            if (! isset($json[$day])) {
                return null;
            }

            $vid = $json[$day]['vid'];
            $title = $json[$day]['title'];
            $image = config('x-resources.images_domain').'/images/2026/09/085d5b0b4b5f15c4b998e61f5d35b4de.jpg';

            $mp4 = config('x-resources.r2_share_video').'/@pastorpaulqiankunlu618/'.$vid.'.mp4';

            $description = '卢牧师诗篇灵修365 © 2027';

            $videoResponse = ResourceResponse::link([
                'url' => $mp4,
                'title' => $title,
                'description' => $description,
                'image' => $image,
                'vid' => $vid,
            ], [
                'metric' => 'PastorLu',
                'keyword' => '808',
                'type' => 'video',
            ]);

            // Add audio version
            $m4a = config('x-resources.r2_share_audio').'/@pastorpaulqiankunlu618/'.$vid.'.m4a';
            $audioResponse = ResourceResponse::music([
                'url' => $m4a,
                'title' => $title,
                'description' => $description,
                'image' => $image,
                'vid' => $vid,
            ], [
                'metric' => 'PastorLu',
                'keyword' => '808',
                'type' => 'audio',
            ]);

            $videoResponse->addition = $audioResponse;

            return $videoResponse;

        } catch (\Exception $e) {
            return null;
        }
    }

    private function getDailyData(): ?array
    {
        $cacheKey = 'xbot.keyword.PastorLu';
        $data = Cache::get($cacheKey);

        if (! $data) {
            try {
                $results = YouTubeHelper::scrapeChannel(self::CHANNEL_NAME, 'videos');

                if (empty($results)) {
                    return null;
                }

                $now = now()->setTimezone('Asia/Shanghai');
                // 标题日期格式不固定：1109 / 11/09 / 11/9
                $pattern = sprintf('#(?<!\d)(%s|%s/0?%d)(?!\d)#', $now->format('md'), $now->format('m'), $now->day);

                $vid = null;
                $title = null;
                foreach ($results as $item) {
                    if (preg_match($pattern, $item['title'])) {
                        $vid = $item['videoId'];
                        $title = $item['title'];
                        break;
                    }
                }

                if (! $vid) {
                    $vid = $results[0]['videoId'] ?? null;
                    $title = $results[0]['title'] ?? 'Daily Message';
                }

                if (! $vid) {
                    return null;
                }

                $image = config('x-resources.images_domain').'/images/2026/09/fff7796c70ffae08b51b2f19ad6cae61.jpg';
                $data = [
                    'type' => 'link',
                    'data' => [
                        'title' => $title,
                        'description' => '卢牧师诗篇灵修365 © 2027',
                        'image' => $image,
                        'vid' => $vid,
                    ],
                ];

                Cache::put($cacheKey, $data, 3600); // 1 hour cache

            } catch (\Exception $e) {
                return null;
            }
        }

        return $data;
    }
}
