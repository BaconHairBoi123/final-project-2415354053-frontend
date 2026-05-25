@extends('layouts.app')

@section('title', 'Services - ERP System')
@section('page-title', 'Services')

@section('content')
<!-- Add Data Button -->
<div class="action-bar">
    <button class="add-data-btn" onclick="openAddModal()">
        <i class="ph ph-plus"></i> Add Data
    </button>
</div>

<!-- Table Card -->
<div class="table-container">
    <table class="custom-table" id="services-table">
        <thead>
            <tr>
                <th style="width: 15%;">Service ID</th>
                <th style="width: 25%;">Service Name</th>
                <th style="width: 15%;">Price</th>
                <th style="width: 25%;">Description</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 5%; text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6" style="text-align: center; color: var(--text-muted);">Loading services...</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Services Add/Edit Modal -->
<div id="modal-service" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3 id="modal-title">Add Services</h3>
        </div>
        <form id="service-form" onsubmit="handleFormSubmit(event)">
            <input type="hidden" id="service-id">
            <div class="modal-body">
                <div class="form-group">
                    <label for="service-name">Service Name</label>
                    <input type="text" id="service-name" class="form-input" required placeholder="Enter your name">
                </div>
                <div class="form-group">
                    <label for="service-price">Price</label>
                    <input type="number" id="service-price" class="form-input" required placeholder="Enter your price">
                </div>
                <div class="form-group">
                    <label for="service-description">Description</label>
                    <textarea id="service-description" class="form-input" placeholder="Enter your description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="service-status">Status</label>
                    <select id="service-status" class="form-input">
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
    let servicesList = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadServices();
    });

    async function loadServices() {
        try {
            const res = await fetch(`${API_BASE_URL}/services`);
            const json = await res.json();
            if (res.ok && json.success) {
                servicesList = json.data;
                renderTable();
            } else {
                showToast('Failed to retrieve services', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error. Verify backend is running.', 'error');
        }
    }

    function renderTable() {
        const tbody = document.querySelector('#services-table tbody');
        tbody.innerHTML = '';

        if (servicesList.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No records found.</td></tr>`;
            return;
        }

        servicesList.forEach(service => {
            const formattedId = String(service.id).padStart(8, '0');
            const statusText = service.status ? 'Active' : 'Deactivate';
            const statusClass = service.status ? 'badge-active' : 'badge-deactivate';

            tbody.innerHTML += `
                <tr>
                    <td>${formattedId}</td>
                    <td style="font-weight: 500;">${service.name}</td>
                    <td style="font-weight: 600;">Rp ${parseInt(service.price).toLocaleString()}</td>
                    <td>${service.description || '-'}</td>
                    <td><span class="badge ${statusClass}">${statusText}</span></td>
                    <td style="text-align: center;">
                        <div class="action-menu-container">
                            <button class="action-trigger-btn" onclick="toggleDropdown(event, this)">
                                <i class="ph ph-list" style="font-weight: bold;"></i>
                            </button>
                            <div class="action-dropdown">
                                <button class="dropdown-item" onclick="editService(${service.id})">
                                    <i class="ph ph-pencil-simple"></i> Edit
                                </button>
                                <button class="dropdown-item delete-item" onclick="deleteService(${service.id})">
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
        document.getElementById('service-form').reset();
        document.getElementById('service-id').value = '';
        document.getElementById('modal-title').innerText = 'Add Services';
        document.getElementById('modal-service').classList.add('show');
    }

    function editService(id) {
        const service = servicesList.find(s => s.id === id);
        if (!service) return;

        document.getElementById('service-id').value = service.id;
        document.getElementById('service-name').value = service.name;
        document.getElementById('service-price').value = service.price;
        document.getElementById('service-description').value = service.description || '';
        document.getElementById('service-status').value = service.status ? '1' : '0';

        document.getElementById('modal-title').innerText = 'Edit Service';
        document.getElementById('modal-service').classList.add('show');
    }

    async function handleFormSubmit(e) {
        e.preventDefault();
        const id = document.getElementById('service-id').value;
        const payload = {
            name: document.getElementById('service-name').value,
            price: parseInt(document.getElementById('service-price').value),
            description: document.getElementById('service-description').value,
            status: parseInt(document.getElementById('service-status').value) === 1
        };

        try {
            let response;
            if (id) {
                response = await fetch(`${API_BASE_URL}/services/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
            } else {
                response = await fetch(`${API_BASE_URL}/services`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
            }

            const result = await response.json();
            if (response.ok && result.success) {
                showToast(id ? 'Service updated' : 'Service created', 'success');
                closeModals();
                loadServices();
            } else {
                showToast(result.message || 'Validation failed', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }

    async function toggleServiceStatus(id, currentStatus) {
        try {
            const action = currentStatus ? 'deactivate' : 'activate';
            const response = await fetch(`${API_BASE_URL}/services/${id}/${action}`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' }
            });

            if (response.ok) {
                showToast('Status updated successfully', 'success');
                loadServices();
            } else {
                showToast('Failed to update status', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }

    async function deleteService(id) {
        if (!confirm('Are you sure you want to delete this service?')) return;
        try {
            const response = await fetch(`${API_BASE_URL}/services/${id}`, {
                method: 'DELETE'
            });

            const result = await response.json();
            if (response.ok && result.success) {
                showToast('Service deleted successfully', 'success');
                loadServices();
            } else {
                showToast(result.message || 'Failed to delete service', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('API Connection Error', 'error');
        }
    }
</script>
@endsection
