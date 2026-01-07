<?php
require 'db.php';

// If the user clicked "Submit" (POST request)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect data from the form
    $exercise = $_POST['exercise_name'];
    $weight = $_POST['weight'];
    $reps = $_POST['reps'];
    $date = $_POST['record_date'];

    // 2. Prepare the SQL (This prevents hacking/SQL Injection)
    $sql = "INSERT INTO personal_records (exercise_name, weight, reps, record_date) VALUES (?, ?, ?, ?)";
    $stmt= $pdo->prepare($sql);
    
    // 3. Execute the SQL with the data
    $stmt->execute([$exercise, $weight, $reps, $date]);

    // 4. Go back to the index
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New PR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* MAIN DARK THEME */
        body { 
            background-color: #121212 !important; 
            color: #ffffff !important; 
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center; /* Vertically center the form */
        }
        
        /* CARD STYLING */
        .card { 
            background-color: #1e1e1e; 
            border: 1px solid #333; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border-radius: 12px;
        }
        
        h2 { 
            color: #ffffff !important; 
            font-weight: 700; 
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        /* INPUT FIELDS - HIGH VISIBILITY */
        label { 
            color: #dddddd !important; 
            font-weight: 600; 
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .form-control {
            background-color: #2c2c2c !important; 
            border: 1px solid #444 !important;
            color: #ffffff !important; 
            padding: 12px;
            font-size: 1rem;
        }
        
        .form-control:focus {
            background-color: #333 !important;
            color: #ffffff !important;
            border-color: #00ff88 !important;
            box-shadow: 0 0 0 4px rgba(0, 255, 136, 0.1) !important;
        }
        
        /* BUTTONS */
        .btn-success {
            background-color: #00ff88;
            border: none;
            color: #000;
            font-weight: 800;
            padding: 12px;
            font-size: 1.1rem;
            margin-top: 1rem;
        }
        
        .btn-success:hover {
            background-color: #00cc6a;
            color: #000;
            transform: translateY(-2px);
        }
        
        /* CANCEL LINK */
        .text-secondary { 
            color: #888 !important; 
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 15px;
            font-weight: 500;
        }
        .text-secondary:hover { color: #fff !important; }

        
.form-control::placeholder {
    color: #888888 !important; 
    opacity: 1; 
}

    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4" style="background-color: #1e1e1e; border: 1px solid #333;">
                    <h2 class="mb-4">Add New Record</h2>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Exercise Name</label>
                            <input type="text" name="exercise_name" class="form-control" placeholder="e.g. Deadlift" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col">
                                <label>Weight (kg)</label>
                                <input type="number" step="0.5" name="weight" class="form-control" placeholder="100.5" required>
                            </div>
                            <div class="col">
                                <label>Reps</label>
                                <input type="number" name="reps" class="form-control" placeholder="1" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label>Date</label>
                            <input type="date" name="record_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold" style="background-color: #00ff88; color: #000; border:none;">💾 Save Record</button>
                        <a href="index.php" class="btn btn-link w-100 mt-2 text-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
