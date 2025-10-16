@extends('layout.portal.master-fullwidth')
@section('title')
    Reports
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Reports & Analytics
@endsection

@section('content')
    <div class="reports-container">
        <!-- Filter Section -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>Reports Filter
                    </h5>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">
                        <i class="fas fa-undo me-1"></i>Reset Filters
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form id="reportsFilterForm">
                    <!-- Filter Fields Row 1 -->
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Client / People / Tour Operator</label>
                            <input type="text" class="form-control" id="clientPeople" name="client_people" 
                                   placeholder="Enter client, people, or tour operator name">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">From Date</label>
                            <input type="date" class="form-control" id="fromDate" name="from_date">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Service</label>
                            <select class="form-select" id="service" name="service">
                                <option value="">Not specified</option>
                                <option value="transportation">Transportation</option>
                                <option value="tours">Tours</option>
                                <option value="activities">Activities</option>
                                <option value="transfers">Transfers</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Filter Service</label>
                            <input type="text" class="form-control" id="filterService" name="filter_service" 
                                   placeholder="Filter by service name">
                        </div>
                    </div>

                    <!-- Filter Fields Row 2 -->
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Supplier</label>
                            <select class="form-select" id="supplier" name="supplier">
                                <option value="">Not specified</option>
                                <!-- Dynamic supplier options will be loaded here -->
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Filter Supplier</label>
                            <input type="text" class="form-control" id="filterSupplier" name="filter_supplier" 
                                   placeholder="Filter by supplier name">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Hotel</label>
                            <select class="form-select" id="hotel" name="hotel">
                                <option value="">Not specified</option>
                                <!-- Dynamic hotel options will be loaded here -->
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Filter Hotel</label>
                            <input type="text" class="form-control" id="filterHotel" name="filter_hotel" 
                                   placeholder="Filter by hotel name">
                        </div>
                    </div>

                    <!-- Radio Buttons Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex gap-3 gap-md-4 align-items-center flex-wrap justify-content-center justify-content-md-start">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reservation_type" 
                                           id="completeReservation" value="complete" checked>
                                    <label class="form-check-label fw-medium" for="completeReservation">
                                        Complete Reservation
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reservation_type" 
                                           id="highlightResults" value="highlight">
                                    <label class="form-check-label fw-medium" for="highlightResults">
                                        Highlight Results
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reservation_type" 
                                           id="onlyResults" value="only">
                                    <label class="form-check-label fw-medium" for="onlyResults">
                                        Only Results
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Generate Report Button -->
                    <div class="d-flex justify-content-center justify-content-md-end mt-4">
                        <button type="button" class="btn btn-primary btn-lg" onclick="generateReport()">
                            <i class="fas fa-chart-bar me-2"></i>Generate Report
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Section -->
        <div id="resultsSection" style="display: none;">
            <!-- Associated Services Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Associated Services
                        <span class="badge bg-light text-primary ms-2" id="servicesCount">0</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div id="servicesTableContainer">
                        <div class="text-center py-4">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Use the filters above to search for associated services</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hotels Section -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-hotel me-2"></i>Hotels
                        <span class="badge bg-light text-success ms-2" id="hotelsCount">0</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div id="hotelsTableContainer">
                        <div class="text-center py-4">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Use the filters above to search for hotels</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading Indicator -->
        <div id="loadingIndicator" style="display: none;">
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mb-0">Generating report...</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <style>
        .form-check-input:checked {
            background-color: #2e5492;
            border-color: #2e5492;
        }
        
        .form-check-label {
            cursor: pointer;
        }
        
        .filter-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
        }
        
        .results-section {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(46, 84, 146, 0.05);
        }
        
        /* Reports Page Responsive Styles */
        @media (max-width: 768px) {
            .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .card-header .btn {
                font-size: 12px;
                padding: 0.25rem 0.5rem;
            }
            
            .form-label {
                font-size: 14px;
                margin-bottom: 0.25rem;
            }
            
            .form-control, .form-select {
                font-size: 14px;
                padding: 0.5rem 0.75rem;
            }
            
            .btn-lg {
                font-size: 16px;
                padding: 0.75rem 1.5rem;
            }
            
            .form-check-label {
                font-size: 14px;
            }
            
            .table-responsive {
                font-size: 14px;
            }
            
            .badge {
                font-size: 10px;
            }
        }
        
        @media (max-width: 576px) {
            .card-header h5 {
                font-size: 18px;
            }
            
            .form-control, .form-select {
                font-size: 16px; /* Prevent zoom on iOS */
            }
            
            .d-flex.gap-3 {
                gap: 1rem !important;
            }
            
            .table th, .table td {
                padding: 0.5rem 0.25rem;
                font-size: 12px;
            }
            
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 11px;
            }
        }
        
        /* Improved card spacing on mobile */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1rem;
            }
            
            .card-body {
                padding: 1rem;
            }
        }
    </style>
@endsection

@section('script')
    <script>
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadDropdownOptions();
            setupFilterListeners();
        });

        // Load dropdown options for suppliers and hotels
        function loadDropdownOptions() {
            // Load suppliers
            fetch('/admin/data/suppliers')
                .then(response => response.json())
                .then(data => {
                    const supplierSelect = document.getElementById('supplier');
                    data.forEach(supplier => {
                        const option = document.createElement('option');
                        option.value = supplier.id;
                        option.textContent = supplier.name;
                        supplierSelect.appendChild(option);
                    });
                })
                .catch(error => console.log('Error loading suppliers:', error));

            // Load hotels
            fetch('/admin/data/hotels')
                .then(response => response.json())
                .then(data => {
                    const hotelSelect = document.getElementById('hotel');
                    data.forEach(hotel => {
                        const option = document.createElement('option');
                        option.value = hotel.id;
                        option.textContent = hotel.name;
                        hotelSelect.appendChild(option);
                    });
                })
                .catch(error => console.log('Error loading hotels:', error));
        }

        // Setup filter change listeners for real-time filtering
        function setupFilterListeners() {
            const filterInputs = document.querySelectorAll('#reportsFilterForm input, #reportsFilterForm select');
            
            filterInputs.forEach(input => {
                if (input.type === 'radio') {
                    input.addEventListener('change', debounce(generateReport, 300));
                } else {
                    input.addEventListener('input', debounce(generateReport, 500));
                }
            });
        }

        // Debounce function to limit API calls
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Generate report function
        function generateReport() {
            const formData = new FormData(document.getElementById('reportsFilterForm'));
            const filters = Object.fromEntries(formData.entries());
            
            // Show loading
            document.getElementById('loadingIndicator').style.display = 'block';
            document.getElementById('resultsSection').style.display = 'none';
            
            // Simulate AJAX call (replace with actual endpoint later)
            setTimeout(() => {
                document.getElementById('loadingIndicator').style.display = 'none';
                document.getElementById('resultsSection').style.display = 'block';
                
                // Mock data for demonstration
                displayResults({
                    services: generateMockServices(),
                    hotels: generateMockHotels()
                });
                
                console.log('Filters applied:', filters);
            }, 1000);
        }

        // Reset filters function
        function resetFilters() {
            document.getElementById('reportsFilterForm').reset();
            document.getElementById('completeReservation').checked = true;
            document.getElementById('resultsSection').style.display = 'none';
        }

        // Display results in tables
        function displayResults(data) {
            // Update counts
            document.getElementById('servicesCount').textContent = data.services.length;
            document.getElementById('hotelsCount').textContent = data.hotels.length;
            
            // Display services table
            const servicesTable = createServicesTable(data.services);
            document.getElementById('servicesTableContainer').innerHTML = servicesTable;
            
            // Display hotels table
            const hotelsTable = createHotelsTable(data.hotels);
            document.getElementById('hotelsTableContainer').innerHTML = hotelsTable;
        }

        // Create services table
        function createServicesTable(services) {
            if (services.length === 0) {
                return '<div class="text-center py-4"><p class="text-muted">No services found with current filters</p></div>';
            }
            
            let table = `
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Service Name</th>
                                <th>Supplier</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            services.forEach(service => {
                table += `
                    <tr>
                        <td><strong>${service.name}</strong></td>
                        <td>${service.supplier}</td>
                        <td><span class="badge bg-secondary">${service.type}</span></td>
                        <td><span class="badge bg-${service.status === 'Active' ? 'success' : 'warning'}">${service.status}</span></td>
                        <td>${service.date}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewService(${service.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            table += '</tbody></table></div>';
            return table;
        }

        // Create hotels table
        function createHotelsTable(hotels) {
            if (hotels.length === 0) {
                return '<div class="text-center py-4"><p class="text-muted">No hotels found with current filters</p></div>';
            }
            
            let table = `
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Hotel Name</th>
                                <th>Location</th>
                                <th>Stars</th>
                                <th>Status</th>
                                <th>Bookings</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            hotels.forEach(hotel => {
                table += `
                    <tr>
                        <td><strong>${hotel.name}</strong></td>
                        <td>${hotel.location}</td>
                        <td>${'⭐'.repeat(hotel.stars)}</td>
                        <td><span class="badge bg-${hotel.status === 'Active' ? 'success' : 'warning'}">${hotel.status}</span></td>
                        <td>${hotel.bookings}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-success" onclick="viewHotel(${hotel.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            table += '</tbody></table></div>';
            return table;
        }

        // Mock data generators (for demonstration - remove when implementing real logic)
        function generateMockServices() {
            return [
                { id: 1, name: 'Airport Transfer', supplier: 'Transport Co.', type: 'Transfer', status: 'Active', date: '2024-09-18' },
                { id: 2, name: 'City Tour', supplier: 'Tour Guide Ltd.', type: 'Tour', status: 'Active', date: '2024-09-19' },
                { id: 3, name: 'Car Rental', supplier: 'Rent A Car', type: 'Rental', status: 'Inactive', date: '2024-09-20' }
            ];
        }

        function generateMockHotels() {
            return [
                { id: 1, name: 'Grand Hotel', location: 'Rio de Janeiro', stars: 5, status: 'Active', bookings: 125 },
                { id: 2, name: 'Beach Resort', location: 'Salvador', stars: 4, status: 'Active', bookings: 89 },
                { id: 3, name: 'City Inn', location: 'São Paulo', stars: 3, status: 'Active', bookings: 67 }
            ];
        }

        // Placeholder functions for view actions
        function viewService(id) {
            console.log('View service:', id);
            // Implement service view logic
        }

        function viewHotel(id) {
            console.log('View hotel:', id);
            // Implement hotel view logic
        }
    </script>
@endsection
