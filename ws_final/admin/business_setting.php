<?php
//admin\business_setting.php
include('../includes/header.php');
include('../config/db.php');

/* Admin guard */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

/* HANDLE BACKUP */
if (isset($_POST['backup'])) {
    $tables = [];
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }

    $sqlScript = "";
    foreach ($tables as $table) {
        // Get CREATE TABLE
        $query = $conn->query("SHOW CREATE TABLE $table");
        $row = $query->fetch_row();
        $sqlScript .= "\n\n" . $row[1] . ";\n\n";

        // Get table data
        $query = $conn->query("SELECT * FROM $table");
        $columnCount = $query->field_count;

        while ($rowData = $query->fetch_assoc()) {
            $sqlScript .= "INSERT INTO $table VALUES(";
            $valuesArray = [];
            foreach ($rowData as $value) {
                $valuesArray[] = isset($value) ? "'" . addslashes($value) . "'" : "NULL";
            }
            $sqlScript .= implode(", ", $valuesArray);
            $sqlScript .= ");\n";
        }
    }

    $backupFile = "backup_" . date("Y-m-d_H-i-s") . ".sql";
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename=' . $backupFile);
    echo $sqlScript;
    exit;
}

/* HANDLE RESTORE */
if (isset($_POST['restore'])) {
    if (isset($_FILES['sql_file']) && $_FILES['sql_file']['error'] == 0) {
        $sqlFile = $_FILES['sql_file']['tmp_name'];
        $sqlContent = file_get_contents($sqlFile);
        $sqlCommands = array_filter(array_map('trim', explode(';', $sqlContent)));

        foreach ($sqlCommands as $command) {
            if ($command) {
                $conn->query($command);
            }
        }
        $message = "Database restored successfully!";
    } else {
        $message = "Please select a valid SQL file to restore.";
    }
}
?>

<style>
    body {
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        background-color: #f5f7fb;
    }

    h2 {
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .card-box {
        background: #ffffff;
        border-radius: 18px;
        padding: 2rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
    }

    .card-box label {
        font-weight: 500;
    }

    .btn {
        font-weight: 500;
    }
</style>

<div class="container d-flex justify-content-center">
    <div style="width: 100%; max-width: 700px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Database Backup & Restore</h2>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="card-box">
            <!-- Backup Form -->
            <form method="POST" class="mb-4">
                <button type="submit" name="backup" class="btn btn-success">Backup Database</button>
                <p class="mt-2 text-muted">Click to download a full database backup as SQL.</p>
            </form>

            <hr>

            <!-- Restore Form -->
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="sql_file" class="form-label">Restore Database (.sql file)</label>
                    <input type="file" name="sql_file" class="form-control" accept=".sql" required>
                </div>
                <button type="submit" name="restore" class="btn btn-primary">Restore Database</button>
                <p class="mt-2 text-muted">Upload a SQL backup to restore your database. <strong>Warning:</strong> This will overwrite current data.</p>
            </form>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>