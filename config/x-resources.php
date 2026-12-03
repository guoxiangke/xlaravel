<?php

return [
    'r2_share_audio' => env('R2_SHARE_AUDIO', 'https://r2.savefamily.net'),
    'r2_share_video' => env('R2_SHARE_VIDEO', 'https://r2.savefamily.net'),
    'youtube_share_video' => env('YOUTUBE_SHARE_VIDEO', 'http://app.51chat.net'),
    'resource_all_json_domain' => env('RESOURCE_ALL_JSON_DOMAIN', 'https://febc.blob.core.windows.net/jso/'),

    // Additional R2 domains
    'r2_pub_domain' => env('R2_PUB_DOMAIN', 'https://pub-3813a5d14cba4eaeb297a0dba302143c.r2.dev'),
    'r2_tingdao_domain' => env('R2_TINGDAO_DOMAIN', 'https://pub-6de883f3fd4a43c28675e9be668042c2.r2.dev'),

    // 图片域名
    'images_domain' => env('IMAGES_DOMAIN', 'https://images.simai.life'),

    // 封面缩略图代理：统一转 JPEG 并限制宽度，留空则直接使用原图地址
    'thumbnail_proxy' => env('THUMBNAIL_PROXY', 'https://wsrv.nl'),
    'thumbnail_width' => env('THUMBNAIL_WIDTH', 400),

    // External API domains
    'jtoday_domain' => env('JTODAY_DOMAIN', 'http://www.jtoday.org'),
    'odb_domain' => env('ODB_DOMAIN', 'https://dzxuyknqkmi1e.cloudfront.net'),

    // 视频观看引导文案（复制编码到小程序）
    'youtube_video_guide_text' => env('YOUTUBE_VIDEO_GUIDE_TEXT', '视频链接暂时仅限苹果手机下载 永不止息 APP使用，安卓手机请复制 播放码到 #小程序://真爱聆听/wpx2WE1YFqWsyOt 播放'),
    'video_guide_text' => env('VIDEO_GUIDE_TEXT', '👆观看视频？请复制上面👆的编码到 #小程序://真爱聆听/wpx2WE1YFqWsyOt 中粘贴后点ok'),
];
