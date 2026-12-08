<?php
session_start();
require_once __DIR__ . '/../complaint-db.php';

function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }

if (empty($_SESSION['Frago_admin_csrf'])) {
    $_SESSION['Frago_admin_csrf'] = bin2hex(random_bytes(32));
}

$adminActionUrl = strtok($_SERVER['REQUEST_URI'] ?? '/fragomatrixcomplaint/admin', '?');
$projectBase = '';
if (preg_match('#^(.*)/fragomatrixcomplaint(?:\.php)?/admin(?:/register)?/?$#', $adminActionUrl, $matches)) {
    $projectBase = rtrim($matches[1], '/');
} elseif (preg_match('#^(.*)/admin/?$#', $adminActionUrl, $matches)) {
    $projectBase = rtrim($matches[1], '/');
}
$assetBase = $projectBase . '/assets';
$adminDashboardUrl = preg_replace('#/register/?$#i', '', $adminActionUrl) ?: $adminActionUrl;
$adminLogin = require __DIR__ . '/../frago-admin-config.php';
$loginError = '';
$registerError = '';
$isRegisterPage = (bool) preg_match('#/register/?$#i', $adminActionUrl);
$adminLoginConfigured = ($adminLogin['username'] ?? '') !== '' && (($adminLogin['password'] ?? '') !== '' || ($adminLogin['password_hash'] ?? '') !== '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'register') {
    $isRegisterPage = true;
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($adminLoginConfigured) {
        $registerError = 'An admin account is already registered. Please sign in.';
    } elseif (!hash_equals($_SESSION['Frago_admin_csrf'], $_POST['csrf_token'] ?? '')) {
        $registerError = 'Invalid request. Please try again.';
    } elseif (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) {
        $registerError = 'Username must contain 3 to 50 letters, numbers, dots, hyphens, or underscores.';
    } elseif (strlen($password) < 6) {
        $registerError = 'Password must contain at least 6 characters.';
    } elseif (!hash_equals($password, $confirmPassword)) {
        $registerError = 'Passwords do not match.';
    } else {
        $localConfigPath = __DIR__ . '/../frago-admin-config.local.php';
        $configContents = "<?php\n\nreturn " . var_export([
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ], true) . ";\n";

        if (is_file($localConfigPath) || file_put_contents($localConfigPath, $configContents, LOCK_EX) === false) {
            $registerError = 'Unable to save the admin account. Please create frago-admin-config.local.php manually.';
        } else {
            session_regenerate_id(true);
            $_SESSION['Frago_admin_authenticated'] = true;
            $_SESSION['Frago_admin_csrf'] = bin2hex(random_bytes(32));
            header('Location: ' . $adminDashboardUrl);
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if (!hash_equals($_SESSION['Frago_admin_csrf'], $_POST['csrf_token'] ?? '')) {
        $loginError = 'Invalid request. Please try again.';
    } elseif (!$adminLoginConfigured) {
        $loginError = 'Admin login has not been configured yet.';
    } elseif (hash_equals((string) $adminLogin['username'], trim((string) ($_POST['username'] ?? ''))) && ((($adminLogin['password_hash'] ?? '') !== '' && password_verify((string) ($_POST['password'] ?? ''), (string) $adminLogin['password_hash'])) || (($adminLogin['password'] ?? '') !== '' && hash_equals((string) $adminLogin['password'], (string) ($_POST['password'] ?? ''))))) {
        session_regenerate_id(true);
        $_SESSION['Frago_admin_authenticated'] = true;
        $_SESSION['Frago_admin_csrf'] = bin2hex(random_bytes(32));
        header('Location: ' . $adminActionUrl);
        exit;
    } else {
        $loginError = 'Incorrect username or password.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    if (hash_equals($_SESSION['Frago_admin_csrf'], $_POST['csrf_token'] ?? '')) {
        $_SESSION = [];
        session_destroy();
    }
    header('Location: ' . $adminActionUrl);
    exit;
}

if (empty($_SESSION['Frago_admin_authenticated'])):
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login | Fragomatrix</title>
  <link rel="icon" href="<?= e($assetBase) ?>/images/favicon.ico" sizes="any">
  <style>:root{--navy:#092947;--blue:#0877c9;--bg:#f4f7fa;--line:#d9e5ed}*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:22px;background:linear-gradient(135deg,#eaf4fb,#f7fafc);color:#1e3548;font:15px/1.45 Arial,sans-serif}.login-card{width:min(410px,100%);background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 16px 42px #0a2d481c;padding:32px}.logo{display:block;width:150px;height:auto;margin:0 0 24px}.login-card h1{font-size:25px;margin:0 0 7px;color:var(--navy)}.login-card p{margin:0 0 25px;color:#607588}.field{margin-bottom:17px}.field label{display:block;margin-bottom:7px;font-weight:bold}.field input{width:100%;border:1px solid #c8d8e3;border-radius:8px;padding:11px 12px;font:inherit}.field input:focus{outline:2px solid #a8d7f5;border-color:var(--blue)}button{width:100%;border:0;border-radius:8px;padding:12px;background:var(--blue);color:#fff;font:inherit;font-weight:bold;cursor:pointer}.error{margin:0 0 18px;padding:10px 12px;border-radius:8px;background:#fff0f0;color:#9d2222}</style>
</head>
<body><main class="login-card"><img class="logo" src="<?= e($assetBase) ?>/images/new/logo-black.png" alt="Technofra"><?php if ($isRegisterPage): ?><h1>Admin Registration</h1><p>Create the first account for the complaint dashboard.</p><?php if ($registerError): ?><div class="error"><?= e($registerError) ?></div><?php endif; ?><?php if (!$adminLoginConfigured): ?><form method="post" action="<?= e($adminActionUrl) ?>"><input type="hidden" name="action" value="register"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['Frago_admin_csrf']) ?>"><div class="field"><label for="username">Username</label><input id="username" name="username" autocomplete="username" required autofocus></div><div class="field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="new-password" minlength="6" required></div><div class="field"><label for="confirm_password">Confirm Password</label><input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" minlength="6" required></div><button type="submit">Create Admin Account</button></form><?php endif; ?><p style="margin-top:18px;margin-bottom:0"><a href="<?= e($adminDashboardUrl) ?>">Back to Login</a></p><?php else: ?><h1>Admin Login</h1><p>Sign in to manage customer complaints.</p><?php if ($loginError): ?><div class="error"><?= e($loginError) ?></div><?php endif; ?><form method="post" action="<?= e($adminActionUrl) ?>"><input type="hidden" name="action" value="login"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['Frago_admin_csrf']) ?>"><div class="field"><label for="username">Username</label><input id="username" name="username" autocomplete="username" required autofocus></div><div class="field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div><button type="submit">Login</button></form><?php if (!$adminLoginConfigured): ?><p style="margin-top:18px;margin-bottom:0"><a href="<?= e($adminDashboardUrl) ?>/register">Register First Admin Account</a></p><?php endif; ?><?php endif; ?></main></body>
</html>
<?php
exit;
endif;

$notice = $_SESSION['Frago_admin_notice'] ?? null;
unset($_SESSION['Frago_admin_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['Frago_admin_csrf'], $_POST['csrf_token'] ?? '')) {
        $_SESSION['Frago_admin_notice'] = ['type' => 'error', 'message' => 'Invalid request. Please try again.'];
    } else {
        try {
            $db = FragoDb();
            $complaintId = trim($_POST['complaint_id'] ?? '');
            $action = $_POST['action'] ?? '';

            if ($action === 'update_status') {
                $allowedStatuses = ['Pending', 'In Progress', 'Resolved', 'Closed'];
                $status = trim($_POST['complaint_status'] ?? '');
                $updatedBy = trim($_POST['status_updated_by'] ?? '');
                if (!in_array($status, $allowedStatuses, true) || $updatedBy === '') {
                    throw new RuntimeException('Select a valid status and enter the name of the person updating it.');
                }
                $stmt = $db->prepare('UPDATE Frago_complaints SET complaint_status = ?, status_updated_by = ?, status_updated_at = NOW() WHERE complaint_id = ?');
                $stmt->bind_param('sss', $status, $updatedBy, $complaintId);
                $stmt->execute();
                if ($stmt->affected_rows < 1) throw new RuntimeException('Complaint was not found or no change was made.');
                $stmt->close();
                $_SESSION['Frago_admin_notice'] = ['type' => 'success', 'message' => 'Status updated successfully.'];
            } elseif ($action === 'delete') {
                $attachmentPath = null;
                $attachmentStmt = $db->prepare('SELECT attachment_path FROM Frago_complaints WHERE complaint_id = ?');
                $attachmentStmt->bind_param('s', $complaintId);
                $attachmentStmt->execute();
                $attachmentPath = ($attachmentStmt->get_result()->fetch_assoc()['attachment_path'] ?? null);
                $attachmentStmt->close();
                $stmt = $db->prepare('DELETE FROM Frago_complaints WHERE complaint_id = ?');
                $stmt->bind_param('s', $complaintId);
                $stmt->execute();
                if ($stmt->affected_rows < 1) throw new RuntimeException('Complaint was not found.');
                $stmt->close();
                if ($attachmentPath && preg_match('#^uploads/Frago-complaints/[A-Za-z0-9.-]+$#', $attachmentPath)) {
                    $absoluteAttachmentPath = __DIR__ . '/../' . $attachmentPath;
                    if (is_file($absoluteAttachmentPath)) unlink($absoluteAttachmentPath);
                }
                $_SESSION['Frago_admin_notice'] = ['type' => 'success', 'message' => 'Complaint deleted successfully.'];
            } else {
                throw new RuntimeException('Unsupported action.');
            }
            $db->close();
        } catch (Throwable $exception) {
            error_log('Frago admin action error: ' . $exception->getMessage());
            $_SESSION['Frago_admin_notice'] = ['type' => 'error', 'message' => $exception->getMessage()];
        }
    }
    header('Location: ' . $adminActionUrl);
    exit;
}

try {
    $db = FragoDb();
    $result = $db->query('SELECT complaint_id, customer_name, department, complaint_issue, mobile_number, email, attachment_name, attachment_path, complaint_status, status_updated_by, status_updated_at, created_at FROM Frago_complaints ORDER BY created_at DESC, id DESC');
    $complaints = $result->fetch_all(MYSQLI_ASSOC);
    $db->close();
    $error = '';
} catch (Throwable $exception) {
    error_log('Frago admin error: ' . $exception->getMessage());
    $complaints = [];
    $error = 'Unable to connect to the complaint database.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Complaint Admin | Fragomatrix</title>
  <link rel="icon" href="<?= e($assetBase) ?>/images/favicon.ico" sizes="any">
  <style>
    :root{--navy:#092947;--blue:#0877c9;--bg:#f4f7fa;--line:#e1eaf0}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:#1e3548;font:14px/1.45 Arial,sans-serif}.top{padding:26px 5%;background:var(--navy);color:#fff}.top h1{margin:0;font-size:26px}.top p{margin:6px 0 0;color:#b8d4e7}.wrap{padding:30px 5%}.summary{font-weight:bold;margin:0 0 18px}.table-tools{display:flex;align-items:center;justify-content:space-between;gap:16px;margin:0 0 12px}.table-tools label{font-weight:bold;color:#385269}.table-tools select,.table-tools input{font:inherit;border:1px solid #cddce6;border-radius:7px;padding:9px 10px;background:#fff}.table-tools input{width:min(310px,100%)}.table-footer{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:14px;color:#667b8e}.pagination{display:flex;gap:6px}.page-button{border:1px solid #cddce6;border-radius:6px;background:#fff;color:#25465f;padding:6px 10px;cursor:pointer}.page-button:disabled{opacity:.5;cursor:not-allowed}.card{background:#fff;border:1px solid var(--line);border-radius:12px;box-shadow:0 5px 25px #14334a13;overflow:hidden}.notice{padding:13px 16px;margin:0 0 18px;border-radius:8px}.notice.success{background:#e9f9ef;color:#17653a}.notice.error{background:#fff0f0;color:#9d2222}table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:12px}th{text-align:left;background:#eaf3f9;color:#24475f;font-size:10px;text-transform:uppercase;letter-spacing:.35px;padding:11px 10px;line-height:1.25}th:nth-child(1){width:13%}th:nth-child(2){width:12%}th:nth-child(3){width:14%}th:nth-child(4){width:12%}th:nth-child(5){width:9%}th:nth-child(6){width:8%}th:nth-child(7){width:12%}th:nth-child(8){width:11%}th:nth-child(9){width:9%}th.sortable{cursor:pointer;user-select:none}th.sortable::after{content:' ↕';color:#7690a2;font-size:12px}th.sort-asc::after{content:' ↑';color:#0877c9}th.sort-desc::after{content:' ↓';color:#0877c9}td{padding:12px 10px;border-top:1px solid var(--line);vertical-align:top;overflow-wrap:anywhere}.id{font-weight:bold;color:var(--blue);white-space:normal}.issue{white-space:pre-line}.contact{white-space:normal}.attachment-preview{display:block;width:58px;height:44px;object-fit:cover;border:1px solid #cbdbe5;border-radius:5px;background:#f4f7fa;margin-bottom:5px;transition:transform .15s ease}.attachment-preview:hover{transform:scale(1.08)}.file-preview{display:grid;place-items:center;width:58px;height:44px;border:1px solid #cbdbe5;border-radius:5px;background:#f5f8fb;color:#47657a;font-size:10px;font-weight:bold;margin-bottom:5px}.attachment-link{color:#0769ad;font-weight:bold;text-decoration:none;white-space:nowrap}.attachment-link:hover{text-decoration:underline}.status{display:inline-block;padding:4px 7px;border-radius:999px;font-size:11px;font-weight:bold;white-space:normal}.status-pending{background:#fff3cf;color:#886000}.status-in-progress{background:#ddecff;color:#145d9d}.status-resolved{background:#dff6e8;color:#19703c}.status-closed{background:#e8ebee;color:#43515d}.updated-by{font-weight:bold}.muted{display:block;color:#667b8e;font-size:11px;margin-top:3px}.actions{display:flex;gap:5px}.button{border:0;border-radius:6px;padding:7px 9px;font:inherit;font-weight:bold;cursor:pointer}.icon-button{display:grid;place-items:center;width:34px;height:34px;padding:0}.icon-button svg{width:16px;height:16px}.edit{background:#e0f0fc;color:#075d9f}.delete{background:#fff0f0;color:#a72828}.empty{text-align:center;color:#667b8e;padding:25px}dialog{border:0;border-radius:14px;padding:0;width:min(460px,calc(100% - 30px));box-shadow:0 18px 55px #00182a55}dialog::backdrop{background:#041c30aa}.dialog-head{padding:20px 22px;background:var(--navy);color:#fff}.dialog-head h2{font-size:20px;margin:0}.dialog-body{padding:22px}.field{margin-bottom:16px}.field label{display:block;font-weight:bold;margin-bottom:7px}.field input,.field select{font:inherit;width:100%;border:1px solid #cddce6;border-radius:7px;padding:11px}.dialog-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:22px}.save{background:var(--blue);color:#fff}.cancel{background:#edf2f5;color:#385269}@media(max-width:900px){.wrap{padding:22px 2%}th,td{padding:9px 6px}.attachment-preview,.file-preview{width:48px;height:38px}.icon-button{width:30px;height:30px}}@media(max-width:650px){.wrap{padding:20px 15px}.top{padding:22px 15px}.table-tools,.table-footer{align-items:flex-start;flex-direction:column}.table-tools input{width:100%}}
    .top{display:flex;align-items:center;justify-content:space-between;gap:16px}.logout{border:1px solid #b8d4e7;border-radius:7px;background:transparent;color:#fff;padding:8px 12px;font:inherit;font-weight:bold;cursor:pointer}@media(max-width:650px){.top{align-items:flex-start;flex-direction:column}}
  </style>
</head>
<body>
<header class="top"><div><h1>Fragomatrix Complaint Admin</h1><p>Manage submitted customer complaints</p></div><form method="post" action="<?= e($adminActionUrl) ?>"><input type="hidden" name="action" value="logout"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['Frago_admin_csrf']) ?>"><button class="logout" type="submit">Logout</button></form></header>
<main class="wrap">
  <?php if ($notice): ?><div class="notice <?= e($notice['type']) ?>"><?= e($notice['message']) ?></div><?php endif; ?>
  <?php if ($error): ?><p class="notice error"><?= e($error) ?></p><?php else: ?>
    <p class="summary">Total complaints: <?= count($complaints) ?></p>
    <div class="table-tools"><label>Show <select id="rowsPerPage"><option value="10">10</option><option value="25">25</option><option value="50">50</option></select> entries</label><input id="tableSearch" type="search" placeholder="Search complaints" aria-label="Search complaints"></div>
    <div class="card"><table id="complaintsTable"><thead><tr><th class="sortable">Complaint ID</th><th class="sortable">Name / Department</th><th class="sortable">Issue</th><th class="sortable">Contact</th><th class="sortable">Attachment</th><th class="sortable">Status</th><th class="sortable">Updated / Solved By</th><th class="sortable">Submitted</th><th>Actions</th></tr></thead><tbody>
      <?php if (!$complaints): ?><tr><td class="empty" colspan="9">No complaints submitted yet.</td></tr><?php else: foreach ($complaints as $row): ?>
      <tr><td class="id"><?= e($row['complaint_id']) ?></td><td><strong><?= e($row['customer_name']) ?></strong><span class="muted"><?= e($row['department']) ?></span></td><td class="issue"><?= e($row['complaint_issue']) ?></td><td class="contact"><?= e($row['mobile_number']) ?><span class="muted"><?= e($row['email']) ?></span></td><td><?php if ($row['attachment_path']): ?><?php $attachmentUrl = $projectBase . '/' . $row['attachment_path']; $isImage = in_array(strtolower(pathinfo($row['attachment_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif'], true); ?><a href="<?= e($attachmentUrl) ?>" target="_blank" rel="noopener"><?php if ($isImage): ?><img class="attachment-preview" src="<?= e($attachmentUrl) ?>" alt="Complaint attachment preview" loading="lazy"><?php else: ?><span class="file-preview"><?= e(strtoupper(pathinfo($row['attachment_path'], PATHINFO_EXTENSION))) ?></span><?php endif; ?></a><a class="attachment-link" href="<?= e($attachmentUrl) ?>" target="_blank" rel="noopener">View file</a><?php else: ?><span class="muted">No attachment</span><?php endif; ?></td><td><span class="status status-<?= e(strtolower(str_replace(' ', '-', $row['complaint_status']))) ?>"><?= e($row['complaint_status']) ?></span></td><td><?php if ($row['status_updated_by']): ?><span class="updated-by"><?= e($row['status_updated_by']) ?></span><span class="muted"><?= e(date('d M Y, h:i A', strtotime($row['status_updated_at']))) ?></span><?php else: ?><span class="muted">Not updated yet</span><?php endif; ?></td><td><span class="muted"><?= e(date('d M Y, h:i A', strtotime($row['created_at']))) ?></span></td><td><div class="actions"><button class="button icon-button edit" type="button" title="Edit complaint" aria-label="Edit complaint <?= e($row['complaint_id']) ?>" data-id="<?= e($row['complaint_id']) ?>" data-status="<?= e($row['complaint_status']) ?>" data-updated-by="<?= e($row['status_updated_by']) ?>" onclick="openStatusEditor(this)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></button><form method="post" action="<?= e($adminActionUrl) ?>" onsubmit="return confirm('Delete complaint <?= e($row['complaint_id']) ?>? This cannot be undone.');"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['Frago_admin_csrf']) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="complaint_id" value="<?= e($row['complaint_id']) ?>"><button class="button icon-button delete" type="submit" title="Delete complaint" aria-label="Delete complaint <?= e($row['complaint_id']) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v5M14 11v5"/></svg></button></form></div></td></tr>
      <?php endforeach; endif; ?>
    </tbody></table></div><div class="table-footer"><span id="tableInfo"></span><div class="pagination"><button class="page-button" id="previousPage" type="button">Previous</button><button class="page-button" id="nextPage" type="button">Next</button></div></div>
  <?php endif; ?>
</main>
<dialog id="statusDialog"><div class="dialog-head"><h2>Update Complaint Status</h2></div><form method="post" action="<?= e($adminActionUrl) ?>"><div class="dialog-body"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['Frago_admin_csrf']) ?>"><input type="hidden" name="action" value="update_status"><input type="hidden" id="complaint_id" name="complaint_id"><p id="dialogComplaint" class="muted"></p><div class="field"><label for="complaint_status">Status</label><select id="complaint_status" name="complaint_status" required><option>Pending</option><option>In Progress</option><option>Resolved</option><option>Closed</option></select></div><div class="field"><label for="status_updated_by">Updated / Solved By</label><input id="status_updated_by" name="status_updated_by" required maxlength="150" placeholder="Enter Person's Name"></div><div class="dialog-actions"><button class="button cancel" type="button" onclick="document.getElementById('statusDialog').close()">Cancel</button><button class="button save" type="submit">Save Status</button></div></div></form></dialog>
<script>function openStatusEditor(button){const d=document.getElementById('statusDialog');document.getElementById('complaint_id').value=button.dataset.id;document.getElementById('dialogComplaint').textContent='Complaint ID: '+button.dataset.id;document.getElementById('complaint_status').value=button.dataset.status;document.getElementById('status_updated_by').value=button.dataset.updatedBy;d.showModal()}(()=>{const table=document.getElementById('complaintsTable');if(!table)return;const body=table.tBodies[0];const rows=Array.from(body.rows).filter(row=>!row.querySelector('.empty'));if(!rows.length)return;const search=document.getElementById('tableSearch');const length=document.getElementById('rowsPerPage');const info=document.getElementById('tableInfo');const previous=document.getElementById('previousPage');const next=document.getElementById('nextPage');let page=1,sortColumn=null,sortDirection=1;const getMatches=()=>{const query=search.value.trim().toLowerCase();return rows.filter(row=>row.textContent.toLowerCase().includes(query));};const draw=()=>{const matches=getMatches();const pageSize=Number(length.value);const pages=Math.max(1,Math.ceil(matches.length/pageSize));page=Math.min(page,pages);rows.forEach(row=>row.hidden=true);matches.slice((page-1)*pageSize,page*pageSize).forEach(row=>row.hidden=false);const start=matches.length?(page-1)*pageSize+1:0;const end=Math.min(page*pageSize,matches.length);info.textContent=`Showing ${start} to ${end} of ${matches.length} entries`;previous.disabled=page===1;next.disabled=page===pages;};search.addEventListener('input',()=>{page=1;draw()});length.addEventListener('change',()=>{page=1;draw()});previous.addEventListener('click',()=>{page--;draw()});next.addEventListener('click',()=>{page++;draw()});table.querySelectorAll('th.sortable').forEach((header,index)=>header.addEventListener('click',()=>{sortDirection=sortColumn===index?-sortDirection:1;sortColumn=index;rows.sort((a,b)=>a.cells[index].innerText.trim().localeCompare(b.cells[index].innerText.trim(),undefined,{numeric:true,sensitivity:'base'})*sortDirection).forEach(row=>body.appendChild(row));table.querySelectorAll('th.sortable').forEach(column=>column.classList.remove('sort-asc','sort-desc'));header.classList.add(sortDirection===1?'sort-asc':'sort-desc');draw()}));draw()})();</script>
</body>
</html>
