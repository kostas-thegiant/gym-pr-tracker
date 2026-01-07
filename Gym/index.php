<?php
require 'db.php';
// Get all records from DB, ordered by date (newest first)
$stmt = $pdo->query("SELECT * FROM personal_records ORDER BY record_date DESC");
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* MAIN DARK MODE THEME */
        body { 
            background-color: #121212 !important; 
            color: #ffffff !important; 
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
        }
        
        /* HEADER STYLES */
        .header-section {
            background-color: #1a1a1a;
            border-bottom: 1px solid #333;
            padding: 2rem 0;
            margin-bottom: 3rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }
        
        h1 { font-weight: 700; color: #fff; margin-bottom: 0.5rem; }
        .subtitle { color: #aaaaaa; font-size: 1rem; margin-bottom: 0; }
        
        /* CARD STYLES */
        .card { 
            background-color: #1e1e1e; 
            border: 1px solid #333; 
            border-radius: 12px;
            height: 100%; /* Ensures cards are same height */
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 255, 136, 0.1);
            border-color: #00ff88;
        }
        
        .card-body { padding: 1.5rem; }
        
        .card-title { 
            color: #ffffff; 
            font-weight: 700; 
            font-size: 1.4rem; 
            margin-bottom: 1rem;
        }
        
        /* NEON TEXT FIX */
        .text-neon { 
            color: #00ff88; 
            font-weight: 800; 
            font-size: 2.2rem;
            text-shadow: 0 0 15px rgba(0, 255, 136, 0.2);
            line-height: 1;
        }
        
        /* DETAILS TEXT FIX */
        .text-reps { color: #dddddd; font-size: 1.1rem; font-weight: 500; }
        .text-date { color: #999999; font-size: 0.9rem; margin-top: 8px; display: block; }
        
        /* BUTTON STYLES */
        .btn-add {
            background-color: #00ff88;
            color: #000;
            font-weight: 800;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-add:hover { background-color: #00cc6a; color: #000; box-shadow: 0 0 10px rgba(0,255,136,0.4); }
        
        .btn-edit { color: #ffc107; border-color: #ffc107; }
        .btn-edit:hover { background-color: #ffc107; color: #000; }
        
        .btn-delete { color: #dc3545; border-color: #dc3545; }
        .btn-delete:hover { background-color: #dc3545; color: #fff; }
        
        /* FOOTER */
        .project-footer {
            margin-top: 4rem;
            padding: 2rem;
            text-align: center;
            color: #555;
            border-top: 1px solid #222;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1>🏋️ Gym Tracker</h1>
                    <p class="subtitle">My Personal Record Database</p>
                </div>
                <div>
                    <a href="create.php" class="btn btn-add">+ New PR</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container pb-5">
        <div class="row g-4"> <!-- g-4 adds nice gap between cards -->
            
            <?php foreach ($records as $r): ?>
                <div class="col-md-4 col-sm-6"> <!-- Responsive Grid -->
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <!-- Title -->
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title"><?php echo htmlspecialchars($r['exercise_name']); ?></h5>
                            </div>
                            
                            <!-- Big Neon Weight -->
                            <div class="mb-2">
                                <span class="text-neon"><?php echo $r['weight']; ?> kg</span>
                            </div>
                            
                            <!-- Reps & Date -->
                            <p class="text-reps mb-0">× <?php echo $r['reps']; ?> reps</p>
                            <small class="text-date">📅 <?php echo date('M d, Y', strtotime($r['record_date'])); ?></small>
                            
                            <hr style="border-color: #333; margin: 1.5rem 0;">
                            
                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <a href="edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-warning w-50 fw-bold">✏️ Edit</a>
                                <button onclick="confirmDelete(<?php echo $r['id']; ?>)" class="btn btn-sm btn-outline-danger w-50 fw-bold">🗑 Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Empty State (Shows if no records exist) -->
            <?php if (empty($records)): ?>
                <div class="col-12 text-center py-5">
                    <h3 class="text-muted">No records yet! Start lifting. 💪</h3>
                </div>
            <?php endif; ?>

        </div>
        
        <div class="project-footer">
            <p class="mb-1 fw-bold">A full-stack CRUD application showcasing database operations and responsive design.</p>
            <small>Built with PHP, MySQL & Bootstrap • 2026
    </div>

    <!-- Delete Logic -->
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Delete this PR?',
                text: "This action cannot be undone.",
                icon: 'warning',
                background: '#1e1e1e',
                color: '#fff',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#444',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete.php?id=' + id;
                }
            })
        }
    </script>
</body>
</html>
