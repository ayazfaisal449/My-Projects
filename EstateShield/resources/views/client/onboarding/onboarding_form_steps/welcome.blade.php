<style>
    /* ALert modal */
    .modal-confirm {
        color: #434e65;
    }

    .modal-confirm .modal-content {
        padding: 20px;
        font-size: 16px;
        border-radius: 5px;
        border: none;
    }

    .modal-confirm .modal-header {
        background: #05DA93;
        border-bottom: none;
        position: relative;
        text-align: center;
        margin: -20px -20px 0;
        border-radius: 5px 5px 0 0;
        padding: 5px;
    }

    .modal-confirm h4 {
        text-align: center;
        font-size: 36px;
        margin: 10px 0;
    }

    .modal-confirm .form-control,
    .modal-confirm .btn {
        min-height: 40px;
        border-radius: 3px;
    }

    .modal-confirm .close {
        position: absolute;
        top: 0px;
        right: 15px;
        color: #fff;
        font-size: 50px;
        text-shadow: none;
        border: none;
        background: transparent;
    }

    .modal-confirm .close:hover {
        opacity: 0.8;
    }

    .modal-confirm .icon-box {
        color: #fff;
        width: 95px;
        height: 95px;
        display: inline-block;
        border-radius: 50%;
        z-index: 9;
        border: 5px solid #fff;
        padding: 15px;
        text-align: center;
    }

    .modal-confirm .icon-box i {
        font-size: 58px;
        margin: -2px 0 0 -2px;
    }

    .modal-confirm.modal-dialog {
        margin-top: 80px;
    }

    .modal-confirm .btn,
    .modal-confirm .btn:active {
        color: #fff;
        border-radius: 4px;
        background: #05DA93 !important;
        text-decoration: none;
        transition: all 0.4s;
        line-height: normal;
        border-radius: 30px;
        margin-top: 10px;
        padding: 6px 20px;
        min-width: 150px;
        border: none;
    }

    .modal-confirm .btn:hover,
    .modal-confirm .btn:focus {
        background: #05DA93 !important;
        outline: none;
    }

    .trigger-btn {
        display: inline-block;
        margin: 100px auto;
    }
    /* wellcome page */

        .text-content h1 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .welcome-line {
            position: relative;
            padding-left: 20px;
        }
        .welcome-line::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 5px;
            height: 100%;
            background-color: #28a745;
        }
        .text-content p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 20px;
        }
        .button-group {
            margin-top: 20px;
            text-align: center;
        }

        .image-container {
            text-align: center;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .image-container img {
            width: 100%;
            height: auto;
        }
        .small-images {
            position: absolute;
            top: 0;
            display: flex;
            gap: 20px;
        }
        .small-images img {
            width: 70px;
            height: 70px;
            object-fit: cover;
        }
        .button-group {
            margin-top: 100px;
            display: flex;
            justify-content: center
        }
</style>
<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <div class="container">
                <div class="row welcome-section">
                    <div class="text-content  col-md-7 col-sm-12">
                        <h1>
                            <span class="welcome-line">Welcome to</span><br>
                            <span class="estate-shield">MyEstateShield</span>
                        </h1>
                        <p>Congratulations on taking the incredible step of building your estate plan. Every good plan starts with good information. As you navigate through each section of our platform, share the important details necessary to create a sound plan.</p>
                        <p>Download the checklist below for a preview of the information needed to build your estate plan. Gathering this information upfront will save you precious time.</p>
                        <p>Input your information at your own pace. If you don't have all the details? No problem. Save what you have and return later to pick up where you left off.</p>
                        <p>Once you complete onboarding, your assigned personal estate attorney and financial planner will review your data and consult with you to ensure your plan is airtight.</p>
                        <p>Your peace of mind is just a few clicks away.</p>
                    </div>

                    <div class="image-container col-md-5 col-sm-12">
                        <div class="small-images">
                            <img src="{{ asset('frontend/img/welcomimage1.png') }}" alt="Small Image 1">
                            <img src="{{ asset('frontend/img/welcomimage2.png') }}" class="ms-5" alt="Small Image 2">
                        </div>
                        <br/>
                        <img class="large-image mt-7" src="{{ asset('frontend/img/welcomimage.png') }}" alt="Estate Planning Illustration">

                        <div class="button-group ">
                            <a href="{{asset('/pdf/EstateShieldPlanInformationChecklist.pdf') }}" target="_blank"  download class="btn btn-dark me-5">Download<br>Checklist</a>
                            <button href="#" class="btn btn-success wellcome-botton" type="submit" data-type="1">Start<br>Planning</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div id="alertModal" class="modal fade">
    <div class="modal-dialog modal-confirm">
        <div class="modal-content">
            <div class="modal-header justify-content-center">
                <div class="icon-box">
                    <i class="material-icons">warning</i>
                </div>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body text-center">
                <h4>Ooops!</h4>
                <p id="expire_text">The site is about to timeout due to inactivity do you want to continue?</p>
                <button class="btn btn-success" data-bs-dismiss="modal" aria-label="Close">Okay</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    @if (isset($basicInfo))
        var basicInfoExists = true;
        var basicInfoId = '{{ $basicInfo->id }}';
    @else
        var basicInfoExists = false;
    @endif

    if (basicInfoExists) {
        // Set the value if $basicInfo is set
        $('#trustId').val(basicInfoId);
    } else {
        // Handle the case where $basicInfo is not set
        console.log("Basic info is not set");
    }
</script>
<script>
    $(document).ready(function() {

        $('.wellcome-botton').on('click', function() {

            $("html, body").animate({
                scrollTop: 0
            }, "slow");
            $('#welcome-tab-body').removeClass('js-active');
            $('#basicinfo-tab').addClass('js-active');
            $('#basicinfo-tab-body').addClass('js-active');

            $('.welcome-tab').removeClass('active');
            $('#welcometab').removeClass('active');
            $('.basicinformation-tab').addClass('active');
            $('#basicinformation').addClass('active');

        })

    })
</script>
<script>
    // Session lifetime in minutes from Laravel configuration
    const sessionLifetime = {{ config('session.lifetime') }};
    const sessionDuration = sessionLifetime * 60 * 1000; // Convert to milliseconds
    const warningTime = 5 * 60 * 1000; // 5 minutes in milliseconds

    let idleTime = 0; // To track idle time
    let idleInterval; // To store setInterval reference
    let warningTimeout; // To store setTimeout for warning
    // console.log('alert show time'+ (sessionDuration - warningTime))
    // Function to reset idle time on user activity
    function resetIdleTime() {
        idleTime = 0; // Reset idle time

        // Clear any existing timers for warning alert
        if (warningTimeout) {
            clearTimeout(warningTimeout);
        }
        // Reset the warning alert based on the new session expiration time
        warningTimeout = setTimeout(() => {

            $('#alertModal').modal('show');
        }, sessionDuration - warningTime); // Alert 5 minutes before session expires
    }

    // Function to handle idle time increment
    function incrementIdleTime() {
        idleTime += 1000; // Increment idle time every second

        // Check if idle time exceeds session duration
        // console.log('Session duration ' + sessionDuration);
        // console.log('idle time ' + idleTime);
        if (idleTime >= sessionDuration) {
            // console.log('session expired');
            $('#expire_text').html('Your session has been expired please try again!');
            clearInterval(idleInterval); // Stop tracking idle time
        }
    }

    // Start counting idle time every second
    idleInterval = setInterval(incrementIdleTime, 1000); // Increment every second (1,000 milliseconds)

    // Reset idle time on user activity for both desktop and mobile
    window.onload = resetIdleTime;

    // Desktop events
    window.onload = resetIdleTime;
    document.onmousemove = resetIdleTime;
    document.onkeypress = resetIdleTime;
    document.onscroll = resetIdleTime;
    document.onclick = resetIdleTime;
    // Mobile events (touch interactions)
    document.ontouchstart = resetIdleTime; // Detect touch start
    document.ontouchend = resetIdleTime; // Detect touch end
    document.ontouchmove = resetIdleTime; // Detect touch movements (scrolling)

    // Optionally, add an AJAX call to refresh the session if needed
    // function refreshSession() {
    //     fetch('/refresh-session').then(response => response.json()).then(data => {
    //         console.log(data.status); // "Session refreshed"
    //     });
    // }
</script>
