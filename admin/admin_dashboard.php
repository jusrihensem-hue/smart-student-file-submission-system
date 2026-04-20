<?php
session_start();
require '../includes/db.php';

// Role-based access control 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard: All Submissions</h2>
        <div class="col-md-4">
            <input type="text" id="liveSearch" class="form-control" placeholder="Search by student name or file...">
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Student Name</th>
                        <th>Original File Name</th>
                        <th>File Size</th>
                        <th>Upload Date</th>
                        <th class="text-center">Actions</th>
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

        function loadFiles(query = '') {
            fetch(`../search.php?q=${query}`)
                .then(response => response.text())
                .then(data => {
                    tableBody.innerHTML = data;
                });
        }

        // Initial load
        loadFiles();

        // Live search listener
        searchInput.addEventListener('input', function() {
            loadFiles(this.value);
        });
    });
</script>

<?php include '../includes/footer.php'; ?>