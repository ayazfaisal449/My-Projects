<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('recruitment-onboarding.job-posting.lists') }}" class="card  {{ request()->is('recruitment-onboarding/job-posting*') ? 'bg-success' : ''}} text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/job_postings.png') }}" class="my-1" style="width: 46%;" />
                </div>
                <h6 class="mb-1 {{ request()->is('recruitment-onboarding/job-posting*') == 'dashboard' ? 'text-white' : 'text-success'}}">
                    Job Postings
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('recruitment-onboarding.applicant-tracking.lists') }}" class="card  {{ request()->is('recruitment-onboarding/applicant-tracking*') ? 'bg-success' : ''}} text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/job_postings.png') }}" class="my-1" style="width: 46%;" />
                </div>
                <h6 class="mb-1 {{ request()->is('recruitment-onboarding/applicant-tracking*') ? 'text-white' : 'text-success'}}">
                    Applicant Tracking
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.lists') }}" class="card {{request()->is('recruitment-onboarding/on-boarding-checklist*') ? 'bg-success' : ''}} text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/job_postings.png') }}" class="my-1" style="width: 46%;" />
                </div>
                <h6 class="mb-1 {{request()->is('recruitment-onboarding/on-boarding-checklist*') ? 'text-white' : 'text-success'}}">
                    On Boarding Checklist
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('recruitment-onboarding.inbox.lists') }}" class="card  {{request()->is('recruitment-onboarding/inbox*') ? 'bg-success' : ''}} text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/job_postings.png') }}" class="my-1" style="width: 46%;" />
                </div>
                <h6 class="mb-1 {{request()->is('recruitment-onboarding/inbox*') ? 'text-white' : 'text-success'}}">
                    Inbox
                </h6>
            </a>
        </div>
    </div>
</div>
