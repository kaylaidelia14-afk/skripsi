<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Sumber data UI fase 2: membaca data dummy Instagram dari docs/05-data-dummy.
 * Perubahan (akun, kategori, pengguna, status rekomendasi) disimpan di session.
 * Rumus mengikuti docs/03-teknis/algoritma-analisis.md.
 */
class DummyAnalyticsService
{
    public const ANCHOR_DATE = '2026-12-05';

    public const FORMATS = [
        'reels' => ['label' => 'Reels', 'color' => '#E4572E'],
        'carousel' => ['label' => 'Carousel', 'color' => '#F3A712'],
        'foto' => ['label' => 'Foto', 'color' => '#669BBC'],
    ];

    /** Hashtag merek yang ada di (hampir) semua postingan — tidak informatif untuk analisis. */
    public const BRAND_HASHTAGS = ['papiama', 'kulinerjakarta'];

    /** @var array<string, array> */
    private static array $rawCache = [];

    private static ?Collection $dailyMetricsCache = null;

    public function anchorDate(): Carbon
    {
        return Carbon::parse(self::ANCHOR_DATE, 'Asia/Jakarta')->endOfDay();
    }

    // ------------------------------------------------------------------
    // Data master (sebagian bisa diubah lewat UI → disimpan di session)
    // ------------------------------------------------------------------

    public function getUsers(): Collection
    {
        return $this->sessionBacked('papiama_demo_users', fn () => collect($this->loadJson('users.json'))
            ->map(fn (array $u) => array_merge($u, [
                'is_active' => true,
                'last_login_at' => $u['role'] === 'admin' ? '2026-12-06T08:15:00+07:00' : '2026-12-05T19:40:00+07:00',
            ])));
    }

    public function saveUsers(Collection $users): void
    {
        session(['papiama_demo_users' => $users->values()->all()]);
    }

    public function getAccounts(): Collection
    {
        $accounts = $this->sessionBacked('papiama_demo_accounts', fn () => collect($this->loadJson('instagram_accounts.json'))
            ->map(function (array $a) {
                $token = $a['access_token'] ?? '';
                unset($a['access_token']);

                return array_merge($a, ['token_masked' => '••••'.substr($token, -4)]);
            }));

        $latestMetrics = $this->getAccountMetrics()->groupBy('instagram_account_id')->map->last();

        return $accounts->map(function (array $a) use ($latestMetrics) {
            $expires = $a['token_expires_at'] ? Carbon::parse($a['token_expires_at']) : null;
            $a['token_days_left'] = $expires ? (int) floor($this->anchorDate()->startOfDay()->diffInDays($expires, false)) : null;
            $a['followers_count'] = $latestMetrics->get($a['id'])['followers_count'] ?? null;

            return $a;
        });
    }

    public function saveAccounts(Collection $accounts): void
    {
        $fields = ['id', 'ig_user_id', 'username', 'name', 'profile_picture_url', 'token_masked', 'token_expires_at', 'is_active', 'last_synced_at'];
        session(['papiama_demo_accounts' => $accounts->map(fn (array $a) => array_intersect_key($a, array_flip($fields)))->values()->all()]);
    }

    public function getAccountMetrics(): Collection
    {
        return collect($this->loadJson('account_metrics.json'));
    }

    public function getCategories(): Collection
    {
        return $this->sessionBacked('papiama_demo_categories', fn () => collect($this->loadJson('categories.json')));
    }

    public function saveCategories(Collection $categories): void
    {
        session(['papiama_demo_categories' => $categories->values()->all()]);
    }

    public function getHashtags(): Collection
    {
        return collect($this->loadJson('hashtags.json'));
    }

    public function getSyncLogs(): Collection
    {
        return $this->sessionBacked('papiama_demo_sync_logs', fn () => collect($this->loadJson('sync_logs.json')))
            ->sortByDesc('started_at')->values();
    }

    public function saveSyncLogs(Collection $logs): void
    {
        session(['papiama_demo_sync_logs' => $logs->values()->all()]);
    }

    // ------------------------------------------------------------------
    // Kategori: klasifikasi otomatis dari hashtag/kata kunci caption
    // ------------------------------------------------------------------

    /** Kategori dengan kecocokan kata kunci terbanyak, atau null jika tidak ada yang cocok. */
    public function classifyCaption(string $caption, ?Collection $categories = null): ?int
    {
        $text = mb_strtolower($caption);
        preg_match_all('/#([\p{L}\p{N}_]+)/u', $text, $m);
        $hashtags = $m[1];

        $best = null;
        $bestScore = 0;
        foreach ($categories ?? $this->getCategories() as $cat) {
            $score = 0;
            foreach ($cat['keywords'] ?? [] as $kw) {
                $kw = mb_strtolower(trim($kw));
                if ($kw === '') {
                    continue;
                }
                if (in_array($kw, $hashtags, true)) {
                    $score += 2;
                } elseif (str_contains($text, $kw)) {
                    $score += 1;
                }
            }
            if ($score > $bestScore) {
                $best = $cat['id'];
                $bestScore = $score;
            }
        }

        return $best;
    }

    /** Ubah kategori postingan secara manual → dikunci agar tidak ditimpa klasifikasi otomatis. */
    public function setPostCategory(int $postId, ?int $categoryId): void
    {
        $overrides = session('papiama_demo_post_categories', []);
        $overrides[$postId] = $categoryId;
        session(['papiama_demo_post_categories' => $overrides]);
    }

    // ------------------------------------------------------------------
    // Rekomendasi
    // ------------------------------------------------------------------

    public function getRecommendations(): Collection
    {
        $recs = $this->sessionBacked('papiama_demo_recommendations', fn () => collect($this->loadJson('recommendations.json'))
            ->map(function (array $r) {
                $r['reviewed_by_name'] = $r['status'] !== 'baru' ? 'Tim Marketing' : null;
                $r['reviewed_at'] = $r['status'] !== 'baru' ? '2026-12-06T09:30:00+07:00' : null;

                return $r;
            }));

        $categories = $this->getCategories()->keyBy('id');
        $accounts = $this->getAccounts()->keyBy('id');
        $hashtags = $this->getHashtags()->keyBy('id');
        $posts = $this->getEnrichedPosts()->keyBy('id');

        return $recs->map(function (array $r) use ($categories, $accounts, $hashtags, $posts) {
            $r['category'] = $categories->get($r['category_id']);
            $r['account'] = $accounts->get($r['instagram_account_id']);
            $r['format_label'] = self::FORMATS[$r['format']]['label'] ?? ucfirst($r['format']);
            $r['hashtags'] = collect($r['hashtag_ids'] ?? [])->map(fn ($id) => $hashtags->get($id))->filter()->values()->all();
            $r['reference_posts'] = collect($r['post_ids'] ?? [])->map(fn ($id) => $posts->get($id))->filter()->values()->all();

            return $r;
        })->sortByDesc('score')->values();
    }

    public function updateRecommendationStatus(int $id, string $status, string $reviewerName): void
    {
        $this->getRecommendations();
        $items = collect(session('papiama_demo_recommendations'))->map(function (array $r) use ($id, $status, $reviewerName) {
            if ((int) $r['id'] === $id) {
                $r['status'] = $status;
                $r['reviewed_by_name'] = $reviewerName;
                $r['reviewed_at'] = now('Asia/Jakarta')->toIso8601String();
            }

            return $r;
        })->values()->all();

        session(['papiama_demo_recommendations' => $items]);
    }

    // ------------------------------------------------------------------
    // Postingan & insight
    // ------------------------------------------------------------------

    /**
     * Snapshot insight Instagram bersifat kumulatif. Fungsi ini menambahkan angka harian
     * (selisih dengan snapshot sebelumnya) dengan prefiks "d_".
     */
    public function getDailyPostMetrics(): Collection
    {
        if (self::$dailyMetricsCache) {
            return self::$dailyMetricsCache;
        }

        $fields = ['views', 'reach', 'likes', 'comments', 'shares', 'saves'];

        return self::$dailyMetricsCache = collect($this->loadJson('post_metrics.json'))
            ->groupBy('post_id')
            ->flatMap(function (Collection $rows) use ($fields) {
                $prev = array_fill_keys($fields, 0);

                return $rows->sortBy('date')->values()->map(function (array $m, int $i) use (&$prev, $fields) {
                    foreach ($fields as $f) {
                        $m['d_'.$f] = $m[$f] - $prev[$f];
                        $prev[$f] = $m[$f];
                    }
                    $m['day_index'] = $i;

                    return $m;
                });
            })
            ->values();
    }

    /**
     * Semua postingan + metrik lifetime, metrik 7 hari pertama, metrik dalam periode,
     * dan skor popularitas 0–100 (algoritma-analisis.md §2).
     */
    public function getEnrichedPosts(int $days = 90): Collection
    {
        $end = $this->anchorDate();
        $start = $end->copy()->subDays($days - 1)->startOfDay()->toDateString();
        $endDate = $end->toDateString();

        $categories = $this->getCategories()->keyBy('id');
        $hashtags = $this->getHashtags()->keyBy('id');
        $overrides = session('papiama_demo_post_categories', []);
        $metricsByPost = $this->getDailyPostMetrics()->groupBy('post_id');

        $items = collect($this->loadJson('posts.json'))->map(function (array $p) use ($categories, $hashtags, $overrides, $metricsByPost, $start, $endDate, $end) {
            if (array_key_exists($p['id'], $overrides)) {
                $p['category_id'] = $overrides[$p['id']];
                $p['category_locked'] = true;
            }

            $rows = $metricsByPost->get($p['id'], collect())->sortBy('date')->values();
            $last = $rows->last() ?? [];
            $day7 = $rows->firstWhere('day_index', 6) ?? $last;
            $period = $rows->filter(fn (array $m) => $m['date'] >= $start && $m['date'] <= $endDate);

            $interactions = fn (array $m, string $pre = '') => ($m[$pre.'likes'] ?? 0) + ($m[$pre.'comments'] ?? 0) + ($m[$pre.'shares'] ?? 0) + ($m[$pre.'saves'] ?? 0);
            $reach = $last['reach'] ?? 0;
            $periodReach = (int) $period->sum('d_reach');
            $periodInteractions = (int) $period->sum(fn (array $m) => $interactions($m, 'd_'));
            $postedAt = Carbon::parse($p['posted_at']);

            return array_merge($p, [
                'title' => trim(strtok($p['caption'] ?? '', "\n")) ?: 'Tanpa caption',
                'format_label' => self::FORMATS[$p['format']]['label'] ?? ucfirst($p['format']),
                'category' => $p['category_id'] ? $categories->get($p['category_id']) : null,
                'hashtags' => collect($p['hashtag_ids'] ?? [])->map(fn ($id) => $hashtags->get($id))->filter()->values()->all(),
                'likes' => $last['likes'] ?? 0,
                'comments' => $last['comments'] ?? 0,
                'shares' => $last['shares'] ?? 0,
                'saves' => $last['saves'] ?? 0,
                'interactions' => $interactions($last),
                'er' => $reach > 0 ? round($interactions($last) / $reach * 100, 2) : 0.0,
                'save_rate' => $reach > 0 ? round(($last['saves'] ?? 0) / $reach * 100, 2) : 0.0,
                'share_rate' => $reach > 0 ? round(($last['shares'] ?? 0) / $reach * 100, 2) : 0.0,
                'views_7d' => $day7['views'] ?? 0,
                'reach_7d' => $day7['reach'] ?? 0,
                'avg_watch_seconds' => isset($last['avg_watch_ms']) ? round($last['avg_watch_ms'] / 1000) : null,
                'age_days' => (int) $postedAt->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()),
                'is_new' => $rows->count() < 7,
                'posted_in_period' => $postedAt->toDateString() >= $start,
                'period_views' => (int) $period->sum('d_views'),
                'period_reach' => $periodReach,
                'period_interactions' => $periodInteractions,
                'period_er' => $periodReach > 0 ? round($periodInteractions / $periodReach * 100, 2) : 0.0,
            ]);
        });

        // Skor popularitas: 35% views 7 hari + 30% ER + 15% reach 7 hari + 20% (save+share rate)
        $range = fn (string $key) => [$items->min($key), $items->max($key)];
        [$minV, $maxV] = $range('views_7d');
        [$minE, $maxE] = $range('er');
        [$minR, $maxR] = $range('reach_7d');
        $ssRates = $items->map(fn ($p) => $p['save_rate'] + $p['share_rate']);
        [$minS, $maxS] = [$ssRates->min(), $ssRates->max()];

        return $items->map(function (array $p) use ($minV, $maxV, $minE, $maxE, $minR, $maxR, $minS, $maxS) {
            $p['score'] = round(100 * (
                0.35 * $this->minMax($p['views_7d'], $minV, $maxV)
                + 0.30 * $this->minMax($p['er'], $minE, $maxE)
                + 0.15 * $this->minMax($p['reach_7d'], $minR, $maxR)
                + 0.20 * $this->minMax($p['save_rate'] + $p['share_rate'], $minS, $maxS)
            ), 1);

            return $p;
        })->values();
    }

    public function getPostDetail(int $id): ?array
    {
        $all = $this->getEnrichedPosts()->sortByDesc('score')->values();
        $rank = $all->search(fn (array $p) => (int) $p['id'] === $id);

        if ($rank === false) {
            return null;
        }

        return [
            'post' => $all->get($rank),
            'rank' => $rank + 1,
            'total_ranked' => $all->count(),
            'metrics' => $this->getDailyPostMetrics()->where('post_id', $id)->sortBy('date')->values(),
        ];
    }

    // ------------------------------------------------------------------
    // Dashboard
    // ------------------------------------------------------------------

    public function getDashboardSummary(int $days = 30): array
    {
        $end = $this->anchorDate();
        $cur = [$end->copy()->subDays($days - 1)->toDateString(), $end->toDateString()];
        $prev = [$end->copy()->subDays($days * 2 - 1)->toDateString(), $end->copy()->subDays($days)->toDateString()];
        $inRange = fn (array $range) => fn (array $m) => $m['date'] >= $range[0] && $m['date'] <= $range[1];

        $acc = $this->getAccountMetrics();
        $accCur = $acc->filter($inRange($cur));
        $accPrev = $acc->filter($inRange($prev));

        $pct = fn (float $a, float $b) => $b > 0 ? round(($a - $b) / $b * 100, 1) : 0.0;

        $daily = $this->getDailyPostMetrics();
        $er = function (Collection $rows) {
            $reach = $rows->sum('d_reach');
            $int = $rows->sum(fn ($m) => $m['d_likes'] + $m['d_comments'] + $m['d_shares'] + $m['d_saves']);

            return $reach > 0 ? round($int / $reach * 100, 1) : 0.0;
        };
        $curEr = $er($daily->filter($inRange($cur)));
        $prevEr = $er($daily->filter($inRange($prev)));

        $posts = collect($this->loadJson('posts.json'));
        $postsIn = fn (array $range) => $posts->filter(fn ($p) => substr($p['posted_at'], 0, 10) >= $range[0] && substr($p['posted_at'], 0, 10) <= $range[1])->count();

        $followersEnd = $accCur->last()['followers_count'] ?? 0;
        $followersStart = $accPrev->last()['followers_count'] ?? ($accCur->first()['followers_count'] ?? 0);

        $recs = $this->getRecommendations();

        return [
            'views' => (int) $accCur->sum('views'),
            'views_delta_pct' => $pct($accCur->sum('views'), $accPrev->sum('views')),
            'reach' => (int) $accCur->sum('reach'),
            'reach_delta_pct' => $pct($accCur->sum('reach'), $accPrev->sum('reach')),
            'engagement_rate' => $curEr,
            'er_delta' => round($curEr - $prevEr, 1),
            'followers' => $followersEnd,
            'followers_delta' => $followersEnd - $followersStart,
            'posts_count' => $postsIn($cur),
            'posts_delta' => $postsIn($cur) - $postsIn($prev),
            'new_recommendations' => $recs->where('status', 'baru')->count(),
            'total_recommendations' => $recs->count(),
            'period_start' => $cur[0],
            'period_end' => $cur[1],
        ];
    }

    /** Tren harian dari insight akun: views, reach, followers. */
    public function getDailyTrend(int $days = 30): array
    {
        $end = $this->anchorDate();
        $start = $end->copy()->subDays($days - 1)->toDateString();

        $rows = $this->getAccountMetrics()
            ->filter(fn (array $m) => $m['date'] >= $start && $m['date'] <= $end->toDateString())
            ->sortBy('date')->values();

        return [
            'labels' => $rows->map(fn ($m) => Carbon::parse($m['date'])->format('j M'))->all(),
            'views' => $rows->pluck('views')->all(),
            'reach' => $rows->pluck('reach')->all(),
            'followers' => $rows->pluck('followers_count')->all(),
            'new_followers' => $rows->pluck('new_followers')->all(),
        ];
    }

    public function getViewsByCategory(int $days = 30): Collection
    {
        $posts = $this->getEnrichedPosts($days)->where('period_views', '>', 0);
        $total = max(1, $posts->sum('period_views'));

        $rows = $this->getCategories()->map(fn (array $cat) => $this->shareRow(
            $cat['id'], $cat['name'], $cat['color'], $posts->where('category_id', $cat['id']), $total
        ));

        $uncategorized = $posts->whereNull('category_id');
        if ($uncategorized->isNotEmpty()) {
            $rows->push($this->shareRow(null, 'Belum dikategorikan', '#A8A29E', $uncategorized, $total));
        }

        return $rows->sortByDesc('views')->values();
    }

    public function getViewsByFormat(int $days = 30): Collection
    {
        $posts = $this->getEnrichedPosts($days)->where('period_views', '>', 0);
        $total = max(1, $posts->sum('period_views'));

        return collect(self::FORMATS)
            ->map(fn (array $meta, string $key) => $this->shareRow($key, $meta['label'], $meta['color'], $posts->where('format', $key), $total))
            ->sortByDesc('views')->values();
    }

    public function getTopPosts(int $days = 30, int $limit = 5): Collection
    {
        return $this->getEnrichedPosts($days)
            ->where('period_views', '>', 0)
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }

    // ------------------------------------------------------------------
    // Analisis kelompok
    // ------------------------------------------------------------------

    /**
     * Membandingkan kelompok postingan yang diposting dalam periode, memakai views 7 hari
     * pertama agar postingan lama & baru adil (algoritma-analisis.md §3).
     */
    public function getGroupAnalysis(string $dimension, int $days = 90): array
    {
        $posts = $this->getEnrichedPosts($days)->where('posted_in_period', true)->values();
        $overallAvg = max(1, $posts->count() > 0 ? $posts->avg('views_7d') : 1);

        $rows = match ($dimension) {
            'category' => $this->getCategories()
                ->map(fn ($cat) => $this->summarizeGroup($cat['name'], $cat['color'], $posts->where('category_id', $cat['id']), $overallAvg))
                ->when($posts->whereNull('category_id')->isNotEmpty(), fn ($c) => $c->push(
                    $this->summarizeGroup('Belum dikategorikan', '#A8A29E', $posts->whereNull('category_id'), $overallAvg)
                )),
            'format' => collect(self::FORMATS)
                ->map(fn ($meta, $key) => $this->summarizeGroup($meta['label'], $meta['color'], $posts->where('format', $key), $overallAvg)),
            'hashtag' => $this->getHashtags()
                ->reject(fn ($h) => in_array($h['name'], self::BRAND_HASHTAGS, true))
                ->map(fn ($h) => $this->summarizeGroup('#'.$h['name'], '#E4572E',
                    $posts->filter(fn ($p) => in_array($h['id'], $p['hashtag_ids'] ?? [], true)), $overallAvg))
                ->filter(fn ($row) => $row['count'] > 0),
            'caption' => collect([
                ['Pendek (< 80 karakter)', '#669BBC', fn ($p) => $p['caption_length'] < 80],
                ['Sedang (80–200)', '#F3A712', fn ($p) => $p['caption_length'] >= 80 && $p['caption_length'] <= 200],
                ['Panjang (> 200)', '#29335C', fn ($p) => $p['caption_length'] > 200],
            ])->map(fn ($b) => $this->summarizeGroup($b[0], $b[1], $posts->filter($b[2]), $overallAvg)),
            default => collect(),
        };

        return [
            'overall_avg_views' => round($overallAvg),
            'rows' => $rows->filter(fn ($row) => $row['count'] > 0)->sortByDesc('avg_views')->values(),
            'post_count' => $posts->count(),
        ];
    }

    public function getPostingHeatmap(int $days = 90, ?string $format = null): array
    {
        $posts = $this->getEnrichedPosts($days)->where('posted_in_period', true);
        if ($format) {
            $posts = $posts->where('format', $format);
        }

        $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $hourBuckets = [6, 9, 12, 15, 18, 21];

        $buckets = [];
        foreach ($posts as $p) {
            $dt = Carbon::parse($p['posted_at'])->timezone('Asia/Jakarta');
            $bucket = max(6, (int) (floor($dt->hour / 3) * 3));
            $buckets[(int) $dt->format('N')][$bucket][] = $p['views_7d'];
        }

        $series = [];
        $cells = [];
        foreach ($dayNames as $d => $name) {
            $data = [];
            foreach ($hourBuckets as $h) {
                $vals = $buckets[$d][$h] ?? [];
                $avg = $vals ? (int) round(array_sum($vals) / count($vals)) : 0;
                $data[] = ['x' => sprintf('%02d.00', $h), 'y' => $avg, 'count' => count($vals)];
                $cells[] = ['day' => $name, 'hour' => $h, 'avg_views' => $avg, 'count' => count($vals)];
            }
            $series[] = ['name' => $name, 'data' => $data];
        }

        // Slot terbaik hanya dari sel dengan >= 2 postingan agar tidak ditentukan oleh satu postingan viral
        $cells = collect($cells);
        $best = $cells->where('count', '>=', 2)->sortByDesc('avg_views')->first()
            ?? $cells->sortByDesc('avg_views')->first()
            ?? ['day' => '—', 'hour' => 18, 'avg_views' => 0, 'count' => 0];

        return [
            'series' => $series,
            'hours' => $hourBuckets,
            'best_slot' => $best,
            'max_avg' => max(1, $cells->max('avg_views')),
        ];
    }

    // ------------------------------------------------------------------
    // Helper
    // ------------------------------------------------------------------

    private function shareRow(int|string|null $id, string $name, string $color, Collection $posts, float $total): array
    {
        $views = (int) $posts->sum('period_views');
        $reach = (int) $posts->sum('period_reach');

        return [
            'id' => $id,
            'name' => $name,
            'color' => $color,
            'count' => $posts->count(),
            'views' => $views,
            'share_pct' => round($views / $total * 100, 1),
            'er' => $reach > 0 ? round($posts->sum('period_interactions') / $reach * 100, 2) : 0.0,
        ];
    }

    private function summarizeGroup(string $label, string $color, Collection $group, float $overallAvg): array
    {
        $count = $group->count();
        $avgViews = $count > 0 ? round($group->avg('views_7d')) : 0;
        $reach = $group->sum('reach');

        return [
            'label' => $label,
            'color' => $color,
            'count' => $count,
            'total_views' => (int) $group->sum('views'),
            'avg_views' => $avgViews,
            'avg_er' => $reach > 0 ? round($group->sum('interactions') / $reach * 100, 2) : 0.0,
            'save_rate' => $reach > 0 ? round($group->sum('saves') / $reach * 100, 2) : 0.0,
            'share_rate' => $reach > 0 ? round($group->sum('shares') / $reach * 100, 2) : 0.0,
            'performance_index' => $count > 0 ? round($avgViews / $overallAvg, 2) : 0.0,
            'is_low_data' => $count < 3,
        ];
    }

    private function sessionBacked(string $key, callable $initial): Collection
    {
        if (! session()->has($key)) {
            session([$key => $initial()->values()->all()]);
        }

        return collect(session($key));
    }

    private function minMax(float|int $val, float|int $min, float|int $max): float
    {
        return $max <= $min ? 0.5 : ($val - $min) / ($max - $min);
    }

    private function loadJson(string $filename): array
    {
        if (isset(self::$rawCache[$filename])) {
            return self::$rawCache[$filename];
        }

        $path = base_path('docs/05-data-dummy/'.$filename);
        $decoded = file_exists($path) ? json_decode(file_get_contents($path), true) : null;

        return self::$rawCache[$filename] = is_array($decoded) ? $decoded : [];
    }
}
