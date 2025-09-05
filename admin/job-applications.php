<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit();
}

// Include database connection
require_once '../includes/config.php';

// Handle status updates
if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $stmt = $mysqli->prepare("UPDATE job_applications SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: job-applications.php');
    exit();
}

// Handle permanent deletion
if (isset($_POST['delete_job']) && isset($_POST['id'])) {
    $id = $_POST['id'];
    $stmt = $mysqli->prepare("DELETE FROM job_applications WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('Location: job-applications.php?filter=archived');
    exit();
}

// Get filter parameter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Build query based on filter
$where_clause = "";
if ($filter === 'new') {
    $where_clause = "WHERE status = 'new'";
} elseif ($filter === 'done') {
    $where_clause = "WHERE status = 'done'";
} elseif ($filter === 'archived') {
    $where_clause = "WHERE status = 'archived'";
}

// Get job applications based on filter
$jobs = $mysqli->query("SELECT * FROM job_applications $where_clause ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Applications - Admin Panel</title>
    <link rel="stylesheet" href="/sentinel website/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f5f5f5;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }
        
        .admin-header {
            background: #2E7D32;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .admin-header h1 {
            margin: 0;
            font-size: 1.5rem;
        }
        
        .admin-nav {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .admin-nav a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .admin-nav a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .page-title {
            color: #2E7D32;
            margin: 0;
        }
        
        .back-btn {
            background: #666;
            color: white;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .back-btn:hover {
            background: #555;
        }
        
        .applications-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: #2E7D32;
            color: white;
            padding: 1rem;
            font-weight: bold;
        }
        
        .application-item {
            border-bottom: 1px solid #eee;
            padding: 1.5rem;
            transition: background 0.3s;
        }
        
        .application-item:hover {
            background: #f9f9f9;
        }
        
        .application-item:last-child {
            border-bottom: none;
        }
        
        .application-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .application-name {
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
        }
        
        .application-date {
            color: #666;
            font-size: 0.9rem;
        }
        
        .application-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        
        .detail-label {
            font-weight: bold;
            color: #2E7D32;
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
        }
        
        .detail-value {
            color: #333;
            word-break: break-word;
        }
        
        .resume-section {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            border-left: 4px solid #2E7D32;
            margin-top: 1rem;
        }
        
        .resume-label {
            font-weight: bold;
            color: #2E7D32;
            margin-bottom: 0.5rem;
        }
        
        .resume-link {
            color: #2E7D32;
            text-decoration: none;
            font-weight: bold;
        }
        
        .resume-link:hover {
            text-decoration: underline;
        }
        
        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 3rem;
        }
        
        .position-badge {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .filter-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .filter-tab {
            padding: 0.8rem 1.5rem;
            background: white;
            color: #666;
            text-decoration: none;
            border-radius: 5px;
            border: 2px solid #eee;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-tab:hover {
            background: #f5f5f5;
            border-color: #2E7D32;
        }
        
        .filter-tab.active {
            background: #2E7D32;
            color: white;
            border-color: #2E7D32;
        }
        
        .status-management {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            border-left: 4px solid #2E7D32;
            margin-top: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .current-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .status-form {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .status-select {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 0.9rem;
        }
        
        .update-btn {
            background: #2E7D32;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .update-btn:hover {
            background: #1b5e20;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-new {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-done {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .status-archived {
            background: #fff3e0;
            color: #f57c00;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1><i class="fas fa-briefcase"></i> Job Applications</h1>
        <div class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="contact-submissions.php"><i class="fas fa-envelope"></i> Contact Messages</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h2 class="page-title">Job Applications (<?php echo count($jobs); ?>)</h2>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
        
        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="?filter=all" class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> All (<?php echo $mysqli->query("SELECT COUNT(*) as count FROM job_applications")->fetch_assoc()['count']; ?>)
            </a>
            <a href="?filter=new" class="filter-tab <?php echo $filter === 'new' ? 'active' : ''; ?>">
                <i class="fas fa-circle"></i> New (<?php echo $mysqli->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'new'")->fetch_assoc()['count']; ?>)
            </a>
            <a href="?filter=done" class="filter-tab <?php echo $filter === 'done' ? 'active' : ''; ?>">
                <i class="fas fa-check-circle"></i> Done (<?php echo $mysqli->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'done'")->fetch_assoc()['count']; ?>)
            </a>
            <a href="?filter=archived" class="filter-tab <?php echo $filter === 'archived' ? 'active' : ''; ?>">
                <i class="fas fa-archive"></i> Archived (<?php echo $mysqli->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'archived'")->fetch_assoc()['count']; ?>)
            </a>
        </div>
        
        <?php if (count($jobs) > 0): ?>
            <div class="applications-table">
                <div class="table-header">
                    <i class="fas fa-list"></i> Job Application Submissions
                </div>
                
                <?php foreach ($jobs as $job): ?>
                    <div class="application-item">
                        <div class="application-header">
                            <div class="application-name">
                                <?php echo htmlspecialchars($job['first_name'] . ' ' . $job['last_name']); ?>
                            </div>
                            <div class="application-date">
                                <i class="fas fa-calendar"></i> <?php echo date('M j, Y g:i A', strtotime($job['created_at'])); ?>
                            </div>
                        </div>
                        
                        <div class="position-badge">
                            <i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($job['position']); ?>
                        </div>
                        
                        <div class="application-details">
                            <div class="detail-item">
                                <div class="detail-label">Email Address</div>
                                <div class="detail-value"><?php echo htmlspecialchars($job['email']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Mobile Number</div>
                                <div class="detail-value"><?php echo htmlspecialchars($job['mobile']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Full Name</div>
                                <div class="detail-value"><?php echo htmlspecialchars($job['name']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">IP Address</div>
                                <div class="detail-value">
                                    <?php echo isset($job['ip']) && $job['ip'] !== null ? htmlspecialchars($job['ip']) : '<span style="color:#888;font-style:italic;">N/A</span>'; ?>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!empty($job['message'])): ?>
                            <div class="resume-section">
                                <div class="resume-label">Cover Message:</div>
                                <div class="detail-value"><?php echo nl2br(htmlspecialchars($job['message'])); ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($job['resume_path'])): ?>
                            <div class="resume-section">
                                <div class="resume-label">Resume File:</div>
                                <a href="../<?php echo htmlspecialchars($job['resume_path']); ?>" target="_blank" class="resume-link">
                                    <i class="fas fa-download"></i> Download Resume
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Status Management -->
                        <div class="status-management">
                            <div class="current-status">
                                <strong>Status:</strong> 
                                <span class="status-badge status-<?php echo $job['status']; ?>">
                                    <?php echo ucfirst($job['status']); ?>
                                </span>
                            </div>
                            <form method="POST" class="status-form">
                                <input type="hidden" name="id" value="<?php echo $job['id']; ?>">
                                <select name="status" class="status-select">
                                    <option value="new" <?php echo $job['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                    <option value="done" <?php echo $job['status'] === 'done' ? 'selected' : ''; ?>>Mark as Done</option>
                                    <option value="archived" <?php echo $job['status'] === 'archived' ? 'selected' : ''; ?>>Archive</option>
                                </select>
                                <button type="submit" name="update_status" class="update-btn">
                                    <i class="fas fa-save"></i> Update
                                </button>
                            </form>
                                <?php if ($job['status'] === 'archived'): ?>
                                    <form method="POST" class="delete-form" style="margin-left:1rem;">
                                        <input type="hidden" name="id" value="<?php echo $job['id']; ?>">
                                        <button type="submit" name="delete_job" class="update-btn" style="background:#c62828;">
                                            <i class="fas fa-trash"></i> Delete Permanently
                                        </button>
                                    </form>
                                <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="applications-table">
                <div class="no-data">
                    <i class="fas fa-briefcase" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                    <p>No job applications have been submitted yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<!-- Custom Modal for Delete Confirmation -->
<div id="deleteModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:2rem 2.5rem;border-radius:10px;box-shadow:0 4px 24px rgba(0,0,0,0.2);max-width:350px;text-align:center;position:relative;">
        <div style="font-size:1.2rem;font-weight:bold;color:#c62828;margin-bottom:1rem;">
            <i class="fas fa-exclamation-triangle" style="color:#c62828;font-size:2rem;"></i><br>
            Permanently Delete?
        </div>
        <div style="color:#333;margin-bottom:1.5rem;">Are you sure you want to permanently delete this submission?</div>
        <button id="modalYes" style="background:#c62828;color:#fff;padding:0.5rem 1.5rem;border:none;border-radius:5px;font-weight:bold;margin-right:1rem;cursor:pointer;">Yes, Delete</button>
        <button id="modalCancel" style="background:#eee;color:#333;padding:0.5rem 1.5rem;border:none;border-radius:5px;font-weight:bold;cursor:pointer;">Cancel</button>
    </div>
</div>
<script>
let pendingDeleteForm = null;
document.querySelectorAll('.delete-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
                e.preventDefault();
                pendingDeleteForm = form;
                document.getElementById('deleteModal').style.display = 'flex';
        });
});
document.getElementById('modalYes').onclick = function() {
        if (pendingDeleteForm) pendingDeleteForm.submit();
        document.getElementById('deleteModal').style.display = 'none';
};
document.getElementById('modalCancel').onclick = function() {
        document.getElementById('deleteModal').style.display = 'none';
        pendingDeleteForm = null;
};
</script>
