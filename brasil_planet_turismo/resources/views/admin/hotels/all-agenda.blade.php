@extends('layout.portal.master')
@section('title')
    All Hotels Agenda
@endsection
@section('type')
    Admin
@endsection
@section('page')
    All Hotels Agenda
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/hotels-white-icon.png') }}" alt="Hotels Icon" class="mx-1" style="filter: brightness(0) saturate(100%) invert(45%) sepia(0%) saturate(0%) hue-rotate(0deg) brightness(0.7) contrast(1.1);"/>
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.hotels.index') }}">Hotels</a></li>
            <li class="breadcrumb-item text-dark mt-1"><span class="opacity-5 text-dark">All Hotels Agenda</span></li>
        </ol>
        <h6 class="mt-0">All Hotels Agenda</h6>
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

        .hotel-badge {
            background-color: #2e5492;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .allotment-badge {
            background-color: #28a745;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .normal-badge {
            background-color: #007bff;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.75rem;
            font-weight: 500;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <!-- Search Container -->
        <div class="search-container">
            <h5 class="mb-3">Search All Hotels Agenda</h5>
            <form id="searchBookingsForm">
                <div class="row">
                    <div class="col-md-3">
                        <label for="hotelFilter" class="form-label">Select Hotel</label>
                        <select class="form-control" id="hotelFilter" name="hotel_id">
                            <option value="">All Hotels</option>
                            @foreach($hotels as $hotel)
                                <option value="{{ Crypt::encrypt($hotel->id) }}">{{ $hotel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="customerName" class="form-label">Customer Name / Tour Operator</label>
                        <input type="text" class="form-control" id="customerName" name="customer_name" placeholder="Enter customer name or tour operator">
                    </div>
                    <div class="col-md-2">
                        <label for="startDate" class="form-label">Booking From</label>
                        <input type="date" class="form-control" id="startDate" name="start_date">
                    </div>
                    <div class="col-md-2">
                        <label for="endDate" class="form-label">Booking To</label>
                        <input type="date" class="form-control" id="endDate" name="end_date">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary search-btn">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <button type="button" class="btn clear-btn" id="clearSearch">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Results Container -->
        <div class="results-container">
            <div id="loadingSpinner" class="text-center py-4" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Searching bookings...</p>
            </div>

            <div id="searchResults">
                <div class="no-results">
                    <i class="fas fa-search fa-3x mb-3"></i>
                    <h5>Search for Hotel Bookings</h5>
                    <p>Use the search form above to find bookings across all hotels or filter by specific hotel.</p>
                </div>
            </div>

            <!-- Pagination will be inserted here -->
            <div id="paginationContainer" class="mt-4"></div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            let currentPage = 1;
            let currentFormData = {};

            // Search form submission
            $('#searchBookingsForm').on('submit', function(e) {
                e.preventDefault();
                currentPage = 1;
                performSearch();
            });

            // Clear search
            $('#clearSearch').on('click', function() {
                $('#searchBookingsForm')[0].reset();
                $('#searchResults').html(`
                    <div class="no-results">
                        <i class="fas fa-search fa-3x mb-3"></i>
                        <h5>Search for Hotel Bookings</h5>
                        <p>Use the search form above to find bookings across all hotels or filter by specific hotel.</p>
                    </div>
                `);
                $('#paginationContainer').empty();
            });

            // Pagination click handler
            $(document).on('click', '.pagination-link', function(e) {
                e.preventDefault();
                currentPage = $(this).data('page');
                performSearch();
            });

            function performSearch() {
                currentFormData = {
                    hotel_id: $('#hotelFilter').val(),
                    customer_name: $('#customerName').val(),
                    start_date: $('#startDate').val(),
                    end_date: $('#endDate').val(),
                    page: currentPage
                };

                $('#loadingSpinner').show();
                $('#searchResults').hide();

                $.ajax({
                    url: '{{ route("admin.hotels.all-agenda.search") }}',
                    type: 'GET',
                    data: currentFormData,
                    success: function(response) {
                        $('#loadingSpinner').hide();
                        $('#searchResults').show();

                        if (response.success && response.bookings.length > 0) {
                            displaySearchResults(response.bookings);
                            displayPagination(response);
                        } else {
                            displayNoResults();
                            $('#paginationContainer').empty();
                        }
                    },
                    error: function(xhr) {
                        $('#loadingSpinner').hide();
                        $('#searchResults').show();
                        
                        let errorMessage = 'An error occurred while searching.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        $('#searchResults').html(`
                            <div class="no-results">
                                <i class="fas fa-exclamation-triangle fa-3x mb-3 text-danger"></i>
                                <h5>Search Error</h5>
                                <p>${errorMessage}</p>
                            </div>
                        `);
                        $('#paginationContainer').empty();
                    }
                });
            }

            function displaySearchResults(bookings) {
                let html = `
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Hotel</th>
                                    <th>Booking ID</th>
                                    <th>Customer / Tour Operator</th>
                                    <th>Booking Date</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Guests</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                bookings.forEach(function(booking) {
                    html += `
                        <tr class="booking-row">
                            <td><span class="hotel-badge">${booking.hotel_name}</span></td>
                            <td>#${booking.id}</td>
                            <td>
                                <strong>${booking.contact_name}</strong><br>
                                <small class="text-muted">${booking.tour_operator_name}</small>
                            </td>
                            <td>${booking.booking_date}</td>
                            <td>${booking.check_in_date}</td>
                            <td>${booking.check_out_date}</td>
                            <td>
                                <span class="badge bg-info">${booking.guest_count} guests</span>
                            </td>
                            <td>
                                <span class="${booking.is_allotment ? 'allotment-badge' : 'normal-badge'}">
                                    ${booking.is_allotment ? 'Allotment' : 'Normal'}
                                </span>
                            </td>
                            <td>
                                <a href="/admin/hotels/bookings/${booking.hotel_id}" class="btn btn-sm btn-primary" title="View Hotel Agenda">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    `;
                });

                html += `
                            </tbody>
                        </table>
                    </div>
                `;

                $('#searchResults').html(html);
            }

            function displayNoResults() {
                $('#searchResults').html(`
                    <div class="no-results">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <h5>No Bookings Found</h5>
                        <p>No bookings match your search criteria. Try adjusting your filters.</p>
                    </div>
                `);
            }

            function displayPagination(response) {
                if (response.last_page <= 1) {
                    $('#paginationContainer').empty();
                    return;
                }

                let html = '<nav aria-label="Booking pagination"><ul class="pagination justify-content-center">';
                
                // Previous button
                if (response.current_page > 1) {
                    html += `<li class="page-item"><a class="page-link pagination-link" href="#" data-page="${response.current_page - 1}">Previous</a></li>`;
                }

                // Page numbers
                let startPage = Math.max(1, response.current_page - 2);
                let endPage = Math.min(response.last_page, response.current_page + 2);

                for (let i = startPage; i <= endPage; i++) {
                    html += `<li class="page-item ${i === response.current_page ? 'active' : ''}">
                        <a class="page-link pagination-link" href="#" data-page="${i}">${i}</a>
                    </li>`;
                }

                // Next button
                if (response.current_page < response.last_page) {
                    html += `<li class="page-item"><a class="page-link pagination-link" href="#" data-page="${response.current_page + 1}">Next</a></li>`;
                }

                html += '</ul></nav>';
                
                // Add results summary
                html += `<div class="text-center mt-2">
                    <small class="text-muted">
                        Showing page ${response.current_page} of ${response.last_page} (${response.total} total bookings)
                    </small>
                </div>`;

                $('#paginationContainer').html(html);
            }
        });
    </script>
@endsection
