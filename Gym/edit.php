<?php
require 'db.php';

//  GET THE RECORD TO EDIT
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM personal_records WHERE id = ?");
    $stmt->execute([$id]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    
    if (!$record) {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}

//  UPDATE THE RECORD (When form is submitted)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exercise = $_POST['exercise_name'];
    $weight = $_POST['weight'];
    $reps = $_POST['reps'];
    $date = $_POST['record_date'];
    $id = $_POST['id']; // Hidden field

    $sql = "UPDATE personal_records SET exercise_name=?, weight=?, reps=?, record_date=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$exercise, $weight, $reps, $date, $id]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit PR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <style>
    body { background-color: #121212; color: #ffffff; }
    
    .card { background-color: #1e1e1e; border: 1px solid #333; }
    
    /* FORCE WHITE TEXT FOR HEADINGS */
    h2 { color: #ffffff !important; }
    
    /* FORCE WHITE LABELS */
    label { color: #ffffff !important; font-weight: bold; margin-bottom: 5px; }
    
    /* FIX INPUT FIELDS */
    .form-control {
        background-color: #2c2c2c !important; 
        border: 1px solid #555 !important;
        color: #ffffff !important; /* White text inside input */
    }
    
    /* When you click the input */
    .form-control:focus {
        background-color: #333 !important;
        color: #ffffff !important;
        border-color: #00ff88 !important;
        box-shadow: none !important;
    }
    
    /* Cancel Link */
    .text-secondary { color: #aaaaaa !important; }
</style>


</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4" style="background-color: #1e1e1e; border: 1px solid #333;">
                    <h2 class="mb-4">✏️ Edit Record</h2>
                    
                    <form method="POST">
                        <!-- HIDDEN ID: Vital for telling SQL which row to update -->
                        <input type="hidden" name="id" value="<?php echo $record['id']; ?>">

                        <div class="mb-3">
                            <label>Exercise Name</label>
                            <input type="text" name="exercise_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($record['exercise_name']); ?>" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col">
                                <label>Weight (kg)</label>
                                <input type="number" step="0.5" name="weight" class="form-control" 
                                       value="<?php echo $record['weight']; ?>" required>
                            </div>
                            <div class="col">
                                <label>Reps</label>
                                <input type="number" name="reps" class="form-control" 
                                       value="<?php echo $record['reps']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label>Date</label>
                            <input type="date" name="record_date" class="form-control" 
                                   value="<?php echo $record['record_date']; ?>" required>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-bold">Update Record</button>
                        <a href="index.php" class="btn btn-link w-100 mt-2 text-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
