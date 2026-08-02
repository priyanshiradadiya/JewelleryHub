<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php"); exit;
}

$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$msg        = '';
$msg_type   = '';
$active_tab = $_GET['tab'] ?? 'jewellers';

// ── ADD JEWELLER ──────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $name  = trim($_POST['name']     ?? '');
    $email = trim($_POST['email']    ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $pass === '') {
        $msg = 'All fields are required.'; $msg_type = 'error';
    } else {
        $n = mysqli_real_escape_string($conn, $name);
        $e = mysqli_real_escape_string($conn, $email);
        $p = mysqli_real_escape_string($conn, $pass);
        $dup = mysqli_query($conn, "SELECT jeweller_id FROM jewellers WHERE email='$e'");
        if (mysqli_num_rows($dup) > 0) {
            $msg = 'A jeweller with this email already exists.'; $msg_type = 'error';
        } else {
            if (mysqli_query($conn, "INSERT INTO jewellers (name, email, password, photo) VALUES ('$n','$e','$p','j1.jpg')")) {
                $msg = "✅ Jeweller '$name' added successfully."; $msg_type = 'success';
            } else {
                $msg = 'DB Error: ' . mysqli_error($conn); $msg_type = 'error';
            }
        }
    }
    $active_tab = 'jewellers';
}

// ── EDIT JEWELLER ─────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id    = (int)($_POST['jeweller_id'] ?? 0);
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if ($id && $name !== '' && $email !== '') {
        $n = mysqli_real_escape_string($conn, $name);
        $e = mysqli_real_escape_string($conn, $email);
        if ($pass !== '') {
            $p = mysqli_real_escape_string($conn, $pass);
            mysqli_query($conn, "UPDATE jewellers SET name='$n',email='$e',password='$p' WHERE jeweller_id=$id");
        } else {
            mysqli_query($conn, "UPDATE jewellers SET name='$n',email='$e' WHERE jeweller_id=$id");
        }
        $msg = '✅ Jeweller updated.'; $msg_type = 'success';
    }
    $active_tab = 'jewellers';
}

// ── DELETE JEWELLER ───────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM jewellers WHERE jeweller_id=$id");
    header("Location: admin_dashboard.php?tab=jewellers&deleted=1"); exit;
}
if (isset($_GET['deleted'])) { $msg = '✅ Jeweller deleted.'; $msg_type = 'success'; }

// ── UPLOAD VIDEO ──────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'upload_video') {
    $jid = (int)($_POST['jeweller_id'] ?? 0);

    if ($jid === 0) {
        $msg = 'Please select a jeweller.'; $msg_type = 'error';
    } elseif (!isset($_FILES['video']) || $_FILES['video']['error'] !== 0) {
        $msg = 'Please select a valid video file.'; $msg_type = 'error';
    } else {
        $allowed = ['video/mp4', 'video/webm', 'video/ogg'];
        $ftype   = mime_content_type($_FILES['video']['tmp_name']);

        if (!in_array($ftype, $allowed)) {
            $msg = 'Only MP4, WebM, OGG videos allowed.'; $msg_type = 'error';
        } else {
            $ext      = pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION);
            $filename = 'jeweller_' . $jid . '_' . time() . '.' . $ext;
            $dest     = 'videos/' . $filename;

            if (move_uploaded_file($_FILES['video']['tmp_name'], $dest)) {
                $f = mysqli_real_escape_string($conn, $filename);
                mysqli_query($conn, "UPDATE jewellers SET video='$f' WHERE jeweller_id=$jid");
                $msg = '✅ Video uploaded and assigned successfully.'; $msg_type = 'success';
            } else {
                $msg = '❌ Failed to upload. Check videos/ folder permissions.'; $msg_type = 'error';
            }
        }
    }
    $active_tab = 'videos';
}

// ── FETCH DATA ────────────────────────────────────────────────
// Add video column if it doesn't exist yet
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM jewellers LIKE 'video'");
if (mysqli_num_rows($col_check) === 0) {
    mysqli_query($conn, "ALTER TABLE jewellers ADD COLUMN video VARCHAR(255) DEFAULT NULL");
}

$jewellers     = mysqli_query($conn, "SELECT jeweller_id, name, email, video FROM jewellers ORDER BY jeweller_id ASC");
$jewellers_arr = [];
while ($r = mysqli_fetch_assoc($jewellers)) $jewellers_arr[] = $r;

$edit_row = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($jewellers_arr as $r) { if ($r['jeweller_id'] == $eid) { $edit_row = $r; break; } }
    $active_tab = 'jewellers';
}

$total_jewellers = count($jewellers_arr);
$total_customers = mysqli_num_rows(mysqli_query($conn, "SELECT customer_id FROM customers"));

// Assign default videos to original 6 jewellers if not set
$defaults = [1=>'2.mp4',2=>'3.mp4',3=>'4.mp4',4=>'5.mp4',5=>'6.mp4',6=>'7.mp4'];
foreach ($defaults as $jid => $vid) {
    mysqli_query($conn, "UPDATE jewellers SET video='$vid' WHERE jeweller_id=$jid AND (video IS NULL OR video='')");
}
// Refresh array after update
$jewellers     = mysqli_query($conn, "SELECT jeweller_id, name, email, video FROM jewellers ORDER BY jeweller_id ASC");
$jewellers_arr = [];
while ($r = mysqli_fetch_assoc($jewellers)) $jewellers_arr[] = $r;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard – JewelleryHub</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:#f4f6fb;min-height:100vh;}

.navbar{background:linear-gradient(135deg,#1a1a2e,#0f3460);padding:14px 30px;display:flex;align-items:center;justify-content:space-between;}
.navbar h1{color:#fff;font-size:18px;}
.navbar .nr{display:flex;align-items:center;gap:16px;}
.navbar span{color:#aac4ff;font-size:13px;}
.navbar a{color:#fff;text-decoration:none;font-size:13px;background:rgba(255,255,255,0.15);padding:7px 14px;border-radius:8px;}
.navbar a:hover{background:rgba(255,255,255,0.25);}

.container{max-width:1100px;margin:30px auto;padding:0 20px;}

.stats{display:flex;gap:16px;margin-bottom:28px;}
.stat-card{background:#fff;border-radius:14px;padding:20px 28px;flex:1;box-shadow:0 2px 10px rgba(0,0,0,0.07);display:flex;align-items:center;gap:16px;}
.stat-icon{font-size:32px;}
.stat-info h3{font-size:24px;color:#1a1a2e;}
.stat-info p{font-size:12px;color:#888;}

.alert{padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:14px;}
.alert.success{background:#e8f8e8;color:#2a7a2a;border:1px solid #b2e0b2;}
.alert.error{background:#fff0f0;color:#c00;border:1px solid #fcc;}

/* Tabs */
.tabs{display:flex;gap:4px;margin-bottom:24px;background:#fff;padding:6px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,0.07);width:fit-content;}
.tab-btn{padding:9px 24px;border:none;border-radius:9px;font-size:14px;font-weight:600;cursor:pointer;font-family:'Poppins',sans-serif;background:transparent;color:#666;transition:.2s;}
.tab-btn.active{background:linear-gradient(135deg,#0f3460,#533483);color:#fff;}
.tab-btn:hover:not(.active){background:#f0f0f0;}

.tab-content{display:none;}
.tab-content.active{display:block;}

.form-card{background:#fff;border-radius:16px;padding:24px;box-shadow:0 2px 10px rgba(0,0,0,0.07);margin-bottom:28px;}
.section-title{font-size:17px;font-weight:700;color:#1a1a2e;margin-bottom:16px;}

.form-row{display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:12px;align-items:end;}
.form-group label{font-size:12px;font-weight:600;color:#555;display:block;margin-bottom:5px;}
.form-group input,.form-group select{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #ddd;outline:none;font-size:13px;font-family:'Poppins',sans-serif;}
.form-group input:focus,.form-group select:focus{border-color:#0f3460;}

.btn-add{padding:10px 22px;background:linear-gradient(135deg,#0f3460,#533483);color:#fff;border:none;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;font-family:'Poppins',sans-serif;white-space:nowrap;height:40px;}
.btn-add:hover{opacity:0.9;}

.table-card{background:#fff;border-radius:16px;box-shadow:0 2px 10px rgba(0,0,0,0.07);overflow:hidden;margin-bottom:28px;}
table{width:100%;border-collapse:collapse;}
thead{background:linear-gradient(135deg,#1a1a2e,#0f3460);}
thead th{color:#fff;padding:13px 16px;text-align:left;font-size:13px;font-weight:600;}
tbody tr{border-bottom:1px solid #f0f0f0;transition:background .15s;}
tbody tr:hover{background:#f8f9ff;}
tbody td{padding:12px 16px;font-size:13px;color:#333;vertical-align:middle;}
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;background:#e8f0ff;color:#0f3460;}

.btn-edit{padding:6px 14px;background:#fff3cd;color:#856404;border:1px solid #ffc107;border-radius:7px;font-size:12px;text-decoration:none;font-weight:600;margin-right:6px;}
.btn-edit:hover{background:#ffc107;color:#fff;}
.btn-del{padding:6px 14px;background:#fff0f0;color:#c00;border:1px solid #fcc;border-radius:7px;font-size:12px;text-decoration:none;font-weight:600;}
.btn-del:hover{background:#c00;color:#fff;}

/* Video preview in table */
.vid-thumb{width:80px;height:50px;object-fit:cover;border-radius:6px;display:block;}
.no-vid{font-size:11px;color:#aaa;}

/* Video upload form */
.video-form-row{display:grid;grid-template-columns:1fr 1fr auto;gap:12px;align-items:end;}

/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:#fff;border-radius:16px;padding:30px;width:460px;box-shadow:0 20px 60px rgba(0,0,0,0.3);}
.modal h3{font-size:17px;margin-bottom:20px;color:#1a1a2e;}
.modal .form-group{margin-bottom:14px;}
.modal-btns{display:flex;gap:10px;margin-top:20px;}
.btn-save{flex:1;padding:11px;background:linear-gradient(135deg,#0f3460,#533483);color:#fff;border:none;border-radius:9px;font-size:14px;font-weight:600;cursor:pointer;}
.btn-cancel{flex:1;padding:11px;background:#f0f0f0;color:#333;border:none;border-radius:9px;font-size:14px;font-weight:600;cursor:pointer;text-decoration:none;display:flex;align-items:center;justify-content:center;}

@media(max-width:700px){
    .form-row,.video-form-row{grid-template-columns:1fr;}
    .stats{flex-direction:column;}
}
</style>
</head>
<body>

<div class="navbar">
    <h1>👑 JewelleryHub Admin</h1>
    <div class="nr">
        <span>Welcome, <?php echo htmlspecialchars($admin_name); ?></span>
        <a href="admin_logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon">💎</div>
            <div class="stat-info"><h3><?php echo $total_jewellers; ?></h3><p>Total Jewellers</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-info"><h3><?php echo $total_customers; ?></h3><p>Total Customers</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🎬</div>
            <div class="stat-info"><h3><?php echo count(array_filter($jewellers_arr, fn($j)=>!empty($j['video']))); ?></h3><p>Videos Uploaded</p></div>
        </div>
    </div>

    <!-- Alert -->
    <?php if ($msg): ?>
        <div class="alert <?php echo $msg_type; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <!-- Tabs -->
    <div class="tabs">
        <button class="tab-btn <?php echo $active_tab==='jewellers'?'active':''; ?>" onclick="switchTab('jewellers')">💎 Jewellers</button>
        <button class="tab-btn <?php echo $active_tab==='videos'?'active':''; ?>" onclick="switchTab('videos')">🎬 Videos</button>
    </div>

    <!-- ═══ TAB: JEWELLERS ═══ -->
    <div class="tab-content <?php echo $active_tab==='jewellers'?'active':''; ?>" id="tab-jewellers">

        <!-- Add Jeweller -->
        <div class="form-card">
            <div class="section-title">➕ Add New Jeweller</div>
            <form method="POST" autocomplete="off">
                <input type="hidden" name="action" value="add">
                <div class="form-row">
                    <div class="form-group">
                        <label>Jeweller Name</label>
                        <input type="text" name="name" placeholder="e.g. Tanishq" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="jeweller@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="text" name="password" placeholder="Set login password" required>
                    </div>
                    <button type="submit" class="btn-add">Add Jeweller</button>
                </div>
            </form>
        </div>

        <!-- Jewellers Table -->
        <div class="section-title">💎 All Jewellers</div>
        <div class="table-card">
            <table>
                <thead>
                    <tr><th>#ID</th><th>Name</th><th>Email</th><th>Video</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($jewellers_arr as $j): ?>
                    <tr>
                        <td><span class="badge">#<?php echo $j['jeweller_id']; ?></span></td>
                        <td><strong><?php echo htmlspecialchars($j['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($j['email'] ?? '—'); ?></td>
                        <td>
                            <?php if (!empty($j['video'])): ?>
                                <video class="vid-thumb" src="videos/<?php echo htmlspecialchars($j['video']); ?>" muted loop autoplay></video>
                            <?php else: ?>
                                <span class="no-vid">No video</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="btn-edit" href="?tab=jewellers&edit=<?php echo $j['jeweller_id']; ?>">✏️ Edit</a>
                            <a class="btn-del" href="?delete=<?php echo $j['jeweller_id']; ?>"
                               onclick="return confirm('Delete <?php echo htmlspecialchars($j['name']); ?>?')">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ═══ TAB: VIDEOS ═══ -->
    <div class="tab-content <?php echo $active_tab==='videos'?'active':''; ?>" id="tab-videos">

        <!-- Upload Video Form -->
        <div class="form-card">
            <div class="section-title">🎬 Upload Video for Jeweller</div>
            <p style="font-size:13px;color:#888;margin-bottom:16px;">This video will appear on the customer-facing jewellers page for that jeweller's card.</p>
            <form method="POST" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="action" value="upload_video">
                <div class="video-form-row">
                    <div class="form-group">
                        <label>Select Jeweller</label>
                        <select name="jeweller_id" required>
                            <option value="">— Choose Jeweller —</option>
                            <?php foreach ($jewellers_arr as $j): ?>
                                <option value="<?php echo $j['jeweller_id']; ?>">
                                    #<?php echo $j['jeweller_id']; ?> – <?php echo htmlspecialchars($j['name']); ?>
                                    <?php echo empty($j['video']) ? '' : ' ✅'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Video File (MP4 recommended)</label>
                        <input type="file" name="video" accept="video/mp4,video/webm,video/ogg" required>
                    </div>
                    <button type="submit" class="btn-add">Upload Video</button>
                </div>
            </form>
        </div>

        <!-- Videos Table -->
        <div class="section-title">📋 Jeweller Videos Status</div>
        <div class="table-card">
            <table>
                <thead>
                    <tr><th>#ID</th><th>Jeweller</th><th>Video File</th><th>Preview</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($jewellers_arr as $j): ?>
                    <tr>
                        <td><span class="badge">#<?php echo $j['jeweller_id']; ?></span></td>
                        <td><strong><?php echo htmlspecialchars($j['name']); ?></strong></td>
                        <td style="font-size:12px;color:#555;"><?php echo htmlspecialchars($j['video'] ?? '—'); ?></td>
                        <td>
                            <?php if (!empty($j['video'])): ?>
                                <video class="vid-thumb" src="videos/<?php echo htmlspecialchars($j['video']); ?>" muted loop autoplay></video>
                            <?php else: ?>
                                <span class="no-vid">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($j['video'])): ?>
                                <span style="color:#2a7a2a;font-size:12px;font-weight:600;">● Has Video</span>
                            <?php else: ?>
                                <span style="color:#c00;font-size:12px;font-weight:600;">● No Video</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Edit Modal -->
<div class="modal-overlay <?php echo $edit_row ? 'open' : ''; ?>" id="editModal">
    <div class="modal">
        <h3>✏️ Edit Jeweller</h3>
        <?php if ($edit_row): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="jeweller_id" value="<?php echo $edit_row['jeweller_id']; ?>">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($edit_row['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($edit_row['email'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>New Password <span style="font-weight:400;color:#aaa">(leave blank to keep current)</span></label>
                <input type="text" name="password" placeholder="Enter new password or leave blank">
            </div>
            <div class="modal-btns">
                <button type="submit" class="btn-save">Save Changes</button>
                <a href="admin_dashboard.php?tab=jewellers" class="btn-cancel">Cancel</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<script>
function switchTab(name) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    event.target.classList.add('active');
}
</script>
</body>
</html>
