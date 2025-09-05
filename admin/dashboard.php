<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit();
}

// Include database connection
require_once '../includes/config.php';

        // Get counts
        $contact_count = $mysqli->query("SELECT COUNT(*) as count FROM contact_messages")->fetch_assoc()['count'];
        $job_count = $mysqli->query("SELECT COUNT(*) as count FROM job_applications")->fetch_assoc()['count'];
        
        // Get status counts
        $contact_new = $mysqli->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'")->fetch_assoc()['count'];
        $contact_done = $mysqli->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'done'")->fetch_assoc()['count'];
        $contact_archived = $mysqli->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'archived'")->fetch_assoc()['count'];
        
        $job_new = $mysqli->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'new'")->fetch_assoc()['count'];
        $job_done = $mysqli->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'done'")->fetch_assoc()['count'];
        $job_archived = $mysqli->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'archived'")->fetch_assoc()['count'];

// Get recent submissions
$recent_contacts = $mysqli->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recent_jobs = $mysqli->query("SELECT * FROM job_applications ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sentinel Security</title>
    <link rel="stylesheet" href="../assets/css/style.css">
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
        
        .logout-btn {
            background: #c62828;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .logout-btn:hover {
            background: #b71c1c;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h3 {
            color: #2E7D32;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 1rem;
        }
        
        .recent-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .recent-section h2 {
            color: #2E7D32;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #2E7D32;
            padding-bottom: 0.5rem;
        }
        
        .submission-item {
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: background 0.3s;
        }
        
        .submission-item:hover {
            background: #f9f9f9;
        }
        
        .submission-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .submission-name {
            font-weight: bold;
            color: #333;
        }
        
        .submission-date {
            color: #666;
            font-size: 0.9rem;
        }
        
        .submission-details {
            color: #666;
            font-size: 0.9rem;
        }
        
        .view-all-btn {
            background: #2E7D32;
            color: white;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 1rem;
            transition: background 0.3s;
        }
        
        .view-all-btn:hover {
            background: #1b5e20;
        }
        
        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 2rem;
        }
        
        .status-breakdown {
            margin-top: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .status-item {
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-item.new {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-item.done {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .status-item.archived {
            background: #fff3e0;
            color: #f57c00;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1><i class="fas fa-shield-alt"></i> Admin Dashboard</h1>
        <div class="admin-nav">
            <a href="contact-submissions.php"><i class="fas fa-envelope"></i> Contact Messages</a>
            <a href="job-applications.php"><i class="fas fa-briefcase"></i> Job Applications</a>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="dashboard-grid">
            <div class="stat-card">
                <h3><i class="fas fa-envelope"></i> Contact Messages</h3>
                <div class="stat-number"><?php echo $contact_count; ?></div>
                <div class="stat-label">Total Messages</div>
                <div class="status-breakdown">
                    <span class="status-item new"><?php echo $contact_new; ?> New</span>
                    <span class="status-item done"><?php echo $contact_done; ?> Done</span>
                    <span class="status-item archived"><?php echo $contact_archived; ?> Archived</span>
                </div>
            </div>
            
            <div class="stat-card">
                <h3><i class="fas fa-briefcase"></i> Job Applications</h3>
                <div class="stat-number"><?php echo $job_count; ?></div>
                <div class="stat-label">Total Applications</div>
                <div class="status-breakdown">
                    <span class="status-item new"><?php echo $job_new; ?> New</span>
                    <span class="status-item done"><?php echo $job_done; ?> Done</span>
                    <span class="status-item archived"><?php echo $job_archived; ?> Archived</span>
                </div>
            </div>
        </div>
        
        <div class="recent-section">
            <h2><i class="fas fa-clock"></i> Recent Contact Messages</h2>
            <?php if (count($recent_contacts) > 0): ?>
                <?php foreach ($recent_contacts as $contact): ?>
                    <div class="submission-item">
                        <div class="submission-header">
                            <div class="submission-name"><?php echo htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']); ?></div>
                            <div class="submission-date"><?php echo date('M j, Y g:i A', strtotime($contact['created_at'])); ?></div>
                        </div>
                        <div class="submission-details">
                            <strong>Email:</strong> <?php echo htmlspecialchars($contact['email']); ?><br>
                            <strong>Message:</strong> <?php echo htmlspecialchars(substr($contact['message'], 0, 100)) . (strlen($contact['message']) > 100 ? '...' : ''); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <a href="contact-submissions.php" class="view-all-btn">View All Contact Messages</a>
            <?php else: ?>
                <div class="no-data">No contact messages yet.</div>
            <?php endif; ?>
        </div>
        
        <div class="recent-section">
            <h2><i class="fas fa-clock"></i> Recent Job Applications</h2>
            <?php if (count($recent_jobs) > 0): ?>
                <?php foreach ($recent_jobs as $job): ?>
                    <div class="submission-item">
                        <div class="submission-header">
                            <div class="submission-name"><?php echo htmlspecialchars($job['first_name'] . ' ' . $job['last_name']); ?></div>
                            <div class="submission-date"><?php echo date('M j, Y g:i A', strtotime($job['created_at'])); ?></div>
                        </div>
                        <div class="submission-details">
                            <strong>Position:</strong> <?php echo htmlspecialchars($job['position']); ?><br>
                            <strong>Email:</strong> <?php echo htmlspecialchars($job['email']); ?><br>
                            <strong>Mobile:</strong> <?php echo htmlspecialchars($job['mobile']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <a href="job-applications.php" class="view-all-btn">View All Job Applications</a>
            <?php else: ?>
                <div class="no-data">No job applications yet.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
