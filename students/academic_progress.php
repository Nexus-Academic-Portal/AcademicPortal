<?php
session_start();
include '../db.php';
include 'session_manager.php';

// Check if student is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$student_id = $_SESSION['user_id'];

try {
    // Get student's subjects and grades
    $query = "SELECT s.id as subject_id, s.subject_code, s.subject_name, 
                     g.prelim, g.midterm, g.finals
              FROM subjects s 
              LEFT JOIN grades g ON s.id = g.subject_id 
              WHERE s.student_id = ? 
              ORDER BY s.subject_code";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $subjects = [];
    $overall_progress = 0;
    $total_subjects = 0;
    $at_risk_subjects = 0;
    $excelling_subjects = 0;
    
    while ($row = $result->fetch_assoc()) {
        $subject_id = $row['subject_id'];
        $prelim = $row['prelim'];
        $midterm = $row['midterm'];
        $finals = $row['finals'];
        
        // Calculate current progress and predictions
        $current_gpa = 0;
        $predicted_final = 0;
        $status = 'on_track';
        $improvement_needed = false;
        
        if ($prelim !== null && $midterm !== null) {
            // Both prelim and midterm available
            $current_gpa = ($prelim + $midterm) / 2;
            $predicted_final = $current_gpa; // Simple prediction based on current trend
            
            if ($current_gpa > 3.0) {
                $status = 'at_risk';
                $improvement_needed = true;
                $at_risk_subjects++;
            } elseif ($current_gpa <= 2.0) {
                $status = 'excelling';
                $excelling_subjects++;
            }
            
        } elseif ($prelim !== null) {
            // Only prelim available
            $current_gpa = $prelim;
            $predicted_final = $prelim; // Assume same trend
            
            if ($prelim > 3.0) {
                $status = 'caution';
                $improvement_needed = true;
            }
        }
        
        $total_subjects++;
        
        $subjects[] = [
            'subject_id' => $subject_id,
            'subject_code' => $row['subject_code'],
            'subject_name' => $row['subject_name'],
            'current_gpa' => $current_gpa,
            'predicted_final' => $predicted_final,
            'status' => $status,
            'improvement_needed' => $improvement_needed,
            'has_prelim' => $prelim !== null,
            'has_midterm' => $midterm !== null,
            'has_finals' => $finals !== null
        ];
    }
    
    // Calculate overall progress
    if ($total_subjects > 0) {
        $overall_progress = min(100, ($total_subjects * 33.33)); // Rough estimate based on available grades
    }
    
    // Generate recommendations
    $recommendations = [];
    
    if ($at_risk_subjects > 0) {
        $recommendations[] = [
            'type' => 'warning',
            'message' => 'You have ' . $at_risk_subjects . ' subject(s) at risk of failing. Focus on these subjects immediately.',
            'action' => 'Review study materials and seek help from instructors'
        ];
    }
    
    if ($excelling_subjects > 0) {
        $recommendations[] = [
            'type' => 'success',
            'message' => 'Great job! You have ' . $excelling_subjects . ' subject(s) where you\'re excelling.',
            'action' => 'Maintain your current study habits'
        ];
    }
    
    if ($total_subjects === 0) {
        $recommendations[] = [
            'type' => 'info',
            'message' => 'No subjects found. Please contact your administrator.',
            'action' => 'Check with your course advisor'
        ];
    }
    
    // Calculate semester completion percentage
    $completed_grades = 0;
    $total_possible_grades = $total_subjects * 3; // 3 grades per subject
    
    foreach ($subjects as $subject) {
        if ($subject['has_prelim']) $completed_grades++;
        if ($subject['has_midterm']) $completed_grades++;
        if ($subject['has_finals']) $completed_grades++;
    }
    
    $semester_completion = $total_possible_grades > 0 ? round(($completed_grades / $total_possible_grades) * 100) : 0;
    
    echo json_encode([
        'success' => true,
        'data' => [
            'subjects' => $subjects,
            'overall_progress' => $overall_progress,
            'semester_completion' => $semester_completion,
            'total_subjects' => $total_subjects,
            'at_risk_subjects' => $at_risk_subjects,
            'excelling_subjects' => $excelling_subjects,
            'recommendations' => $recommendations,
            'milestones' => [
                'deans_list_eligible' => $excelling_subjects >= ($total_subjects * 0.8),
                'needs_attention' => $at_risk_subjects > 0,
                'on_track' => $at_risk_subjects === 0 && $total_subjects > 0
            ]
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Academic progress error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching academic progress: ' . $e->getMessage()
    ]);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Progress - Nexus Portal</title>
    <link rel="stylesheet" href="designs/home.css">
    <link rel="stylesheet" href="designs/academic_progress.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .main-content {
            animation: pageFadeIn 0.8s ease-out;
        }
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebar-overlay"></div>
    <div class="hamburger-btn" id="hamburger-btn">
        <i class="fas fa-bars"></i>
    </div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="../images/olshco.jpg" alt="Logo" class="sidebar-logo">
            <h3>NEXUS <span>Academic Portal</span></h3>
        </div>
        <ul class="nav-links">
            <li><a href="home.php"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
            <li><a href="subjects.php"><i class="fas fa-book"></i> <span>Subjects</span></a></li>
            <li><a href="view_grades.php"><i class="fas fa-file-invoice"></i> <span>View Grades</span></a></li>
            <li><a href="announcements.php"><i class="fas fa-bullhorn"></i> <span>Announcements</span></a></li>
            <li><a href="events.php"><i class="fas fa-calendar-alt"></i> <span>Events</span></a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> <span>My Profile</span></a></li>
            <li><a href="about.php"><i class="fas fa-users"></i> <span>About Us</span></a></li>
            <li><a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </nav>

    <main class="main-content">
        <header class="top-header">
            <div class="user-info">
                <span>Academic <strong>Progress</strong></span>
            </div>
        </header>

        <section class="content-body">
            <div class="progress-container">
                <div class="progress-header">
                    <h2><i class="fas fa-chart-line"></i> Academic Progress</h2>
                    <p>Track your performance and get personalized recommendations</p>
                </div>

                <div class="progress-grid">
                    <div class="progress-card">
                        <div class="card-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="card-content">
                            <h3>Total Subjects</h3>
                            <div class="stat-value" id="totalSubjects">0</div>
                        </div>
                    </div>

                    <div class="progress-card">
                        <div class="card-icon warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="card-content">
                            <h3>At Risk</h3>
                            <div class="stat-value warning" id="atRiskSubjects">0</div>
                        </div>
                    </div>

                    <div class="progress-card">
                        <div class="card-icon success">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="card-content">
                            <h3>Excelling</h3>
                            <div class="stat-value success" id="excellingSubjects">0</div>
                        </div>
                    </div>

                    <div class="progress-card">
                        <div class="card-icon info">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="card-content">
                            <h3>Semester Progress</h3>
                            <div class="stat-value" id="semesterProgress">0%</div>
                        </div>
                    </div>
                </div>

                <div class="progress-details">
                    <div class="subjects-list">
                        <h3>Subject Performance</h3>
                        <div id="subjectsContainer" class="subjects-grid">
                            <!-- Subjects will be loaded here -->
                        </div>
                    </div>

                    <div class="recommendations">
                        <h3>Recommendations</h3>
                        <div id="recommendationsContainer" class="recommendations-list">
                            <!-- Recommendations will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        const btn = document.getElementById('hamburger-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            const icon = btn.querySelector('i');
            if (sidebar.classList.contains('active')) { icon.classList.replace('fa-bars', 'fa-times'); } 
            else { icon.classList.replace('fa-times', 'fa-bars'); }
        }
        btn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        // Load academic progress data
        async function loadAcademicProgress() {
            try {
                const response = await fetch('academic_progress.php');
                const data = await response.json();
                
                if (data.success) {
                    const progress = data.data;
                    
                    // Update statistics
                    document.getElementById('totalSubjects').textContent = progress.total_subjects;
                    document.getElementById('atRiskSubjects').textContent = progress.at_risk_subjects;
                    document.getElementById('excellingSubjects').textContent = progress.excelling_subjects;
                    document.getElementById('semesterProgress').textContent = progress.semester_completion + '%';
                    
                    // Update subjects grid
                    const subjectsContainer = document.getElementById('subjectsContainer');
                    subjectsContainer.innerHTML = '';
                    
                    if (progress.subjects.length > 0) {
                        progress.subjects.forEach(subject => {
                            const subjectCard = document.createElement('div');
                            subjectCard.className = 'subject-card ' + subject.status;
                            
                            const statusIcon = subject.status === 'at_risk' ? 'fa-exclamation-triangle warning' : 
                                               subject.status === 'excelling' ? 'fa-star success' : 'fa-check-circle';
                            const statusColor = subject.status === 'at_risk' ? 'warning' : 
                                               subject.status === 'excelling' ? 'success' : 'info';
                            
                            subjectCard.innerHTML = `
                                <div class="subject-header">
                                    <div class="subject-code">${subject.subject_code}</div>
                                    <i class="fas ${statusIcon}"></i>
                                </div>
                                <div class="subject-name">${subject.subject_name}</div>
                                <div class="subject-stats">
                                    <div class="stat-item">
                                        <span class="stat-label">Current GPA:</span>
                                        <span class="stat-value ${statusColor}">${subject.current_gpa.toFixed(2)}</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-label">Predicted Final:</span>
                                        <span class="stat-value">${subject.predicted_final.toFixed(2)}</span>
                                    </div>
                                </div>
                                <div class="subject-status ${subject.status}">
                                    <span class="status-text">${subject.status.replace('_', ' ')}</span>
                                </div>
                            `;
                            
                            subjectsContainer.appendChild(subjectCard);
                        });
                    } else {
                        subjectsContainer.innerHTML = '<div class="no-data">No subjects found</div>';
                    }
                    
                    // Update recommendations
                    const recommendationsContainer = document.getElementById('recommendationsContainer');
                    recommendationsContainer.innerHTML = '';
                    
                    if (progress.recommendations.length > 0) {
                        progress.recommendations.forEach(rec => {
                            const recCard = document.createElement('div');
                            recCard.className = 'recommendation-card ' + rec.type;
                            
                            const recIcon = rec.type === 'warning' ? 'fa-exclamation-triangle' : 
                                           rec.type === 'success' ? 'fa-star' : 'fa-info-circle';
                            
                            recCard.innerHTML = `
                                <div class="rec-header">
                                    <i class="fas ${recIcon}"></i>
                                    <h4>${rec.message}</h4>
                                </div>
                                <div class="rec-action">
                                    <strong>Action:</strong> ${rec.action}
                                </div>
                            `;
                            
                            recommendationsContainer.appendChild(recCard);
                        });
                    } else {
                        recommendationsContainer.innerHTML = '<div class="no-data">No recommendations at this time</div>';
                    }
                    
                } else {
                    console.error('Error loading academic progress:', data.message);
                }
            } catch (error) {
                console.error('Error fetching academic progress:', error);
            }
        }

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', loadAcademicProgress);
    </script>

    <!-- AFK Detector Script -->
    <script src="afk_detector.js"></script>
</body>
</html>
