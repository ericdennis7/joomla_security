<?php
/**
 * @var array $items
 * @var Joomla\Registry\Registry $params
 */
defined('_JEXEC') or die;

$now = new DateTime();

$severityColors = [
    'critical' => ['bg' => '#4A1B0C', 'text' => '#FAECE7'],
    'high'     => ['bg' => '#FCEBEB', 'text' => '#A32D2D'],
    'moderate' => ['bg' => '#FAEEDA', 'text' => '#854F0B'],
    'low'      => ['bg' => '#EAF3DE', 'text' => '#3B6D11'],
];

function secSeverityStyle(string $severity, array $map): string {
    $key = strtolower(trim($severity));
    $c   = $map[$key] ?? ['bg' => '#f4f4f4', 'text' => '#555'];
    return "background:{$c['bg']};color:{$c['text']};";
}
?>
<style>
.sec-feed { font-family: inherit; }
.sec-empty { padding: 1rem; font-size: 14px; color: #777; }
.sec-list { display: flex; flex-direction: column; gap: 2px; }
.sec-item { }
.sec-summary {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 4px; cursor: pointer; list-style: none;
    border-bottom: 0.5px solid #f0f0f0;
    user-select: none;
}
.sec-summary::-webkit-details-marker { display: none; }
.sec-sev { font-size: 11px; font-weight: 500; padding: 2px 9px; border-radius: 20px; white-space: nowrap; flex-shrink: 0; }
.sec-new { font-size: 11px; font-weight: 500; padding: 2px 9px; border-radius: 20px; white-space: nowrap; flex-shrink: 0; background:#E6F1FB; color:#185FA5; }
.sec-title { font-size: 13px; font-weight: 500; color: #1a1a1a; flex: 1; line-height: 1.4; }
.sec-chevron { font-size: 12px; color: #bbb; flex-shrink: 0; transition: transform 0.2s; }
details[open] .sec-chevron { transform: rotate(180deg); }
.sec-body { padding: 12px 4px 16px; display: flex; flex-direction: column; gap: 12px; }
.sec-section { }
.sec-label { font-size: 10px; font-weight: 500; color: #aaa; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px; }
.sec-text { font-size: 13px; color: #333; line-height: 1.5; margin: 0; }
.sec-mono { font-family: monospace; font-size: 12px; color: #555; }
.sec-pills { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 10px; }
.sec-pill { font-size: 11px; color: #777; background: #f4f4f4; border-radius: 20px; padding: 2px 8px; }
.sec-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 4px; }
.sec-date { font-size: 11px; color: #bbb; }
.sec-link { font-size: 11px; color: #999; text-decoration: none; }
.sec-link:hover { color: #333; }
</style>

<div class="sec-feed">
<?php if (empty($items)) : ?>
    <p class="sec-empty">No security alerts available.</p>
<?php else : ?>
    <div class="sec-list">
    <?php foreach ($items as $item) :
        $pubDate     = !empty($item['pubDate']) ? new DateTime($item['pubDate']) : null;
        $daysAgo     = $pubDate ? (int) $now->diff($pubDate)->days : null;
        $isNew       = $daysAgo !== null && $daysAgo <= 14;

        $title       = htmlspecialchars($item['title']       ?? '', ENT_QUOTES, 'UTF-8');
        $link        = htmlspecialchars($item['link']        ?? '#', ENT_QUOTES, 'UTF-8');
        $code        = htmlspecialchars($item['code']        ?? '', ENT_QUOTES, 'UTF-8');
        $cve         = htmlspecialchars($item['cve']         ?? '', ENT_QUOTES, 'UTF-8');
        $severity    = $item['severity'] ?? '';
        $impact      = htmlspecialchars($item['impact']      ?? '', ENT_QUOTES, 'UTF-8');
        $exploitType = htmlspecialchars($item['exploitType'] ?? '', ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars($item['description'] ?? '', ENT_QUOTES, 'UTF-8');
        $affected    = htmlspecialchars($item['affected']    ?? '', ENT_QUOTES, 'UTF-8');
        $solution    = htmlspecialchars($item['solution']    ?? '', ENT_QUOTES, 'UTF-8');
        $dateLabel   = $pubDate ? $pubDate->format('M j, Y') : '';
        $sevStyle    = secSeverityStyle($severity, $severityColors);
        $sevLabel    = htmlspecialchars(ucfirst(strtolower($severity)), ENT_QUOTES, 'UTF-8');
    ?>
    <details class="sec-item" style="background: none !important; border: none !important; margin: 0 !important;">
        <summary class="sec-summary">
            <?php if ($isNew) : ?>
                <span class="sec-new">New</span>
            <?php endif; ?>
            <?php if ($severity) : ?>
                <span class="sec-sev" style="<?php echo $sevStyle; ?>"><?php echo $sevLabel; ?></span>
            <?php endif; ?>
            <span class="sec-title"><?php echo $title; ?></span>
            <span class="sec-chevron">&#9660;</span>
        </summary>

        <div class="sec-body">
            <?php if ($description) : ?>
            <div class="sec-section">
                <div class="sec-label">Description</div>
                <p class="sec-text"><?php echo $description; ?></p>
            </div>
            <?php endif; ?>

            <?php if ($solution) : ?>
            <div class="sec-section">
                <div class="sec-label">Solution</div>
                <p class="sec-text"><?php echo $solution; ?></p>
            </div>
            <?php endif; ?>

            <?php if ($affected) : ?>
            <div class="sec-section">
                <div class="sec-label">Affected versions</div>
                <p class="sec-text sec-mono"><?php echo $affected; ?></p>
            </div>
            <?php endif; ?>

            <?php if ($cve) : ?>
            <div class="sec-section">
                <div class="sec-label">CVE</div>
                <p class="sec-text sec-mono"><?php echo $cve; ?></p>
            </div>
            <?php endif; ?>

            <div class="sec-footer">
                <span class="sec-date"><?php echo $dateLabel; ?></span>
                <a href="<?php echo $link; ?>" target="_blank" rel="noopener noreferrer" class="sec-link">Full advisory &rarr;</a>
            </div>
        </div>
    </details>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
</div>