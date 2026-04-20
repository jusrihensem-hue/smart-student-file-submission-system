<?php
session_start();
require '../includes/db.php';

// Access Control: Ensure only Students can access this page 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php'; // Reusable component 
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between align-items-center mb-4">
            <h2>Student Dashboard</h2>
            <a href="student_submit.php" class="btn btn-primary">Upload New Assignment</a>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" id="liveSearch" class="form-control" placeholder="Search your files by name...">
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>File Name</th>
                        <th>Size (KB)</th>
                        <th>Upload Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="fileTableBody">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('liveSearch');
        const tableBody = document.getElementById('fileTableBody');

        // Fetch API for Live Search 
        function performSearch(query = '') {
            fetch(`../search.php?q=${query}`)
                .then(response => response.text())
                .then(data => {
                    tableBody.innerHTML = data;
                });
        }

        // Initial load of files
        performSearch();

        // Trigger search on typing 
        searchInput.addEventListener('input', function() {
            performSearch(this.value);
        });
    });
</script>

<?php include '../includes/footer.php'; 
?>