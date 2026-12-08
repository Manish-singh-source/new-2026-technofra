<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/complaint-db.php';

$fields = ['name' => '', 'department' => '', 'issue' => '', 'mobile' => '', 'email' => ''];
$notice = $_SESSION['Frago_notice'] ?? null;
$fields = array_merge($fields, $_SESSION['Frago_form'] ?? []);
unset($_SESSION['Frago_notice'], $_SESSION['Frago_form']);

function FragoEscape($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }

$currentPage = parse_url($_SERVER['REQUEST_URI'] ?? '/fragomatrixcomplaint', PHP_URL_PATH) ?: '/fragomatrixcomplaint';
$projectBase = '';
if (preg_match('#^(.*)/fragomatrixcomplaint(?:\.php)?/?$#', $currentPage, $matches)) {
    $projectBase = rtrim($matches[1], '/');
}
$assetBase = $projectBase . '/assets';
$trackingId = trim((string) ($_GET['complaint_id'] ?? ''));
$trackingComplaint = null;
$trackingError = '';

if ($trackingId !== '') {
    if (!preg_match('/^[A-Za-z0-9-]{3,40}$/', $trackingId)) {
        $trackingError = 'Enter a valid complaint ID.';
    } else {
        try {
            $db = FragoDb();
            $stmt = $db->prepare('SELECT complaint_id, complaint_status, status_updated_at, created_at FROM Frago_complaints WHERE complaint_id = ? LIMIT 1');
            $stmt->bind_param('s', $trackingId);
            $stmt->execute();
            $trackingComplaint = $stmt->get_result()->fetch_assoc() ?: null;
            $stmt->close();
            $db->close();
            if (!$trackingComplaint) $trackingError = 'No complaint was found with this ID.';
        } catch (Throwable $e) {
            error_log('Frago complaint tracking error: ' . $e->getMessage());
            $trackingError = 'Unable to check the complaint status right now. Please try again.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'name' => trim($_POST['name'] ?? ''),
        'department' => trim($_POST['department'] ?? ''),
        'issue' => trim($_POST['issue'] ?? ''),
        'mobile' => preg_replace('/[^0-9+() -]/', '', $_POST['mobile'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
    ];
    $errors = [];
    foreach (['name' => 'name', 'department' => 'department', 'issue' => 'complaint issue'] as $key => $label) {
        if ($fields[$key] === '') $errors[] = 'Please enter your ' . $label . '.';
    }
    if ($fields['email'] !== '' && !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($fields['mobile'] !== '' && strlen(preg_replace('/\D/', '', $fields['mobile'])) < 10) $errors[] = 'Please enter a valid mobile number.';

    if (!$errors) {
        $savedFileAbsolutePath = null;
        try {
            $db = FragoDb();
            $complaintId = FragoComplaintId();
            [$attachmentName, $attachmentPath, $savedFileAbsolutePath] = FragoStoreAttachment($_FILES['attachment'] ?? [], $complaintId);
            $stmt = $db->prepare('INSERT INTO Frago_complaints (complaint_id, customer_name, department, complaint_issue, mobile_number, email, attachment_name, attachment_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssssss', $complaintId, $fields['name'], $fields['department'], $fields['issue'], $fields['mobile'], $fields['email'], $attachmentName, $attachmentPath);
            $stmt->execute();
            $stmt->close();
            $db->close();
            $_SESSION['Frago_notice'] = ['type' => 'success', 'id' => $complaintId];
            $_SESSION['Frago_form'] = ['name' => '', 'department' => '', 'issue' => '', 'mobile' => '', 'email' => ''];
        } catch (Throwable $e) {
            error_log('Frago complaint save error: ' . $e->getMessage());
            if ($savedFileAbsolutePath && is_file($savedFileAbsolutePath)) unlink($savedFileAbsolutePath);
            $_SESSION['Frago_notice'] = ['type' => 'error', 'message' => $e instanceof RuntimeException ? $e->getMessage() : 'Your complaint could not be saved. Please try again.'];
            $_SESSION['Frago_form'] = $fields;
        }
    } else {
        $_SESSION['Frago_notice'] = ['type' => 'error', 'message' => implode(' ', $errors)];
        $_SESSION['Frago_form'] = $fields;
    }
    header('Location: ' . $currentPage);
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register a Complaint | Fragomatrix</title>
  <link rel="icon" href="<?= FragoEscape($assetBase) ?>/images/favicon.ico" sizes="any">
  <style>
    :root{--navy:#092947;--blue:#0877c9;--mist:#f4f8fb;--line:#d8e2ea}*{box-sizing:border-box}body{margin:0;font:15px/1.45 Arial,sans-serif;color:#19354c;background:var(--mist)}.hero{min-height:100vh;padding:42px 20px;background:linear-gradient(110deg,rgba(2,25,48,.91),rgba(4,63,103,.72)),url('<?= FragoEscape($assetBase) ?>/images/bg/banner_webapp.png') center/cover fixed;display:flex;align-items:center}.shell{width:min(1060px,100%);margin:auto;display:grid;grid-template-columns:1fr 1.05fr;gap:52px;align-items:center}.intro{color:#fff}.support-logo{display:block;width:180px;max-width:100%;height:auto;margin:0 0 18px}.brand{font-size:13px;letter-spacing:2px;font-weight:bold;color:#77d3ff;text-transform:uppercase}.intro h1{font-size:48px;line-height:1.08;margin:15px 0}.intro p{font-size:18px;max-width:440px;color:#d9ecf8}.form-card{background:#fff;border-radius:18px;padding:32px;box-shadow:0 24px 60px rgba(0,12,25,.35)}h2{margin:0 0 5px;color:var(--navy);font-size:25px}.sub{margin:0 0 24px;color:#667b8e}.row{display:grid;grid-template-columns:1fr 1fr;gap:15px}.field{margin:0 0 16px}label{font-weight:bold;font-size:13px;display:block;margin:0 0 7px;color:#25465f}input,textarea{font:inherit;width:100%;border:1px solid var(--line);border-radius:8px;padding:12px;outline:none}input:focus,textarea:focus{border-color:var(--blue);box-shadow:0 0 0 3px #dceffd}input[type=file]{background:#f8fbfd;cursor:pointer}textarea{resize:vertical;min-height:105px}.hint{display:block;margin-top:5px;color:#667b8e;font-size:12px}button{border:0;border-radius:8px;width:100%;padding:14px;background:var(--blue);color:#fff;font-size:16px;font-weight:bold;cursor:pointer}button:hover{background:#0565ab}.notice{border-radius:9px;padding:14px 16px;margin:0 0 20px}.notice.success{background:#e9f9ef;color:#17653a;border:1px solid #bce9ca}.notice.error{background:#fff0f0;color:#aa2f2f;border:1px solid #ffc9c9}.complaint-id{font-size:19px;font-weight:bold;margin-top:5px}.copy-id{width:auto;margin:10px 0 0;padding:7px 12px;font-size:13px;background:#17653a}.copy-id:hover{background:#0e4f2a}@media(max-width:760px){.hero{padding:32px 16px}.shell{grid-template-columns:1fr;gap:26px}.intro h1{font-size:36px}.form-card{padding:24px}.row{grid-template-columns:1fr}}
  </style>
  <style>.intro .tracker{margin-top:26px;padding:19px;border:1px solid #ffffff35;border-radius:12px;background:#ffffff12}.intro .tracker h2{font-size:20px;color:#fff}.intro .tracker .sub{margin-bottom:14px;color:#d9ecf8}.track-form{display:grid;grid-template-columns:1fr auto;gap:10px}.track-form input{background:#fff}.track-form button{width:auto;padding:12px 18px;font-size:14px}.track-result{margin-top:14px;padding:12px;border-radius:8px;background:#ffffff;color:#1b527c}.track-result strong{display:block;font-size:16px}.track-result small{display:block;margin-top:3px}@media(max-width:760px){.track-form{grid-template-columns:1fr}.track-form button{width:100%}}</style>
  <style>.track-form{grid-template-columns:1fr auto auto}.track-reset{display:inline-flex;align-items:center;justify-content:center;border:1px solid #cfe0eb;border-radius:8px;padding:11px 14px;background:#fff;color:#25465f;font-size:14px;font-weight:bold;text-decoration:none}.track-reset:hover{background:#eef6fb}@media(max-width:760px){.track-form{grid-template-columns:1fr}.track-reset{width:100%}}</style>
</head>
<body><main class="hero"><div class="shell"><section class="intro"><img class="support-logo" src="<?= FragoEscape($assetBase) ?>/images/new/logo.png" alt="Technofra"><div class="brand">Fragomatrix Support Desk</div><h1>We are here to help.</h1><p>Tell us what went wrong and our team will register your complaint for review.</p><section class="tracker"><h2>Track your complaint</h2><p class="sub">Enter your Complaint ID to see its current status.</p><form class="track-form" method="get" action="<?= FragoEscape($currentPage) ?>"><input id="complaint_id" name="complaint_id" value="<?= FragoEscape($trackingId) ?>" maxlength="40" placeholder="e.g. FRG-20261208-7B7341" required><button type="submit">Check status</button></form><?php if ($trackingComplaint): ?><div class="track-result"><strong>Status: <?= FragoEscape($trackingComplaint['complaint_status']) ?></strong><small>Submitted: <?= FragoEscape(date('d M Y, h:i A', strtotime($trackingComplaint['created_at']))) ?></small><?php if ($trackingComplaint['status_updated_at']): ?><small>Last updated: <?= FragoEscape(date('d M Y, h:i A', strtotime($trackingComplaint['status_updated_at']))) ?></small><?php endif; ?></div><?php elseif ($trackingError): ?><div class="notice error" style="margin-top:14px;margin-bottom:0"><?= FragoEscape($trackingError) ?></div><?php endif; ?></section></section><section class="form-card">
  <h2>Register a complaint</h2><p class="sub">Please share the details below.</p>
  <?php if ($notice): ?><div class="notice <?= FragoEscape($notice['type']) ?>"><?php if ($notice['type'] === 'success'): ?><strong>Complaint registered successfully.</strong><div class="complaint-id">Your Complaint ID: <span id="complaint-id-value"><?= FragoEscape($notice['id']) ?></span></div><button class="copy-id" type="button" data-complaint-id="<?= FragoEscape($notice['id']) ?>">Copy Complaint ID</button><small class="hint" id="copy-status" aria-live="polite">Please save this ID for future reference.</small><?php else: ?><?= FragoEscape($notice['message']) ?><?php endif; ?></div><?php endif; ?>
  <form method="post" action="Fragocomplain.php" enctype="multipart/form-data"><div class="row"><div class="field"><label for="name">Name</label><input id="name" name="name" required value="<?= FragoEscape($fields['name']) ?>"></div><div class="field"><label for="department">Department</label><input id="department" name="department" required placeholder="e.g. Sales" value="<?= FragoEscape($fields['department']) ?>"></div></div><div class="row"><div class="field"><label for="mobile">Mobile Number (Optional)</label><input id="mobile" name="mobile" inputmode="tel" value="<?= FragoEscape($fields['mobile']) ?>"></div><div class="field"><label for="email">Email Address (Optional)</label><input id="email" type="email" name="email" value="<?= FragoEscape($fields['email']) ?>"></div></div><div class="field"><label for="issue">Complaint Issue</label><textarea id="issue" name="issue" required placeholder="Describe Your Issue"><?= FragoEscape($fields['issue']) ?></textarea></div><div class="field"><label for="attachment">Upload Image or File <small>(Optional)</small></label><input id="attachment" type="file" name="attachment" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.doc,.docx"><small class="hint">JPG, PNG, WEBP, GIF, PDF, DOC or DOCX — Maximum 10 MB.</small></div><button type="submit">Submit Complaint</button></form>
</section></div></main><script>document.querySelector('form[method="post"]').action = <?= json_encode($currentPage) ?>;const optionalLabels={mobile:'Mobile Number (Optional)',email:'Email Address (Optional)'};Object.entries(optionalLabels).forEach(([id,label])=>{const input=document.getElementById(id);if(input){input.required=false;input.previousElementSibling.textContent=label}});const trackerForm=document.querySelector('.track-form');if(trackerForm){const reset=document.createElement('a');reset.className='track-reset';reset.href=<?= json_encode($currentPage) ?>;reset.textContent='Reset';trackerForm.appendChild(reset)}document.querySelector('.copy-id')?.addEventListener('click',async function(){const id=this.dataset.complaintId;const status=document.getElementById('copy-status');try{await navigator.clipboard.writeText(id);this.textContent='Copied!';status.textContent='Complaint ID copied to your clipboard.';setTimeout(()=>{this.textContent='Copy Complaint ID';},2000);}catch(error){status.textContent='Unable to copy automatically. Please select and copy the ID.';}});</script></body></html>
