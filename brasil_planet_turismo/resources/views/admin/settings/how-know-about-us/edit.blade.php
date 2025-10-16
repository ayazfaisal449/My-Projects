@extends('layout.portal.master')

@section('title', 'Edit How You Hear From Us Option')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="mt-3" style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px;">
                    <h6 class="mb-3">Edit How You Hear From Us Option</h6>
                    
                    <form id="howKnowAboutUsForm" method="POST" action="{{ route('admin.settings.how-know-about-us.update', Crypt::encrypt($how_know_about_us->id)) }}">
                        @csrf
                        @method('PUT')
                        <div class="container-fluid px-0">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <label for="name" class="mb-0">Option Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" value="{{ $how_know_about_us->name }}" placeholder="Enter option name" required>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary" id="update-how-know-about-us-btn">
                                        <div id="how-know-about-us-loader" class="d-none">
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        </div>
                                        <span id="update-how-know-about-us-text">Update Option</span>
                                    </button>
                                    <a href="{{ route('admin.profile.view', ['tab' => 'how-know-about-us']) }}" class="btn btn-secondary">Cancel</a>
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
            $('#howKnowAboutUsForm').on('submit', function(e) {
                e.preventDefault();
                
                // Disable button and show loader
                $('#update-how-know-about-us-btn').prop('disabled', true);
                $('#how-know-about-us-loader').removeClass('d-none');
                $('#update-how-know-about-us-text').text('Updating...');
                
                let processData = $(this).serialize();
                let actionURL = $(this).attr('action');
                let actionType = 'POST';
                let loaderId = 'how-know-about-us-loader';
                let resetFormId = 'howKnowAboutUsForm';
                let closeModalId = null;
                let showRenderDataClass = null;
                let renderType = null;
                let clickButtonClass = null;
                
                saveInfo(actionURL, actionType, processData, loaderId, resetFormId, showRenderDataClass, closeModalId, renderType, clickButtonClass);
            });
        });
    </script>
@endsection
