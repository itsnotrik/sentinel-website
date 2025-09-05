<?php
// Database update script to add status columns
require_once '../includes/config.php';

try {
    // Add status column to contact_messages table
    $sql1 = "ALTER TABLE contact_messages ADD COLUMN status VARCHAR(20) DEFAULT 'new' AFTER message";
    if ($mysqli->query($sql1)) {
        echo "✓ Added status column to contact_messages table<br>";
    } else {
        echo "⚠ Status column may already exist in contact_messages table<br>";
    }
    
    // Add status column to job_applications table
    $sql2 = "ALTER TABLE job_applications ADD COLUMN status VARCHAR(20) DEFAULT 'new' AFTER message";
    if ($mysqli->query($sql2)) {
        echo "✓ Added status column to job_applications table<br>";
    } else {
        echo "⚠ Status column may already exist in job_applications table<br>";
    }
    
    // Add updated_at column to both tables
    $sql3 = "ALTER TABLE contact_messages ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER status";
    if ($mysqli->query($sql3)) {
        echo "✓ Added updated_at column to contact_messages table<br>";
    } else {
        echo "⚠ updated_at column may already exist in contact_messages table<br>";
    }
    
    $sql4 = "ALTER TABLE job_applications ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER status";
    if ($mysqli->query($sql4)) {
        echo "✓ Added updated_at column to job_applications table<br>";
    } else {
        echo "⚠ updated_at column may already exist in job_applications table<br>";
    }
    
    echo "<br><strong>Database update completed successfully!</strong><br>";
    echo "<a href='dashboard.php'>Go to Admin Dashboard</a>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
