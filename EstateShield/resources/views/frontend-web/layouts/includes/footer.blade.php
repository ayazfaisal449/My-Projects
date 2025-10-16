<footer id="footer" class="mt-0">
    <div class="container my-4">
        <div class="row py-5">
            <div class="col-lg-2 align-self-center mb-5 mb-lg-0">
                <a href="#">
                    <img src="{{ asset('frontend/img/Logo-02.png') }}" class="img-fluid" alt="Demo SEO" width="150" />
                </a>
            </div>
            <div class="col-lg-3 mb-4 mb-lg-0">
                <h4 class="font-weight-normal text-color-light text-5 ls-0 mb-4">Contact Details</h4>
                <ul class="list list-unstyled">
                    <li class="d-flex align-items-baseline"><i class="far fa-dot-circle text-color-primary me-3"></i>
                        <div><span class="text-color-light">Address:</span> {{ websiteSetting()?->address ?? '' }}</div>
                    </li>
                    <li class="d-flex align-items-baseline"><i class="fab fa-whatsapp text-color-primary me-3"></i>
                        <div><span class="text-color-light">Phone:</span> {{ websiteSetting()?->phone ?? '' }}</div>
                    </li>
                    <li class="d-flex align-items-baseline"><i class="far fa-envelope text-color-primary me-3"></i>
                        <div><span class="text-color-light">Email:</span> <a
                                href="mailto:mail@example.com">{{ websiteSetting()?->email ?? '' }}</a></div>
                    </li>
                </ul>
            </div>
            <div class="col-lg-3 mb-4 mb-lg-0">
                <h4 class="font-weight-normal text-color-light text-5 ls-0 mb-4">Navigations</h4>
                <ul class="list list-unstyled">
                    <li class="mb-1">
                        <a class="link-hover-style-1 @if (request()->is('/')) text-white @endif " data-hash
                            data-hash-offset="0" data-hash-offset-lg="95" href="{{ route('frontend.index') }}">Home</a>
                    </li>
                    <li class="mb-1">
                        <a class="link-hover-style-1 @if (request()->is('about')) text-white @endif" data-hash
                            data-hash-offset="0" data-hash-offset-lg="95" href="{{ route('frontend.about') }}">About</a>
                    </li>
                    <li class="mb-1">
                        <a class="link-hover-style-1 @if (request()->is('plans')) text-white @elseif(request()->is('take-quiz')) text-white @endif"
                            data-hash data-hash-offset="0" data-hash-offset-lg="95"
                            href="{{ route('frontend.plans') }}">Plans</a>
                    </li>
                    <li class="mb-1">
                        <a class="link-hover-style-1 @if (request()->is('how-it-work')) text-white @endif" data-hash
                            data-hash-offset="0" data-hash-offset-lg="95" href="{{ route('frontend.how.work') }}">How It
                            Works</a>
                    </li>
                    <!-- <li class="mb-1">
       <a class="link-hover-style-1 @if (request()->is('resources')) text-white @elseif(request()->is('resources*')) text-white @endif" data-hash data-hash-offset="0" data-hash-offset-lg="95"
        href="{{ route('frontend.resources') }}">Resources</a>
      </li> -->
                    <!-- <li class="mb-1">
       <a class="link-hover-style-1" data-hash data-hash-offset="0" data-hash-offset-lg="95"
        href="#news">News</a>
      </li> -->
                </ul>
            </div>
            <div class="col-lg-4">
                <h4 class="font-weight-normal text-color-light text-5 ls-0 mb-4">Newsletter</h4>
                <p>Enter your email address and get our offers and plans into your mail.</p>
                <div class="alert alert-success d-none" id="newsletterSuccess">
                    <strong>Success!</strong> You've been added to our email list.
                </div>
                <div class="alert alert-danger d-none" id="newsletterError"></div>
                <form id="subscriberlEmail"  method="POST" class="mw-100">
                    <div class="input-group">
                        <input
                            class="form-control form-control-sm text-color-light custom-bg-color-1 btn-rounded  border-0 px-4 text-3"
                            placeholder="Email Address..." name="email" id="newsletterEmail" type="email" required>
                        <button class="btn btn-primary btn-rounded text-color-light text-2  py-3 px-4"
                            type="submit"><strong>SUBSCRIBE</strong></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="footer-copyright footer-copyright-style-2">
        <div class="container py-2">
            <div class="row justify-content-between py-4">
                <div class="col-auto ">
                    <p>© {{ websiteSetting()?->copyright ?? '' }}</p>



                </div>
                <div class="col-auto ">
                    <a class="btn btn-info btn-rounded font-weight-semibold text-3" data-hash data-hash-offset="0"
                        data-hash-offset-lg="65" href="{{ route('calendly.index', 3) }}" target="_blank"
                        style="background: #1c7afb;"> Request FREE Consult </a>
                </div>
                <div class="col-auto ">

                    <ul class="footer-social-icons social-icons social-icons-clean social-icons-icon-light ms-3">
                        <li class="social-icons-facebook"><a
                                href=" https://www.facebook.com/profile.php?id=61560512604875" target="_blank"
                                title="Facebook"><i class="fab fa-facebook-f text-2"></i></a></li>
                        {{-- <li class="social-icons-twitter"><a href="http://www.twitter.com/" target="_blank"
									title="Twitter"><i class="fab fa-twitter text-2"></i></a></li> --}}
                        <li class="social-icons-linkedin"><a href="https://www.linkedin.com/company/estateshield-vi-llc"
                                target="_blank" title="Linkedin"><i class="fab fa-linkedin-in text-2"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    $(document).ready(function() {

        $('#subscriberlEmail').submit(function(e) {

            e.preventDefault(); // Prevent the default form submission

            var formData = $('#subscriberlEmail').serialize(); // Serialize the form data

            var url =
                "{{ route('subscriber.email.store') }}"; // Replace '/your-route' with the actual route URL

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        $('#newsletterEmail').val('');
                        toastr.info(response.success);

                    } else {

                        toastr.error('Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');

                    }
                },
                error: function(error) {
                    toastr.error('Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
                }
            });
        });
    });
</script>
