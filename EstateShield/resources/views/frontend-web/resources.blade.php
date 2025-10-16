@extends('frontend-web.layouts.master')
@section('style')
    <style>
            /* Add the styles for highlighting cards here */
            .highlight-card {
                /* border: 12px solid #e7a5e2; */
                background: linear-gradient(to bottom left, #d297ce, #d822c9); /* Beautiful purple border with width 12px for cards */
            }
        
            /* Add the styles for highlighting plans here */
            .highlight-plan {
                 /* Orange border with width 2px for plans */
                 background-color: #d297ce;
            }
        </style> 
@endsection
@section('content')
      <div role="main" class="main ">

            <div class="container position-relative " id="pricing">
                <div class="row jutify-content-center text-center">
                   
                </div>
                <div class="row" style="margin-top: 150px;">
                    <div class="col text-center">
                        <h2 class="font-weight-bold line-height-2 text-7 mb-5">Resources</h2>
                        <!-- <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">Our Blog</span> -->
                    </div>
                </div>
                <div class="row mb-4 pb-5">
                    <div class="col-md-4 mb-5 mb-md-0">
                        <article>
                            <a href="{{route('frontend.resource.detail')}}" class="text-decoration-none">
                                <span class="thumb-info thumb-info-no-borders custom-thumb-info-style-1 pb-2 mb-2 mb-md-4">
                                    <span class="thumb-info-wrapper">
                                        <img src="{{asset('frontend/img/free-will-6.jpg')}}" class="img-fluid" alt="">
                                        <!-- <span class="custom-thumb-info-date text-color-light bg-primary">
                                            28
                                            <span>APR</span>
                                        </span> -->
                                    </span>
                                </span>
                            </a>
                            <h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="{{route('frontend.resource.detail')}}"
                                    class="text-color-dark text-decoration-none">Preparing to
                                    write your will using Will and Tomorrow</a></h2>
                            <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi facilisis, tortor
                                vel euismod elementum, sapien risus...</p>
                        </article>
                    </div>
                    <div class="col-md-4 mb-5 mb-md-0">
                        <article>
                            <a href="{{route('frontend.resource.detail')}}" class="text-decoration-none">
                                <span class="thumb-info thumb-info-no-borders custom-thumb-info-style-1 pb-2 mb-2 mb-md-4">
                                    <span class="thumb-info-wrapper">
                                        <img src="{{asset('frontend/img/free-will-5.jpg')}}" class="img-fluid" alt="">
                                        <!-- <span class="custom-thumb-info-date text-color-light bg-primary">
                                            22
                                            <span>APR</span>
                                        </span> -->
                                    </span>
                                </span>
                            </a>
                            <h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="{{route('frontend.resource.detail')}}"
                                    class="text-color-dark text-decoration-none">7 Reasons to
                                    write your Will today</a></h2>
                            <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi facilisis, tortor
                                vel euismod elementum, sapien risus...</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article>
                            <a href="{{route('frontend.resource.detail')}}" class="text-decoration-none">
                                <span class="thumb-info thumb-info-no-borders custom-thumb-info-style-1 pb-2 mb-2 mb-md-4">
                                    <span class="thumb-info-wrapper">
                                        <img src="{{asset('frontend/img/free-will-7.jpg')}}" class="img-fluid" alt="">
                                        <!-- <span class="custom-thumb-info-date text-color-light bg-primary">
                                            20
                                            <span>APR</span>
                                        </span> -->
                                    </span>
                                </span>
                            </a>
                            <h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="{{route('frontend.resource.detail')}}"
                                    class="text-color-dark text-decoration-none">Before
                                    Writing a Will - 7 Things You Must Know</a></h2>
                            <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi facilisis, tortor
                                vel euismod elementum, sapien risus...</p>
                        </article>
                    </div>
                </div>
                <div class="row mb-4 pb-5">
                    <div class="col-md-4 mb-5 mb-md-0">
                        <article>
                            <a href="{{route('frontend.resource.detail')}}" class="text-decoration-none">
                                <span class="thumb-info thumb-info-no-borders custom-thumb-info-style-1 pb-2 mb-2 mb-md-4">
                                    <span class="thumb-info-wrapper">
                                        <img src="{{asset('frontend/img/free-will-6.jpg')}}" class="img-fluid" alt="">
                                        <!-- <span class="custom-thumb-info-date text-color-light bg-primary">
                                            28
                                            <span>APR</span>
                                        </span> -->
                                    </span>
                                </span>
                            </a>
                            <h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="{{route('frontend.resource.detail')}}"
                                    class="text-color-dark text-decoration-none">Preparing to
                                    write your will using Will and Tomorrow</a></h2>
                            <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi facilisis, tortor
                                vel euismod elementum, sapien risus...</p>
                        </article>
                    </div>
                    <div class="col-md-4 mb-5 mb-md-0">
                        <article>
                            <a href="{{route('frontend.resource.detail')}}" class="text-decoration-none">
                                <span class="thumb-info thumb-info-no-borders custom-thumb-info-style-1 pb-2 mb-2 mb-md-4">
                                    <span class="thumb-info-wrapper">
                                        <img src="{{asset('frontend/img/free-will-5.jpg')}}" class="img-fluid" alt="">
                                        <!-- <span class="custom-thumb-info-date text-color-light bg-primary">
                                            22
                                            <span>APR</span>
                                        </span> -->
                                    </span>
                                </span>
                            </a>
                            <h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="{{route('frontend.resource.detail')}}"
                                    class="text-color-dark text-decoration-none">7 Reasons to
                                    write your Will today</a></h2>
                            <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi facilisis, tortor
                                vel euismod elementum, sapien risus...</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article>
                            <a href="{{route('frontend.resource.detail')}}" class="text-decoration-none">
                                <span class="thumb-info thumb-info-no-borders custom-thumb-info-style-1 pb-2 mb-2 mb-md-4">
                                    <span class="thumb-info-wrapper">
                                        <img src="{{asset('frontend/img/free-will-7.jpg')}}" class="img-fluid" alt="">
                                        <!-- <span class="custom-thumb-info-date text-color-light bg-primary">
                                            20
                                            <span>APR</span>
                                        </span> -->
                                    </span>
                                </span>
                            </a>
                            <h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="{{route('frontend.resource.detail')}}"
                                    class="text-color-dark text-decoration-none">Before
                                    Writing a Will - 7 Things You Must Know</a></h2>
                            <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi facilisis, tortor
                                vel euismod elementum, sapien risus...</p>
                        </article>
                    </div>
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