<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$today = new DateTimeImmutable('today', new DateTimeZone('Asia/Kolkata'));
$month = $_GET['month'] ?? $today->format('Y-m');
if (!is_string($month) || !preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/D', $month)) {
    $month = $today->format('Y-m');
}
$start = new DateTimeImmutable($month . '-01', $today->getTimezone());
$end = $start->modify('+1 month');
$todaySql = $today->format('Y-m-d');
$bounds = [$start->format('Y-m-d'), $end->format('Y-m-d')];
$error = false;
$suppliers = [];
$overdue = [];
$totals = ['on_time' => 0, 'late' => 0];

try {
    $pdo = new PDO(
        getenv('SCORECARD_DSN') ?: 'mysql:host=127.0.0.1;dbname=supplier_scorecard;charset=utf8mb4',
        getenv('SCORECARD_DB_USER') ?: 'root',
        getenv('SCORECARD_DB_PASSWORD') ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
    );
    $query = $pdo->prepare('SELECT supplier, COUNT(delivered_on) AS delivered,
        SUM(CASE WHEN delivered_on <= promised_on THEN 1 ELSE 0 END) AS on_time,
        SUM(CASE WHEN delivered_on > promised_on THEN 1 ELSE 0 END) AS late
        FROM purchase_orders WHERE promised_on >= ? AND promised_on < ?
        GROUP BY supplier ORDER BY supplier');
    $query->execute($bounds);
    $suppliers = $query->fetchAll(PDO::FETCH_ASSOC);

    $query = $pdo->prepare('SELECT reference, supplier, promised_on, DATEDIFF(?, promised_on) AS days_overdue
        FROM purchase_orders WHERE promised_on >= ? AND promised_on < ?
        AND delivered_on IS NULL AND promised_on < ? ORDER BY promised_on, reference');
    $query->execute([$todaySql, ...$bounds, $todaySql]);
    $overdue = $query->fetchAll(PDO::FETCH_ASSOC);

    foreach ($suppliers as $supplier) {
        $totals['on_time'] += (int) $supplier['on_time'];
        $totals['late'] += (int) $supplier['late'];
    }
} catch (PDOException $exception) {
    http_response_code(503);
    $error = true;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Supplier Delivery Scorecard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
<script src="app.js" defer></script>
</head>
<body>
<main class="container py-4 py-md-5">
<header>
    <h1>Supplier Delivery Scorecard</h1>
    <p>Track on-time deliveries and follow up on overdue purchase orders.</p>
</header>
<form class="d-flex flex-wrap gap-2 align-items-end my-4" method="get">
    <div><label class="form-label" for="month">Promised delivery month</label>
    <input class="form-control" type="month" name="month" id="month" min="2000-01" max="2099-12" value="<?= escape($month) ?>" required></div>
    <button class="btn btn-primary" type="submit">Apply filter</button>
</form>
<?php if ($error): ?>
<p class="alert alert-warning" role="alert">The dashboard could not connect to the database or read its tables. Check MySQL and the setup steps in the README.</p>
<?php else: ?>
<section class="row g-3 mb-4" aria-label="Delivery totals">
<?php foreach (['On-time deliveries' => $totals['on_time'], 'Late deliveries' => $totals['late'], 'Overdue open orders' => count($overdue)] as $label => $value): ?>
    <div class="col-12 col-sm-4"><div class="panel metric"><h2><?= escape($label) ?></h2><strong><?= $value ?></strong></div></div>
<?php endforeach; ?>
</section>
<section class="panel mb-3">
<h2>Supplier performance</h2>
<div class="table-responsive" tabindex="0" role="region" aria-label="Supplier performance table">
<table class="table mb-0">
<thead><tr><th scope="col">Supplier</th><th scope="col">Delivered</th><th scope="col">On time</th><th scope="col">Late</th><th scope="col">On-time rate</th></tr></thead>
<tbody>
<?php if (!$suppliers): ?><tr><td colspan="5">No purchase orders match this month.</td></tr><?php endif; ?>
<?php foreach ($suppliers as $supplier): ?>
<tr><th scope="row"><?= escape($supplier['supplier']) ?></th><td><?= (int) $supplier['delivered'] ?></td><td><?= (int) $supplier['on_time'] ?></td><td><?= (int) $supplier['late'] ?></td>
<td><?= (int) $supplier['delivered'] > 0 ? number_format(100 * $supplier['on_time'] / $supplier['delivered'], 1) . '%' : 'No deliveries yet' ?></td></tr>
<?php endforeach; ?>
</tbody></table>
</div>
</section>
<section class="panel">
<h2>Orders to follow up</h2>
<div class="table-responsive" tabindex="0" role="region" aria-label="Overdue orders table">
<table class="table mb-0">
<thead><tr><th scope="col">Order</th><th scope="col">Supplier</th><th scope="col">Promised date</th><th scope="col">Days overdue</th></tr></thead>
<tbody>
<?php if (!$overdue): ?><tr><td colspan="4">No overdue orders this month.</td></tr><?php endif; ?>
<?php foreach ($overdue as $order): ?>
<tr><th scope="row"><?= escape($order['reference']) ?></th><td><?= escape($order['supplier']) ?></td><td><?= escape($order['promised_on']) ?></td><td><?= (int) $order['days_overdue'] ?></td></tr>
<?php endforeach; ?>
</tbody></table>
</div>
</section>
<?php endif; ?>
</main>
</body></html>
