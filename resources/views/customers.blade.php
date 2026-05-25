@extends('layouts.app')

@section('title', 'Customers - ERP System')
@section('page-title', 'Customers')

@section('content')
<!-- Add Data Button -->
<div class="action-bar">
    <button class="add-data-btn" onclick="openAddModal()">
        <i class="ph ph-plus"></i> Add Data
    </button>
</div>

<!-- Table Card -->
<div class="table-container">
    <table class="custom-table" id="customers-table">
        <thead>
            <tr>
                <th style="width: 15%;">Customer ID</th>
                <th style="width: 25%;">Customer Name</th>
                <th style="width: 25%;">Email</th>
                <th style="width: 20%;">Address</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 5%; text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6" style="text-align: center; color: var(--text-muted);">Loading customers...</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Customers Add/Edit Modal -->
<div id="modal-customer" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3 id="modal-title">Add Customer</h3>
        </div>
        <form id="customer-form" onsubmit="handleFormSubmit(event)">
            <input type="hidden" id="customer-id">
            <div class="modal-body">
                <div class="form-group">
                    <label for="customer-custom-id">Customer ID</label>
                    <input type="number" id="customer-custom-id" class="form-input" required placeholder="Enter customer ID">
                </div>
                <div class="form-group">
                    <label for="customer-name">Customer Name</label>
                    <input type="text" id="customer-name" class="form-input" required placeholder="Enter name">
                </div>
                <div class="form-group">
                    <label for="customer-email">Email</label>
                    <input type="email" id="customer-email" class="form-input" required placeholder="Enter email">
                </div>
                <div class="form-group">
                    <label for="customer-phone">Phone</label>
                    <input type="text" id="customer-phone" class="form-input" required placeholder="Enter phone number">
                </div>
                <div class="form-group">
                    <label for="customer-address">Address</label>
                    <input type="text" id="customer-address" class="form-input" required placeholder="Enter address">
                </div>
                <div class="form-group" id="password-group">
                    <label for="customer-password">Password</label>
                    <input type="password" id="customer-password" class="form-input" placeholder="Enter password">
                </div>
                <div class="form-group">
                    <label for="customer-status">Status</label>
                    <select id="customer-status" class="form-input">
                        <option value="1">Active</option>
                        <option value="0">Deactivate</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let customersList = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadCustomers();
    });

    async function loadCustomers() {
        try {
            const res = await fetch(`${API_BASE_URL}/users`);
            const json = await res.json();
            if (res.ok && json.success) {
                customersList = json.data;
                renderTable();
            } else {
                showToast('Failed to retrieve customers', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error. Verify backend is running.', 'error');
        }
    }

    function renderTable() {
        const tbody = document.querySelector('#customers-table tbody');
        tbody.innerHTML = '';

        if (customersList.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No records found.</td></tr>`;
            return;
        }

        customersList.forEach(cust => {
            const displayId = cust.customer_id !== null && cust.customer_id !== undefined ? cust.customer_id : '-';
            const statusText = cust.status ? 'Active' : 'Deactivate';
            const statusClass = cust.status ? 'badge-active' : 'badge-deactivate';

            tbody.innerHTML += `
                <tr>
                    <td>${displayId}</td>
                    <td style="font-weight: 500;">${cust.name}</td>
                    <td>${cust.email}</td>
                    <td>${cust.address || '-'}</td>
                    <td><span class="badge ${statusClass}">${statusText}</span></td>
                    <td style="text-align: center;">
                        <div class="action-menu-container">
                            <button class="action-trigger-btn" onclick="toggleDropdown(event, this)">
                                <i class="ph ph-list" style="font-weight: bold;"></i>
                            </button>
                            <div class="action-dropdown">
                                <button class="dropdown-item" onclick="editCustomer(${cust.id})">
                                    <i class="ph ph-pencil-simple"></i> Edit
                                </button>
                                <button class="dropdown-item delete-item" onclick="deleteCustomer(${cust.id})">
                                    <i class="ph ph-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
            `;
        });
    }

    function openAddModal() {
        document.getElementById('customer-form').reset();
        document.getElementById('customer-id').value = '';
        document.getElementById('customer-custom-id').value = '';
        document.getElementById('modal-title').innerText = 'Add Customer';
        document.getElementById('password-group').style.display = 'block';
        document.getElementById('customer-password').required = true;
        document.getElementById('modal-customer').classList.add('show');
    }

    function editCustomer(id) {
        const cust = customersList.find(c => c.id === id);
        if (!cust) return;

        document.getElementById('customer-id').value = cust.id;
        document.getElementById('customer-custom-id').value = cust.customer_id || '';
        document.getElementById('customer-name').value = cust.name;
        document.getElementById('customer-email').value = cust.email;
        document.getElementById('customer-phone').value = cust.phone || '';
        document.getElementById('customer-address').value = cust.address || '';
        document.getElementById('customer-status').value = cust.status ? '1' : '0';
        
        // Hide password and remove requirement for editing
        document.getElementById('password-group').style.display = 'none';
        document.getElementById('customer-password').value = '';
        document.getElementById('customer-password').required = false;

        document.getElementById('modal-title').innerText = 'Edit Customer';
        document.getElementById('modal-customer').classList.add('show');
    }

    async function handleFormSubmit(e) {
        e.preventDefault();
        const id = document.getElementById('customer-id').value;
        const payload = {
            customer_id: parseInt(document.getElementById('customer-custom-id').value),
            name: document.getElementById('customer-name').value,
            email: document.getElementById('customer-email').value,
            phone: document.getElementById('customer-phone').value,
            address: document.getElementById('customer-address').value,
            status: parseInt(document.getElementById('customer-status').value)
        };

        const pass = document.getElementById('customer-password').value;
        if (pass) {
            payload.password = pass;
        }

        try {
            let response;
            if (id) {
                response = await fetch(`${API_BASE_URL}/users/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
            } else {
                response = await fetch(`${API_BASE_URL}/users`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
            }

            const result = await response.json();
            if (response.ok && result.success) {
                showToast(id ? 'Customer updated' : 'Customer created', 'success');
                closeModals();
                loadCustomers();
            } else {
                showToast(result.message || 'Validation failed', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }

    async function toggleStatus(id, currentStatus) {
        try {
            const response = await fetch(`${API_BASE_URL}/users/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ status: currentStatus ? 0 : 1 })
            });

            if (response.ok) {
                showToast('Status updated successfully', 'success');
                loadCustomers();
            } else {
                showToast('Failed to update status', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }

    async function deleteCustomer(id) {
        if (!confirm('Are you sure you want to delete this customer?')) return;
        try {
            const response = await fetch(`${API_BASE_URL}/users/${id}`, {
                method: 'DELETE'
            });

            if (response.ok) {
                showToast('Customer deleted successfully', 'success');
                loadCustomers();
            } else {
                showToast('Failed to delete customer', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }
</script>
@endsection
