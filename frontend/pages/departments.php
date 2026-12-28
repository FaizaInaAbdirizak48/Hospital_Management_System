
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$adminName = htmlspecialchars(
    $_SESSION['full_name'] ?? 'Administrator',
    ENT_QUOTES,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS | Departments</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="dashboard-page">

<div class="dashboard-layout">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="sidebar-logo">✚</span>
            <h2>HMS <small>Hospital System</small></h2>
        </div>

        <p class="menu-label">MAIN MENU</p>

        <nav class="sidebar-nav">
            <a class="nav-link" href="../dashboard/index.php">▦ Dashboard</a>
            <a class="nav-link" href="patients.php">♙ Patients</a>
            <a class="nav-link" href="doctors.php">⚕ Doctors</a>
            <a class="nav-link active" href="departments.php">▤ Departments</a>
            <a class="nav-link" href="appointments.php">▦ Appointments</a>
            <a class="nav-link" href="rooms.php">▣ Rooms</a>
            <a class="nav-link" href="admissions.php">▤ Admissions</a>
            <a class="nav-link" href="payments.php">＄ Payments</a>
            <a class="nav-link" href="users.php">♙ Users</a>
        </nav>

        <a class="logout-link" href="../../api/auth/logout.php">↪ Logout</a>
    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">
            <div>
                <h1>Departments Management</h1>
                <p>Manage hospital departments and descriptions.</p>
            </div>

            <div class="profile">
                <div class="profile-avatar">A</div>
                <div>
                    <strong><?= $adminName ?></strong>
                    <small>Administrator</small>
                </div>
            </div>
        </header>

        <section class="dashboard-panel">

            <div class="panel-heading">
                <div>
                    <h2>All Departments</h2>
                    <span id="departmentTotal">Loading departments...</span>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px;background:#64748b"
                        onclick="loadDepartments()">
                        ↻ Refresh
                    </button>

                    <button class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px"
                        onclick="openDepartmentForm()">
                        + Add Department
                    </button>
                </div>
            </div>

            <input
                type="search"
                id="departmentSearch"
                placeholder="Search departments..."
                style="width:100%;padding:14px;border:1px solid #dce4ed;border-radius:9px;margin-bottom:20px"
            >

            <!-- ADD DEPARTMENT MODAL -->
            <div id="departmentModal" class="patient-modal">
                <form id="addDepartmentForm" class="patient-form">

                    <h2>Register New Department</h2>

                    <div>
                        <label>Department Name *</label>
                        <input name="department_name"
                            maxlength="100" required
                            placeholder="e.g. Cardiology">
                    </div>

                    <div style="margin-top:17px">
                        <label>Description</label>
                        <textarea name="description"
                            maxlength="255"
                            rows="4"
                            style="width:100%;padding:12px;border:1px solid #dce4ed;border-radius:8px;box-sizing:border-box"
                            placeholder="Enter department description"></textarea>
                    </div>

                    <p id="addDepartmentMessage"></p>

                    <div class="patient-form-actions">
                        <button type="button" class="cancel-button"
                            onclick="closeDepartmentForm()">Cancel</button>

                        <button type="submit" class="signin-button">
                            Save Department
                        </button>
                    </div>

                </form>
            </div>

            <!-- EDIT DEPARTMENT MODAL -->
            <div id="editDepartmentModal" class="patient-modal">
                <form id="editDepartmentForm" class="patient-form">

                    <h2>Edit Department</h2>

                    <input type="hidden" name="department_id">

                    <div>
                        <label>Department Name *</label>
                        <input name="department_name"
                            maxlength="100" required>
                    </div>

                    <div style="margin-top:17px">
                        <label>Description</label>
                        <textarea name="description"
                            maxlength="255"
                            rows="4"
                            style="width:100%;padding:12px;border:1px solid #dce4ed;border-radius:8px;box-sizing:border-box"></textarea>
                    </div>

                    <p id="editDepartmentMessage"></p>

                    <div class="patient-form-actions">
                        <button type="button" class="cancel-button"
                            onclick="closeEditDepartmentForm()">Cancel</button>

                        <button type="submit" class="signin-button">
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>

            <p id="departmentMessage"
                style="margin-bottom:15px;color:#b42318"></p>

            <!-- DEPARTMENTS TABLE -->
            <div class="table-container" style="overflow-x:auto">
                <table style="width:100%;border-collapse:collapse;text-align:left">
                    <thead>
                        <tr>
                            <th style="padding:15px">ID</th>
                            <th style="padding:15px">Department Name</th>
                            <th style="padding:15px">Description</th>
                            <th style="padding:15px">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="departmentsTable">
                        <tr>
                            <td colspan="4" style="padding:20px;text-align:center">
                                Loading departments...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="dashboard-footer">
            Hospital Management System © 2026
        </footer>

    </main>
</div>

<script>
let departments = [];

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

/* LOAD DEPARTMENTS */
async function loadDepartments() {
    const table = document.getElementById("departmentsTable");
    const message = document.getElementById("departmentMessage");

    table.innerHTML = '<tr><td colspan="4">Loading...</td></tr>';
    message.textContent = "";

    try {
        const response = await fetch("../../api/departments/index.php", {
            credentials: "same-origin"
        });

        const result = await response.json();

        if (!response.ok || !result.success || !Array.isArray(result.data)) {
            throw new Error(result.message || "Unable to load departments.");
        }

        departments = result.data;

        document.getElementById("departmentTotal").textContent =
            departments.length + " registered departments";

        displayDepartments(departments);

    } catch (error) {
        table.innerHTML = "";
        message.textContent = error.message;
        document.getElementById("departmentTotal").textContent =
            "Unable to load records";
    }
}

/* DISPLAY DEPARTMENTS */
function displayDepartments(records) {
    const table = document.getElementById("departmentsTable");

    if (records.length === 0) {
        table.innerHTML =
            '<tr><td colspan="4" style="padding:20px;text-align:center">No departments found.</td></tr>';
        return;
    }

    table.innerHTML = records.map(department => `
        <tr>
            <td style="padding:15px">${escapeHTML(department.department_id)}</td>
            <td style="padding:15px">${escapeHTML(department.department_name)}</td>
            <td style="padding:15px">${escapeHTML(department.description)}</td>

            <td style="padding:15px;white-space:nowrap">
                <button type="button"
                    onclick="editDepartment(${Number(department.department_id)})"
                    style="background:#0875c1;color:white;border:0;padding:8px 12px;border-radius:6px;cursor:pointer">
                    Edit
                </button>

                <button type="button"
                    onclick="deleteDepartment(${Number(department.department_id)})"
                    style="background:#dc3545;color:white;border:0;padding:8px 12px;border-radius:6px;cursor:pointer">
                    Delete
                </button>
            </td>
        </tr>
    `).join("");
}

/* OPEN ADD FORM */
function openDepartmentForm() {
    document.getElementById("departmentModal").style.display = "flex";
}

/* CLOSE ADD FORM */
function closeDepartmentForm() {
    document.getElementById("departmentModal").style.display = "none";
    document.getElementById("addDepartmentForm").reset();
    document.getElementById("addDepartmentMessage").textContent = "";
}

/* ADD DEPARTMENT */
document.getElementById("addDepartmentForm").addEventListener("submit", async function(event) {
    event.preventDefault();

    const data = Object.fromEntries(new FormData(this).entries());
    const message = document.getElementById("addDepartmentMessage");
    const button = this.querySelector('button[type="submit"]');

    button.disabled = true;
    button.textContent = "Saving...";
    message.textContent = "";

    try {
        const response = await fetch("../../api/departments/create.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not add department.");
        }

        alert("Department added successfully!");

        closeDepartmentForm();
        document.getElementById("departmentSearch").value = "";
        await loadDepartments();

    } catch (error) {
        message.textContent = error.message;

    } finally {
        button.disabled = false;
        button.textContent = "Save Department";
    }
});

/* OPEN EDIT FORM */
function editDepartment(departmentId) {
    const department = departments.find(
        item => Number(item.department_id) === Number(departmentId)
    );

    if (!department) {
        alert("Department not found.");
        return;
    }

    const form = document.getElementById("editDepartmentForm");

    form.elements["department_id"].value = department.department_id;
    form.elements["department_name"].value = department.department_name ?? "";
    form.elements["description"].value = department.description ?? "";

    document.getElementById("editDepartmentMessage").textContent = "";
    document.getElementById("editDepartmentModal").style.display = "flex";
}

/* CLOSE EDIT FORM */
function closeEditDepartmentForm() {
    document.getElementById("editDepartmentModal").style.display = "none";
    document.getElementById("editDepartmentForm").reset();
    document.getElementById("editDepartmentMessage").textContent = "";
}

/* UPDATE DEPARTMENT */
document.getElementById("editDepartmentForm").addEventListener("submit", async function(event) {
    event.preventDefault();

    const data = Object.fromEntries(new FormData(this).entries());
    const message = document.getElementById("editDepartmentMessage");
    const button = this.querySelector('button[type="submit"]');

    button.disabled = true;
    button.textContent = "Updating...";
    message.textContent = "";

    try {
        const response = await fetch("../../api/departments/update.php", {
            method: "PUT",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not update department.");
        }

        alert("Department updated successfully!");

        closeEditDepartmentForm();
        await loadDepartments();

    } catch (error) {
        message.textContent = error.message;

    } finally {
        button.disabled = false;
        button.textContent = "Save Changes";
    }
});

/* DELETE DEPARTMENT */
async function deleteDepartment(departmentId) {
    const department = departments.find(
        item => Number(item.department_id) === Number(departmentId)
    );

    if (!department) {
        alert("Department not found.");
        return;
    }

    const confirmed = confirm(
        "Are you sure you want to delete " +
        department.department_name + "?"
    );

    if (!confirmed) return;

    try {
        const response = await fetch("../../api/departments/remove.php", {
            method: "DELETE",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({
                department_id: departmentId
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not delete department.");
        }

        alert("Department deleted successfully!");

        await loadDepartments();

    } catch (error) {
        alert(error.message);
    }
}

/* SEARCH DEPARTMENTS */
document.getElementById("departmentSearch").addEventListener("input", function() {
    const search = this.value.toLowerCase();

    const filtered = departments.filter(department =>
        [
            department.department_name,
            department.description
        ].some(value =>
            String(value ?? "").toLowerCase().includes(search)
        )
    );

    displayDepartments(filtered);
});

/* INITIAL LOAD */
loadDepartments();
</script>

</body>
</html>
