@extends("admin.layout.master")
@section('title')
    Agents
@endsection
@section('type')
    Super Admin
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Agents</li>
        </ol>
    </nav>
@endsection
@section('style')
    <style>
        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            /* background-color: #fff; */
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
            /* border: 2px solid #ddd; */
            cursor: pointer;
        }

        .avatar-profile {
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border-radius: 50rem;
            height: 90px;
            width: 90px;
            transition: all .2s ease-in-out;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            display: inline-block;
            width: 150%;
            height: 150%;
            margin-left: 140px;
            margin-top: -15px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url("{{ asset('portal/assets/img/camera.svg') }}") center center no-repeat;
            background-size: 128%;
        }

    </style>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row ">
            <div class="d-lg-flex">
                <h5 class="mb-3 mx-1">Edit Agent's Details</h5>
            </div>
        </div>
        <div class="row card py-4 mx-0">
            <div class="col-lg-12 col-md-10 col-12 m-auto ">
                <div class="border-radius-lg pt-1 position-relative pb-3">
                    <img src="{{ asset('portal/assets/img/Group 54114.png') }}" class="w-100 img-fluid" alt="Header Image"/>
                </div>

                <!-- Card content -->
                <div class="card mt-n7 mx-auto" style="max-width: 94%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="d-flex gap-3 text-align-center">
                                <div class="avatar-upload my-auto">
                                    <span id="agent-profile-image-hide">
                                        <div class="avatar-preview">
                                            <img src="{{ $agentDetail->getUserPic() }}" class="avatar-profile agent-profile-image-show"
                                                 alt="Avatar Preview"/>
                                        </div>
                                        <div class="avatar-edit mt-n3" id="cameraIcon">
                                            <input type="file" id="agentImageUpload" data-action-url="{{ route('admin.agents.profile.image.update', Crypt::encrypt($agentDetail->id)) }}">
                                            <label for="agentImageUpload"></label>
                                        </div>
                                    </span>
                                    <div id="agentProfileImage-loader" class="d-none">
                                        <span class="spinner-border spinner-border-md" role="status" aria-hidden="true"></span>
                                    </div>
                                </div>
                                <div class="col-10 d-flex justify-content-end mt-n7 ms-6 ">
                                    <img src="{{ asset('portal/assets/img/Main design.png') }}" alt="icon" width="200px"/>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <h5>Basic Detail</h5>
                            <form method="post" id="updateAgent-form">
                                @csrf
                                <div class="row">
                                    <div class="col-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold"
                                               aria-readonly="true">Agent ID</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control" value="ID-{{ $agentDetail->id ?? '' }}" placeholder="ID 001" readonly>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold"
                                               aria-readonly="true">Agent Name</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control" name="agent_name" value="{{ $agentDetail->full_name ?? '' }}" placeholder="Enter Agent Name">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold"
                                               aria-readonly="true">Email:</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="email" class="form-control" name="email" value="{{ $agentDetail->email ?? '' }}" placeholder="Enter Email">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold"
                                               aria-readonly="true">Phone Number:</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" name="phone_number" value="{{ $agentDetail->userDetailInfo?->phone_number ?? '' }}" placeholder="Ender Phone Number">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div>
                                        <button type="button" class="btn btn-primary float-end mt-4 mb-0 updateAgent-info" data-action-url="{{ route('admin.agents.update', Crypt::encrypt($agentDetail->id)) }}">
                                            <div id="updateAgent-loader" class="d-none">
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            </div>
                                            <span>Save Changes</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).on('change', '#agentImageUpload', function (e) {
            let actionType = 'post';
            let file_data = new FormData();
            let file = $(this)[0].files[0];
            file_data.append('image', file);
            file_data.append("_token", '{{csrf_token()}}');

            let loaderId = 'agentProfileImage-loader';
            let hideDataId = 'agent-profile-image-hide';
            let showDataClass = 'agent-profile-image-show';
            let actionURL = $(this).attr('data-action-url');
            let processData = file_data;

            uploadFile(actionURL, actionType, processData, loaderId, hideDataId, showDataClass);
        });

        $(document).on('click', '.updateAgent-info', function (e) {
            let actionType = 'put';
            let loaderId = 'updateAgent-loader';
            let actionURL = $(this).attr('data-action-url');
            let processData = $('#updateAgent-form').serialize();

            saveInfo(actionURL, actionType, processData, loaderId);
        });
    </script>
@endsection
