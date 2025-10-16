@extends('layouts.portal.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Patient
@endsection
@section('style')
    <style>
        .fc-event {
            font-size: 14px;
            padding: 5px;
            border-radius: 4px;
            white-space: nowrap;
            /* Prevent text from wrapping by default */
        }

        /* Responsive adjustments for smaller screens */
        @media (max-width: 768px) {
            .fc-event {
                font-size: 12px;
                /* Smaller font for mobile */
                padding: 2px 4px;
                /* Compact padding */
                white-space: normal;
                /* Allow text to wrap */
            }

            .fc-event .fc-event-title {
                display: block;
                /* Ensure title wraps properly */
            }

            .fc-daygrid-event-dot {
                margin-right: 4px;
                /* Space for compact events in dayGrid */
            }
        }

        /* Adjust day numbers for mobile */
        @media (max-width: 768px) {
            .fc-daygrid-day-number {
                font-size: 10px;
                /* Smaller day numbers */
            }
        }

        /* General button styling */
        .fc-toolbar-chunk button {
            padding: 5px 10px;
            margin: 2px;
            font-size: 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        /* Active button styling */
        .fc-toolbar-chunk .fc-button-active {
            background-color: #007bff;
            /* Highlight active button */
            color: white;
        }

        /* Responsive adjustments for small screens */
        @media (max-width: 768px) {
            .fc-toolbar-chunk {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
                justify-content: center;
                /* Center-align buttons */
            }

            .fc-toolbar-chunk button {
                padding: 8px;
                font-size: 12px;
                /* Smaller font for buttons */
                margin: 4px;
                flex: 1;
                /* Buttons take equal width */
            }

            /* Adjust title styling */
            .fc-toolbar-title {
                font-size: 16px;
                text-align: center;
                margin-bottom: 10px;
            }
        }


        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }

        .bg-info {
            background-color: #140f4b !important;
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 150px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }

        .custom-background {
            background-image: url("{{ asset('portal/assets/img/header-img.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 150px;
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .custom-background {
                height: 350px;
            }
        }

        /* Calendar container adjustments for mobile screens */
        @media (max-width: 768px) {
            #calendar {
                font-size: 12px;
                /* Reduce font size */
            }

            .fc .fc-toolbar-title {
                font-size: 16px;
                /* Adjust title size */
            }

            .fc .fc-daygrid-day-number {
                font-size: 12px;
                /* Adjust day number size */
            }
        }

        /* Popup adjustments for mobile screens */
        @media (max-width: 768px) {
            #event-popup {
                width: 90%;
                /* Set popup width relative to screen size */
                left: 5%;
                /* Center popup horizontally */
                top: 20%;
                /* Adjust vertical position */
            }
        }

        .calendar {
            width: 100%;
            max-width: 100%;
            min-height: 500px;
        }

        @media (max-width: 768px) {
            .fc-toolbar-chunk {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .fc-toolbar-chunk button {
                width: 100%;
            }
        }

        .calendar {
            width: 100%;
            max-width: 100%;
            min-height: 500px;
        }

        @media (max-width: 768px) {
            .fc-toolbar-chunk {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .fc-toolbar-chunk button {
                width: 100%;
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div>
                <img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Dashboard
            </li>
        </ol>
        <h6>Dashboard</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row  ">
            <div class="col-md-12 col-lg-12">
                <div class="mb-3 position-relative custom-background">
                    <div class="col-md-8 p-2 m-4">
                        <div class="container-fluid mt-3">
                            <h3 class="text-white  opacity-9 font-weight-normal"> Welcome to Berflow, here
                                is some daily inspiration.</h3>

                            <p class="text-white   opacity-6">
                                {{ $dailyQuote ?? '“The best way to predict the future is to create it.” - Peter Drucker' }}
                            </p>

                        </div>

                    </div>
                </div>
            </div>
            <div class="mt-1  ">
                <div class="col-md-12 ">
                    <div class="card">
                        <div class="card-body p-3">
                            <div class="row d-flex justify-content-between ">
                                <div class="col-md-1 ">
                                    <div
                                        class="icon icon-shape bg-info  shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                        <img src="{{ asset('portal/assets/img/medical-insurance-svgrepo-com.png') }}"
                                            class="img-fluid">
                                    </div>
                                </div>
                                <div class="col-md-11">
                                    <div class="prescription-slider">
                                        @foreach ($latestPrescriptions as $prescription)
                                            <div class="prescription-slide">
                                                <div class="row border-primary">
                                                    <div class="col-md-4 d-flex flex-wrap gap-3">
                                                        <p
                                                            class="text-dark text-sm my-2 text-capitalize font-weight-bold opacity-7">
                                                            Medicine Name
                                                        </p>
                                                        <p class="text-dark text-sm my-2 font-weight-bold">
                                                            {{ $prescription->medicine_name }}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4 d-flex flex-wrap gap-3">
                                                        <p
                                                            class="text-dark text-sm mb-2 text-capitalize font-weight-bold opacity-7">
                                                            Medicine Type
                                                        </p>
                                                        <p class="text-dark text-sm mb-2 font-weight-bold">
                                                            {{ $prescription->medicine_type }}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4 d-flex flex-wrap gap-3">
                                                        <p
                                                            class="text-dark text-sm mb-2 text-capitalize font-weight-bold opacity-7">
                                                            Length of Treatment
                                                        </p>
                                                        <p class="text-dark text-sm mb-2 font-weight-bold">
                                                            {{ $prescription->length_treatment }}
                                                        </p>
                                                    </div>

                                                    <div class="col-md-4 d-flex flex-wrap gap-3">
                                                        <p
                                                            class="text-dark text-sm mb-2 text-capitalize font-weight-bold opacity-7">
                                                            Dosage
                                                        </p>
                                                        <p class="text-dark text-sm mb-2 font-weight-bold">
                                                            {{ $prescription->dosage }}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4 d-flex flex-wrap gap-3">
                                                        <p
                                                            class="text-dark text-sm mb-2 text-capitalize font-weight-bold opacity-7">
                                                            Warning
                                                        </p>
                                                        <p class="text-dark text-sm mb-2 font-weight-bold">
                                                            {{ $prescription->warning }}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4 d-flex flex-wrap gap-3">
                                                        <p
                                                            class="text-dark text-sm mb-2 text-capitalize font-weight-bold opacity-7">
                                                            Description
                                                        </p>
                                                        <p class="text-dark text-sm mb-2 font-weight-bold">
                                                            {{ $prescription->description }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class=" mt-3">
                <div class="card card-calendar">

                    <div class="card-body p-3">

                        <div class="card-header px-0">
                            <div class="row  gap-1">
                                <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 150px">
                                    <select class="form-select" id="month-filter" onchange="filterCalendar()">
                                        <option value="">All Months</option>
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ date('m') == $i ? 'selected' : '' }}>
                                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                            </div>

                        </div>
                        <div class="">
                            <div class="calendar card-body" data-bs-toggle="calendar" id="calendar"></div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row gap-1">
                            <div class="col-md-2">
                                <p class="text-xs">
                                    <span class="material-symbols-outlined text-info text-xxs">
                                        circle
                                    </span> Video Call
                                </p>
                            </div>
                            <div class="col-md-2">
                                <p class="text-xs">
                                    <span class="material-symbols-outlined text-primary text-xxs">
                                        circle
                                    </span> Audio Call
                                </p>
                            </div>
                            <div class="col-md-2">
                                <p class="text-xs">
                                    <span class="material-symbols-outlined text-success text-xxs">
                                        circle
                                    </span> Physical
                                </p>
                            </div>
                            <div class="col-md-2">
                                <p class="text-xs">
                                    <span class="material-symbols-outlined text-danger text-xxs">
                                        circle
                                    </span> Emergency
                                </p>
                            </div>
                            <div class="col-md-2">
                                <p class="text-xs">
                                    <span class="material-symbols-outlined text-warning text-xxs">
                                        circle
                                    </span> Examination
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div id="event-popup"
        style="display: none; position: fixed; background: white; padding: 15px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2); border-radius: 8px; z-index: 1000;top: 679px; width: 300px;">

        <div class="d-flex justify-content-between">
            <div class="d-flex gap-2">
                <img src="" id="popup-avatar" class="avatar rounded-circle" />
                <div>
                    <h6 id="popup-title" class="mb-0"></h6>
                    <p id="popup-description"></p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <div>
                    <button class="btn btn-sm btn-outline-primary rounded-circle p-2" onclick="closePopup()" title="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>

        <hr class="horizontal dark" />
        <div class="d-flex gap-5 mb-3">
            <div>
                <img src="{{ asset('portal/assets/img/clock.png') }}" class="mx-1" />
                <b id="popup-time"></b>
                <span id="popup-type-icon" class="material-symbols-outlined ms-3 text-sm"></span>
                <b id="popup-type-text" class="text-dark"></b>
            </div>
        </div>

        {{-- Google Calendar Actions --}}
        <div class="d-flex gap-2 justify-content-center">
            <button id="add-to-google-calendar" class="btn btn-sm btn-success" onclick="addToGoogleCalendar()"
                style="display: none;">
                <i class="fab fa-google"></i> Add to Google Calendar
            </button>
            <button id="remove-from-google-calendar" class="btn btn-sm btn-danger" onclick="removeFromGoogleCalendar()"
                style="display: none;">
                <i class="fab fa-google"></i> Remove from Google Calendar
            </button>
            {{-- <a id="view-google-calendar" class="btn btn-sm btn-info" target="_blank" style="display: none;">
                <i class="fab fa-google"></i> View in Google Calendar
            </a> --}}
        </div>

        {{-- Loading spinner --}}
        <div id="calendar-loading" class="text-center" style="display: none;">
            <div class="spinner-border spinner-border-sm text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <small class="text-muted ms-2">Processing...</small>
        </div>
    </div>
@endsection
@section('script')
    <script>
        let calendar2;
        let currentAppointmentId = null;

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize calendar
            calendar2 = initCalendar();
            if (calendar2) {
                loadCalendarEvents(calendar2);
            }
        });

        function initCalendar() {
            const calendarEl = document.getElementById('calendar');
            if (!calendarEl) {
                console.error('Calendar element not found');
                return null;
            }

            // Use a different variable name here to avoid conflict
            const fcInstance = new FullCalendar.Calendar(calendarEl, {
                contentHeight: 'auto',
                initialView: "dayGridMonth",
                headerToolbar: {
                    start: 'prev,next today',
                    center: 'title',
                    end: 'timeGridDay timeGridWeek dayGridMonth'
                },
                selectable: true,
                editable: false,
                initialDate: new Date(),
                timeZone: 'UTC',
                eventContent: function(arg) {
                    const googleIcon = arg.event.extendedProps.google_event_id ?
                        '<i class="fab fa-google text-white" style="font-size: 10px; margin-left: 5px;"></i>' :
                        '';
                    return {
                        html: `
                <small class="d-flex justify-content-between p-1">
                    <b>${arg.event.extendedProps.doctor}</b>
                    <div>
                        ${arg.event.extendedProps.time}
                        ${googleIcon}
                    </div>
                </small>
                `
                    };
                },
                eventClick: function(info) {
                    showEventPopup(info);
                },
                views: {
                    month: {
                        titleFormat: {
                            month: "long",
                            year: "numeric"
                        }
                    },
                    agendaWeek: {
                        titleFormat: {
                            month: "long",
                            year: "numeric",
                            day: "numeric"
                        }
                    },
                    agendaDay: {
                        titleFormat: {
                            month: "short",
                            year: "numeric",
                            day: "numeric"
                        }
                    }
                },
                windowResize: function() {
                    calendar2.updateSize();
                    adjustToolbarButtons();
                }
            });

            fcInstance.render();
            return fcInstance;
        }

        function showEventPopup(info) {
            const event = info.event;
            const popup = document.getElementById('event-popup');

            // Store current appointment ID for Google Calendar operations
            currentAppointmentId = event.id;

            // Populate popup with event information
            document.getElementById('popup-title').innerText = event.title;
            document.getElementById('popup-avatar').src = event.extendedProps.avatar ||
                "{{ asset('portal/assets/img/team-2.jpg') }}";
            document.getElementById('popup-description').innerText =
                `With Dr. ${event.extendedProps.doctor} - ${event.extendedProps.type}`;
            document.getElementById('popup-time').innerText = event.extendedProps.time;

            // Show/hide Google Calendar buttons based on current state
            const hasGoogleEvent = event.extendedProps.google_event_id;
            const addBtn = document.getElementById('add-to-google-calendar');
            const removeBtn = document.getElementById('remove-from-google-calendar');
            // const viewBtn = document.getElementById('view-google-calendar');

            if (hasGoogleEvent) {
                addBtn.style.display = 'none';
                removeBtn.style.display = 'inline-block';
                // viewBtn.style.display = 'inline-block';
                // viewBtn.href = event.extendedProps.google_event_link || '#';
            } else {
                addBtn.style.display = 'inline-block';
                removeBtn.style.display = 'none';
                // viewBtn.style.display = 'none';
            }

            // Position popup
            popup.style.display = 'block';

            if (window.innerWidth <= 768) {
                popup.style.top = "50%";
                popup.style.left = "50%";
                popup.style.transform = "translate(-50%, -50%)";
            } else {
                popup.style.top = `${info.jsEvent.pageY}px`;
                popup.style.left = `${info.jsEvent.pageX}px`;
                popup.style.transform = "translate(0, 0)";
            }
        }

        function addToGoogleCalendar() {
            if (!currentAppointmentId) {
                showAlert('Error: No appointment selected', 'danger');
                return;
            }

            showLoadingSpinner(true);
            toggleGoogleCalendarButtons(false);

            fetch('/patient/dashboard/add-to-google-calendar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        appointment_id: currentAppointmentId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    showLoadingSpinner(false);
                    toggleGoogleCalendarButtons(true);

                    if (data.success) {
                        showAlert(data.message, 'success');

                        // Update calendar display
                        const event = calendar2.getEventById(currentAppointmentId);
                        if (event) {
                            event.setExtendedProp('google_event_id', true);
                            event.setExtendedProp('google_event_link', data.event_link);

                            // Update buttons
                            document.getElementById('add-to-google-calendar').style.display = 'none';
                            document.getElementById('remove-from-google-calendar').style.display = 'inline-block';
                        }

                        loadCalendarEvents(calendar2);
                    } else {
                        // Check if needs authentication
                        if (data.needs_auth && data.auth_url) {
                            if (confirm('You need to connect Google Calendar first. Connect now?')) {
                                window.location.href = '/google-calendar/auth';
                            }
                        } else {
                            showAlert(data.message, 'danger');
                        }
                    }
                })
                .catch(error => {
                    showLoadingSpinner(false);
                    toggleGoogleCalendarButtons(true);
                    console.error('Error:', error);
                    showAlert('An error occurred', 'danger');
                });
        }

        function removeFromGoogleCalendar() {
            if (!currentAppointmentId) {
                showAlert('Error: No appointment selected', 'danger');
                return;
            }

            showLoadingSpinner(true);
            toggleGoogleCalendarButtons(false);

            fetch('/patient/dashboard/remove-from-google-calendar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        appointment_id: currentAppointmentId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    showLoadingSpinner(false);
                    toggleGoogleCalendarButtons(true);

                    if (data.success) {
                        showAlert(data.message, 'success');

                        // Update calendar display
                        const event = calendar2.getEventById(currentAppointmentId);
                        if (event) {
                            event.setExtendedProp('google_event_id', null);
                            event.setExtendedProp('google_event_link', null);

                            // Update buttons
                            document.getElementById('add-to-google-calendar').style.display = 'inline-block';
                            document.getElementById('remove-from-google-calendar').style.display = 'none';
                        }

                        loadCalendarEvents(calendar2);
                    } else {
                        showAlert(data.message, 'danger');
                    }
                })
                .catch(error => {
                    showLoadingSpinner(false);
                    toggleGoogleCalendarButtons(true);
                    console.error('Error:', error);
                    showAlert('An error occurred', 'danger');
                });
        }

        function showLoadingSpinner(show) {
            const spinner = document.getElementById('calendar-loading');
            spinner.style.display = show ? 'block' : 'none';
        }

        function toggleGoogleCalendarButtons(enabled) {
            const buttons = [
                'add-to-google-calendar',
                'remove-from-google-calendar'
            ];

            buttons.forEach(btnId => {
                const btn = document.getElementById(btnId);
                if (btn) {
                    btn.disabled = !enabled;
                }
            });
        }

        function showAlert(message, type = 'info') {
            // Create alert element
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

            // Add to body
            document.body.appendChild(alertDiv);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (alertDiv && alertDiv.parentNode) {
                    alertDiv.parentNode.removeChild(alertDiv);
                }
            }, 5000);
        }

        function loadCalendarEvents(calendar, patientId = null, month = null, year = null) {
            const currentDate = new Date();
            const params = {
                month: month || document.getElementById('month-filter').value || currentDate.getMonth() + 1,
                year: year || currentDate.getFullYear()
            };
            const newDate = new Date(Date.UTC(params.year, params.month - 1, 1));
            calendar.gotoDate(newDate);

            // Replace your date creation with:
            // const newDate = new Date(Date.UTC(params.year, params.month - 1, 1));
            // calendar.gotoDate(newDate);

            fetch('/patient/dashboard/calendar-events?' + new URLSearchParams(params), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(events => {
                    console.log('Received events:', events);

                    // Remove all existing events
                    calendar.getEvents().forEach(event => event.remove());

                    // Add new events
                    events.forEach(event => {
                        calendar.addEvent({
                            id: event.id,
                            title: event.title,
                            start: event.start,
                            extendedProps: {
                                time: event.time,
                                doctor: event.extendedProps.doctor,
                                type: event.extendedProps.type,
                                description: event.extendedProps.description,
                                avatar: event.avatar,
                                google_event_id: event.google_event_id,
                                google_event_link: event.google_event_link
                            },
                            className: event.className
                        });
                    });
                })
                .catch(error => {
                    console.error('Error loading events:', error);
                });
        }

        function filterCalendar() {
            console.log('Filtering calendar...');
            if (!calendar2) {
                console.error('Calendar not initialized');
                return;
            }
            loadCalendarEvents(calendar2);
        }

        function closePopup() {
            document.getElementById('event-popup').style.display = 'none';
            currentAppointmentId = null;
        }

        // Close popup when clicking outside
        document.addEventListener('click', function(event) {
            const popup = document.getElementById('event-popup');
            if (popup.style.display === 'block' && !event.target.closest('#event-popup') && !event.target.closest(
                    '.fc-event')) {
                closePopup();
            }
        });

        function adjustToolbarButtons() {
            const toolbarButtons = document.querySelectorAll(".fc-toolbar-chunk button");
            if (window.innerWidth <= 768) {
                toolbarButtons.forEach(button => {
                    button.style.width = "100%"; // Full-width buttons for small screens
                });
            } else {
                toolbarButtons.forEach(button => {
                    button.style.width = ""; // Reset width for larger screens
                });
            }
        }
        window.addEventListener("resize", adjustToolbarButtons);
    </script>

    @if ($latestPrescriptions->count() > 1)
        <style>
            .prescription-slider {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                gap: 20px;
                padding-bottom: 15px;
            }

            .prescription-slide {
                flex: 0 0 calc(100% - 20px);
                scroll-snap-align: start;
                background: white;
                padding: 20px;
                border-radius: 8px;
                border: 2px solid #140f4b;
                box-shadow: 0 4px 8px rgba(20, 15, 75, 0.15);
                transition: all 0.3s ease;
            }

            .prescription-slide:hover {
                box-shadow: 0 6px 12px rgba(20, 15, 75, 0.2);
                transform: translateY(-2px);
            }

            .border-primary {
                border-left: 3px solid #140f4b;
                padding-left: 15px;
            }

            .prescription-slider::-webkit-scrollbar {
                height: 8px;
            }

            .prescription-slider::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 10px;
            }

            .prescription-slider::-webkit-scrollbar-thumb {
                background: #140f4b;
                border-radius: 10px;
            }

            .prescription-slider::-webkit-scrollbar-thumb:hover {
                background: #0d0a33;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const slider = document.querySelector('.prescription-slider');
                if (slider && slider.children.length > 1) {
                    let isDown = false;
                    let startX;
                    let scrollLeft;

                    slider.addEventListener('mousedown', (e) => {
                        isDown = true;
                        slider.style.cursor = 'grabbing';
                        startX = e.pageX - slider.offsetLeft;
                        scrollLeft = slider.scrollLeft;
                    });

                    slider.addEventListener('mouseleave', () => {
                        isDown = false;
                        slider.style.cursor = 'grab';
                    });

                    slider.addEventListener('mouseup', () => {
                        isDown = false;
                        slider.style.cursor = 'grab';
                    });

                    slider.addEventListener('mousemove', (e) => {
                        if (!isDown) return;
                        e.preventDefault();
                        const x = e.pageX - slider.offsetLeft;
                        const walk = (x - startX) * 2;
                        slider.scrollLeft = scrollLeft - walk;
                    });

                    // Add grab cursor by default when multiple items
                    slider.style.cursor = 'grab';
                }
            });
        </script>
    @endif
@endsection
