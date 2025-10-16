@extends('frontend-web.layouts.master')
@section('style')
    <style>
        /* Add any styles for highlighting here */
        .highlight {
            border: 2px solid #e7a5e2;
            /* Change this to the desired highlight style */
        }
    </style>
@endsection
@section('content')
    <div>
        <div role="main" class="main">
            <div class="row jutify-content-center text-center" style="padding-top: 80px;">

                <!-- <h2 class="font-weight-bold line-height-2 text-7 mb-1">All of your estate planning needs in one place.</h2> -->
            </div>
            <div class="container py-4 my-5" style="padding-top: 400px;">

                <h3 class="font-weight-semibold text-transform-none text-5 mb-4 pb-2 ">Not sure which plan is right for you?
                    <a href="{{route('frontend.take.quiz')}}"> Take the quiz</a>
                </h3>


                <div class="row mb-4 pricing-table justify-content-center gap-5">

                    <div class="col-md-5">
                        <div
                            class="card border-radius-0 bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
                            <div class="card-body py-5">

                                <div class="pricing-block">
                                    <div class="text-center">
                                        <h4 class="font-weight-bold">Will</h4>
                                        <div class="content-switcher-wrapper">
                                            <div class="content-switcher left-50pct transform3dx-n50 active"
                                                data-content-switcher-id="pricingTable1" data-content-switcher-rel="1">
                                                <div class="plan-price bg-transparent mb-4">
                                                    <span class="price"><span class="price-unit">$</span>600 </span>
                                                    <label class="price-label">one-time </label>
                                                </div>
                                            </div>
                                            <div class="content-switcher left-50pct transform3dx-n50"
                                                data-content-switcher-id="pricingTable1" data-content-switcher-rel="2">
                                                <div class="plan-price bg-transparent mb-4">
                                                    <span class="price"><span class="price-unit">$</span>12</span>
                                                    <label class="price-label">PER MONTH</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="my-2">Establish a thorough blueprint for distributing your assets,
                                        stipulating your instructions for medical care during times of need, and nominating
                                        guardians to care for your children. Your eStateShiled includes tailored
                                        USVI-specific legal documents that reflect your wishes.</p>

                                    <ul class="mx-0 px-4">
                                           {{--<li>Unlimited plan changes</li>
                                      <li>First year of membership included ($35/year thereafter)</li> --}}
                                    </ul>

                                    <div class="text-center mt-4 pt-2">
                                        <a href="#" class="btn btn-dark btn-modern" id="showButtonone">Learn
                                            More</a>
                                        <a href="{{ url('/register?id=1') }}"
                                            class="btn btn-dark btn-modern">Purchase</a>

                                    </div>
                                    <div id="myDivone" style="display: none;">
                                        <ul class="list list-icons list-primary mt-4">
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Nominate who
                                                should take care of your child(ren) and/or pet(s)</li>

                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Decide who
                                                will handle your affairs including final arrangements</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i> Leave
                                                specific gifts (money, personal affects, real estate, etc.)</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Determine who
                                                gets what</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Note any
                                                special requests</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Decide what
                                                should happen if you are incapacitated in a medical emergency</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i> Name health
                                                care agents and instruct them how to handle difficult medical decisions</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>
                                                Consultations with legal and financial experts</li>
                                        </ul>

                                        <h6 class="font-weight-bold text-start">
                                            <h4 class="font-weight-bold">Documents and support include:
                                        </h6>
                                        <ul>
                                            <li>Last Will & Testament</li>
                                            <li>Power Of Attorney For Medical Decisions </li>
                                            <li>Advanced Medical Directives</li>
                                            <li>Beneficiary Assignment Letters</li>
                                            <li>Lifetime access to MyEstateShield Online portal to access your estate
                                                documents at anytime especially in case of disaster recovery</li>
                                            <li>Unlimited will amendments </li>
                                        </ul>
                                    </div>


                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div
                            class="card border-radius-0 bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
                            <div class="card-body py-5">

                                <div class="pricing-block">
                                    <div class="text-center">
                                        <h4 class="font-weight-bold text-color-primary">Trust</h4>

                                        <div class="content-switcher-wrapper">
                                            <div class="content-switcher left-50pct transform3dx-n50 active"
                                                data-content-switcher-id="pricingTable1" data-content-switcher-rel="1">
                                                <div class="plan-price bg-transparent mb-4">
                                                    <span class="price text-color-primary"><span
                                                            class="price-unit">$</span> 1,500 </span>
                                                    <label class="price-label">one-time </label>
                                                </div>
                                            </div>
                                            <div class="content-switcher left-50pct transform3dx-n50"
                                                data-content-switcher-id="pricingTable1" data-content-switcher-rel="2">
                                                <div class="plan-price bg-transparent mb-4">
                                                    <span class="price text-color-primary"><span
                                                            class="price-unit">$</span>17</span>
                                                    <label class="price-label">PER MONTH</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="my-1">Our most comprehensive and complete plan to protect your assets and
                                        those you love. Control your assets and ease the burden on your family by avoiding
                                        the complexity, time delays, costs and loss of privacy of probate court procedures.
                                    </p>
                                    <br />
                                    <ul class="mx-0 px-4">
                                       {{--   <li>Unlimited plan changes</li>
                                       <li>First year of membership included ($50/year thereafter)</li> --}}
                                    </ul>
                                    <div class="text-center mt-4 pt-2">
                                        <a href="#" class="btn btn-primary btn-modern" id="showButton">Learn
                                            more</a>
                                        <a href="{{ url('/register?id=2') }}"
                                            class="btn btn-primary btn-modern">Purchase</a>
                                    </div>
                                    <div id="myDiv" style="display: none;">
                                        <p class="font-weight-bold mt-4">All the benefits of the Will plan plus: </p>
                                        <ul class="list list-icons list-primary mt-1">
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Ensure that
                                                your assets are managed for the benefit of your heirs, according to your
                                                wishes</li>

                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Save money,
                                                time and stress by avoiding probate litigation</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i> Keep the
                                                settlement of your affairs private</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Avoid legal
                                                challenges to your instructions</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Speedy
                                                transfer of assets such as money, investments, real estate or business
                                                interest to your heirs or other beneficiaries</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Parcel out
                                                inheritances over time</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i> Add special
                                                conditions for distributing you assets</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Protect and
                                                provide for minors and or beneficiaries with special needs</li>
                                            <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Address
                                                family dynamics such as divorce or blended families, etc.</li>
                                        </ul>

                                        <h6 class="font-weight-bold text-start">
                                            <h4 class="font-weight-bold">Documents and support include:
                                        </h6>
                                        <ul>
                                            <li>Revocable Trust</li>
                                            <li>Instructions For Funding Your Trust</li>
                                            <li>Last Will & Testament</li>
                                            <li>Power Of Attorney For Medical Decisions</li>
                                            <li>Advanced Medical Directives</li>
                                            <li>Beneficiary Assignment Letters </li>
                                            <li>Lifetime access to MyEstateShield Online portal to access your estate
                                                documents at anytime especially in case of disaster recovery</li>
                                            <li>Unlimited will amendments </li>
                                        </ul>
                                    </div>


                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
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
                        <input type="text" name="company" class="form-control" value=""
                            placeholder="COMPANY NAME*" data-msg-required="Please enter your company name." required>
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
@endsection
@section('script')
    <script>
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
        // Get all the card elements
        const cards = document.querySelectorAll('.featured-boxes-modern-style-2');

        // Add click event listeners to the cards
        cards.forEach((card, index) => {
            card.addEventListener('click', () => {
                highlightColumn(index);
            });
        });

        // Function to highlight the corresponding column in the pricing table
        function highlightColumn(index) {
            // Get all the columns in the pricing table
            const columns = document.querySelectorAll('.pricing-table .col-md-4');

            // Remove the 'highlight' class from all columns
            columns.forEach(column => {
                column.classList.remove('highlight');
            });

            // Add the 'highlight' class to the corresponding column
            columns[index].classList.add('highlight');
        }
    </script>
@endsection
