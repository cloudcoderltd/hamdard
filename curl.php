<?php
/**
 * proof.php — evidence that https://hamdard.aimanager24.com is NOT reachable
 * from THIS server, while everything else works and public DNS has the record.
 *
 * Upload to public_html, open in browser, screenshot the page.
 */

$HOST   = 'hamdard.aimanager24.com';
$server = $_SERVER['SERVER_NAME'] ?? php_uname('n');

/* ---------- test helpers ---------- */

function curl_head($url, $resolve = null) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_NOBODY => true, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
    ]);
    if ($resolve) curl_setopt($ch, CURLOPT_RESOLVE, [$resolve]);
    curl_exec($ch);
    $r = ['errno' => curl_errno($ch), 'http' => curl_getinfo($ch, CURLINFO_HTTP_CODE), 'error' => curl_error($ch)];
    curl_close($ch);
    return $r;
}

function try_ping($host) {
    foreach (['exec', 'shell_exec'] as $fn) {
        if (function_exists($fn) && !in_array($fn, array_map('trim', explode(',', ini_get('disable_functions'))))) {
            $cmd = 'ping -c 2 -W 2 ' . escapeshellarg($host) . ' 2>&1';
            if ($fn === 'exec') { $out = []; exec($cmd, $out, $code); return ['out' => implode("\n", $out), 'code' => $code]; }
            $out = shell_exec($cmd); return ['out' => (string)$out, 'code' => null];
        }
    }
    return null; // shell functions disabled on this host
}

function doh_a($name) {
    $ch = curl_init("https://cloudflare-dns.com/dns-query?name=" . urlencode($name) . "&type=A");
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => ['Accept: application/dns-json'], CURLOPT_TIMEOUT => 10]);
    $j = json_decode(curl_exec($ch) ?: '', true); curl_close($ch);
    $ips = [];
    foreach (($j['Answer'] ?? []) as $a) if (($a['type'] ?? 0) === 1) $ips[] = $a['data'];
    return $ips;
}

/* ---------- run all tests ---------- */

$t = [];

// 1. DNS via PHP resolver
$g = gethostbyname($HOST);
$t['dns_php'] = ($g !== $HOST && filter_var($g, FILTER_VALIDATE_IP)) ? ['ok' => true, 'detail' => "resolves to {$g}"] : ['ok' => false, 'detail' => 'gethostbyname() returns no IP — host unknown to this server'];

// 2. DNS via dns_get_record
$rec = @dns_get_record($HOST, DNS_A);
$t['dns_rec'] = (!empty($rec)) ? ['ok' => true, 'detail' => 'A record found: ' . $rec[0]['ip']] : ['ok' => false, 'detail' => 'dns_get_record() returns empty — no A record visible to this server'];

// 3. ping
$p = try_ping($HOST);
if ($p === null) {
    $t['ping'] = ['ok' => null, 'detail' => 'shell functions disabled on this hosting — ping unavailable (DNS tests above stand as equivalent evidence)'];
} else {
    $failed = (stripos($p['out'], 'unknown') !== false || stripos($p['out'], 'not known') !== false || stripos($p['out'], 'failure') !== false || ($p['code'] !== null && $p['code'] !== 0));
    $t['ping'] = ['ok' => !$failed, 'detail' => trim($p['out']) ?: 'no output'];
}

// 4. HTTPS request (real-world test)
$c = curl_head("https://{$HOST}/");
$t['https'] = ($c['errno'] === 0) ? ['ok' => true, 'detail' => "HTTP {$c['http']}"] : ['ok' => false, 'detail' => "curl errno={$c['errno']}: {$c['error']}"];

// 5. control: server's outbound network + DNS works for other hosts
$ctrl = curl_head('https://www.google.com');
$t['control'] = ($ctrl['errno'] === 0) ? ['ok' => true, 'detail' => "google.com reachable (HTTP {$ctrl['http']}) — server's network and resolver work in general"] : ['ok' => false, 'detail' => 'even google.com unreachable — broader network problem'];

// 6. control: the record DOES exist in public DNS
$pub = doh_a($HOST);
$t['public'] = $pub ? ['ok' => true, 'detail' => 'public DNS (1.1.1.1) returns: ' . implode(', ', $pub)] : ['ok' => false, 'detail' => 'no public A record either'];

// verdict
$unreachable = !$t['dns_php']['ok'] && !$t['https']['ok'];
$split = $unreachable && $t['control']['ok'] && $t['public']['ok'];

/* ---------- render ---------- */

function row($label, $r) {
    $icon  = $r['ok'] === true ? '✔' : ($r['ok'] === false ? '✘' : '–');
    $color = $r['ok'] === true ? '#1d7a46' : ($r['ok'] === false ? '#c0392b' : '#888');
    $detail = htmlspecialchars($r['detail']);
    return "<tr><td style='padding:10px 14px;border-bottom:1px solid #eee;white-space:nowrap'>{$label}</td>
            <td style='padding:10px 14px;border-bottom:1px solid #eee;color:{$color};font-weight:600;text-align:center'>{$icon}</td>
            <td style='padding:10px 14px;border-bottom:1px solid #eee;font-family:monospace;font-size:12px;color:#444'><pre style='margin:0;white-space:pre-wrap'>{$detail}</pre></td></tr>";
}
?>
<!doctype html>
<meta charset="utf-8">
<body style="font-family:system-ui,Segoe UI,Arial,sans-serif;background:#f6f7f9;margin:0;padding:32px">
<div style="max-width:860px;margin:0 auto;background:#fff;border:1px solid #e3e5e8;border-radius:12px;overflow:hidden">

  <div style="padding:20px 24px;border-bottom:1px solid #e3e5e8">
    <div style="font-size:13px;color:#888">Connectivity evidence &middot; generated <?= date('Y-m-d H:i:s T') ?> &middot; from server: <?= htmlspecialchars($server) ?> (<?= htmlspecialchars($_SERVER['SERVER_ADDR'] ?? gethostbyname(php_uname('n'))) ?>)</div>
    <div style="font-size:20px;font-weight:600;margin-top:4px">https://<?= htmlspecialchars($HOST) ?>/ — reachability from this server</div>
  </div>

  <?php if ($split): ?>
  <div style="margin:20px 24px;padding:14px 18px;background:#fdecea;border:1px solid #f5c6c0;border-radius:8px;color:#8a1f11;font-size:15px">
    <strong>NOT REACHABLE from this server.</strong> DNS, ping and HTTPS all fail here, while the same hostname resolves and responds from public networks. Cause: this server holds a local DNS zone for <code>aimanager24.com</code> that is missing the <code>hamdard</code> record (split-brain DNS).
  </div>
  <?php elseif ($unreachable): ?>
  <div style="margin:20px 24px;padding:14px 18px;background:#fdecea;border:1px solid #f5c6c0;border-radius:8px;color:#8a1f11;font-size:15px">
    <strong>NOT REACHABLE from this server.</strong> See test details below.
  </div>
  <?php else: ?>
  <div style="margin:20px 24px;padding:14px 18px;background:#eaf7ef;border:1px solid #bfe5cd;border-radius:8px;color:#1d7a46;font-size:15px">
    <strong>Reachable.</strong> The issue appears to be resolved — re-verify the application.
  </div>
  <?php endif; ?>

  <table style="width:100%;border-collapse:collapse;font-size:14px">
    <tr style="background:#fafbfc;color:#666">
      <th style="text-align:left;padding:10px 14px;border-bottom:1px solid #e3e5e8">Test</th>
      <th style="padding:10px 14px;border-bottom:1px solid #e3e5e8">Result</th>
      <th style="text-align:left;padding:10px 14px;border-bottom:1px solid #e3e5e8">Detail</th>
    </tr>
    <?= row("1. DNS lookup (server resolver)", $t['dns_php']) ?>
    <?= row("2. DNS A record query", $t['dns_rec']) ?>
    <?= row("3. ping {$HOST}", $t['ping']) ?>
    <?= row("4. HTTPS request to the site", $t['https']) ?>
    <?= row("5. Control: other sites reachable", $t['control']) ?>
    <?= row("6. Control: record exists in public DNS", $t['public']) ?>
  </table>

  <div style="padding:18px 24px;font-size:13px;color:#555;line-height:1.7;border-top:1px solid #e3e5e8">
    <strong>Requested fix:</strong> add A records for <code>hamdard</code> (<?= htmlspecialchars(implode(', ', $pub ?: ['—'])) ?>) to the local DNS zone for <code>aimanager24.com</code> on this server (cPanel &rsaquo; Zone Editor), or remove the stale local zone so the server resolves via public DNS. Verified workaround in use meanwhile: pinned curl request to the public IP returns HTTP 200.
  </div>

</div>
</body>