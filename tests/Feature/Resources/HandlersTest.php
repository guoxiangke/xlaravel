<?php

use App\Resources\ResourceResponse;
use App\Resources\Resources;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

it('can resolve keywords from all handlers', function (string $keyword, string $expectedType) {
    // Set required config for tests
    Config::set('services.youtube.api_key', 'test-key');

    // Mock external HTTP requests
    Http::fake([
        'bibleproject.com/*' => Http::response('<html><body><div class="intl-downloads-item-title">Test</div><a href="test.mp4"></a></body></html>'),
        'febc.blob.core.windows.net/*' => Http::response([['path' => 'test.mp3', 'time' => '260220', 'title' => 'Test']]),
        'docs.google.com/*' => Http::response('<tr><td>'.now()->format('n-j-Y').'</td><td>c</td><td>Desc</td><td>Text</td></tr>'),
        'www.tpehoc.org.tw/*' => Http::response('<html><body><h3 class="post-content-outer"><a href="link">Title</a></h3><div class="post-content">Description</div><source src="test.mp3"></body></html>'),
        'www.zanmei.ai/*' => Http::response('<div class="songs"><table><tr><td class="name"><a href="/song/123.html">Title</a></td><td class="length"><span style="width:50%;">&nbsp;</span></td></tr></table></div>'),
        'x.lydt.work/*' => Http::response(['data' => [['link' => 'test.mp3', 'alias' => 'fa260220', 'program' => ['name' => 'Test'], 'description' => 'Desc']]]),
        'pub-3813a5d14cba4eaeb297a0dba302143c.r2.dev/youtube_channels/*' => Http::response(['id' => 'vid', 'title' => 'Title', 'thumbnails' => [['url' => 'img-low'], ['url' => 'img']]]),
        'pub-3813a5d14cba4eaeb297a0dba302143c.r2.dev/hland/*' => Http::response(array_fill(0, 100, ['title' => 'Title', 'url' => 'http://example.com/blog/123'])),
        'pub-6de883f3fd4a43c28675e9be668042c2.r2.dev/*' => Http::response(['list' => [['title' => 'Test', 'video_url' => 'test.mp3']], 'details' => [['author' => 'Author', 'img_url' => 'img', 'title' => 'Title']]]),
    ]);

    // Manually register Youtube binding for Ren handler if needed, but since it's a helper call it should be fine if mocked or configured.
    // However, Ren.php uses YouTubeHelper which uses Madcoda\Youtube facade.
    // For unit testing we might need to mock the Helper or the Facade.
    // But Ren.php has a check: if (! config('services.youtube.api_key')) { return text; }
    // By setting the config above, it should proceed to call the Helper.
    // Let's mock the Helper or just allow it if we set the key.

    // Actually, YouTubeHelper::getAllItemsByPlaylistId will call the Youtube facade.
    // We should mock the facade result.
    \Madcoda\Youtube\Facades\Youtube::shouldReceive('getPlaylistItemsByPlaylistIdAdvanced')
        ->andReturn(['results' => [(object) ['snippet' => (object) ['title' => 'Title', 'resourceId' => (object) ['videoId' => 'vid'], 'description' => 'Desc']]], 'info' => []]);

    $resources = new Resources;
    $result = $resources->resolve($keyword);

    if ($keyword === '7830') {
        expect($result)->toBeArray();
    } else {
        expect($result)->toBeInstanceOf(ResourceResponse::class);
        expect($result->type)->toBe($expectedType);
    }
})->with([
    ['783', 'link'],
    ['7830', 'array'],
    ['701', 'music'],
    ['702', 'music'],
    ['703', 'music'],
    ['704', 'music'],
    ['705', 'music'],
    ['706', 'music'],
    ['707', 'music'],
    ['708', 'music'],
    ['709', 'music'],
    ['710', 'music'],
    ['711', 'music'],
    ['712', 'music'],
    ['713', 'music'],
    ['714', 'music'],
    // LyAudio Programs
    ['600', 'text'], // Test the list generation
    ['601', 'music'],
    ['602', 'music'],
    ['603', 'music'],
    ['604', 'music'],
    ['605', 'music'],
    ['606', 'music'],
    ['607', 'music'],
    ['608', 'music'],
    ['610', 'music'],
    ['611', 'music'],
    ['612', 'music'],
    ['613', 'music'],
    ['614', 'music'],
    ['616', 'music'],
    ['617', 'music'],
    ['618', 'music'],
    ['619', 'music'],
    ['620', 'music'],
    ['657', 'music'],
    ['659', 'music'],
    ['660', 'music'],
    ['664', 'music'],
    ['668', 'music'],
    ['674', 'music'],
    ['675', 'music'],
    ['678', 'music'],
    ['695', 'music'],
    ['698', 'music'],
    ['639', 'music'],
    ['646', 'music'],
    ['624', 'music'],
    ['630', 'music'],
    ['640', 'music'],
    ['628', 'music'],
    ['652', 'music'],
    ['672', 'music'],
    ['609', 'music'],
    ['626', 'music'],
    ['621', 'music'],
    ['622', 'music'],
    ['676', 'music'],
    ['654', 'music'],
    ['681', 'music'],
    ['629', 'music'],
    ['615', 'music'],
    ['625', 'music'],
    ['648', 'music'],
    ['641', 'music'],
    ['642', 'music'],
    ['643', 'music'],
    ['644', 'music'],
    ['645', 'music'],
    ['671', 'music'],
    ['650', 'music'],
    ['651', 'music'],
    ['649', 'music'],
    ['637', 'music'],
    ['653', 'music'],
    // Ren Programs
    ['817', 'link'],
    ['818', 'link'],
    ['819', 'link'],
    ['820', 'link'],
    ['821', 'link'],
    ['823', 'link'],
    ['824', 'link'],
    ['830', 'link'],
    ['831', 'link'],
    ['832', 'music'],
    // Tpehoc Programs
    ['798', 'music'],
    ['797', 'music'],
    ['795', 'music'],
    ['794', 'music'],
    ['793', 'music'],
    ['792', 'music'],
    ['785', 'music'],
    ['781', 'music'],
    ['789', 'text'],
    ['hl46436', 'music'],
    ['791', 'link'], // Beta Handler - migrated from MBC
    ['odb', 'music'],
    ['900', 'music'],
    ['801', 'music'],
    ['t001', 'music'],
    ['799', 'music'],
    ['赞美恩典', 'music'],
]);

describe('LyAudio 654 与神同行 replay', function () {
    it('returns the latest episode from API before the replay start date', function () {
        Http::fake([
            'x.lydt.work/*' => Http::response(['data' => [[
                'link' => 'https://x.lydt.work/storage/ly/audio/2026/it/it260410.mp3',
                'alias' => 'it260410',
                'program' => ['name' => '与神同行'],
                'description' => 'latest desc',
            ]]]),
        ]);

        $this->travelTo(\Carbon\Carbon::parse('2026-04-12'));

        $handler = new \App\Resources\Handlers\LyAudio;
        $result = $handler->resolve('654');

        expect($result)->toBeInstanceOf(ResourceResponse::class);
        expect($result->type)->toBe('music');
        expect($result->data['url'])->toContain('it260410.mp3');
    });

    it('maps replay dates to the original 2022-08-24 series', function (string $today, string $expectedAlias, string $expectedYear) {
        $this->travelTo(\Carbon\Carbon::parse($today));

        $handler = new \App\Resources\Handlers\LyAudio;
        $result = $handler->resolve('654');

        expect($result)->toBeInstanceOf(ResourceResponse::class);
        expect($result->type)->toBe('music');
        expect($result->data['url'])->toBe(
            "https://d3ml8yyp1h3hy5.cloudfront.net/ly/audio/{$expectedYear}/it/{$expectedAlias}.mp3"
        );
    })->with([
        ['2026-04-13', 'it220824', '2022'], // Mon → Wed 2022-08-24
        ['2026-04-14', 'it220825', '2022'], // Tue → Thu 2022-08-25
        ['2026-04-15', 'it220826', '2022'], // Wed → Fri 2022-08-26
        ['2026-04-16', 'it220829', '2022'], // Thu → Mon 2022-08-29
        ['2026-04-17', 'it220830', '2022'], // Fri → Tue 2022-08-30
        ['2026-04-18', 'it220830', '2022'], // Sat → 回退到周五 → Tue 2022-08-30
        ['2026-04-19', 'it220830', '2022'], // Sun → 回退到周五 → Tue 2022-08-30
        ['2026-04-20', 'it220831', '2022'], // Mon → Wed 2022-08-31
    ]);
});

describe('LyAudio 637 旷野吗哪（客家语）2027 replay', function () {
    it('maps 2027 dates to the same date in 2026', function (string $today, string $expectedAlias) {
        $this->travelTo(\Carbon\Carbon::parse($today, 'Asia/Shanghai'));

        $result = (new \App\Resources\Handlers\LyAudio)->resolve('637');

        expect($result)->toBeInstanceOf(ResourceResponse::class);
        expect($result->type)->toBe('music');
        expect($result->data['url'])->toBe(
            "https://d3ml8yyp1h3hy5.cloudfront.net/ly/audio/2026/hmw/{$expectedAlias}.mp3"
        );
    })->with([
        ['2027-01-01 08:00', 'hmw260101'], // Fri → Thu 2026-01-01
        ['2027-01-02 08:00', 'hmw260102'], // Sat → Fri 2026-01-02
        ['2027-01-03 08:00', 'hmw260102'], // Sun → 2026-01-03 周六 → 回退周五
        ['2027-01-04 08:00', 'hmw260102'], // Mon → 2026-01-04 周日 → 回退周五
        ['2027-01-05 08:00', 'hmw260105'], // Tue → Mon 2026-01-05
        ['2027-12-31 08:00', 'hmw261231'], // Fri → Thu 2026-12-31
    ]);

    it('falls back to the API outside 2027', function () {
        Http::fake([
            'x.lydt.work/*' => Http::response(['data' => [[
                'link' => 'https://x.lydt.work/storage/ly/audio/2026/hmw/hmw261231.mp3',
                'alias' => 'hmw261231',
                'program' => ['name' => '旷野吗哪（客家语）'],
                'description' => 'latest desc',
            ]]]),
        ]);

        $this->travelTo(\Carbon\Carbon::parse('2026-12-31 08:00', 'Asia/Shanghai'));

        $result = (new \App\Resources\Handlers\LyAudio)->resolve('637');

        expect($result->data['url'])->toContain('hmw261231.mp3');
    });
});

describe('Zan 赞美诗网', function () {
    it('picks the song with the highest popularity width', function () {
        $row = fn (int $id, string $title, string $width) => '<tr><td class="name"><div>'
            ."<a href=\"/song/{$id}.html\"><em>{$title}</em></a> - <a href=\"/album/1.html\">《专辑{$id}》</a> - <a href=\"/artist/a.html\">歌手{$id}</a>"
            ."</div></td><td class=\"length\" title='总人气'><span style=\"width:{$width}%;\">&nbsp;</span></td></tr>";

        Http::fake([
            'www.zanmei.ai/*' => Http::response('<div class="songs mt5"><table>'
                .$row(111, '奇异恩典A', '22.2')
                .$row(222, '奇异恩典B', '79.31')
                .$row(333, '奇异恩典C', '45.18')
                .'</table></div>'),
        ]);

        $result = (new \App\Resources\Handlers\Zan)->resolve('赞美奇异恩典测试');

        expect($result->type)->toBe('music');
        expect($result->data['url'])->toBe(config('services.zanmei.play_url').'/222.mp3');
        expect($result->data['title'])->toBe('奇异恩典B');
        expect($result->data['description'])->toBe('《专辑222》 歌手222');
    });

    it('2026-12 改版后的页面：取第一首', function () {
        $row = fn (int $id, string $title) => "<article class=\"sf-row\" data-id=\"h{$id}\"><div><div class=\"sf-title-line\">"
            ."<a class=\"sf-title\" href=\"/song/{$id}.html\" title=\"{$title}\">主是<em>活石</em></a></div>"
            ."<div class=\"sf-meta\"><a href=\"/artist/a.html\">歌手{$id}</a></div></div>"
            ."<a class=\"sf-album\" title=\"专辑{$id}\" href=\"/album/1.html\">专辑{$id}</a></article>";

        Http::fake([
            'www.zanmei.ai/*' => Http::response('<div class="sf-list">'.$row(14159, '主乃活石').$row(40977, '第62首 主是活石').'</div>'),
        ]);

        $result = (new \App\Resources\Handlers\Zan)->resolve('赞美诗歌活石测试');

        expect($result->type)->toBe('music');
        expect($result->data['url'])->toBe(config('services.zanmei.play_url').'/14159.mp3');
        expect($result->data['title'])->toBe('主乃活石');
        expect($result->data['description'])->toBe('《专辑14159》 歌手14159');
    });

    it('returns the not found message when there are no results', function () {
        Http::fake([
            'www.zanmei.ai/*' => Http::response('<div class="empty">找不到相关内容</div>'),
        ]);

        $result = (new \App\Resources\Handlers\Zan)->resolve('赞美不存在的歌测试');

        expect($result->type)->toBe('text');
        expect($result->data['content'])->toBe('找不到相关内容');
    });
});
