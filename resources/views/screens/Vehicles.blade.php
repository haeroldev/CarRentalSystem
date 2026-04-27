@extends('layouts.app')

@section('title', 'Vehicles - Car Rental System')
@section('page-title', 'Vehicles')

@section('content')
<!-- Page Title -->
<div class="page-title">
    <h1>Vehicle Management</h1>
    <p>Manage all your rental vehicles</p>
</div>

<!-- Success Alert -->
<div id="successAlert" style="display: none; margin-bottom: 20px;">
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724;">
        <i class="bi bi-check-circle"></i> <span id="successMessage"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>

<!-- Error Alert -->
<div id="errorAlert" style="display: none; margin-bottom: 20px;">
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: #f8d7da; border-color: #f5c6cb; color: #721c24;">
        <i class="bi bi-exclamation-circle"></i> <span id="errorMessage"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>

<!-- Vehicles Table -->
<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>All Vehicles (<span id="vehicleCount">{{ $vehicles->total() }}</span> Total)</h3>
        <button class="btn btn-primary" style="background-color: var(--primary-color); border: none;" data-bs-toggle="modal" data-bs-target="#addVehicleModal" onclick="resetAddForm()">
            <i class="bi bi-plus-circle"></i> Add Vehicle
        </button>
    </div>
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Vehicle ID</th>
                    <th>Model</th>
                    <th>License Plate</th>
                    <th>Type</th>
                    <th>Daily Rate</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="vehiclesTableBody">
                @forelse($vehicles as $vehicle)
                <tr id="vehicle-row-{{ $vehicle->id }}">
                    <td>#VH{{ str_pad($vehicle->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $vehicle->make }} {{ $vehicle->model }}</td>
                    <td>{{ $vehicle->license_plate }}</td>
                    <td>{{ $vehicle->vehicle_type }}</td>
                    <td>${{ number_format($vehicle->price_per_day, 2) }}</td>
                    <td>
                        @if($vehicle->status === 'available')
                            <span class="badge-status badge-active">Available</span>
                        @elseif($vehicle->status === 'rented')
                            <span class="badge-status badge-inactive">Rented</span>
                        @else
                            <span class="badge-status" style="background-color: #ffc107; color: #000;">Maintenance</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info" style="background-color: #17a2b8; border: none; color: white;" onclick="editVehicle({{ $vehicle->id }})">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" style="background-color: #dc3545; border: none; color: white;" onclick="deleteVehicle({{ $vehicle->id }}, '{{ $vehicle->make }} {{ $vehicle->model }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px;">
                        <p style="color: #6c757d; font-size: 16px;">No vehicles found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($vehicles->hasPages())
    <div style="display: flex; justify-content: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-color);">
        <nav aria-label="Page navigation">
            <ul class="pagination">
                {{-- Previous Page Link --}}
                @if ($vehicles->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">Previous</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $vehicles->previousPageUrl() }}">Previous</a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($vehicles->getUrlRange(1, $vehicles->lastPage()) as $page => $url)
                    @if ($page == $vehicles->currentPage())
                        <li class="page-item active">
                            <span class="page-link" style="background-color: var(--primary-color); border-color: var(--primary-color);">
                                {{ $page }}
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($vehicles->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $vehicles->nextPageUrl() }}">Next</a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">Next</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>

    <!-- Pagination Info -->
    <div style="text-align: center; margin-top: 15px; color: #6c757d; font-size: 14px;">
        Showing {{ $vehicles->firstItem() }} to {{ $vehicles->lastItem() }} of {{ $vehicles->total() }} vehicles
    </div>
    @endif
</div>

<!-- Add Vehicle Modal -->
<div class="modal fade" id="addVehicleModal" tabindex="-1" aria-labelledby="addVehicleLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                <h5 class="modal-title" id="addVehicleLabel">Add New Vehicle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addVehicleForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="make" class="form-label">Make</label>
                            <input type="text" class="form-control" id="make" name="make" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">Model</label>
                            <input type="text" class="form-control" id="model" name="model" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="license_plate" class="form-label">License Plate</label>
                            <input type="text" class="form-control" id="license_plate" name="license_plate" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="registration_number" class="form-label">Registration Number</label>
                            <input type="text" class="form-control" id="registration_number" name="registration_number">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_type" class="form-label">Vehicle Type</label>
                            <input type="text" class="form-control" id="vehicle_type" name="vehicle_type" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="price_per_day" class="form-label">Price Per Day</label>
                            <input type="number" class="form-control" id="price_per_day" name="price_per_day" step="0.01" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" class="form-control" id="year" name="year">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label">Color</label>
                            <input type="text" class="form-control" id="color" name="color">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fuel_type" class="form-label">Fuel Type</label>
                            <input type="text" class="form-control" id="fuel_type" name="fuel_type">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="transmission" class="form-label">Transmission</label>
                            <input type="text" class="form-control" id="transmission" name="transmission">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="seats" class="form-label">Seats</label>
                            <input type="number" class="form-control" id="seats" name="seats">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mileage" class="form-label">Mileage</label>
                            <input type="number" class="form-control" id="mileage" name="mileage">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="vin" class="form-label">VIN</label>
                        <input type="text" class="form-control" id="vin" name="vin">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" style="background-color: var(--primary-color); border: none;" onclick="submitAddForm()">Add Vehicle</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Vehicle Modal -->
<div class="modal fade" id="editVehicleModal" tabindex="-1" aria-labelledby="editVehicleLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                <h5 class="modal-title" id="editVehicleLabel">Edit Vehicle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editVehicleForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="editVehicleId" name="vehicle_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editMake" class="form-label">Make</label>
                            <input type="text" class="form-control" id="editMake" name="make" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editModel" class="form-label">Model</label>
                            <input type="text" class="form-control" id="editModel" name="model" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editLicensePlate" class="form-label">License Plate</label>
                            <input type="text" class="form-control" id="editLicensePlate" name="license_plate" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editRegistrationNumber" class="form-label">Registration Number</label>
                            <input type="text" class="form-control" id="editRegistrationNumber" name="registration_number">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editVehicleType" class="form-label">Vehicle Type</label>
                            <input type="text" class="form-control" id="editVehicleType" name="vehicle_type" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editStatus" class="form-label">Status</label>
                            <select class="form-control" id="editStatus" name="status" required>
                                <option value="available">Available</option>
                                <option value="rented">Rented</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editPricePerDay" class="form-label">Price Per Day</label>
                            <input type="number" class="form-control" id="editPricePerDay" name="price_per_day" step="0.01" required>
                            <small class="error-text" style="color: #dc3545; display: none;"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editYear" class="form-label">Year</label>
                            <input type="number" class="form-control" id="editYear" name="year">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editColor" class="form-label">Color</label>
                            <input type="text" class="form-control" id="editColor" name="color">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editFuelType" class="form-label">Fuel Type</label>
                            <input type="text" class="form-control" id="editFuelType" name="fuel_type">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editTransmission" class="form-label">Transmission</label>
                            <input type="text" class="form-control" id="editTransmission" name="transmission">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editSeats" class="form-label">Seats</label>
                            <input type="number" class="form-control" id="editSeats" name="seats">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editMileage" class="form-label">Mileage</label>
                            <input type="number" class="form-control" id="editMileage" name="mileage">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editVin" class="form-label">VIN</label>
                            <input type="text" class="form-control" id="editVin" name="vin">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editDescription" name="description" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" style="background-color: var(--primary-color); border: none;" onclick="submitEditForm()">Update Vehicle</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color); background-color: #fff3cd;">
                <h5 class="modal-title" id="deleteConfirmLabel"><i class="bi bi-exclamation-triangle" style="color: #ff6b6b; margin-right: 8px;"></i>Delete Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteVehicleName"></strong>?</p>
                <p style="color: #dc3545; font-size: 14px;"><i class="bi bi-info-circle"></i> This action cannot be undone.</p>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentDeleteId = null;

// Reset Add Form
function resetAddForm() {
    document.getElementById('addVehicleForm').reset();
    document.querySelectorAll('#addVehicleForm .error-text').forEach(el => el.style.display = 'none');
}

// Submit Add Form
function submitAddForm() {
    const form = document.getElementById('addVehicleForm');
    const formData = new FormData(form);

    fetch('{{ route("vehicles.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || formData.get('_token'),
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw data;
            });
        }
        return response.json();
    })
    .then(data => {
        showSuccessMessage('Vehicle added successfully!');
        const addModal = bootstrap.Modal.getInstance(document.getElementById('addVehicleModal'));
        addModal.hide();
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        if (error.errors) {
            Object.keys(error.errors).forEach(field => {
                const input = document.getElementById(field);
                if (input) {
                    const errorText = input.parentElement.querySelector('.error-text');
                    if (errorText) {
                        errorText.textContent = error.errors[field][0];
                        errorText.style.display = 'block';
                    }
                }
            });
        } else {
            showErrorMessage(error.message || 'An error occurred while adding the vehicle.');
        }
    });
}

// Edit Vehicle
function editVehicle(vehicleId) {
    fetch(`/vehicles/${vehicleId}`, {
        headers: {
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        // Populate the form with vehicle data
        const vehicle = data;
        document.getElementById('editVehicleId').value = vehicle.id;
        document.getElementById('editMake').value = vehicle.make;
        document.getElementById('editModel').value = vehicle.model;
        document.getElementById('editLicensePlate').value = vehicle.license_plate;
        document.getElementById('editRegistrationNumber').value = vehicle.registration_number || '';
        document.getElementById('editVehicleType').value = vehicle.vehicle_type;
        document.getElementById('editStatus').value = vehicle.status;
        document.getElementById('editPricePerDay').value = vehicle.price_per_day;
        document.getElementById('editYear').value = vehicle.year || '';
        document.getElementById('editColor').value = vehicle.color || '';
        document.getElementById('editFuelType').value = vehicle.fuel_type || '';
        document.getElementById('editTransmission').value = vehicle.transmission || '';
        document.getElementById('editSeats').value = vehicle.seats || '';
        document.getElementById('editMileage').value = vehicle.mileage || '';
        document.getElementById('editVin').value = vehicle.vin || '';
        document.getElementById('editDescription').value = vehicle.description || '';
        
        document.querySelectorAll('#editVehicleForm .error-text').forEach(el => el.style.display = 'none');
        
        const editModal = new bootstrap.Modal(document.getElementById('editVehicleModal'));
        editModal.show();
    })
    .catch(error => {
        showErrorMessage('Failed to load vehicle data.');
    });
}

// Submit Edit Form
function submitEditForm() {
    const vehicleId = document.getElementById('editVehicleId').value;
    const form = document.getElementById('editVehicleForm');
    const formData = new FormData(form);

    fetch(`{{ route('vehicles.update', '') }}/${vehicleId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || formData.get('_token'),
            'Accept': 'application/json',
            'X-HTTP-Method-Override': 'PUT',
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw data;
            });
        }
        return response.json();
    })
    .then(data => {
        showSuccessMessage('Vehicle updated successfully!');
        const editModal = bootstrap.Modal.getInstance(document.getElementById('editVehicleModal'));
        editModal.hide();
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        if (error.errors) {
            Object.keys(error.errors).forEach(field => {
                const input = document.getElementById(`edit${field.charAt(0).toUpperCase() + field.slice(1)}`);
                if (input) {
                    const errorText = input.parentElement.querySelector('.error-text');
                    if (errorText) {
                        errorText.textContent = error.errors[field][0];
                        errorText.style.display = 'block';
                    }
                }
            });
        } else {
            showErrorMessage(error.message || 'An error occurred while updating the vehicle.');
        }
    });
}

// Delete Vehicle
function deleteVehicle(vehicleId, vehicleName) {
    currentDeleteId = vehicleId;
    document.getElementById('deleteVehicleName').textContent = vehicleName;
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    deleteModal.show();
}

// Confirm Delete
function confirmDelete() {
    fetch(`{{ route('vehicles.destroy', '') }}/${currentDeleteId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        showSuccessMessage('Vehicle deleted successfully!');
        const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
        deleteModal.hide();
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        showErrorMessage('Failed to delete the vehicle.');
    });
}

// Show Success Message
function showSuccessMessage(message) {
    document.getElementById('successMessage').textContent = message;
    document.getElementById('successAlert').style.display = 'block';
}

// Show Error Message
function showErrorMessage(message) {
    document.getElementById('errorMessage').textContent = message;
    document.getElementById('errorAlert').style.display = 'block';
}
</script>

<style>
    .error-text {
        font-size: 12px;
    }
    
    .modal-header {
        background-color: #f8f9fa;
    }
    
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
    }
</style>
@endsection
