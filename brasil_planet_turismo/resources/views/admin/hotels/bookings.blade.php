@extends('layout.portal.master')
@section('title')
    {{ $hotel->name }} - Hotel Agenda
@endsection
@section('type')
    Admin
@endsection
@section('page')
    {{ $hotel->name }} - Hotel Agenda
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/hotels-white-icon.png') }}" alt="Hotels Icon" class="mx-1" style="filter: brightness(0) saturate(100%) invert(45%) sepia(0%) saturate(0%) hue-rotate(0deg) brightness(0.7) contrast(1.1);"/>
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.hotels.index') }}">Hotels</a></li>
            <li class="breadcrumb-item text-dark mt-1"><span class="opacity-5 text-dark">{{ $hotel->name }}</span></li>
        </ol>
        <h6 class="mt-0">{{ $hotel->name }} - Hotel Agenda</h6>
    </nav>
@endsection

@section('style')
    <style>
        .search-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .results-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .booking-row {
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .booking-row:hover {
            background-color: #f8f9fa;
        }
        
        .no-results {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .search-btn {
            background-color: #004d73;
            border-color: #004d73;
        }
        
        .search-btn:hover {
            background-color: #003d5a;
            border-color: #003d5a;
        }
        
        .clear-btn {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        
        .clear-btn:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <!-- Search Container -->
        <div class="search-container">
            <h5 class="mb-3">Search Hotel Agenda</h5>
            <form id="searchBookingsForm">
                <div class="row">
                    <div class="col-md-4">
                        <label for="customerName" class="form-label">Customer Name / Tour Operator</label>
                        <input type="text" class="form-control" id="customerName" name="customer_name" placeholder="Enter customer name or tour operator">
                    </div>
                    <div class="col-md-3">
                        <label for="startDate" class="form-label">Booking Date From</label>
                        <input type="date" class="form-control" id="startDate" name="start_date">
                    </div>
                    <div class="col-md-3">
                        <label for="endDate" class="form-label">Booking Date To</label>
                        <input type="date" class="form-control" id="endDate" name="end_date">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary search-btn">
                                <i class="fas fa-search me-1"></i> Search
                            </button>
                            <button type="button" class="btn btn-secondary clear-btn" onclick="clearSearch()">
                                <i class="fas fa-times me-1"></i> Clear
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="allotmentOnly" name="allotment_only">
                            <label class="form-check-label" for="allotmentOnly">
                                Show only allotment bookings
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Results Container -->
        <div class="results-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">{{ $hotel->name }} - Hotel Agenda</h5>
                <div id="resultsCount" class="text-muted"></div>
            </div>
            
            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="text-center py-4 d-none">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading bookings...</p>
            </div>
            
            <!-- No Results Message -->
            <div id="noResults" class="no-results d-none">
                <i class="fas fa-search fa-3x mb-3"></i>
                <h5>No bookings found</h5>
                <p>Try adjusting your search criteria or clear the filters to see all bookings.</p>
            </div>
            
            <!-- Results Table -->
            <div id="resultsTable" class="d-none">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>S.No</th>
                                <th>Customer Name</th>
                                <th>Tour Operator</th>
                                <th>Booking Date</th>
                                <th>Check-out Date</th>
                                <th>Room Category</th>
                                <th>Room Type</th>
                                <th>Guests</th>
                                <th>Allotment</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="bookingsTableBody">
                            <!-- Results will be loaded here -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <nav aria-label="Bookings pagination" class="mt-3">
                    <ul class="pagination justify-content-center" id="pagination">
                        <!-- Pagination will be loaded here -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchBookingsForm').addEventListener('submit', function(e) {
            e.preventDefault();
            searchBookings();
        });

        function searchBookings() {
            const formData = new FormData(document.getElementById('searchBookingsForm'));
            const params = new URLSearchParams();
            
            // Add search parameters
            for (let [key, value] of formData.entries()) {
                if (value.trim() !== '') {
                    params.append(key, value);
                }
            }
            
            // Handle checkbox separately
            const allotmentCheckbox = document.getElementById('allotmentOnly');
            if (allotmentCheckbox && allotmentCheckbox.checked) {
                params.append('allotment_only', '1');
            }
            
            // Show loading
            showLoading();
            
            // Make AJAX request
            const searchUrl = `{{ route('admin.hotels.bookings.search', Crypt::encrypt($hotel->id)) }}?${params.toString()}`;
            console.log('Search URL:', searchUrl);
            console.log('Search params:', params.toString());
            
            fetch(searchUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    displayResults(data.bookings, data.total, data.current_page, data.last_page);
                } else {
                    showError(data.message || 'An error occurred while searching bookings.');
                }
            })
            .catch(error => {
                hideLoading();
                showError('An error occurred while searching bookings.');
                console.error('Error:', error);
            });
        }

        function showLoading() {
            document.getElementById('loadingSpinner').classList.remove('d-none');
            document.getElementById('noResults').classList.add('d-none');
            document.getElementById('resultsTable').classList.add('d-none');
        }

        function hideLoading() {
            document.getElementById('loadingSpinner').classList.add('d-none');
        }

        function displayResults(bookings, total, currentPage, lastPage) {
            const resultsCount = document.getElementById('resultsCount');
            const tableBody = document.getElementById('bookingsTableBody');
            const resultsTable = document.getElementById('resultsTable');
            const noResults = document.getElementById('noResults');
            
            resultsCount.textContent = `${total} booking(s) found`;
            
            if (bookings.length === 0) {
                noResults.classList.remove('d-none');
                resultsTable.classList.add('d-none');
                return;
            }
            
            noResults.classList.add('d-none');
            resultsTable.classList.remove('d-none');
            
            // Clear existing results
            tableBody.innerHTML = '';
            
            // Populate table
            bookings.forEach((booking, index) => {
                const row = document.createElement('tr');
                row.className = 'booking-row';
                row.onclick = () => {
                    console.log('Booking clicked:', booking);
                    openBooking(booking.trip_id); // Use trip_id for edit link
                };
                
                // Calculate serial number based on current page and index
                const serialNumber = ((currentPage - 1) * 20) + index + 1;
                
                row.innerHTML = `
                    <td>${serialNumber}</td>
                    <td>${booking.contact_name || '-'}</td>
                    <td>${booking.tour_operator_name || '-'}</td>
                    <td>${booking.booking_date || '-'}</td>
                    <td>${booking.check_out_date || '-'}</td>
                    <td>${booking.room_category || '-'}</td>
                    <td>${booking.room_type || '-'}</td>
                    <td>${booking.guest_count || '-'}</td>
                    <td>
                        <span class="badge ${booking.is_allotment ? 'bg-success' : 'bg-secondary'}">
                            ${booking.is_allotment ? 'Yes' : 'No'}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-primary">Active</span>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
            
            // Update pagination
            updatePagination(currentPage, lastPage);
        }

        function updatePagination(currentPage, lastPage) {
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';
            
            if (lastPage <= 1) return;
            
            // Previous button
            if (currentPage > 1) {
                const prevLi = document.createElement('li');
                prevLi.className = 'page-item';
                prevLi.innerHTML = `<a class="page-link" href="#" onclick="goToPage(${currentPage - 1})">Previous</a>`;
                pagination.appendChild(prevLi);
            }
            
            // Page numbers
            for (let i = 1; i <= lastPage; i++) {
                if (i === 1 || i === lastPage || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    const li = document.createElement('li');
                    li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                    li.innerHTML = `<a class="page-link" href="#" onclick="goToPage(${i})">${i}</a>`;
                    pagination.appendChild(li);
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    const li = document.createElement('li');
                    li.className = 'page-item disabled';
                    li.innerHTML = '<span class="page-link">...</span>';
                    pagination.appendChild(li);
                }
            }
            
            // Next button
            if (currentPage < lastPage) {
                const nextLi = document.createElement('li');
                nextLi.className = 'page-item';
                nextLi.innerHTML = `<a class="page-link" href="#" onclick="goToPage(${currentPage + 1})">Next</a>`;
                pagination.appendChild(nextLi);
            }
        }

        function goToPage(page) {
            // Add page parameter to form and search
            const form = document.getElementById('searchBookingsForm');
            let pageInput = form.querySelector('input[name="page"]');
            if (!pageInput) {
                pageInput = document.createElement('input');
                pageInput.type = 'hidden';
                pageInput.name = 'page';
                form.appendChild(pageInput);
            }
            pageInput.value = page;
            searchBookings();
        }

        function openBooking(tripId) {
            // Open booking in new tab for editing
            if (!tripId || tripId === '0') {
                alert('Invalid trip ID');
                return;
            }
            
            // Construct the URL properly - the route expects direct parameter
            const editUrl = `{{ route('admin.bookings.edit', 'PLACEHOLDER') }}`.replace('PLACEHOLDER', tripId);
            console.log('Opening booking edit URL:', editUrl);
            console.log('Trip ID being used:', tripId);
            window.open(editUrl, '_blank');
        }

        function clearSearch() {
            document.getElementById('searchBookingsForm').reset();
            document.getElementById('resultsCount').textContent = '';
            document.getElementById('noResults').classList.add('d-none');
            document.getElementById('resultsTable').classList.add('d-none');
        }

        function showError(message) {
            // You can implement a toast notification here
            alert('Error: ' + message);
        }
    </script>
@endsection
