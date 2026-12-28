
const USER_API = {
    list: '../../api/users/index.php',
    create: '../../api/users/create.php',
    update: '../../api/users/update.php',
    remove: '../../api/users/remove.php',
    show: '../../api/users/show.php'
};

let users = [];

async function userRequest(url, method = 'GET', data = null) {
    const options = {
        method,
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json'
        }
    };

    if (data) {
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);
    const result = await response.json();

    if (!response.ok || result.success === false) {
        throw new Error(result.message || 'Request failed.');
    }

    return result;
}

function userEscape(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

// LOAD USERS
async function loadUsers() {
    const tbody = document.getElementById('userTableBody');

    tbody.innerHTML =
        '<tr><td colspan="8">Loading users...</td></tr>';

    try {
        const result = await userRequest(USER_API.list);

        users = Array.isArray(result.data) ? result.data : [];

        renderUsers();

        document.getElementById('userMessage').textContent = '';

    } catch (error) {
        tbody.innerHTML =
            '<tr><td colspan="8">Unable to load users.</td></tr>';

        showUserMessage(error.message);
    }
}

// DISPLAY USERS
function renderUsers() {
    const search = document.getElementById('userSearch')
        .value.toLowerCase();

    const status = document.getElementById('userStatusFilter').value;

    const filtered = users.filter(user => {
        const fullName =
            `${user.first_name} ${user.last_name}`.toLowerCase();

        const matchesSearch =
            fullName.includes(search) ||
            String(user.username).toLowerCase().includes(search) ||
            String(user.email).toLowerCase().includes(search) ||
            String(user.phone ?? '').toLowerCase().includes(search);

        return matchesSearch &&
            (!status || user.user_status === status);
    });

    document.getElementById('userCount').textContent =
        `${filtered.length} of ${users.length} registered users`;

    const tbody = document.getElementById('userTableBody');

    if (!filtered.length) {
        tbody.innerHTML =
            '<tr><td colspan="8">No users found.</td></tr>';
        return;
    }

    tbody.innerHTML = filtered.map(user => `
        <tr>
            <td>${userEscape(user.user_id)}</td>
            <td>${userEscape(user.first_name)} ${userEscape(user.last_name)}</td>
            <td>${userEscape(user.username)}</td>
            <td>${userEscape(user.email)}</td>
            <td>${userEscape(user.phone || '-')}</td>
            <td>${userEscape(user.user_type)}</td>
            <td>${userEscape(user.user_status)}</td>
            <td>
                <button type="button" class="user-edit"
                    data-id="${Number(user.user_id)}">Edit</button>

                <button type="button" class="user-delete"
                    data-id="${Number(user.user_id)}">Delete</button>
            </td>
        </tr>
    `).join('');
}

// OPEN ADD USER FORM
function openUserModal() {
    document.getElementById('userForm').reset();

    document.getElementById('user_id').value = '';

    document.getElementById('userModalTitle').textContent =
        'Add User';

    const password = document.getElementById('password');
    password.disabled = false;
    password.required = true;
    password.value = '';
    password.placeholder = 'Enter password (minimum 8 characters)';

    document.getElementById('userFormMessage').textContent = '';

    document.getElementById('userModal').classList.add('active');
}

// CLOSE MODAL
function closeUserModal() {
    document.getElementById('userModal').classList.remove('active');
}

// SHOW MESSAGE
function showUserMessage(message) {
    document.getElementById('userMessage').textContent = message;
}

// EDIT USER
function editUser(id) {
    const user = users.find(item => Number(item.user_id) === Number(id));

    if (!user) {
        showUserMessage('User not found.');
        return;
    }

    openUserModal();

    document.getElementById('userModalTitle').textContent =
        'Edit User';

    document.getElementById('user_id').value = user.user_id;
    document.getElementById('first_name').value = user.first_name;
    document.getElementById('last_name').value = user.last_name;
    document.getElementById('sex').value = user.sex;
    document.getElementById('username').value = user.username;
    document.getElementById('email').value = user.email;
    document.getElementById('phone').value = user.phone || '';
    document.getElementById('user_type').value = user.user_type;
    document.getElementById('user_status').value = user.user_status;

    // Password is not changed by the current update API.
    const password = document.getElementById('password');
    password.value = '';
    password.required = false;
    password.disabled = true;
    password.placeholder = 'Password cannot be changed here';
}

// SAVE USER
document.getElementById('userForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const id = document.getElementById('user_id').value;
    const password = document.getElementById('password').value;

    const data = {
        first_name: document.getElementById('first_name').value.trim(),
        last_name: document.getElementById('last_name').value.trim(),
        sex: document.getElementById('sex').value,
        username: document.getElementById('username').value.trim(),
        email: document.getElementById('email').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        user_type: document.getElementById('user_type').value,
        user_status: document.getElementById('user_status').value
    };

    if (!id) {
        if (password.length < 8) {
            document.getElementById('userFormMessage').textContent =
                'Password must contain at least 8 characters.';
            return;
        }

        data.password = password;
    } else {
        data.user_id = Number(id);
    }

    const message = document.getElementById('userFormMessage');
    message.textContent = 'Saving...';

    try {
        if (id) {
            await userRequest(USER_API.update, 'PUT', data);
        } else {
            await userRequest(USER_API.create, 'POST', data);
        }

        closeUserModal();
        await loadUsers();

    } catch (error) {
        message.textContent = error.message;
    }
});

// DELETE USER
async function deleteUser(id) {
    const user = users.find(item => Number(item.user_id) === Number(id));

    if (!user) return;

    const confirmed = confirm(
        `Are you sure you want to delete ${user.first_name} ${user.last_name}?`
    );

    if (!confirmed) return;

    try {
        await userRequest(
            `${USER_API.remove}?user_id=${encodeURIComponent(id)}`,
            'DELETE'
        );

        await loadUsers();

    } catch (error) {
        showUserMessage(error.message);
    }
}

// TABLE BUTTONS
document.getElementById('userTableBody').addEventListener('click', function(event) {
    const id = event.target.dataset.id;

    if (!id) return;

    if (event.target.classList.contains('user-edit')) {
        editUser(id);
    }

    if (event.target.classList.contains('user-delete')) {
        deleteUser(id);
    }
});

// SEARCH AND FILTER
document.getElementById('userSearch')
    .addEventListener('input', renderUsers);

document.getElementById('userStatusFilter')
    .addEventListener('change', renderUsers);

// START
document.addEventListener('DOMContentLoaded', loadUsers);
loadUsers();
