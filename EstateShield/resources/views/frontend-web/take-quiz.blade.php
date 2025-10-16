@extends('frontend-web.layouts.master')
@section('style')
    <style>
        /* Add the styles for highlighting cards here */
        .highlight-card {
            /* border: 12px solid #e7a5e2; */
            background: linear-gradient(to bottom left, #defff4fa, #05DA93) !important;

            /* Beautiful purple border with width 12px for cards */
        }

        .highlight-card:hover {
            /* Border */
            border: 5px solid #05DA93;

            /* Gradient Background */
            /* border-image: linear-gradient(to bottom left, #defff4, #05DA93) !important; */
        }

        /* Add the styles for highlighting plans here */
        .highlight-plan {
            /* Orange border with width 2px for plans */
            background-color: #defff4fa;
            display: block;
        }

        .hide-plan {
            /* Orange border with width 2px for plans */
            display: none;
        }

        .featured-boxes-modern-style-2-hover-only .featured-box:before {
            top: 5px;
            right: 5px;
            bottom: 5px;
            left: 5px;
        }

        .price-class {
            /* display: flex; */
            justify-content: center;
            align-items: flex-start;
            font-size: 1.2rem;
            font-weight: 600;
            line-height: .7;
            color: #212529;
        }

        .price-unit {
            font-size: 57%;
            line-height: .7;
        }

        .price-label {
            text-transform: uppercase;
            color: #777;
            font-size: 11.2px;
            font-size: 0.7rem;
            line-height: 1;
            margin-bottom: 0;
        }
    </style>
@endsection
@section('content')
    <div>
        <div role="main" class="main ">
            <div class="container position-relative " id="pricing">
                <div class="row jutify-content-center text-center">
                </div>
                <div class="container" style="margin-top: 150px;">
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

                <div class="container " id="pricing-table">
                    <div class="row mb-3 justify-content-center hiddentext d-none">
                        <h2 class="text-center text-7">Based on the information you've shared, we've matched you with
                             a plan that is most appropriate for your needs. Share your email to access your recommended plan.</h2>
                        <div class=" col-md-5">
                            <div class="card bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
                                <div class="card-header">
                                    <h4>Enter your email below
                                        to see result</h4>
                                </div>
                                    <form action="" id="promotionalEmail">
                                        <div class="card-body">

                                            <div class="col-md-12">
                                                <h5 class="form-label">Email</h5>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="email" class="form-control" name="email" required />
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
                                            <button type="submit" class="btn btn-primary btn-block">Show Recommended Plan
                                            </button>

                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-4 pricing-table justify-content-center mt-3">
                            <div class="row justify-content-center">
                                <div class="col-md-5">
                                    <div
                                        class="card border-radius-0 bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
                                        <div class="card-body py-5 d-none hide-plan" id="will_plan">
                                            <span id="will_plan_recommend" style="color: black;"></span>
                                            <div class="pricing-block">
                                                <div class="text-center">

                                                    <h4 class="font-weight-bold">{{ basicPlan()->name??'Basic' }}</h4>
                                                    <span><small>as low as</small> <strong class="price-class"><sup
                                                                class="price-unit">$</sup>{{ number_format(basicPlan()->amount * 1.25 / 12, 2) }}*/mo</strong><small>. up
                                                            to</small>
                                                        <strong class="price-class">12</strong> <small>months</small>
                                                        <strong class="price-class"><sup
                                                                class="price-unit">$</sup>0</strong>
                                                        <small>Down</small></span>
                                                    <label class="price-label text-sm"><small>*Interest rates and monthly
                                                            payment
                                                            terms, subject to instant credit verification.</small> </label>
                                                </div>
                                                <p class="mt-2 mb-2">Flexible Payment Options</p>
                                                <ul>
                                                    <li style="opacity: 0.8;"><strong>Pay in up to 12 months, no money
                                                            down</strong></li>
                                                    <li style="opacity: 0.8;"><strong>Pay in full ${{ basicPlan()->amount }}</strong></li>
                                                </ul>
                                                <p class="my-2">Establish a thorough blueprint for distributing your
                                                    assets,
                                                    stipulating your instructions for medical care during times of need, and
                                                    nominating guardians to care for your children.</p>
                                                <p class="mt-2"><strong>Important:</strong> Even with a will, your
                                                    property must
                                                    go into probate court to be settled. Probate is an expensive, long, and
                                                    public
                                                    legal proceeding to resolve a deceased person's estate. In addition,
                                                    your will
                                                    can be challenged in probate court by third parties.</p>
                                                <ul class="mx-0 px-4">
                                                    {{--  <li style="opacity: 0.8;">Unlimited plan changes</li>
                                     <li style="opacity: 0.8;">First year of membership included ($35/year thereafter)</li> --}}
                                                </ul>
                                                <div class="text-center mt-4 pt-2">
                                                    <a href="#" class="btn btn-dark btn-modern"
                                                        id="showButtonone">Learn
                                                        More</a>
                                                    <a href="{{ url('/register?id=1') }}"
                                                        class="btn btn-dark btn-modern">Start My Plan</a>
                                                </div>
                                                <div id="myDivone" style="display: none;">
                                                    <ul class="list list-icons list-primary mt-4">
                                                        <li style="opacity: 0.8;"><i class="fas fa-check"
                                                                style="color: #05DA93 !important"></i>Nominate who should
                                                            take care
                                                            of your child(ren) and/or pet(s)</li>
                                                        <li style="opacity: 0.8;"><i class="fas fa-check"
                                                                style="color: #05DA93 !important"></i>Decide who will
                                                            handle your
                                                            affairs including final arrangements</li>
                                                        <li style="opacity: 0.8;"><i class="fas fa-check"
                                                                style="color: #05DA93 !important"></i> Leave specific gifts
                                                            (money,
                                                            personal affects, real estate, etc.)</li>
                                                        <li style="opacity: 0.8;"><i class="fas fa-check"
                                                                style="color: #05DA93 !important"></i>Determine who gets
                                                            what</li>
                                                        <li style="opacity: 0.8;"><i class="fas fa-check"
                                                                style="color: #05DA93 !important"></i>Note any special
                                                            requests
                                                        </li>
                                                        <li style="opacity: 0.8;"><i class="fas fa-check"
                                                                style="color: #05DA93 !important"></i> Decide what should
                                                            happen if
                                                            you are incapacitated in a medical emergency</li>
                                                        <li style="opacity: 0.8; "><i class="fas fa-check"
                                                                style="color: #05DA93 !important"></i> Name health care
                                                            agents and
                                                            instruct them how to handle difficult medical decisions</li>
                                                        <li style="opacity: 0.8;"><i class="fas fa-check"
                                                                style="color: #05DA93 !important"></i> Consultations with
                                                            legal and
                                                            financial experts</li>
                                                    </ul>
                                                    <h6 class="font-weight-bold text-start">
                                                        <h4 class="font-weight-bold">
                                                            Documents and support include:
                                                    </h6>
                                                    <ul>
                                                        <li style="opacity: 0.8;">Last Will & Testament</li>
                                                        <li style="opacity: 0.8;">Power Of Attorney For Medical Decisions
                                                        </li>
                                                        <li style="opacity: 0.8;">Advanced Medical Directives</li>
                                                        {{-- <li style="opacity: 0.8;"> Beneficiary Assignment Letters</li>
                                       <li style="opacity: 0.8;">Lifetime access to MyEstateShield Online portal to access your estate documents at anytime especially in case of disaster recovery</li>
                                       <li style="opacity: 0.8;">Unlimited will amendments </li> --}}
                                                        <li style="opacity: 0.8;">Power Of Attorney For Financial Decisions
                                                        </li>
                                                        <li style="opacity: 0.8;"> Safeguard your legacy with EverGuard™ -
                                                            our
                                                            exclusive continuous protection program.
                                                            This optional add-on, at just $250 per year, shields your
                                                            hard-earned
                                                            assets for generations.</li>

                                                    </ul>
                                                </div>
                                                <div class="learn-more-section2"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-md-5">
                                    <div
                                        class="card border-radius-0 bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
                                        <div class="card-body py-5 d-none hide-plan" id="trust_plan">
                                            <span id="trust_plan_recommend" style="color: black;"></span>
                                            <div class="pricing-block">
                                                <div style="min-height: 518px;">
                                                    <div class="text-center">
                                                        <h4 class="font-weight-bold text-color-primary">{{ premiumPlan()->name??'Premium' }}</h4>
                                                        <span><small>as low as</small> <strong class="price-class"><sup
                                                                    class="price-unit">$</sup>{{number_format(premiumPlan()->amount * 1.30/ 24, 2) }}*/mo</strong><small>. up
                                                                to</small> <strong class="price-class">24</strong>
                                                            <small>months</small> <strong class="price-class"><sup
                                                                    class="price-unit">$</sup>0</strong>
                                                            <small>Down</small></span>
                                                        <label class="price-label text-sm"><small>*Interest rates and
                                                                monthly
                                                                payment terms, subject to instant credit
                                                                verification.</small>
                                                        </label>
                                                    </div>
                                                    <p class="mt-2 mb-2">Flexible Payment Options</p>
                                                    <ul>
                                                        <li style="opacity: 0.8;"><strong>Pay in up to 24 months, no money
                                                                down</strong>
                                                        </li>
                                                        <li style="opacity: 0.8;"><strong>Pay in full ${{ premiumPlan()->amount }}</strong></li>
                                                    </ul>
                                                    <p class="my-1">Our most comprehensive and complete plan to protect
                                                        your
                                                        assets
                                                        and those you love. Control your assets and ease the burden on your
                                                        family
                                                        by
                                                        avoiding the complexity, time delays, costs and loss of privacy of
                                                        probate
                                                        court
                                                        procedures.</p>
                                                    <p class="mt-2"><strong>Important:</strong>Trusts avoid the probate
                                                        court,
                                                        they cannot be challenged and are completely private.
                                                    </p>
                                                    <br />
                                                    <ul class="mx-0 px-4" style="opacity: 0.8;">
                                                        {{-- <li style="opacity: 0.8;">Unlimited plan changes</li>
                                     <li  style="opacity: 0.8;">First year of membership included ($50/year thereafter)</li> --}}
                                                    </ul>
                                                </div>
                                                <div class="text-center mt-4 pt-2">
                                                    <a href="#" class="btn btn-primary btn-modern"
                                                        id="showButton">Learn
                                                        more</a>
                                                    <a href="{{ url('/register?id=2') }}"
                                                        class="btn btn-primary btn-modern">Start My Plan</a>
                                                </div>
                                                <div id="myDiv" style="display: none;">
                                                    <p class="font-weight-bold mt-4">All the benefits of the Will plan
                                                        plus: </p>
                                                    <ul class="list list-icons list-primary mt-1">
                                                        <li><i class="fas fa-check"
                                                                style="color: rgb(5, 218, 147);"></i>Ensure
                                                            that your assets are managed for the benefit of your heirs,
                                                            according to
                                                            your wishes</li>

                                                        <li><i class="fas fa-check"
                                                                style="color: rgb(5, 218, 147);"></i>Save
                                                            money, time and stress by avoiding probate litigation</li>
                                                        <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>
                                                            Keep the
                                                            settlement of your affairs private</li>
                                                        <li><i class="fas fa-check"
                                                                style="color: rgb(5, 218, 147);"></i>Avoid
                                                            legal challenges to your instructions</li>
                                                        <li><i class="fas fa-check"
                                                                style="color: rgb(5, 218, 147);"></i>Speedy
                                                            transfer of assets such as money, investments, real estate or
                                                            business
                                                            interest to your heirs or other beneficiaries</li>
                                                        <li><i class="fas fa-check"
                                                                style="color: rgb(5, 218, 147);"></i>Parcel
                                                            out inheritances over time</li>
                                                        <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>
                                                            Add
                                                            special conditions for distributing you assets</li>
                                                        <li><i class="fas fa-check"
                                                                style="color: rgb(5, 218, 147);"></i>Protect
                                                            and provide for minors and or beneficiaries with special needs
                                                        </li>
                                                        <li><i class="fas fa-check"
                                                                style="color: rgb(5, 218, 147);"></i>Address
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
                                                        <li style="opacity: 0.8;">Power Of Attorney For Medical Decisions
                                                        </li>
                                                        <li style="opacity: 0.8;">Advanced Medical Directives</li>
                                                        {{-- <li style="opacity: 0.8;">Beneficiary Assignment Letters </li>
                                       <li style="opacity: 0.8;">Lifetime access to MyEstateShield Online portal to access your estate documents at anytime especially in case of disaster recovery</li>
                                       <li style="opacity: 0.8;">Unlimited will amendments  </li> --}}
                                                        <li style="opacity: 0.8;">Power Of Attorney For Financial Decisions
                                                        </li>
                                                        <li style="opacity: 0.8;">Assignment Letters & Deeds To Transfer
                                                            Assets To
                                                            Your Revocable Trust.</li>
                                                        <li style="opacity: 0.8;">Schedule Of Trust Assets</li>
                                                        <li style="opacity: 0.8;">Schedule Of Non-Trust Assets</li>
                                                        <li style="opacity: 0.8;">Safeguard your legacy with EverGuard™ -
                                                            our
                                                            exclusive continuous protection program.
                                                            This optional add-on, at just $250 per year, shields your
                                                            hard-earned
                                                            assets for generations.</li>
                                                    </ul>
                                                </div>
                                                <div class="learn-more-section"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('script')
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
                    const learnMoreSectionOffset = $(".learn-more-section").offset().top-500; // Update this selector based on your structure

                    // Scroll to the 'Learn More' section
                    $("html, body").animate({
                        scrollTop: learnMoreSectionOffset
                    }, "slow");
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
                    const learnMoreSectionOffset = $(".learn-more-section2").offset().top-500; // Update this selector based on your structure

                    // Scroll to the 'Learn More' section
                    $("html, body").animate({
                        scrollTop: learnMoreSectionOffset
                    }, "slow");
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
                                      // Get the position of the footer
                                const footerOffset = $("footer").offset().top;

                                // Calculate the scroll position to stop before the footer
                                const scrollBottom = footerOffset - $(window).height();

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
            //****----Liabilities Submit----****
        </script>
    @endsection
