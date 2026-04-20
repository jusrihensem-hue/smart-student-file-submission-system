<?php
session_start();
require '../includes/db.php';

// Access Control 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Upload Assignment</h4>
            </div>
            <div class="card-body">
                <form action="student_submit_logic.php" method="POST" enctype="multipart/form-data" id="uploadForm">
                    <div class="mb-3">
                        <label for="assignment" class="form-label">Select PDF File</label>
                        <input type="file" name="assignment" id="assignment" class="form-control" accept=".pdf" required>
                        <div class="form-text text-danger" id="errorMsg"></div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">Upload File</button>
                        <a href="student_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
[cite_start]// Client-side Validation 
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('assignment');
    const errorMsg = document.getElementById('errorMsg');
    const file = fileInput.files[0];

    if (file) {
        // Check file type 
        if (file.type !== "application/pdf") {
            e.preventDefault();
            errorMsg.innerText = "Error: Only PDF files are allowed.";
            return;
        }

        // Check file size (2MB = 2,097,152 bytes) 
        if (file.size > 2097152) {
            e.preventDefault();
            errorMsg.innerText = "Error: File size must be less than 2MB.";
            return;
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>