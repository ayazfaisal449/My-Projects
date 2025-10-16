@extends('layout.portal.master')

@section('title', 'Add New Itinerary')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="mt-3" style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px;">
                    <h6 class="mb-3">Add New Itinerary</h6>
                    
                    <form id="itineraryForm" method="POST" action="{{ route('admin.settings.itineraries.store') }}">
                        @csrf
                        <div class="container-fluid px-0">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <label for="name" class="mb-0">Itinerary Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter itinerary name" required>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary" id="save-itinerary-btn">
                                        <div id="itinerary-loader" class="d-none">
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        </div>
                                        <span id="save-itinerary-text">Save Itinerary</span>
                                    </button>
                                    <a href="{{ route('admin.profile.view', ['tab' => 'itineraries']) }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#itineraryForm').on('submit', function(e) {
                e.preventDefault();
                
                // Disable button and show loader
                $('#save-itinerary-btn').prop('disabled', true);
                $('#itinerary-loader').removeClass('d-none');
                $('#save-itinerary-text').text('Saving...');
                
                let processData = $(this).serialize();
                let actionURL = $(this).attr('action');
                let actionType = 'POST';
                let loaderId = 'itinerary-loader';
                let resetFormId = 'itineraryForm';
                let closeModalId = null;
                let showRenderDataClass = null;
                let renderType = null;
                let clickButtonClass = null;
                
                saveInfo(actionURL, actionType, processData, loaderId, resetFormId, showRenderDataClass, closeModalId, renderType, clickButtonClass);
            });
        });
    </script>
@endsection
