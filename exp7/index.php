<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
body { background: #f8fafc; font-family: 'Segoe UI'; }
.container-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}
.table th {
    background: #2563eb;
    color: white;
    cursor: pointer;
}
.sort-icon { margin-left: 5px; font-size: 12px; }
</style>
</head>

<body>

<div class="container mt-5">
<div class="container-card">

<h2 class="text-center mb-4">Student Management System</h2>

<h5 class="mb-3">Total Students: <span id="totalCount">0</span></h5>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <input type="text" id="search" class="form-control" placeholder="🔍 Search students...">
    </div>
    <div class="col-md-2">
        <input type="text" id="name" class="form-control" placeholder="Name">
    </div>
    <div class="col-md-3">
        <input type="email" id="email" class="form-control" placeholder="Email">
    </div>
    <div class="col-md-2">
        <input type="text" id="phone" class="form-control" placeholder="Phone">
    </div>
    <div class="col-md-2">
        <button id="addStudent" class="btn btn-primary w-100">Add</button>
    </div>
</div>

<table class="table table-hover">
<thead>
<tr>
    <th>ID</th>
    <th class="sortable" data-column="name">Name <span class="sort-icon"></span></th>
    <th class="sortable" data-column="email">Email <span class="sort-icon"></span></th>
    <th>Phone</th>
    <th class="text-center">Actions</th>
</tr>
</thead>
<tbody id="tableData"></tbody>
</table>

</div>
</div>

<!-- TOAST -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div id="toastBox"></div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
    <h5>Edit Student</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <input type="hidden" id="editId">

    <div class="mb-3"><input type="text" id="editName" class="form-control"></div>
    <div class="mb-3"><input type="email" id="editEmail" class="form-control"></div>
    <div class="mb-3"><input type="text" id="editPhone" class="form-control"></div>
</div>

<div class="modal-footer">
    <button id="updateStudent" class="btn btn-success">Update</button>
</div>

</div>
</div>
</div>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>