<!DOCTYPE html>
<html lang="en">

<head>

	<!-- Basic -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>MyEstateShield – USVI Wills & Trusts</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="keywords" content="WebSite Template" />
	<meta name="description" content="Porto - Multipurpose Website Template">
	<meta name="author" content="okler.net">

	<!-- Favicon -->
	<link rel="shortcut icon" href="./img/favicon.png" type="image/x-icon" />
	<link rel="apple-touch-icon" href="img/apple-touch-icon.png">

	<!-- Mobile Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">

	<!-- Web Fonts  -->
	<link id="googleFonts"
		href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800%7CShadows+Into+Light&display=swap"
		rel="stylesheet" type="text/css">

	<!-- Vendor CSS -->
	<link rel="stylesheet" href="{{ asset('plans_assets/vendor/bootstrap/css/bootstrap.min.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/vendor/fontawesome-free/css/all.min.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/vendor/animate/animate.compat.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/vendor/simple-line-icons/css/simple-line-icons.min.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/vendor/owl.carousel/assets/owl.carousel.min.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/vendor/owl.carousel/assets/owl.theme.default.min.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/vendor/magnific-popup/magnific-popup.min.css')}}">

	<!-- Theme CSS -->
	<link rel="stylesheet" href="{{ asset('plans_assets/css/theme.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/css/theme-elements.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/css/theme-blog.css')}}">
	<link rel="stylesheet" href="{{ asset('plans_assets/css/theme-shop.css')}}">

	<!-- Demo CSS -->
	<link rel="stylesheet" href="{{ asset('plans_assets/css/demos/demo-seo.css')}}">

	<!-- Skin CSS -->
	<link id="skinCSS" rel="stylesheet" href="{{ asset('plans_assets/css/skins/skin-seo.css')}}">

	<!-- Theme Custom CSS -->
	<link rel="stylesheet" href="{{ asset('plans_assets/css/custom.css')}}">

	<!-- Head Libs -->
	<script src="{{ asset('plans_assets/vendor/modernizr/modernizr.min.js')}}"></script>
	<link rel="stylesheet"
		href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

	<style>
		/* Add any styles for highlighting here */
		.highlight {
			border: 2px solid #e7a5e2;
			/* Change this to the desired highlight style */
		}
        .highlight_plan{
            background-color: #f0daee;
            display: block;
        }
        .hide-plan {
            /* Orange border with width 2px for plans */
            display: none;
        }
  /* Add the styles for highlighting cards here */
  .highlight-card {
            /* border: 12px solid #e7a5e2; */
            background: linear-gradient(to bottom left, #defff4fa, #05DA93);
            /* Beautiful purple border with width 12px for cards */
        }
        .highlight-card:hover{
            /* Border */
       border: 5px solid #05DA93 ;

    /* Gradient Background */
    /* border-image: linear-gradient(to bottom left, #defff4, #05DA93) !important; */
        }

        /* Add the styles for highlighting plans here */
        .highlight-plan {
            /* Orange border with width 2px for plans */
            background-color: #defff4fa;
        }

        .featured-boxes-modern-style-2-hover-only .featured-box:before {
            top: 5px;
            right: 5px;
            bottom: 5px;
            left: 5px;
        }

        .price-class{
            /* display: flex; */
    justify-content: center;
    align-items: flex-start;
    font-size: 1.2rem;
    font-weight: 600;
    line-height: .7;
    color: #212529;
        }
        .price-unit{
            font-size: 57%;
    line-height: .7;
        }
        .price-label{
            text-transform: uppercase;
    color: #777;
    font-size: 11.2px;
    font-size: 0.7rem;
    line-height: 1;
    margin-bottom: 0;
        }
	</style>

</head>
@php
    $user=App\Models\User::where('id',base64_decode(last(request()->segments())))->first();
@endphp
<body data-plugin-scroll-spy data-plugin-options="{'target': '#header'}">

	<div class="body">

		<div role="main" class="main">
			<div class="row jutify-content-center text-center" style="padding-top: 10px;">

				<!-- <h2 class="font-weight-bold line-height-2 text-7 mb-1">All of your estate planning needs in one place.</h2> -->
			</div>
			<div class="container py-4 my-5" style="padding-top: 400px;">
                <div class="container" >
                    <h2 class="line-height-2 text-9 ">Tell us about yourself and we'll match you with the appropriate estate
                        plan. Select All items that may apply to you.</h2>
                    <!-- <p class="line-height-2 mb-5">Tell us about yourself and we’ll match you with a plan.</p> -->
                    <div class="d-flex gap-3 cards-plan">
                        <div class="w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-1"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4  ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block " style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            group
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2 pb-4">I have children under 18</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-2"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block " style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            home
                                        </span>
                                        <span class="text-3 d-block text-dark pt-2">I own my home or other real
                                            state</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-3"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block " style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            stethoscope
                                        </span>
                                        <span class="text-3 d-block text-dark pt-2">I want to specify my health care
                                            wishes</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-4"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block " style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            monetization_on
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I have more than $100k in assets</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-5"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block " style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            diamond
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I'm married</span>
                                        <div class="pt-2 mt-3"></div>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 cards-plan">
                        <div class="w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-6"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4  ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            corporate_fare
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I own a Business</span>
                                        <div class="pt-2 mt-3"></div>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-7"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            redeem
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I want to leave gifts to people or
                                            charity</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-8"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 pt-4 mb-0 pb-2  text-center d-block">
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            not_accessible_forward
                                        </span>

                                        <span class=" text-3 d-block text-dark ">I want to provide for a special-needs
                                            child or adult.</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-9"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            shield_lock
                                        </span>

                                        <span class=" text-3 d-block text-dark pt-2">I want to keep my affairs
                                            private</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-10"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            gavel
                                        </span>

                                        <span class=" text-3 d-block text-dark pt-2">I want to avoid probate.</span>
                                        <div class="pt-2 mt-3"></div>
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="d-flex gap-3 cards-plan">
                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-11"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            savings
                                        </span>

                                        <span class=" text-3 d-block text-dark pt-2">I want to give assets to a minor
                                            child.</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-12"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            support_agent
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I want expert legal and financial
                                            advice while I create my plan</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-13"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            monitoring
                                        </span>

                                        <span class=" text-3 d-block text-dark pt-2">I want to give out an inheritance over
                                            time</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-14"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            front_hand
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I want to exclude people from
                                            receiving my assets</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

				{{-- <h3 class="font-weight-semibold text-transform-none text-5 mb-4 pb-2">Not sure which plan is right for you?
					<a href="{{route('frontend.take.quiz')}}"> Take the quiz</a></h3> --}}



				<div class="row mb-4 pricing-table justify-content-center">
                    <div class="row mb-3 justify-content-center hiddentext d-none">
                        <h2 class="text-center text-7">Based on the information you've shared, we've matched
                             you with a plan that is most appropriate for your needs. Share your email to access your recommended plan.</h2>
                        <div class="col-md-5">
                            <div class="card bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
                                <div class="card-header">
                                    <h4>Enter your email below
                                        to see result</h4>
                                </div>
                                <form action="" id="promotionalEmail">
                                    <div class="card-body">
                                       <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                        <div class="col-md-12">
                                            <h5 class="form-label">Email</h5>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="email" class="form-control" required name="email" />
                                            </div>
                                        </div>
                                        <div class="row mb-2 ">
                                            <div class="d-flex mt-3">
                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" type="checkbox" name="is_allowed"
                                                        id="customRadio1" checked>
                                                    <label class="custom-control-label" for="customRadio1">I agree to receiving
                                                        promotional and educational content from EstateShield VI
                                                        periodically in the future.</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="text-center justify-content-end pb-2 pe-2">
                                        <button type="submit" class="btn btn-primary btn-block">Show recommended Plan
                                        </button>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center mt-3">
					<div class="col-md-5">
						<div class="card border-radius-0 bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
							<div class="card-body py-5  {{(request()->has('id') && request('id') == '1') ? 'highlight_plan' : 'd-none hide-plan'}}" id="will_plan">
                                <span id="will_plan_recommend" style="color: black;"></span>
								<div class="pricing-block">
									<div class="text-center">
										<h4 class="font-weight-bold">{{ basicPlan()->name??'Basic' }}</h4>
                                        <span><small>as low as</small> <strong class="price-class"><sup class="price-unit">$</sup>{{ number_format(basicPlan()->amount / 12, 2) }}*/mo</strong><small>. up to</small> <strong class="price-class">12</strong> <small>months</small> <strong class="price-class"><sup class="price-unit">$</sup>0</strong> <small>Down</small></span>
                                        <label class="price-label text-sm"><small>*Interest rates and monthly payment terms, subject to instant credit verification.</small> </label>
									</div>
                                    <p class="mt-2 mb-2">Flexible Payment Options</p>
                                    <ul>

                                            <li style="opacity: 0.8;"><strong>Pay in 4 (4 <u>interest-free</u> payments of ${{ number_format(basicPlan()->amount / 4, 2) }} due every 2 weeks, starting today)</strong></li>
                                           <li style="opacity: 0.8;"><strong>Pay in 6 months, no money down</strong></li>
                                            <li style="opacity: 0.8;"><strong>Pay in full ${{ basicPlan()->amount }}</strong></li>

                                    </ul>
                                    <p class="my-2">Establish a thorough blueprint for distributing your assets,
                                        stipulating your instructions for medical care during times of need, and
                                        nominating guardians to care for your children.</p>
                                        <p class="mt-2"><strong>Important:</strong> Even with a will, your property must go into probate court to be settled.  Probate is an expensive, long, and public legal proceeding to resolve a deceased person's estate. In addition,  your will can be challenged in probate court by third parties.</p>

									<ul class="mx-0 px-4">
									{{--	<li>Unlimited plan changes</li>
										 <li>First year of membership included ($35/year thereafter)</li> --}}
									</ul>
									<div class="text-center mt-4 pt-2">
										<a href="#" class="btn btn-dark btn-modern" id="showButtonone">Learn More</a>

                                        {{-- <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('600').'/'.base64_encode('Wills').'/'.base64_encode('1'))}}"
                                            class="btn btn-icon bg-gradient-dark d-lg-block mt-5 mb-0" style="text-transform:none;">
                                            Get Started
                                            <i class="fas fa-arrow-right ms-1"></i>
                                        </a> --}}
                                        <button class="btn btn-default btn-modern text-white" style="background-color: #01DE98" onclick="initPayPalButton({{basicPlan()->amount}},'{{basicPlan()->name}}');">Start My Plan</button>
                                        {{-- <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('600').'/'.base64_encode('Will').'/'.base64_encode('1'))}}" class="btn btn-default btn-modern text-white" style="background-color: #01DE98" >Purchase --}}
                                        </a>
									</div>


									<div id="myDivone" style="display: none;">
                                        <ul class="list list-icons list-primary mt-4">
                                            <li style="opacity: 0.8;"><i class="fas fa-check"
                                                    style="color: #05DA93 !important"></i>Nominate who should take care
                                                of your child(ren) and/or pet(s)</li>
                                            <li style="opacity: 0.8;"><i class="fas fa-check"
                                                    style="color: #05DA93 !important"></i>Decide who will handle your
                                                affairs including final arrangements</li>
                                            <li style="opacity: 0.8;"><i class="fas fa-check"
                                                    style="color: #05DA93 !important"></i> Leave specific gifts (money,
                                                personal affects, real estate, etc.)</li>
                                            <li style="opacity: 0.8;"><i class="fas fa-check"
                                                    style="color: #05DA93 !important"></i>Determine who gets what</li>
                                            <li style="opacity: 0.8;"><i class="fas fa-check"
                                                    style="color: #05DA93 !important"></i>Note any special requests
                                            </li>
                                            <li style="opacity: 0.8;"><i class="fas fa-check"
                                                    style="color: #05DA93 !important"></i> Decide what should happen if
                                                you are incapacitated in a medical emergency</li>
                                            <li style="opacity: 0.8; "><i class="fas fa-check"
                                                    style="color: #05DA93 !important"></i> Name health care agents and
                                                instruct them how to handle difficult medical decisions</li>
                                            <li style="opacity: 0.8;"><i class="fas fa-check"
                                                    style="color: #05DA93 !important"></i> Consultations with legal and
                                                financial experts</li>
                                        </ul>
                                        <h6 class="font-weight-bold text-start">
                                            <h4 class="font-weight-bold">
                                                Documents and support include:
                                        </h6>
                                        <ul>
                                            <li style="opacity: 0.8;">Last Will & Testament</li>
                                            <li style="opacity: 0.8;">Power Of Attorney For Medical Decisions</li>
                                            <li style="opacity: 0.8;">Advanced Medical Directives</li>
                                            {{-- <li style="opacity: 0.8;"> Beneficiary Assignment Letters</li>
                                   <li style="opacity: 0.8;">Lifetime access to MyEstateShield Online portal to access your estate documents at anytime especially in case of disaster recovery</li>
                                   <li style="opacity: 0.8;">Unlimited will amendments </li> --}}
                                            <li style="opacity: 0.8;">Power Of Attorney For Financial Decisions</li>
                                            <li style="opacity: 0.8;"> Safeguard your legacy with EverGuard™ - our exclusive continuous protection program.
                                                 This optional add-on, at just $250 per year, shields your hard-earned assets for generations.</li>

                                        </ul>
                                    </div>


								</div>


							</div>
						</div>
					</div>
                    </div>
                    <!-- subscribe modal begin -->
                    <div class="modal mt-5" id="willModal" tabindex="-1" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="formModalLabel" aria-hidden="true">
                        <input type="hidden" id="price_paypal" value="{{ basicPlan()->amount }}">
                        <input type="hidden" id="packege_paypal" value="">
                        <input type="hidden" id="user_id_ajax" value="{{$user->id ?? ''}}">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content p-2" style="border-radius: 10px !important">
                                <div class="modal-header">
                                    <button type="button" class="btn-close" aria-label="Close" onclick="refresh();"></button>
                                </div>
                                <div class="modal-body">
                                    <h4 class="modal-title text-center" style="padding-inline: 66px;" id="formModalLabel"></h4>
                                    <p class="text-center">Select Payment Options</p>
                                    <div class="row mb-2">
                                        <div class="input-group input-group-outline">

                                            <input type="text" class="form-control border" id="coupon_code" placeholder="Add coupon code for discount" autocomplete="off">
                                            <button id="submit_coupon" class="btn btn-primary">Submit</button>

                                        </div>
                                        <div id="coupon_code_status">

                                        </div>
                                    </div>
                                    <div id="paypal-button-container"></div>
                                    {{-- <div id="buttons-div col-lg-12">

                                            <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('600').'/'.base64_encode('Will').'/'.base64_encode('1'))}}" class="btn btn-default btn-modern col-lg-3 text-white" style="background-color: #01DE98" >Full Payment
                                            </a>
                                            <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('690').'/'.base64_encode('Will').'/'.base64_encode('3'))}}" class="btn btn-default btn-modern col-lg-4 text-white" style="background-color: #01DE98" >6 Months

                                            </a>
                                            <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('750').'/'.base64_encode('Will').'/'.base64_encode('4'))}}" class="btn btn-default btn-modern col-lg-4 text-white" style="background-color: #01DE98" >12 Months

                                            </a>
                                    </div> --}}

                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- subscribe modal end -->
                    <!-- subscribe modal begin -->
                    <div class="modal mt-5 " id="trustModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg ">
                            <div class="modal-content p-2 " style="border-radius: 10px !important">
                                <div class="modal-header">
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <h4 class="modal-title text-center " style="padding-inline: 66px;" id="formModalLabel">Trust</h4>
                                    <p class="text-center">Select Payment Options</p>
                                    <div id="buttons-div col-lg-12">
                                        <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('1500').'/'.base64_encode('Trust').'/'.base64_encode('2'))}}" class="btn btn-default btn-modern col-lg-3 text-white" style="background-color: #01DE98" >Full Payment
                                            </a>
                                            <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('1725').'/'.base64_encode('Trust').'/'.base64_encode('5'))}}" class="btn btn-default btn-modern col-lg-4 text-white" style="background-color: #01DE98" >6 Months
                                                {{-- <span class="text-danger">(15% markup)</span> --}}
                                            </a>
                                            <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('1875').'/'.base64_encode('Trust').'/'.base64_encode('6'))}}" class="btn btn-default btn-modern col-lg-4 text-white" style="background-color: #01DE98" >12 Months
                                                {{-- <span class="text-danger">(25% markup)</span> --}}
                                            </a>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- subscribe modal end -->
                    <div class="row justify-content-center mt-3">
					<div class="col-md-5">
						<div class="card border-radius-0 bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms" style="min-height: ">
							<div class="card-body py-5 {{(request()->has('id') && request('id') == '2') ? 'highlight_plan' : 'd-none hide-plan'}}" id="trust_plan">
                                <span id="trust_plan_recommend" style="color: black;"></span>
								<div class="pricing-block">
                                    <div style="min-height: 518px;">
									<div class="text-center">
										<h4 class="font-weight-bold text-color-primary">{{ premiumPlan()->name??'Premium' }}</h4>
                                        <span><small>as low as</small> <strong class="price-class"><sup class="price-unit">$</sup>{{ number_format(premiumPlan()->amount / 24, 2)+15 }}*/mo</strong><small>. up to</small> <strong class="price-class">24</strong> <small>months</small> <strong class="price-class"><sup class="price-unit">$</sup>0</strong> <small>Down</small></span>
                                            <label class="price-label text-sm"><small>*Interest rates and monthly payment terms, subject to instant credit verification.</small> </label>
									</div>
                                    <p class="mt-2 mb-2">Flexible Payment Options</p>
                                        <ul>
                                            <li style="opacity: 0.8;"><strong>Pay in 6 months, no money down</strong></li>
                                            <li style="opacity: 0.8;"><strong>Pay in 12 months, no money down</strong></li>
                                            <li style="opacity: 0.8;"><strong>Pay in full ${{ premiumPlan()->amount }}</strong></li>
                                        </ul>
                                    <p class="my-1">Our most comprehensive and complete plan to protect your assets
                                        and those you love. Control your assets and ease the burden on your family by
                                        avoiding the complexity, time delays, costs and loss of privacy of probate court
                                        procedures.</p>
                                       <p class="mt-2"><strong>Important: </strong> Trusts avoid the probate court, they cannot be challenged and are completely private.
                                    </p>
	<br/>
									<ul  class="mx-0 px-4">
									{{--	<li>Unlimited plan changes</li>
										 <li>First year of membership included ($50/year thereafter)</li> --}}
									</ul>
                                </div>
									<div class="text-center mt-4 pt-2">

										<a href="#" class="btn btn-dark btn-modern" id="showButton">Learn more</a>
                                            <button class="btn btn-default btn-modern text-white" style="background-color: #01DE98" data-bs-toggle="modal" data-bs-target="#willModal" onclick="initPayPalButton({{premiumPlan()->amount}},'{{premiumPlan()->name}}');">Start My Plan</button>
                                            {{-- <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('1500').'/'.base64_encode('Trust').'/'.base64_encode('2'))}}" class="btn btn-default btn-modern text-white" style="background-color: #01DE98" >Purchase
                                            </a> --}}
									</div>

									<div id="myDiv" style="display: none;">
                                        <p class="font-weight-bold mt-4">All the benefits of the Will plan plus: </p>
                                        <ul class="list list-icons list-primary mt-1">
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Ensure
                                                that your assets are managed for the benefit of your heirs, according to
                                                your wishes</li>

                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Save
                                                money, time and stress by avoiding probate litigation</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i> Keep the
                                                settlement of your affairs private</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Avoid
                                                legal challenges to your instructions</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Speedy
                                                transfer of assets such as money, investments, real estate or business
                                                interest to your heirs or other beneficiaries</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Parcel
                                                out inheritances over time</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i> Add
                                                special conditions for distributing you assets</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Protect
                                                and provide for minors and or beneficiaries with special needs</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Address
                                                family dynamics such as divorce or blended families, etc.</li>
                                        </ul>
                                        <h6 class="font-weight-bold text-start">
                                            <h4 class="font-weight-bold">
                                                Documents and support include:
                                        </h6>
                                        <ul style="opacity: 0.8;">
                                            <li style="opacity: 0.8;">Revocable Trust</li>
                                            <li style="opacity: 0.8;">Instructions For Funding Your Trust</li>
                                            <li style="opacity: 0.8;">Last Will & Testament</li>
                                            <li style="opacity: 0.8;">Power Of Attorney For Medical Decisions</li>
                                            <li style="opacity: 0.8;">Advanced Medical Directives</li>
                                            {{-- <li style="opacity: 0.8;">Beneficiary Assignment Letters </li>
                                   <li style="opacity: 0.8;">Lifetime access to MyEstateShield Online portal to access your estate documents at anytime especially in case of disaster recovery</li>
                                   <li style="opacity: 0.8;">Unlimited will amendments  </li> --}}
                                            <li style="opacity: 0.8;">Power Of Attorney For Financial Decisions</li>
                                            <li style="opacity: 0.8;">Assignment Letters & Deeds To Transfer Assets To
                                                Your Revocable Trust.</li>
                                            <li style="opacity: 0.8;">Schedule Of Trust Assets</li>
                                            <li style="opacity: 0.8;">Schedule Of Non-Trust Assets</li>
                                            <li style="opacity: 0.8;">Safeguard your legacy with EverGuard™ - our exclusive continuous protection program.
                                                 This optional add-on, at just $250 per year, shields your hard-earned assets for generations.</li>
                                        </ul>
                                    </div>


								</div>

							</div>
						</div>
					</div>
                    </div>

				</div>

			</div>
		</div>







		<!-- <section class="section section-height-3 border-0 m-0 appear-animation" data-appear-animation="fadeIn"
			id="reviews">
			<div class="container">
				<div class="row">
					<div class="col text-center">
						<h2 class="font-weight-bold line-height-2 text-7 mb-1">Reviews</h2>
						<span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">Testimonials</span>
					</div>
				</div>
				<div class="row justify-content-center">
					<div class="col-md-11 appear-animation" data-appear-animation="fadeInUpShorter"
						data-appear-animation-delay="600">
						<div class="owl-carousel owl-theme nav-bottom rounded-nav mb-0"
							data-plugin-options="{'items': 1, 'loop': false}">
							<div>
								<div class="testimonial testimonial-style-2 testimonial-with-quotes mb-0">
									<div class="testimonial-author mb-0">
										<img src="img/person1.png" class="img-fluid rounded-circle mb-1"
											alt="">
									</div>
									<blockquote>
										<p class="text-color-dark opacity-7 mb-0">Lorem ipsum dolor sit amet,
											consectetur adipiscing elit. Sed eget risus porta, tincidunt turpis at,
											interdum tortor. Suspendisse potenti. Lorem ipsum dolor sit amet,
											consectetur adipiscing elit. Sociis natoque penatibus et magnis dis
											parturient montes, nascetur ridiculus mus. Fusce ante tellus, convallis non
											consectetur sed, pharetra nec ex.</p>
									</blockquote>
									<div class="testimonial-author mb-3">
										<p><strong class="font-weight-bold">John Smith</strong><span
												class="font-weight-normal">CEO & Founder - Okler</span></p>
									</div>
								</div>
							</div>
							<div>
								<div class="testimonial testimonial-style-2 testimonial-with-quotes mb-0">
									<div class="testimonial-author mb-0">
										<img src="img/person2.webp" class="img-fluid rounded-circle mb-1"
											alt="">
									</div>
									<blockquote>
										<p class="text-color-dark opacity-7 mb-0">Lorem ipsum dolor sit amet,
											consectetur adipiscing elit. Sed eget risus porta, tincidunt turpis at,
											interdum tortor. Suspendisse potenti. Lorem ipsum dolor sit amet,
											consectetur adipiscing elit.</p>
									</blockquote>
									<div class="testimonial-author">
										<p><strong class="font-weight-bold">Jessica Smith</strong><span
												class="font-weight-normal">Marketing - Okler</span></p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section> -->



		<!-- <section class="section border-0 m-0">
					<div class="container">
						<div class="row">
							<div class="col">
								<div class="owl-carousel owl-theme carousel-center-active-item mb-0" data-plugin-options="{'responsive': {'0': {'items': 1}, '476': {'items': 1}, '768': {'items': 5}, '992': {'items': 5}, '1200': {'items': 5}}, 'autoplay': true, 'autoplayTimeout': 3000, 'stagePadding': 0, 'dots': false, 'nav': false}">
									<div class="px-3">
										<img class="img-fluid" src="img/logos/logo-1.png" alt="">
									</div>
									<div class="px-3">
										<img class="img-fluid" src="img/logos/logo-2.png" alt="">
									</div>
									<div class="px-3">
										<img class="img-fluid" src="img/logos/logo-3.png" alt="">
									</div>
									<div class="px-3">
										<img class="img-fluid" src="img/logos/logo-4.png" alt="">
									</div>
									<div class="px-3">
										<img class="img-fluid" src="img/logos/logo-5.png" alt="">
									</div>
									<div class="px-3">
										<img class="img-fluid" src="img/logos/logo-6.png" alt="">
									</div>
									<div class="px-3">
										<img class="img-fluid" src="img/logos/logo-4.png" alt="">
									</div>
									<div class="px-3">
										<img class="img-fluid" src="img/logos/logo-2.png" alt="">
									</div>
								</div>
							</div>
						</div>
					</div>
				</section> -->



		<!-- Form -->
		<form id="demo-form" class="contact-form white-popup-block mfp-hide" action="php/contact-form.php"
			method="POST">
			<div class="row mt-2">
				<div class="col-sm-12">
					<h2 class="font-weight-bold text-center text-7 mb-4">Get a Quote</h2>
				</div>
			</div>

			<div class="contact-form-success alert alert-success d-none mt-4">
				<strong>Success!</strong> Your message has been sent to us.
			</div>

			<div class="contact-form-error alert alert-danger d-none mt-4">
				<strong>Error!</strong> There was an error sending your message.
				<span class="mail-error-message text-1 d-block"></span>
			</div>

			<div class="custom-form-style-1 custom-form-style-1-rounded">
				<div class="row">
					<div class="form-group col mb-2">
						<input type="text" name="name" class="form-control" value="" placeholder="NAME*"
							data-msg-required="Please enter your name." required>
					</div>
				</div>
				<div class="row">
					<div class="form-group col mb-2">
						<input type="email" name="Email" class="form-control" value="" placeholder="EMAIL*"
							data-msg-required="Please enter your email address."
							data-msg-email="Please enter a valid email address." maxlength="100" required>
					</div>
				</div>
				<div class="row">
					<div class="form-group col mb-2">
						<input type="text" name="website" class="form-control" value="" placeholder="WEBSITE*"
							data-msg-required="Please enter your website address." required>
					</div>
				</div>
				<div class="row">
					<div class="form-group col">
						<input type="text" name="company" class="form-control" value="" placeholder="COMPANY NAME*"
							data-msg-required="Please enter your company name." required>
					</div>
				</div>
				<div class="row">
					<div class="form-group col mb-0">
						<input type="submit"
							class="btn btn-primary btn-outline btn-rounded font-weight-semibold text-center text-4 btn-py-2 w-100 mb-3"
							value="Submit" data-loading-text="Loading...">
					</div>
				</div>
			</div>

		</form>

	</div>



	</div>


	<!-- Vendor -->
	<script src="{{ asset('plans_assets/vendor/plugins/js/plugins.min.js')}}"></script>
	<script src="{{ asset('plans_assets/vendor/kute/kute.min.js')}}"></script>

	<!-- Theme Base, Components and Settings -->
	<script src="{{ asset('plans_assets/js/theme.js')}}"></script>

	<!-- Current Page Vendor and Views -->
	<script src="{{ asset('plans_assets/js/views/view.contact.js')}}"></script>

	<!-- Demo -->
	<script src="{{ asset('plans_assets/js/demos/demo-seo.js')}}"></script>

	<!-- Theme Custom -->
	<script src="{{ asset('plans_assets/js/custom.js')}}"></script>

	<!-- Theme Initialization Files -->
	<script src="{{ asset('plans_assets/js/theme.init.js')}}"></script>

    {{-- @if(request()->has('id') && request('id') == '1')
    <script>
        // Open the modal using data-bs-toggle and data-bs-target attributes
        $(document).ready(function() {

            $('#willModal').modal('show');
        });
    </script>
    @elseif(request()->has('id') && request('id') == '2')
    <script>
        // Open the modal using data-bs-toggle and data-bs-target attributes
        $(document).ready(function() {

            $('#willModal').modal('show');
        });
    </script>
    @endif --}}
    <script>
        function refresh(){
            window.location.reload();
        }
    </script>


<script src="https://www.paypal.com/sdk/js?client-id=AfB9_DndFGv4WIXwFGxMai-kQqyWS3B-c25UZoM1o2Oorcg1ObVQmjNg1s6k0otkR08c5ez1Xj0rv3xD&currency=USD&enable-funding=paylater"></script>
    <script>
        $(document).ready(function(){

            const urlParams = "{{request()->query('id')}}";
           if(urlParams != null && urlParams == 1){

            //    window.onload = initPayPalButton;
               initPayPalButton({{ basicPlan()->amount }},'{{ basicPlan()->name }}');

           }else if(urlParams != null && urlParams == 2){
                initPayPalButton({{ premiumPlan()->amount }},'{{ premiumPlan()->name }}');
           }else{

           }

        });

        function initPayPalButton(type,packege) {
        $("#price_paypal").val(type);
        $("#packege_paypal").val(packege);
        $("#formModalLabel").html(packege);

        $('#willModal').modal('show');

        var actual_price = $("#price_paypal").val();
        var user_id = $("#user_id_ajax").val();
        paypal.Buttons({
            createOrder: function(data, actions) {
            // Set up your order details here
            return actions.order.create({
                purchase_units: [{
                amount: {
                    value: actual_price, // Replace with your actual amount
                }
                }]
            });
            },
            onApprove: function(data, actions) {
            // Handle successful payment here
            console.log("Payment Successful!", data.paymentID);


                $.ajax({
                    url: "{{ route('clientPaymentAjax') }}",
                    type: "POST",
                    data: {
                        // Your data to be sent to the server
                        _token: "{{ csrf_token() }}",
                        payment_id: data.paymentID,
                        packege: packege,
                        user_id: user_id,
                        // Additional data if needed
                    },
                    success: function(response) {
                        window.location.href = "{{ route('login') }}";
                    },
                    error: function(xhr) {
                        // Handle errors
                        window.location.reload();
                    }
                });

            // Send data.orderID to your server for further processing
            },
            onError: function(err) {
            // Handle errors here
            console.error("Error:", err);
            }
        }).render('#paypal-button-container');
        }
    </script>

<script>
    var count = 0;

    function cardselect(obj) {
        $(obj).prev().click();
        // $(obj).prev().prop("checked", true);

        if ($(obj).prev().is(":checked")) {
            count++;
        } else {
            count--;
        }
        //  slectplan()
    }

    function slectplan() {


        if (count == 0) {
            $("#plan1").removeClass("highlight-plan");
            $("#plan2").removeClass("highlight-plan");
            $("#plan3").removeClass("highlight-plan");
        } else if (count == 1) {
            $("#plan1").addClass("highlight-plan");
            $("#plan2").removeClass("highlight-plan");
            $("#plan3").removeClass("highlight-plan");

        } else if (count == 2 || count == 3) {
            $("#plan1").removeClass("highlight-plan");
            $("#plan2").addClass("highlight-plan");
            $("#plan3").removeClass("highlight-plan");

        } else if (count > 3) {
            $("#plan1").removeClass("highlight-plan");
            $("#plan2").removeClass("highlight-plan");

            $("#plan3").addClass("highlight-plan");

        }
    }
    // Get references to the button and the div
    const showButton = document.getElementById('showButton');
    const myDiv = document.getElementById('myDiv');

    // Add a click event listener to the button
    showButton.addEventListener('click', function() {
        // Check if the div is currently hidden
        if (myDiv.style.display === 'none') {
            // If it's hidden, show it
            myDiv.style.display = 'block';
        } else {
            // If it's visible, hide it
            myDiv.style.display = 'none';
        }
    });
    const showButtonone = document.getElementById('showButtonone');
    const myDivone = document.getElementById('myDivone');

    // Add a click event listener to the button
    showButtonone.addEventListener('click', function() {
        // Check if the div is currently hidden
        if (myDivone.style.display === 'none') {
            // If it's hidden, show it
            myDivone.style.display = 'block';
        } else {
            // If it's visible, hide it
            myDivone.style.display = 'none';
        }
    });
    // Get all the card elements for both rows
    const allCards = document.querySelectorAll('.featured-boxes-modern-style-2');


    // Get all the columns in the pricing table
    const columns = document.querySelectorAll('.pricing-table .col-md-4');

    // Add click event listeners to all cards
    allCards.forEach((card, index) => {
        card.addEventListener('click', () => {
            toggleSelection(index);
            //  updateHighlight();
        });
    });

    // Function to toggle the selection of a card
    function toggleSelection(index) {
        // Toggle the 'highlight-card' class of the clicked card
        allCards[index].classList.toggle('highlight-card');
    }

    //  begin plan highlight code
    $(document).ready(function() {
        $(".featured-boxes").on('click', function() {

            // Iterate over each element with the class 'highlight-card'
            let dataArray = [];
            $('.highlight-card').each(function() {
                // Get the value of the 'data-text' attribute for the current element
                const dataText = $(this).attr('data-text');
                dataArray.push(dataText);

            });
            let will_plan = ["box-2", "box-4", "box-6", "box-8", "box-9", "box-10", "box-11", "box-13",
                "box-15"
            ];
            let check_will_plan = dataArray.some(val => will_plan.includes(val));

            let trust_plan = ["box-1", "box-3", "box-5", "box-7", "box-12", "box-14"];
            let check_trust_plan = dataArray.some(val => trust_plan.includes(val));

            if (check_will_plan && !check_trust_plan) {

                $("#trust_plan").removeClass("highlight-plan");
                $("#will_plan").removeClass("highlight-plan");
                $("#trust_plan").addClass("highlight-plan");
                $("#trust_plan").removeClass("d-none");
                $("#trust_plan_recommend").html("Recommended");

            } else {
                $("#trust_plan").removeClass("highlight-plan");
                $("#trust_plan").addClass("d-none");
                $("#trust_plan_recommend").html("");

            }

            if (check_trust_plan && !check_will_plan) {

                $("#will_plan").removeClass("highlight-plan");
                $("#will_plan").addClass("highlight-plan");
                $("#will_plan").removeClass("d-none");
                $("#will_plan_recommend").html("Recommended");
                $("#trust_plan").removeClass("highlight-plan");
            } else {

                $("#will_plan").removeClass("highlight-plan");
                $("#will_plan").addClass("d-none");
                $("#will_plan_recommend").html("");


            }
            if (check_trust_plan && check_will_plan) {

                $("#will_plan").removeClass("highlight-plan");


                $("#trust_plan_recommend").html("Recommended");
                $("#trust_plan").addClass("highlight-plan");
                $("#trust_plan").removeClass("d-none");

            }
            if (check_trust_plan || check_will_plan) {
                $(".hiddentext").removeClass("d-none");
            } else {
                $(".hiddentext").addClass("d-none");
            }
        });

        //promotional Email submit form

        $('#promotionalEmail').submit(function(e) {

            e.preventDefault(); // Prevent the default form submission

            var formData = $('#promotionalEmail').serialize(); // Serialize the form data

            var url =
                "{{ route('promotional.email.store') }}"; // Replace '/your-route' with the actual route URL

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
                    console.log(response);
                    // toastr.success(response.success);
                    if (response.success) {
                        // $('#liabilities-tab').removeClass('js-active');
                        $(".hide-plan").removeClass("hide-plan");
                            // Calculate scrollBottom position
                        const scrollBottom = $(document).height() - $(window).height();

                    // Scroll to the bottom
                    $("html, body").animate({
                        scrollTop: scrollBottom
                    }, "slow");

                    } else {

                        $.each(response.error, function(key, value) {

                            toastr.error(value);
                        });

                    }
                },
                error: function(error) {
                    // Hide the loader if there's an error
                    loader.hide();

                    // Display an error message
                    // message.html('<div class="alert alert-danger">Error updating data</div>');
                    $.each(response.error, function(key, value) {

                        toastr.error(value);
                    });
                    // Handle error responses as needed
                }
            });
        });

    });
    // end plan highlight code
</script>
<script>
    $('#submit_coupon').on('click', function(){
        var coupon_code=$('#coupon_code').val();
        var price_paypal=$('#price_paypal').val();
        var packege_type=$("#formModalLabel").html();
        $('#submit_coupon').attr('disabled', true);

        $.ajax({
            url:`{{url('/get_main_coupon/${coupon_code}/${packege_type}')}}`,
            method:'GET',
            success:function(data){
                if(data.success){
                    var package_price = $("#price_paypal").val();
                    if(data.coupon_type == 'flat'){

                        $('#discount_price').val(data.coupon_amount);
                        var discounted_amount = data.coupon_amount;
                    }else{

                        var discount = data.coupon_amount;
                        var discounted_amount = (package_price * discount) / 100;

                    }

                    var type = package_price - discounted_amount;

                    var packege= $("#packege_paypal").val();

                    $('#paypal-button-container').empty();
                    initPayPalButton(type, packege);
                    $('#coupon_code_status').html('<span class="text-success">congrats! you got the discount of $'+discounted_amount+'</span>');
                }else{
                    $('#submit_coupon').attr('disabled', false);
                    $('#coupon_code_status').html('<span class="text-danger">'+data.error+'</span>');
                }
            },
            error:function(data){

            }
        });
    });
</script>

</body>

</html>
