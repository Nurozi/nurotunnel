<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/icons.php';
require_auth();

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;
$search = trim((string)($_GET['q'] ?? ''));
$direction = (string)($_GET['direction'] ?? '');
if (!in_array($direction, ['', 'credit', 'debit'], true)) $direction = '';

$where = [];
$params = [];
if ($search !== '') {
    $where[] = "(l.user_id LIKE ? OR u.username LIKE ? OR u.namecustom LIKE ? OR l.source LIKE ? OR l.reference LIKE ? OR l.description LIKE ? OR l.event_key LIKE ?)";
    $needle = '%' . $search . '%';
    array_push($params, $needle, $needle, $needle, $needle, $needle, $needle, $needle);
}
if ($direction !== '') {
    $where[] = "l.direction = ?";
    $params[] = $direction;
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$totalRows = $totalCredit = $totalDebit = 0;
$transactions = [];
$dbError = '';
try {
    $totalRows = (int)db_query($pdo, "SELECT COUNT(*) FROM nuro_wallet_ledger l LEFT JOIN user u ON u.id=l.user_id $whereSql", $params)->fetchColumn();
    $totals = db_fetch($pdo, "SELECT COALESCE(SUM(CASE WHEN l.direction='credit' THEN l.amount ELSE 0 END),0) credits, COALESCE(SUM(CASE WHEN l.direction='debit' THEN l.amount ELSE 0 END),0) debits FROM nuro_wallet_ledger l LEFT JOIN user u ON u.id=l.user_id $whereSql", $params);
    $totalCredit = (int)($totals['credits'] ?? 0);
    $totalDebit = (int)($totals['debits'] ?? 0);
    $pages = max(1, (int)ceil($totalRows / $perPage));
    $page = min($page, $pages);
    $offset = ($page - 1) * $perPage;
    $transactions = db_fetchAll($pdo, "SELECT l.id,l.user_id,l.direction,l.amount,l.balance_before,l.balance_after,l.source,l.reference,l.actor_id,l.description,l.created_at,u.username,u.namecustom FROM nuro_wallet_ledger l LEFT JOIN user u ON u.id=l.user_id $whereSql ORDER BY l.id DESC LIMIT $perPage OFFSET $offset", $params);
} catch (Throwable $e) {
    $pages = 1;
    $dbError = 'خواندن دفترکل ناموفق بود. وجود جدول nuro_wallet_ledger و دسترسی دیتابیس را بررسی کنید.';
}
function wallet_h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function wallet_page_url(int $p, string $q, string $d): string { return 'wallet.php?' . http_build_query(['page'=>$p,'q'=>$q,'direction'=>$d]); }

$pageTitle = 'دفترکل کیف پول';
$activeNav = 'wallet';
$showPageHead = false;
include __DIR__ . '/inc/layout_head.php';
?>
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px" class="fade-up">
  <div><h2 style="margin:0">دفترکل کیف پول</h2><div class="muted" style="margin-top:5px">گزارش فقط‌خواندنی واریزها و برداشت‌ها</div></div>
  <a class="btn btn-ghost btn-sm" href="users.php"><?= icon('users',14) ?> کاربران</a>
</div>
<?php if ($dbError !== ''): ?>
<div class="card" style="padding:16px"><?= wallet_h($dbError) ?></div>
<?php else: ?>
<div class="stats fade-up">
  <div class="stat"><div class="stat-label">تعداد تراکنش‌ها</div><div class="stat-num"><?= number_format($totalRows) ?></div></div>
  <div class="stat ok"><div class="stat-label">مجموع واریز</div><div class="stat-num"><?= number_format($totalCredit) ?></div><div class="stat-meta">تومان</div></div>
  <div class="stat no"><div class="stat-label">مجموع برداشت</div><div class="stat-num"><?= number_format($totalDebit) ?></div><div class="stat-meta">تومان</div></div>
</div>
<div class="card fade-up" style="padding:16px;margin-bottom:16px">
<form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
<label style="flex:1;min-width:220px">جستجو<input class="form-control" type="search" name="q" value="<?= wallet_h($search) ?>" placeholder="شناسه، نام، منبع، ارجاع یا شرح"></label>
<label style="min-width:150px">نوع<select class="form-control" name="direction"><option value="">همه</option><option value="credit" <?= $direction==='credit'?'selected':'' ?>>واریز</option><option value="debit" <?= $direction==='debit'?'selected':'' ?>>برداشت</option></select></label>
<button class="btn btn-primary" type="submit">اعمال فیلتر</button><a class="btn btn-ghost" href="wallet.php">پاک‌کردن</a>
</form>
</div>
<div class="card fade-up" style="padding:0;overflow:hidden"><div class="tbl-wrap"><table class="tbl-md">
<thead><tr><th>شناسه</th><th>کاربر</th><th>نوع</th><th>مبلغ</th><th>قبل</th><th>بعد</th><th>منبع</th><th>شرح / ارجاع</th><th>عامل</th><th>زمان</th></tr></thead>
<tbody>
<?php if (!$transactions): ?><tr><td colspan="10" class="cf">تراکنشی مطابق فیلترها پیدا نشد.</td></tr>
<?php else: foreach ($transactions as $tx):
$name = trim((string)($tx['namecustom'] ?? ''));
if ($name === '' || $name === 'none') $name = !empty($tx['username']) && $tx['username'] !== 'none' ? '@'.$tx['username'] : (string)$tx['user_id'];
?>
<tr>
<td class="cn"><?= (int)$tx['id'] ?></td>
<td><a href="user.php?id=<?= rawurlencode((string)$tx['user_id']) ?>"><?= wallet_h($name) ?></a><div class="muted" style="font-size:.72rem"><?= wallet_h($tx['user_id']) ?></div></td>
<td><span class="tag <?= $tx['direction']==='credit'?'tag-ok':'tag-no' ?>"><?= $tx['direction']==='credit'?'واریز':'برداشت' ?></span></td>
<td class="cn"><?= number_format((int)$tx['amount']) ?></td><td class="cn"><?= number_format((int)$tx['balance_before']) ?></td><td class="cn"><?= number_format((int)$tx['balance_after']) ?></td>
<td><?= wallet_h($tx['source']) ?></td><td><?= wallet_h($tx['description'] ?: $tx['reference']) ?><div class="muted" style="font-size:.72rem"><?= wallet_h($tx['reference']) ?></div></td><td><?= wallet_h($tx['actor_id']) ?></td><td><?= wallet_h($tx['created_at']) ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody></table></div>
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:14px">
<span class="muted">صفحه <?= number_format($page) ?> از <?= number_format($pages) ?> — <?= number_format($totalRows) ?> رکورد</span><div style="display:flex;gap:8px">
<?php if ($page>1): ?><a class="btn btn-ghost btn-sm" href="<?= wallet_h(wallet_page_url($page-1,$search,$direction)) ?>">قبلی</a><?php endif; ?>
<?php if ($page<$pages): ?><a class="btn btn-primary btn-sm" href="<?= wallet_h(wallet_page_url($page+1,$search,$direction)) ?>">بعدی</a><?php endif; ?>
</div></div></div>
<?php endif; ?>
<?php include __DIR__ . '/inc/layout_foot.php'; ?>
