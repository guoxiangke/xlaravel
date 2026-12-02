<?php

use App\Resources\Handlers\Youtubes;
use App\Resources\ResourceResponse;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    Cache::flush();
});

it('resolves a youtube watch link to music + direct video link', function () {
    $vid = 'lwefPmsaSAQ';

    \Madcoda\Youtube\Facades\Youtube::shouldReceive('getVideoInfo')
        ->with($vid)
        ->andReturn((object) [
            'snippet' => (object) [
                'title' => 'Test Video',
                'description' => 'Test Description',
                'thumbnails' => (object) ['medium' => (object) ['url' => 'https://img/medium.jpg']],
            ],
        ]);

    $handler = new Youtubes;
    $result = $handler->resolve("https://www.youtube.com/watch?v={$vid}");

    expect($result)->toBeInstanceOf(ResourceResponse::class);

    // 主内容：音频音乐卡片
    expect($result->type)->toBe('music');
    expect($result->statistics['type'])->toBe('audio');

    // addition：视频 link 保留
    $video = $result->addition;
    expect($video->type)->toBe('link');
    expect($video->data['url'])->toBe("http://app.51chat.net/tmpshare/{$vid}");
    expect($video->statistics['type'])->toBe('video');

    // link 后不再附带编码与小程序引导文本
    expect($video->addition)->toBeNull();
});
