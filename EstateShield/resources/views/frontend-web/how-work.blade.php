@extends('frontend-web.layouts.master')
@section('style')
    <style>
        /* Add the styles for highlighting cards here */
        .highlight-card {
            /* border: 12px solid #e7a5e2; */
            background: linear-gradient(to bottom left, #d297ce, #d822c9);
            /* Beautiful purple border with width 12px for cards */
        }

        /* Add the styles for highlighting plans here */
        .highlight-plan {
            /* Orange border with width 2px for plans */
            background-color: #d297ce;
        }

        html .btn-outline.btn-primary {
            color: #05DA93 !important;
            background-color: transparent !important;
            ;
            background-image: none;
            border-color: #05DA93 !important;
            ;
        }
    </style>
@endsection
@section('content')
<div role="main" class="main py-5">


            <div class="container py-5  my-4 text-center ">

                <h2 class=" line-height-3 text-6 text-lg-7 text-xl-8 mt-lg-4 mb-2 mb-lg-0 appear-animation"
                    data-appear-animation="fadeInRightShorter" data-appear-animation-delay="1000">USVI Estate Planning Made Simple</h2>
                <div class="row mt-5 justify-content-center">
                    <video width="1020" autoplay  controls>
                        <source src="{{asset('frontend/img/movie.mp4')}}" type="video/mp4">
                        <source src="movie.ogg" type="video/ogg">
                        Your browser does not support the video tag.
                    </video>
                    <!--  -->
                    <div class="col-sm-12 col-md-6 col-xl-4 bg-light p-0 shadow-none">
                        <div class="card border-radius-0 border-0 shadow-none">
                            <div
                                class="card-body d-flex align-items-center justify-content-between flex-column z-index-1">
<img />
                                <!-- <span class="material-symbols-outlined" >
                                    check_circle
                                </span> -->
                                <span class="material-symbols-outlined" style="font-size: 55px; color: #ff9900;">
                                    looks_one
                                    </span>
                                <h4 class="card-title mb-1 font-weight-semibold text-color-dark mt-4 appear-animation animated fadeInUpShorter appear-animation-visible"
                                    data-appear-animation="fadeInUpShorter" data-appear-animation-delay="600"
                                    style="animation-delay: 600ms;">Onboarding</h4>
                                <p class="card-text text-center pt-2 appear-animation animated fadeInUpShorter appear-animation-visible"
                                    data-appear-animation="fadeInUpShorter" data-appear-animation-delay="700"
                                    style="animation-delay: 700ms;">Tell us about yourself, your loved, your assets and
                                    your wishes. Our user-friendly platform will guide you through the process
                                    step-by-step. Absolutely no experience or special education is required.</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-xl-4 bg-light p-0 shadow-none">
                        <div class="card border-radius-0 border-0 shadow-none">
                            <div
                                class="card-body d-flex align-items-center justify-content-between flex-column z-index-1 border-end-0">
                                <span class="material-symbols-outlined" style="font-size: 55px; color: #ff9900;">
                                    looks_two
                                    </span>

                                <h4 class="card-title mb-1 font-weight-semibold text-color-dark mt-4 appear-animation animated fadeInUpShorter appear-animation-visible"
                                    data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1000"
                                    style="animation-delay: 1000ms;">Consult The Experts</h4>
                                <p class="card-text text-center pt-2 appear-animation animated fadeInUpShorter appear-animation-visible"
                                    data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1100"
                                    style="animation-delay: 1100ms;">Each plan includes consultations with both our
                                    legal and financial experts respectively, ensuring your plan aligns with your
                                    holistic goals.</p>

                            </div>

                        </div>
                    </div>

                    <div class="col-sm-12 col-md-6 col-xl-4 bg-light p-0 shadow-none">
                        <div class="card border-radius-0 border-0 shadow-none">
                            <div
                                class="card-body d-flex align-items-center justify-content-between flex-column z-index-1">
                                <span class="material-symbols-outlined" style="font-size: 55px; color: #ff9900;">
                                    looks_3
                                    </span>
                                <!-- <span class="material-symbols-outlined" style="font-size: 55px; color: #ff9900;">
                                    signature
                                </span> -->
                                <h4 class="card-title mb-1 mt-4 font-weight-semibold text-color-dark appear-animation animated fadeInUpShorter appear-animation-visible"
                                    data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200"
                                    style="animation-delay: 200ms;">Review, Sign, Secure & Share</h4>
                                <p class="card-text text-center pt-2 appear-animation animated fadeInUpShorter appear-animation-visible"
                                    data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300"
                                    style="animation-delay: 300ms;">Review and sign your documents with just a few clicks. Keep your documents safe from disasters and unauthorized access. Share documents with the people you trust, no matter where they are.</p>

                            </div>
                        </div>

                    </div>

                    <!--  -->
                    <a href="{{route('frontend.take.quiz')}}"
                        class="btn btn-primary btn-outline mb-4 btn-rounded font-weight-semibold text-4 btn-px-5 btn-py-2 mx-auto "
                        style="width: fit-content;">I'm ready to plan</a>
                </div>
            </div>
            </div>
@endsection
@section('script')
     <script>
                // Get all the card elements
                const cards = document.querySelectorAll('.featured-boxes-modern-style-2');

                // Get all the columns in the pricing table
                const columns = document.querySelectorAll('.pricing-table .col-md-4');

                // Add click event listeners to the cards
                cards.forEach((card, index) => {
                    card.addEventListener('click', () => {
                        toggleSelection(index);
                        updateHighlight();
                    });
                });

                // Function to toggle the selection of a card
                function toggleSelection(index) {
                    // Toggle the 'highlight-card' class of the clicked card
                    cards[index].classList.toggle('highlight-card');
                }

                // Function to update the highlight of the corresponding column in the pricing table
                function updateHighlight() {
                    // Remove the 'highlight-plan' class from all columns
                    columns.forEach(column => {
                        column.classList.remove('highlight-plan');
                    });

                    // Find the last selected card
                    let lastSelectedIndex = -1;
                    cards.forEach((card, index) => {
                        if (card.classList.contains('highlight-card')) {
                            lastSelectedIndex = index;
                        }
                    });

                    // If a card is selected, highlight the corresponding column in the pricing table
                    if (lastSelectedIndex !== -1) {
                        columns[lastSelectedIndex].classList.add('highlight-plan');
                    }
                }
            </script>
@endsection
