<?php
require_once 'auth_check.php';
requireAdmin();
include '../config.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM alumni WHERE id = $id");
    header("Location: manage_alumni.php");
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $graduation_year = mysqli_real_escape_string($conn, $_POST['graduation_year']);
    $branch = mysqli_real_escape_string($conn, $_POST['branch']);
    $profession = mysqli_real_escape_string($conn, $_POST['profession']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $current_position = mysqli_real_escape_string($conn, $_POST['current_position']);
    $linkedin = mysqli_real_escape_string($conn, $_POST['linkedin']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id > 0) {
        $query = "UPDATE alumni SET 
                    name='$name', 
                    email='$email', 
                    graduation_year='$graduation_year', 
                    branch='$branch', 
                    profession='$profession', 
                    company='$company', 
                    country='$country', 
                    current_position='$current_position', 
                    linkedin='$linkedin' 
                  WHERE id=$id";
    } else {
        $query = "INSERT INTO alumni (name, email, graduation_year, branch, profession, company, country, current_position, linkedin) 
                  VALUES ('$name', '$email', '$graduation_year', '$branch', '$profession', '$company', '$country', '$current_position', '$linkedin')";
    }
    
    if (mysqli_query($conn, $query)) {
        header("Location: manage_alumni.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

$alumni = mysqli_query($conn, "SELECT * FROM alumni");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Alumni - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { padding: 40px; background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 1200px; }
        .table img { width: 40px; border-radius: 50%; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Alumni</h2>
        <div>
            <button class="btn btn-success" onclick="openAddModal()">Add Alumni</button>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Branch/Year</th>
                    <th>Profession/Company</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($alumni)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['branch']) ?> (<?= htmlspecialchars($row['graduation_year']) ?>)</td>
                    <td><?= htmlspecialchars($row['profession']) ?> at <?= htmlspecialchars($row['company']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick='openEditModal(<?= json_encode($row) ?>)'>Edit</button>
                        <a href="manage_alumni.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="alumniModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="manage_alumni.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Alumni</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="alumni_id">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" id="alumni_name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="alumni_email" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Graduation Year</label>
                        <input type="number" name="graduation_year" id="alumni_graduation_year" class="form-control" min="1900" max="2100">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Branch</label>
                        <input type="text" name="branch" id="alumni_branch" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" id="alumni_country" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Profession</label>
                        <input type="text" name="profession" id="alumni_profession" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company</label>
                        <input type="text" name="company" id="alumni_company" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Current Position</label>
                        <input type="text" name="current_position" id="alumni_current_position" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">LinkedIn URL</label>
                        <input type="url" name="linkedin" id="alumni_linkedin" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="saveBtn">Save Record</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const modal = new bootstrap.Modal(document.getElementById('alumniModal'));

    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Add Alumni';
        document.getElementById('alumni_id').value = '';
        document.getElementById('alumni_name').value = '';
        document.getElementById('alumni_email').value = '';
        document.getElementById('alumni_graduation_year').value = '';
        document.getElementById('alumni_branch').value = '';
        document.getElementById('alumni_profession').value = '';
        document.getElementById('alumni_company').value = '';
        document.getElementById('alumni_country').value = '';
        document.getElementById('alumni_current_position').value = '';
        document.getElementById('alumni_linkedin').value = '';
        document.getElementById('saveBtn').innerText = 'Add Record';
        modal.show();
    }

    function openEditModal(data) {
        document.getElementById('modalTitle').innerText = 'Edit Alumni';
        document.getElementById('alumni_id').value = data.id || '';
        document.getElementById('alumni_name').value = data.name || '';
        document.getElementById('alumni_email').value = data.email || '';
        document.getElementById('alumni_graduation_year').value = data.graduation_year || '';
        document.getElementById('alumni_branch').value = data.branch || '';
        document.getElementById('alumni_profession').value = data.profession || '';
        document.getElementById('alumni_company').value = data.company || '';
        document.getElementById('alumni_country').value = data.country || '';
        document.getElementById('alumni_current_position').value = data.current_position || '';
        document.getElementById('alumni_linkedin').value = data.linkedin || '';
        document.getElementById('saveBtn').innerText = 'Update Record';
        modal.show();
    }
</script>
</body>
</html>
