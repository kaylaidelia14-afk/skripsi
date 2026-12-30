<?php

/**
 * Generator data dummy Papiama Instagram Analytics.
 * Jalankan: php docs/05-data-dummy/generate.php
 * Hasil deterministik (seed tetap) sehingga data selalu sama.
 */

mt_srand(42);
$out = __DIR__;
$tz = new DateTimeZone('Asia/Jakarta');
$periodStart = new DateTimeImmutable('2026-09-07', $tz); // 90 hari
$periodEnd = new DateTimeImmutable('2026-12-05', $tz);
$rand = fn (float $min, float $max) => $min + mt_rand() / mt_getrandmax() * ($max - $min);
$json = fn (string $file, $data) => file_put_contents("$out/$file.json",
    json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");

$users = [
    ['id' => 1, 'name' => 'Admin Papiama', 'email' => 'admin@papiama.test', 'role' => 'admin'],
    ['id' => 2, 'name' => 'Tim Marketing', 'email' => 'marketing@papiama.test', 'role' => 'analis'],
];

$accounts = [[
    'id' => 1, 'ig_user_id' => '17841400000000001', 'username' => 'papiama', 'name' => 'Papiama Restaurant',
    'profile_picture_url' => 'https://picsum.photos/seed/papiama/200/200',
    'access_token' => 'DUMMY-TOKEN-JANGAN-DIPAKAI', 'token_expires_at' => '2027-01-20T00:00:00+07:00',
    'is_active' => true, 'last_synced_at' => '2026-12-06T02:00:05+07:00',
]];

// f = faktor minat kategori (membentuk pola yang bisa dianalisis)
$categories = [
    ['id' => 1, 'name' => 'Menu Baru', 'slug' => 'menu-baru', 'color' => '#E4572E', 'keywords' => ['menubaru', 'menu baru', 'new'], 'f' => 1.5],
    ['id' => 2, 'name' => 'Promo & Diskon', 'slug' => 'promo-diskon', 'color' => '#F3A712', 'keywords' => ['promo', 'diskon', 'hemat'], 'f' => 1.4],
    ['id' => 3, 'name' => 'Behind The Scene', 'slug' => 'behind-the-scene', 'color' => '#29335C', 'keywords' => ['behindthescene', 'dapur', 'chef'], 'f' => 1.0],
    ['id' => 4, 'name' => 'Resep & Tips', 'slug' => 'resep-tips', 'color' => '#669BBC', 'keywords' => ['resep', 'tips'], 'f' => 1.1],
    ['id' => 5, 'name' => 'Event', 'slug' => 'event', 'color' => '#A8C686', 'keywords' => ['event', 'livemusic', 'lomba'], 'f' => 0.8],
    ['id' => 6, 'name' => 'Testimoni', 'slug' => 'testimoni', 'color' => '#8E6C88', 'keywords' => ['testimoni', 'review'], 'f' => 0.65],
];
$hashtagBoost = ['pedas' => 1.3, 'viral' => 1.25, 'diskon' => 1.2, 'seafood' => 1.15, 'dessert' => 1.1];

$formatFactor = ['foto' => 0.8, 'carousel' => 1.0, 'reels' => 1.9];
$formatPool = ['foto', 'foto', 'carousel', 'carousel', 'reels', 'reels', 'reels'];
$apiType = ['foto' => ['IMAGE', 'FEED'], 'carousel' => ['CAROUSEL_ALBUM', 'FEED'], 'reels' => ['VIDEO', 'REELS']];

// [kategori, teks caption, hashtag]
$ideas = [
    [1, 'Ayam Geprek Level 5 🔥 Berani coba?', ['menubaru', 'pedas', 'ayam', 'viral']],
    [1, 'Nasi Goreng Cumi Hitam, gurihnya juara', ['menubaru', 'seafood', 'nasigoreng']],
    [1, 'Es Kopi Gula Aren khas Papiama ☕', ['menubaru', 'kopi', 'minuman']],
    [1, 'Udang Saus Padang yang bikin nagih', ['menubaru', 'seafood', 'pedas']],
    [1, 'Pisang Bakar Coklat Keju untuk penutup', ['menubaru', 'dessert']],
    [1, 'Nasi Liwet Komplit untuk makan bareng', ['menubaru', 'nasiliwet', 'keluarga']],
    [1, 'Mie Nyemek Pedas Manis', ['menubaru', 'pedas', 'mie']],
    [2, 'Diskon 20% setiap akhir pekan!', ['promo', 'diskon', 'akhirpekan']],
    [2, 'Paket Keluarga Hemat isi 4 orang', ['promo', 'keluarga', 'diskon']],
    [2, 'Beli 2 Gratis 1 semua minuman', ['promo', 'minuman', 'diskon']],
    [2, 'Promo sarapan cuma Rp25 ribu', ['promo', 'sarapan']],
    [2, 'Promo gajian: seafood platter hemat', ['promo', 'seafood', 'diskon']],
    [2, 'Happy hour 14.00–16.00 minuman 50%', ['promo', 'minuman', 'diskon']],
    [3, 'Sehari bersama Chef Papiama 👨‍🍳', ['behindthescene', 'chef']],
    [3, 'Proses membuat sambal bawang dari nol', ['behindthescene', 'dapur', 'pedas']],
    [3, 'Belanja bahan segar ke pasar pagi', ['behindthescene', 'seafood']],
    [3, 'Persiapan dapur sebelum buka', ['behindthescene', 'dapur']],
    [4, 'Resep sambal matah rumahan', ['resep', 'pedas']],
    [4, 'Tips memilih cumi yang masih segar', ['tips', 'seafood']],
    [4, 'Resep es teh leci segar', ['resep', 'minuman']],
    [4, 'Resep puding gula merah', ['resep', 'dessert']],
    [5, 'Live music setiap Sabtu malam 🎶', ['event', 'livemusic', 'akhirpekan']],
    [5, 'Lomba makan pedas, hadiah jutaan!', ['event', 'lomba', 'pedas', 'viral']],
    [5, 'Ulang tahun Papiama ke-5 🎉', ['event', 'keluarga']],
    [6, 'Kata pelanggan tentang Nasi Liwet kami', ['testimoni', 'nasiliwet']],
    [6, 'Review jujur dari food blogger', ['testimoni', 'review', 'viral']],
];
$hours = [8, 10, 11, 12, 12, 15, 17, 18, 18, 19, 19, 19, 20, 21];
$hourBoost = fn (int $h) => match (true) {
    $h >= 18 && $h <= 20 => 1.35, $h >= 11 && $h <= 12 => 1.15, $h <= 9 => 0.8, default => 1.0,
};

// ---- postingan: 2 putaran ide → ~45 postingan, tersebar di 90 hari ----
$order = [];
foreach ([0, 1] as $round) {
    foreach (array_keys($ideas) as $i) {
        if ($round === 1 && $i % 4 === 3) continue; // sebagian ide diposting ulang
        $order[] = $i;
    }
}
shuffle($order);

$hashtags = [];
$hashtagId = function (string $name) use (&$hashtags) {
    $hashtags[$name] ??= ['id' => count($hashtags) + 1, 'name' => $name];
    return $hashtags[$name]['id'];
};

$posts = [];
$metrics = [];
$dailyPostViews = []; // untuk insight akun
$daysSpan = 88;
foreach ($order as $n => $i) {
    [$catId, $text, $tags] = $ideas[$i];
    $pid = $n + 1;
    $format = $formatPool[mt_rand(0, count($formatPool) - 1)];
    $hour = $hours[mt_rand(0, count($hours) - 1)];
    $postedAt = $periodStart
        ->modify('+' . (int) round($n * $daysSpan / count($order)) . ' days')
        ->setTime($hour, [0, 15, 30, 45][mt_rand(0, 3)]);
    $allTags = [...$tags, 'papiama', 'kulinerjakarta'];
    $caption = $text . "\n\n" . implode(' ', array_map(fn ($t) => "#$t", $allTags));

    $tb = 1.0;
    foreach ($tags as $t) $tb *= $hashtagBoost[$t] ?? 1.0;
    $cat = $categories[$catId - 1];
    $weekend = in_array((int) $postedAt->format('N'), [6, 7]) ? 1.2 : 1.0;
    $base = 2600 * $cat['f'] * $formatFactor[$format] * $tb * $hourBoost($hour) * $weekend * $rand(0.75, 1.25);
    $reachRatio = $rand(0.55, 0.7);
    $erBase = 0.045 * $rand(0.8, 1.25) * ($cat['f'] > 1.3 ? 1.2 : 1.0) * ($tb > 1.2 ? 1.2 : 1.0)
        * ($format === 'carousel' ? 1.15 : 1.0);
    $saveBias = in_array($catId, [4]) ? 2.0 : 1.0;   // resep banyak disimpan
    $shareBias = in_array($catId, [2, 5]) ? 1.8 : 1.0; // promo & event banyak dibagikan

    $cum = ['views' => 0, 'reach' => 0, 'likes' => 0, 'comments' => 0, 'shares' => 0, 'saves' => 0];
    $day = $postedAt->setTime(0, 0);
    $age = 0;
    $watch = $format === 'reels' ? mt_rand(7000, 24000) : null;
    while ($day <= $periodEnd) {
        $wk = in_array((int) $day->format('N'), [6, 7]) ? 1.15 : 1.0;
        $v = (int) round($base * max(0.02, exp(-$age / 3)) * $wk * $rand(0.8, 1.2));
        $r = (int) round($v * $reachRatio);
        $inter = $r * $erBase * $rand(0.85, 1.15);
        $cum['views'] += $v;
        $cum['reach'] += $r;
        $cum['likes'] += (int) round($inter * 0.74);
        $cum['comments'] += (int) round($inter * 0.07);
        $cum['shares'] += (int) round($inter * 0.08 * $shareBias);
        $cum['saves'] += (int) round($inter * 0.11 * $saveBias);
        $metrics[] = ['id' => count($metrics) + 1, 'post_id' => $pid, 'date' => $day->format('Y-m-d')]
            + $cum + ['avg_watch_ms' => $watch];
        $dailyPostViews[$day->format('Y-m-d')] = ($dailyPostViews[$day->format('Y-m-d')] ?? 0) + $v;
        $day = $day->modify('+1 day');
        $age++;
    }

    $interTotal = $cum['likes'] + $cum['comments'] + $cum['shares'] + $cum['saves'];
    $posts[] = [
        'id' => $pid,
        'instagram_account_id' => 1,
        'category_id' => $catId,
        'ig_media_id' => (string) (18000000000000000 + $pid),
        'media_type' => $apiType[$format][0],
        'media_product_type' => $apiType[$format][1],
        'format' => $format,
        'caption' => $caption,
        'caption_length' => mb_strlen($caption),
        'permalink' => 'https://www.instagram.com/' . ($format === 'reels' ? 'reel' : 'p') . "/DUMMY{$pid}/",
        'thumbnail_url' => "https://picsum.photos/seed/papiama{$pid}/400/400",
        'posted_at' => $postedAt->format(DATE_ATOM),
        'category_locked' => false,
        'hashtag_ids' => array_map($hashtagId, $allTags),
        'views' => $cum['views'],
        'reach' => $cum['reach'],
        // Kolom DB engagement_rate menyimpan nilai ERR = ((likes + comments + shares + saves) / reach) * 100
        'engagement_rate' => $cum['reach'] > 0 ? round($interTotal / $cum['reach'] * 100, 2) : 0.0,
    ];
}

// ---- insight akun harian ----
$accountMetrics = [];
$followers = 11800;
for ($d = $periodStart, $k = 1; $d <= $periodEnd; $d = $d->modify('+1 day'), $k++) {
    $pv = $dailyPostViews[$d->format('Y-m-d')] ?? 0;
    $views = $pv + mt_rand(800, 1500); // + views profil/explore lain
    $new = (int) round(3 + $pv / 1500 * $rand(0.8, 1.2));
    $lost = mt_rand(1, 6);
    $followers += $new - $lost;
    $accountMetrics[] = [
        'id' => $k, 'instagram_account_id' => 1, 'date' => $d->format('Y-m-d'),
        'followers_count' => $followers, 'new_followers' => $new,
        'reach' => (int) round($views * $rand(0.55, 0.65)), 'views' => $views,
        'profile_views' => (int) round($views * $rand(0.02, 0.04)),
        'website_clicks' => (int) round($views * $rand(0.002, 0.006)),
    ];
}

// ---- rekomendasi contoh (fase 3 dihasilkan RecommendationEngine) ----
$hid = fn (array $names) => array_map(fn ($n) => $hashtags[$n]['id'], $names);
$recommendations = [
    ['id' => 1, 'instagram_account_id' => 1, 'category_id' => 1, 'format' => 'reels', 'title' => 'Reels menu baru bertema pedas',
     'reason' => 'Reels mendapat views jauh di atas foto & carousel; Menu Baru termasuk 2 kategori teratas; #pedas dan #viral menaikkan views; Minggu 18.00–21.00 slot dengan rata-rata views tertinggi.',
     'score' => 88.5, 'suggested_day' => 7, 'suggested_hour' => 18, 'status' => 'baru', 'hashtag_ids' => $hid(['menubaru', 'pedas', 'viral'])],
    ['id' => 2, 'instagram_account_id' => 1, 'category_id' => 2, 'format' => 'reels', 'title' => 'Reels promo paket keluarga akhir pekan',
     'reason' => 'Promo & Diskon termasuk 2 kategori teratas dan paling banyak dibagikan (share rate tinggi); #diskon efektif; Jumat 18.00 menjelang akhir pekan.',
     'score' => 83.1, 'suggested_day' => 5, 'suggested_hour' => 18, 'status' => 'baru', 'hashtag_ids' => $hid(['promo', 'diskon', 'keluarga'])],
    ['id' => 3, 'instagram_account_id' => 1, 'category_id' => 4, 'format' => 'carousel', 'title' => 'Carousel resep seafood langkah demi langkah',
     'reason' => 'Peluang: Resep & Tips jarang diposting tapi save rate tertinggi; carousel memiliki ERR (Engagement Rate by Reach) tertinggi; #seafood di atas rata-rata.',
     'score' => 74.6, 'suggested_day' => 7, 'suggested_hour' => 12, 'status' => 'diterima', 'hashtag_ids' => $hid(['resep', 'seafood'])],
];
foreach ($recommendations as &$r) {
    $r += ['reviewed_by' => $r['status'] === 'baru' ? null : 2, 'period_start' => '2026-09-07', 'period_end' => '2026-12-05'];
    $c = array_filter($posts, fn ($p) => $p['category_id'] === $r['category_id']);
    usort($c, fn ($a, $b) => $b['views'] <=> $a['views']);
    $r['post_ids'] = array_column(array_slice($c, 0, 3), 'id');
}
unset($r);

$syncLogs = [
    ['id' => 1, 'instagram_account_id' => 1, 'status' => 'gagal', 'posts_synced' => 0, 'metrics_synced' => 0,
     'message' => 'Rate limit (kode 4), dicoba ulang otomatis', 'started_at' => '2026-12-05T02:00:00+07:00', 'finished_at' => '2026-12-05T02:00:02+07:00'],
    ['id' => 2, 'instagram_account_id' => 1, 'status' => 'berhasil', 'posts_synced' => count($posts), 'metrics_synced' => count($metrics),
     'message' => null, 'started_at' => '2026-12-06T02:00:00+07:00', 'finished_at' => '2026-12-06T02:00:05+07:00'],
];

$json('users', $users);
$json('instagram_accounts', $accounts);
$json('account_metrics', $accountMetrics);
$json('categories', array_map(fn ($c) => array_diff_key($c, ['f' => 0]), $categories));
$json('hashtags', array_values($hashtags));
$json('posts', $posts);
$json('post_metrics', $metrics);
$json('recommendations', $recommendations);
$json('sync_logs', $syncLogs);

// ---- ringkasan untuk verifikasi pola ----
printf("posts: %d, post_metrics: %d, account_metrics: %d, hashtags: %d, followers: %d -> %d\n",
    count($posts), count($metrics), count($accountMetrics), count($hashtags), $accountMetrics[0]['followers_count'], $followers);
$group = function (string $label, callable $key) use ($posts) {
    $g = [];
    foreach ($posts as $p) $g[$key($p)][] = $p;
    echo "\n$label\n";
    uasort($g, fn ($a, $b) => array_sum(array_column($b, 'views')) / count($b) <=> array_sum(array_column($a, 'views')) / count($a));
    foreach ($g as $k => $ps) {
        printf("  %-18s n=%2d rata2 views=%6d  ERR=%.2f%%\n", $k, count($ps),
            array_sum(array_column($ps, 'views')) / count($ps), array_sum(array_column($ps, 'engagement_rate')) / count($ps));
    }
};
$group('Per format', fn ($p) => $p['format']);
$group('Per kategori', fn ($p) => $categories[$p['category_id'] - 1]['name']);
