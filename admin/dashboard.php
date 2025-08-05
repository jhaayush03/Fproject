<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Database configuration
$host = 'localhost';
$dbname = 'educonnect_db';
$username = 'root';
$password = '';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Handle delete submission
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("DELETE FROM contact_submissions WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        
        $success_message = "Submission deleted successfully!";
    } catch (PDOException $e) {
        $error_message = "Error deleting submission: " . $e->getMessage();
    }
}

// Fetch submissions
$submissions = [];
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY submission_date DESC");
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If database fails, try to read from JSON file
    $filename = '../contact_submissions.json';
    if (file_exists($filename)) {
        $submissions = json_decode(file_get_contents($filename), true) ?? [];
    }
    $error_message = "Database connection failed. Showing data from backup file.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EduConnect</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            color: #333;
        }

        .header {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 2rem;
            color: #2563eb;
            margin-bottom: 0.5rem;
        }

        .stat-card h3 {
            font-size: 2rem;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .submissions-section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .section-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .section-header h2 {
            color: #1f2937;
            font-size: 1.5rem;
        }

        .export-btn {
            background: #10b981;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .export-btn:hover {
            background: #059669;
        }

        .submissions-table {
            width: 100%;
            border-collapse: collapse;
        }

        .submissions-table th,
        .submissions-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .submissions-table th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
        }

        .submissions-table tr:hover {
            background: #f9fafb;
        }

        .action-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #dc2626;
        }

        .message {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #d1d5db;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .header {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .submissions-table {
                font-size: 0.9rem;
            }

            .submissions-table th,
            .submissions-table td {
                padding: 0.5rem;
            }

            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-label {
            font-weight: 600;
            color: #374151;
        }

        .detail-value {
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-graduation-cap"></i> EduConnect Admin Dashboard</h1>
        <div class="header-actions">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            <a href="?logout=1" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <div class="container">
        <?php if (isset($success_message)): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-stats">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo count($submissions); ?></h3>
                <p>Total Submissions</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-day"></i>
                <h3><?php echo count(array_filter($submissions, function($s) { return date('Y-m-d') === date('Y-m-d', strtotime($s['submission_date'])); })); ?></h3>
                <p>Today's Submissions</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-envelope"></i>
                <h3><?php echo count(array_unique(array_column($submissions, 'student_email'))); ?></h3>
                <p>Unique Students</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <h3><?php echo count(array_filter($submissions, function($s) { return date('Y-m-d', strtotime($s['submission_date'])) >= date('Y-m-d', strtotime('-7 days')); })); ?></h3>
                <p>This Week</p>
            </div>
        </div>

        <div class="submissions-section">
            <div class="section-header">
                <h2><i class="fas fa-list"></i> Contact Form Submissions</h2>
                <button class="export-btn" onclick="exportToCSV()">
                    <i class="fas fa-download"></i> Export CSV
                </button>
            </div>

            <?php if (empty($submissions)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>No submissions yet</h3>
                    <p>Contact form submissions will appear here once students start submitting.</p>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table class="submissions-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Class</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($submissions as $submission): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($submission['id'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($submission['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['student_email']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['student_phone']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['class']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($submission['submission_date'])); ?></td>
                                    <td>
                                        <button class="action-btn" onclick="viewDetails(<?php echo htmlspecialchars(json_encode($submission)); ?>)">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <button class="action-btn" onclick="deleteSubmission(<?php echo $submission['id'] ?? 'null'; ?>)">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal for viewing submission details -->
    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Submission Details</h2>
            <div id="submissionDetails"></div>
        </div>
    </div>

    <script>
        // Modal functionality
        const modal = document.getElementById('detailsModal');
        const span = document.getElementsByClassName('close')[0];

        span.onclick = function() {
            modal.style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        function viewDetails(submission) {
            const detailsDiv = document.getElementById('submissionDetails');
            detailsDiv.innerHTML = `
                <div class="detail-row">
                    <span class="detail-label">Student Name:</span>
                    <span class="detail-value">${submission.student_name}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Student Email:</span>
                    <span class="detail-value">${submission.student_email}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Student Phone:</span>
                    <span class="detail-value">${submission.student_phone}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Parents Phone:</span>
                    <span class="detail-value">${submission.parents_phone}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Address:</span>
                    <span class="detail-value">${submission.address}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Class:</span>
                    <span class="detail-value">${submission.class}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Submission Date:</span>
                    <span class="detail-value">${new Date(submission.submission_date).toLocaleString()}</span>
                </div>
            `;
            modal.style.display = 'block';
        }

        function deleteSubmission(id) {
            if (confirm('Are you sure you want to delete this submission?')) {
                window.location.href = `?delete=${id}`;
            }
        }

        function exportToCSV() {
            const submissions = <?php echo json_encode($submissions); ?>;
            if (submissions.length === 0) {
                alert('No data to export');
                return;
            }

            const headers = ['ID', 'Student Name', 'Student Email', 'Student Phone', 'Parents Phone', 'Address', 'Class', 'Submission Date'];
            const csvContent = [
                headers.join(','),
                ...submissions.map(submission => [
                    submission.id || 'N/A',
                    `"${submission.student_name}"`,
                    submission.student_email,
                    submission.student_phone,
                    submission.parents_phone,
                    `"${submission.address}"`,
                    submission.class,
                    submission.submission_date
                ].join(','))
            ].join('\n');

            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `contact_submissions_${new Date().toISOString().split('T')[0]}.csv`;
            a.click();
            window.URL.revokeObjectURL(url);
        }

        // Auto-refresh every 30 seconds
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html> 