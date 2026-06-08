<?php
declare(strict_types=1);

require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/includes/curriculum.php';

requireLogin();

$classParam = isset($_GET['class']) ? (string) $_GET['class'] : '';
$subjectName = isset($_GET['subject']) ? trim((string) $_GET['subject']) : '';

$context = resolveLessonContext($classParam, $subjectName);

if ($context === null) {
    header('Location: index.php');
    exit;
}

$classNumber = $context['class_number'];
$className = $context['class_name'];
$subjectData = $context['subject'];

/** YouTube Data API v3 key — replace with your key or use config/api_keys.php */
$api_key = 'YOUR_YOUTUBE_API_KEY';

if (file_exists(__DIR__ . '/config/api_keys.php')) {
    require_once __DIR__ . '/config/api_keys.php';
    if (defined('YOUTUBE_API_KEY') && YOUTUBE_API_KEY !== 'YOUR_YOUTUBE_API_KEY_HERE') {
        $api_key = YOUTUBE_API_KEY;
    }
}

/**
 * Live YouTube search — returns the top 1 video result.
 *
 * @return array{videoId: string, title: string, channel: string, thumbnail: string, searchQuery: string}|null
 */
function searchTopYouTubeVideo(string $className, string $subjectName, string $apiKey): ?array
{
    $searchQuery = "{$className} {$subjectName} bangla tutorial";

    if ($apiKey === '' || $apiKey === 'YOUR_YOUTUBE_API_KEY' || $apiKey === 'YOUR_YOUTUBE_API_KEY_HERE') {
        return getFallbackVideo($className, $subjectName, $searchQuery);
    }

    $encodedQuery = urlencode($searchQuery);
    $url = "https://www.googleapis.com/youtube/v3/search?part=snippet&type=video&maxResults=1&q={$encodedQuery}&relevanceLanguage=bn&regionCode=BD&key={$apiKey}";

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        return getFallbackVideo($className, $subjectName, $searchQuery);
    }

    $data = json_decode($response, true);
    $item = $data['items'][0] ?? null;

    if (!$item || empty($item['id']['videoId'])) {
        return getFallbackVideo($className, $subjectName, $searchQuery);
    }

    $snippet = $item['snippet'];

    return [
        'videoId' => $item['id']['videoId'],
        'title' => $snippet['title'] ?? 'Educational Video',
        'channel' => $snippet['channelTitle'] ?? 'YouTube',
        'thumbnail' => $snippet['thumbnails']['high']['url'] ?? $snippet['thumbnails']['medium']['url'] ?? '',
        'searchQuery' => $searchQuery,
        'live' => true,
    ];
}

/**
 * Fallback when API key is missing or request fails.
 */
function getFallbackVideo(string $className, string $subjectName, string $searchQuery): array
{
    $fallbackIds = [
        'Mathematics' => 'GTFY1B1Z0nE',
        'Science' => 'wXq6f0X-8Xs',
        'Bangla' => 'x_9VoqRldOs',
        'English For Today' => 'x_9VoqRldOs',
        'Physics' => 'GTFY1B1Z0nE',
        'Chemistry' => 'wXq6f0X-8Xs',
        'Biology' => 'x_9VoqRldOs',
    ];

    $videoId = $fallbackIds[$subjectName] ?? 'GTFY1B1Z0nE';

    return [
        'videoId' => $videoId,
        'title' => "{$className} {$subjectName} — Bangla Tutorial",
        'channel' => 'Educational Content (Demo)',
        'thumbnail' => "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg",
        'searchQuery' => $searchQuery,
        'live' => false,
    ];
}

$video = searchTopYouTubeVideo($className, $context['subject_name'], $api_key);
$apiConfigured = ($api_key !== 'YOUR_YOUTUBE_API_KEY' && $api_key !== 'YOUR_YOUTUBE_API_KEY_HERE' && $api_key !== '');

$pageTitle = $context['subject_name'] . ' - ' . $className;
$pageDescription = "Watch {$context['subject_name']} video lesson for {$className}";
$activeNav = 'class';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container pb-5">
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-edu">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="class_view.php?class=<?= $classNumber ?>"><?= htmlspecialchars($className) ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($context['subject_name']) ?></li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="mb-1">
                    <i class="bi <?= htmlspecialchars($subjectData['icon']) ?> me-2 text-success"></i>
                    <?= htmlspecialchars($context['subject_name']) ?>
                </h1>
                <p class="text-muted mb-0">
                    <?= htmlspecialchars($className) ?> — <?= htmlspecialchars($subjectData['name_bn']) ?>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="quiz.php?class=<?= $classNumber ?>&subject=<?= urlencode($context['subject_name']) ?>"
                   class="btn btn-quiz-submit">
                    <i class="bi bi-patch-check me-2"></i>Take MCQ Quiz
                </a>
                <a href="logout.php" class="btn btn-outline-danger rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </div>

    <?php if (!$apiConfigured || empty($video['live'])): ?>
    <div class="alert alert-warning border-0 rounded-3 shadow-sm">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Demo Mode:</strong> Set your YouTube API key in <code>lesson_view.php</code> or <code>config/api_keys.php</code> for live AI search.
    </div>
    <?php else: ?>
    <div class="alert alert-success border-0 rounded-3 shadow-sm">
        <i class="bi bi-lightning-charge me-2"></i>
        <strong>Live AI Engine:</strong> Top result for
        <em>"<?= htmlspecialchars($video['searchQuery']) ?>"</em>
    </div>
    <?php endif; ?>

    <!-- Full-width autoplay video player -->
    <div class="lesson-player-card mb-4">
        <div class="lesson-player-wrapper">
            <iframe
                src="https://www.youtube.com/embed/<?= htmlspecialchars($video['videoId']) ?>?autoplay=1&mute=1&rel=0&modestbranding=1&playsinline=1"
                title="<?= htmlspecialchars($video['title']) ?>"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen>
            </iframe>
        </div>
        <div class="lesson-player-info">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                <div>
                    <span class="badge bg-danger mb-2"><i class="bi bi-play-circle me-1"></i>Now Playing</span>
                    <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($video['title']) ?></h2>
                    <p class="text-muted mb-0 small">
                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($video['channel']) ?>
                    </p>
                </div>
                <a href="https://www.youtube.com/watch?v=<?= htmlspecialchars($video['videoId']) ?>"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="bi bi-youtube me-1"></i>Open on YouTube
                </a>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="class_view.php?class=<?= $classNumber ?>" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i>Back to Subjects
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
