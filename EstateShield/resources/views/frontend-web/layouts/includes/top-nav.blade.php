<header id="header" class="header-transparent header-effect-shrink appear-animation"
			data-plugin-options="{'stickyEnabled': true, 'stickyEffect': 'shrink', 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': false, 'stickyChangeLogo': true, 'stickyStartAt': 30, 'stickyHeaderContainerHeight': 70}"
			data-appear-animation="fadeIn" data-appear-animation-delay="100" style="max-height: 300px !important">
			<div class="header-body border-top-0 header-body-bottom-border">
				<div class="header-container container">
					<div class="header-row">
						<div class="header-column">
							<div class="header-row">
								<div class="header-logo">
									<a href="{{route('frontend.index')}}">
										<img alt="Porto" width="120" data-sticky-width="82" src="{{asset('frontend/img/Logo-3.png')}}">
									</a>
								</div>
							</div>
						</div>
						<div class="header-column justify-content-end">
							<div class="header-row">
								<div class="header-nav header-nav-links justify-content-start order-2 order-lg-1">
									<div
										class="header-nav-main header-nav-main-square header-nav-main-dropdown-no-borders header-nav-main-effect-2 header-nav-main-sub-effect-1">
										<nav class="collapse">
											<ul class="nav nav-pills" id="mainNav">
												<li class="dropdown">
													<a class="dropdown-item  @if(request()->is('/')) active  @endif " data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="{{route('frontend.index')}}">Home</a>
												</li>
												<li class="dropdown">
													<a class="dropdown-item @if(request()->is('about')) active  @endif" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="{{route('frontend.about')}}">About</a>
												</li>
												<li class="dropdown">
													<a class="dropdown-item @if(request()->is('plans')) active @elseif(request()->is('take-quiz')) active  @endif" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="{{route('frontend.take.quiz')}}">Plans</a>
												</li>
												<li class="dropdown">
													<a class="dropdown-item @if(request()->is('how-it-work')) active  @endif" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="{{route('frontend.how.work')}}">How It
														Works</a>
												</li>
                                                {{-- <li class="dropdown">
													<a class="dropdown-item @if(request()->is('contact-us')) active  @endif" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="javascript:;" data-bs-toggle="modal" data-bs-target="#ContactUsModal">Contact US</a>
												</li> --}}
                                                <li class="dropdown">
													<a class="dropdown-item d-sm-block d-md-none  @if(request()->is('how-it-work'))   @endif" data-hash data-hash-offset="0"
														data-hash-offset-lg="95"href="{{ route('calendly.index',3) }}" target="_blank">Request FREE Consult</a>
												</li>
                                                <li class="dropdown">
													<a class="dropdown-item d-sm-block d-md-none  @if(request()->is('plans'))  @elseif(request()->is('take-quiz')) active  @endif" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="{{route('login')}}">Login</a>
												</li>
												<li class="dropdown">
													<a class="dropdown-item d-sm-block d-md-none  @if(request()->is('how-it-work'))   @endif" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="{{route('register')}}">Sign Up</a>
												</li>
												{{-- <li class="dropdown">
													<a class="dropdown-item @if(request()->is('resources')) active @elseif(request()->is('resources*')) active  @endif" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="{{route('frontend.resources')}}">Resources</a>
												</li> --}}

												<!-- <li class="dropdown">
													<a class="dropdown-item" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="./resources.html">Resources</a>
												</li> -->
												<!-- <li class="dropdown">
													<a class="dropdown-item" data-hash data-hash-offset="0"
														data-hash-offset-lg="95" href="#news">For Groups</a>
													<ul class="dropdown-menu">
														<li><a class="dropdown-item"
																href="#">Business</a></li>
														<li><a class="dropdown-item"
																href="#">Charity</a></li>

													</ul>
												</li> -->
											</ul>
										</nav>
									</div>
									<button class="btn header-btn-collapse-nav" data-bs-toggle="collapse"
										data-bs-target=".header-nav-main nav">
										<i class="fas fa-bars"></i>
									</button>
								</div>
                                <a class="btn btn-info btn-rounded font-weight-semibold text-3 btn-px-5 btn-py-2 order-1 order-lg-2 d-none d-md-block me-3 ms-3 me-lg-0 me-4-5"
									data-hash data-hash-offset="0" data-hash-offset-lg="65" href="{{ route('calendly.index',3) }}" target="_blank" style="background: #1c7afb;"> Request FREE Consult </a>
								<a class="btn btn-primary btn-rounded btn-outline	 font-weight-semibold text-3 btn-px-5 btn-py-2 order-1 order-lg-2 d-none d-md-block me-3 me-lg-0"
									data-hash data-hash-offset="0" data-hash-offset-lg="65"
									href="{{route('login')}}"> Login
								</a>
								<a class="btn btn-primary btn-rounded font-weight-semibold text-3 btn-px-5 btn-py-2 order-1 order-lg-2 d-none d-md-block me-3 ms-3 me-lg-0"
									data-hash data-hash-offset="0" data-hash-offset-lg="65" href="{{route('register')}}"> Sign
									up </a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>


        <!-----Contact Form------>
        {{-- <div class="modal fade" id="ContactUsModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
           aria-hidden="true">
           <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Contact-us</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('client.store') }}" method="POST">
                        @csrf
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="name" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Email<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="email" class="form-control" name="email" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Contact Number<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="phone_number" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row">
                        <div class=" form-check ps-0">
                            <input class="form-check-input me-2 ms-4" type="checkbox" name="sms_opt_in" required />
                            <label class="custom-control-label" for="customCheck1"><strong>I agree to receive text messages from</strong>
                                <a href="javascript:;" class="text-info">EstateShield VI Team</a>
                            </label>
                          </div>
                        </div>
                        <div class="row">
                        <div class=" form-check ps-0">
                            <input class="form-check-input me-2 ms-4" type="checkbox" required />
                            <label class="custom-control-label" for="customCheck1"><strong>I agree to the</strong>
                                <a href="{{asset('/pdf/TermsOfService.pdf') }}" target="_blank" class="text-info">EstateShield VI terms</a>
                            </label>
                          </div>
                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                data-bs-dismiss="modal" aria-label="Close"
                                class="btn btn-gradient-primary btn-sm py-2  btn_base_color text-white">Submit
                                </button>
                        </div>
                    </form>
                </div>
            </div>
           </div>
        </div> --}}
