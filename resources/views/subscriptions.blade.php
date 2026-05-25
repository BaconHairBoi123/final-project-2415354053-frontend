@extends('layouts.app')

@section('title', 'Subscriptions - ERP System')
@section('page-title', 'Subscription')

@section('content')
<!-- Add Data Button -->
<div class="action-bar">
    <button class="add-data-btn" onclick="openAddModal()">
        <i class="ph ph-plus"></i> Add Data
    </button>
</div>

<!-- Table Card -->
<div class="table-container">
    <table class="custom-table" id="subscriptions-table">
        <thead>
            <tr>
                <th style="width: 10%;">ID</th>
                <th style="width: 25%;">Customer Name</th>
                <th style="width: 25%;">Service Name</th>
                <th style="width: 15%;">Start Date</th>
                <th style="width: 15%;">End Date</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 5%; text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="7" style="text-align: center; color: var(--text-muted);">Loading subscriptions...</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Subscriptions Add/Edit Modal -->
<div id="modal-subscription" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3 id="modal-title">Add Subscription</h3>
        </div>
        <form id="subscription-form" onsubmit="handleFormSubmit(event)">
            <input type="hidden" id="subscription-id">
            <div class="modal-body">
                <div class="form-group">
                    <label for="subscription-customer">Customer</label>
                    <select id="subscription-customer" class="form-input" required>
                        <option value="">Select Customer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="subscription-service">Service</label>
                    <select id="subscription-service" class="form-input" required>
                        <option value="">Select Service</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="subscription-start">Start Date</label>
                    <input type="date" id="subscription-start" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="subscription-end">End Date</label>
                    <input type="date" id="subscription-end" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="subscription-status">Status</label>
                    <select id="subscription-status" class="form-input">
                        <option value="active">Active</option>
                        <option value="deactivate">Deactivate</option>
                        <option value="trial">Trial</option>
                        <option value="isolir">Isolir</option>
                        <option value="dismantle">Dismantle</option>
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
    let subscriptionsList = [];
    let customersList = [];
    let servicesList = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadData();
    });

    async function loadData() {
        try {
            // Parallel fetch for quick data synchronization
            const [resUsers, resServices, resSubs] = await Promise.all([
                fetch(`${API_BASE_URL}/users`).then(r => r.json()),
                fetch(`${API_BASE_URL}/services`).then(r => r.json()),
                fetch(`${API_BASE_URL}/subscriptions`).then(r => r.json())
            ]);

            if (resUsers.success) customersList = resUsers.data;
            if (resServices.success) servicesList = resServices.data;
            if (resSubs.success) subscriptionsList = resSubs.data;

            renderTable();
        } catch (err) {
            console.error(err);
            showToast('API Connection Error. Verify backend is running.', 'error');
        }
    }

    function renderTable() {
        const tbody = document.querySelector('#subscriptions-table tbody');
        tbody.innerHTML = '';

        if (subscriptionsList.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7" style="text-align: center; color: var(--text-muted);">No records found.</td></tr>`;
            return;
        }

        subscriptionsList.forEach(sub => {
            const formattedId = String(sub.id).padStart(8, '0');
            const customer = customersList.find(c => c.id === parseInt(sub.customer_id)) || { name: 'Customer #' + sub.customer_id };
            const service = servicesList.find(s => s.id === parseInt(sub.service_id)) || { name: 'Service #' + sub.service_id };

            let statusClass = 'badge-dismantle';
            const statusLower = sub.status.toLowerCase();
            if (statusLower === 'active') statusClass = 'badge-active';
            if (statusLower === 'trial') statusClass = 'badge-trial';
            if (statusLower === 'isolir') statusClass = 'badge-isolir';
            if (statusLower === 'dismantle') statusClass = 'badge-dismantle';
            if (statusLower === 'deactivate') statusClass = 'badge-deactivate';

            let statusActionsHtml = '';
            if (statusLower !== 'dismantle') {
                if (statusLower !== 'active') {
                    statusActionsHtml += `
                        <button class="dropdown-item" onclick="toggleSubscriptionStatus(${sub.id}, 'active')">
                            <i class="ph ph-key"></i> Active
                        </button>
                    `;
                }
                if (statusLower !== 'deactivate') {
                    statusActionsHtml += `
                        <button class="dropdown-item" onclick="toggleSubscriptionStatus(${sub.id}, 'deactivate')">
                            <span style="position: relative; display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px;">
                                <i class="ph ph-key" style="font-size: 16px;"></i>
                                <span style="position: absolute; width: 18px; height: 1.5px; background-color: currentColor; transform: rotate(-45deg);"></span>
                            </span> Deactivate
                        </button>
                    `;
                }
                if (statusLower !== 'trial') {
                    statusActionsHtml += `
                        <button class="dropdown-item" onclick="toggleSubscriptionStatus(${sub.id}, 'trial')">
                            <i class="ph ph-hourglass"></i> Trial
                        </button>
                    `;
                }
                if (statusLower !== 'isolir') {
                    statusActionsHtml += `
                        <button class="dropdown-item" onclick="toggleSubscriptionStatus(${sub.id}, 'isolir')">
                            <i class="ph ph-minus-circle"></i> Isolir
                        </button>
                    `;
                }
                if (statusLower !== 'dismantle') {
                    statusActionsHtml += `
                        <button class="dropdown-item" onclick="toggleSubscriptionStatus(${sub.id}, 'dismantle')">
                            <i class="ph ph-x-circle"></i> Dismantle
                        </button>
                    `;
                }
            }

            tbody.innerHTML += `
                <tr>
                    <td>${formattedId}</td>
                    <td style="font-weight: 500;">${customer.name}</td>
                    <td>${service.name}</td>
                    <td>${sub.start_date}</td>
                    <td>${sub.end_date}</td>
                    <td><span class="badge ${statusClass}">${sub.status.toUpperCase()}</span></td>
                    <td style="text-align: center;">
                        <div class="action-menu-container">
                            <button class="action-trigger-btn" onclick="toggleDropdown(event, this)">
                                <i class="ph ph-list" style="font-weight: bold;"></i>
                            </button>
                            <div class="action-dropdown">
                                ${statusActionsHtml}
                                ${statusActionsHtml ? '<div style="border-top: 1px solid var(--border-color); margin: 4px 0;"></div>' : ''}
                                <button class="dropdown-item" onclick="editSubscription(${sub.id})">
                                    <i class="ph ph-pencil-simple"></i> Edit
                                </button>
                                <button class="dropdown-item delete-item" onclick="deleteSubscription(${sub.id})">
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
        document.getElementById('subscription-form').reset();
        document.getElementById('subscription-id').value = '';
        
        // Populate customers selector
        const custSelect = document.getElementById('subscription-customer');
        custSelect.innerHTML = '<option value="">Select Customer</option>';
        customersList.forEach(cust => {
            custSelect.innerHTML += `<option value="${cust.id}">${cust.name} (${cust.customer_id !== null && cust.customer_id !== undefined ? cust.customer_id : '-'})</option>`;
        });

        // Populate services selector
        const serviceSelect = document.getElementById('subscription-service');
        serviceSelect.innerHTML = '<option value="">Select Service</option>';
        servicesList.filter(s => s.status).forEach(serv => {
            serviceSelect.innerHTML += `<option value="${serv.id}">${serv.name} (Rp ${serv.price.toLocaleString()})</option>`;
        });

        document.getElementById('modal-title').innerText = 'Add Subscription';
        document.getElementById('modal-subscription').classList.add('show');
    }

    function editSubscription(id) {
        const sub = subscriptionsList.find(s => s.id === id);
        if (!sub) return;

        document.getElementById('subscription-id').value = sub.id;

        // Populate customers selector
        const custSelect = document.getElementById('subscription-customer');
        custSelect.innerHTML = '<option value="">Select Customer</option>';
        customersList.forEach(cust => {
            custSelect.innerHTML += `<option value="${cust.id}">${cust.name} (${cust.customer_id !== null && cust.customer_id !== undefined ? cust.customer_id : '-'})</option>`;
        });
        custSelect.value = sub.customer_id;

        // Populate services selector
        const serviceSelect = document.getElementById('subscription-service');
        serviceSelect.innerHTML = '<option value="">Select Service</option>';
        servicesList.forEach(serv => {
            serviceSelect.innerHTML += `<option value="${serv.id}">${serv.name} (Rp ${serv.price.toLocaleString()})</option>`;
        });
        serviceSelect.value = sub.service_id;

        document.getElementById('subscription-start').value = sub.start_date;
        document.getElementById('subscription-end').value = sub.end_date;
        document.getElementById('subscription-status').value = sub.status;

        document.getElementById('modal-title').innerText = 'Edit Subscription';
        document.getElementById('modal-subscription').classList.add('show');
    }

    async function handleFormSubmit(e) {
        e.preventDefault();
        const id = document.getElementById('subscription-id').value;
        const payload = {
            customer_id: parseInt(document.getElementById('subscription-customer').value),
            service_id: parseInt(document.getElementById('subscription-service').value),
            start_date: document.getElementById('subscription-start').value,
            end_date: document.getElementById('subscription-end').value,
            status: document.getElementById('subscription-status').value
        };

        try {
            let response;
            if (id) {
                response = await fetch(`${API_BASE_URL}/subscriptions/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
            } else {
                response = await fetch(`${API_BASE_URL}/subscriptions`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
            }

            const result = await response.json();
            if (response.ok && result.success) {
                showToast(id ? 'Subscription updated' : 'Subscription created', 'success');
                closeModals();
                loadData();
            } else {
                showToast(result.message || 'Validation failed', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }

    async function toggleSubscriptionStatus(id, targetStatus) {
        try {
            const response = await fetch(`${API_BASE_URL}/subscriptions/${id}/change-status`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ status: targetStatus })
            });

            if (response.ok) {
                showToast('Subscription status updated', 'success');
                loadData();
            } else {
                showToast('Failed to update status', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }

    async function deleteSubscription(id) {
        if (!confirm('Are you sure you want to delete this subscription?')) return;
        try {
            const response = await fetch(`${API_BASE_URL}/subscriptions/${id}`, {
                method: 'DELETE'
            });

            if (response.ok) {
                showToast('Subscription deleted successfully', 'success');
                loadData();
            } else {
                showToast('Failed to delete subscription', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }
</script>
@endsection
