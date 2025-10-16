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
   <div role="main" class="main">

            <div class="container" style="padding-top: 150px !important;">
                <h4 class="text-color-dark  font-weight-normal  text-6 mb-1">Your Peace Of Mind Is Our Purpose</h4>
                <!-- <h4 class=" text-color-dark text-7 ls-0 mb-4">About Us</h4> -->
                <div class="row align-items-center">
                    <!-- <div class="col">
                        <p class="text-3 line-height-9">At MyEstateShield VI, was born out of an unwavering commitment to help our members alleviate chaos and secure peace of mind in their lives. In a world of uncertainty, we provide the guidance and expertise needed to navigate life's transitions with confidence. Through our groundbreaking technology, we empower you to safeguard your legacy, protect your loved ones, and minimize stress. With our dedicated team, you can take control of your family's financial future. We believe that true peace of mind begins today with a plan, and we're here to help you protect what matters most. Chaos has no place in our lives.</p>
                    </div> -->
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <p class="m-0 p-0">MyEstateShield was developed out of an unwavering commitment to help Virgin Islanders alleviate chaos and secure peace of mind at the most difficult of times. In a world of uncertainty, we provide easy-to-use technology and expert guidance needed to navigate life's transitions with confidence. We empower you to safeguard your legacy, protect your loved ones, and minimize stress through proactive estate planning. With MyEstateShield, take control of your family's financial future from the comfort of your home.</p>
                        <!-- <ul class="list list-icons list-primary mt-4">
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="0"><i class="fas fa-check"></i> Fusce sit amet orci quis
                                arcu vestibulum.</li>
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="300"><i class="fas fxxxxxa-check"></i> Fusce sit amet orci quis
                                arcu vestibulum stibulum.</li>
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="600"><i class="fas fa-check"></i> Fusce sit amet orci q
                                vestibulum vestibulum.</li>
                                <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="0"><i class="fas fa-check"></i> Fusce sit amet orci quis
                                arcu vestibulum.</li>
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="300"><i class="fas fa-check"></i> Fusce sit amet orci quis
                                arcu vestibulum stibulum.</li>
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="600"><i class="fas fa-check"></i> Fusce sit amet orci q
                                vestibulum vestibulum.</li>
                        </ul> -->
                        <!-- <div class="d-flex align-items-center justify-content-start pt-4 appear-animation"
                            data-appear-animation="fadeIn" data-appear-animation-delay="600">
                            <div class="circular-bar custom-circular-bar m-0">
                                <div class="circular-bar-chart" data-percent="89"
                                    data-plugin-options="{'barColor': '#e8465f'}">
                                    <strong class="text-5 text-color-primary">89%</strong>
                                </div>
                            </div>
                            <h4 class="font-weight-bold text-color-primary m-0 ms-3">Successful cases<br />in 15 years.
                            </h4>
                        </div> -->
                    </div>
                    <div class="col-lg-6 pt-4 pt-lg-0">
                        <div class=" border-radius-0  border-0 mt-4 mt-lg-0 ms-lg-3 p-3 mb-3 mb-lg-0">
                            <img src="{{asset('frontend/img/img.png')}}" class="img-fluid border-radius-0" alt="">
                        </div>
                    </div>
                </div>
                <div class="row mt-3">



                    <div class="col-lg-6">

                        <div class="border-radius-0  border-0 mt-4 mt-lg-0 ms-lg-3 p-3 mb-5 mb-lg-0">
                            <img src="{{asset('frontend/img/img2.png')}}" class="img-fluid border-radius-0" alt="">
                        </div>
                        <!-- <ul class="list list-icons list-primary mt-4">
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="0"><i class="fas fa-check"></i> Fusce sit amet orci quis
                                arcu vestibulum.</li>
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="300"><i class="fas fxxxxxa-check"></i> Fusce sit amet orci quis
                                arcu vestibulum stibulum.</li>
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="600"><i class="fas fa-check"></i> Fusce sit amet orci q
                                vestibulum vestibulum.</li>
                                <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="0"><i class="fas fa-check"></i> Fusce sit amet orci quis
                                arcu vestibulum.</li>
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="300"><i class="fas fa-check"></i> Fusce sit amet orci quis
                                arcu vestibulum stibulum.</li>
                            <li class="appear-animation" data-appear-animation="fadeInUp"
                                data-appear-animation-delay="600"><i class="fas fa-check"></i> Fusce sit amet orci q
                                vestibulum vestibulum.</li>
                        </ul> -->
                        <!-- <div class="d-flex align-items-center justify-content-start pt-4 appear-animation"
                            data-appear-animation="fadeIn" data-appear-animation-delay="600">
                            <div class="circular-bar custom-circular-bar m-0">
                                <div class="circular-bar-chart" data-percent="89"
                                    data-plugin-options="{'barColor': '#e8465f'}">
                                    <strong class="text-5 text-color-primary">89%</strong>
                                </div>
                            </div>
                            <h4 class="font-weight-bold text-color-primary m-0 ms-3">Successful cases<br />in 15 years.
                            </h4>
                        </div> -->
                    </div>
                    <div class="col-lg-6 pt-4 mt-5 pt-lg-0">
                        <h4 class="text-color-dark  font-weight-normal  text-6 mb-1">Chaos Is Our Enemy</h4>
                        <!-- <h4 class=" text-color-dark  font-weight-normal  ls-0 mb-4 ">Chaos Is Our Enemy Peace of Mind Is Our Goal</h4> -->
                        <p class="m-0 p-0">
                            Dying without an estate plan can leave a painful legacy of family strife and confusion. The absence of clear instructions often leads to disagreements among loved ones, sometimes tearing families apart at a time when they need each other the most. On the contrary, having an estate plan in place offers an ordered future. It provides a roadmap that eases the burden on your family, ensuring your wishes are honored and your assets are distributed smoothly. With a well-crafted plan, you not only secure your legacy but also create a harmonious path forward for those you hold dear.</p>

                    </div>
                </div>
            </div>

            <div class="jutify-content-center text-center py-5 mt-5" style="background-color: #20639b14" id="pricing">
                <div class="box-container mb-5">
                    <div class="box">
                        <span class="material-symbols-outlined" style="font-size: 35px; color: #ff9900;">
                            family_restroom
                        </span>
                    </div>
                    <div class="box">
                        <span class="material-symbols-outlined" style="font-size: 35px; color: #ff9900;">
                            house
                        </span>
                    </div>
                    <div class="box">
                        <span class="material-symbols-outlined" style="font-size: 35px; color: #ff9900;">
                            paid
                        </span>
                    </div>
                </div>
                <h2 class=" line-height-2 text-7 mb-1">Minimize The Drama</h2>
                <h3 class="font-weight-semibold text-transform-none text-5 mb-3 mt-5">Select a plan to put your affairs in order.</h3>
                <a data-hash data-hash-offset="0" href="{{route('frontend.take.quiz')}}"
                    class="btn btn-primary btn-outline btn-rounded font-weight-semibold text-4 btn-px-5 btn-py-2 mt-5">Get
                    Started Now</a>
            </div>

            <div class="container py-5 my-4 second-section" >
                <div class="row align-items-center">
                    <div class="col-lg-5 mb-4 mb-md-5 mb-lg-0">
                        <div class="featured-boxes featured-boxes-modern-style-1 custom-image-position-1 d-none d-lg-block appear-animation"
                            data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="200"
                            data-plugin-options="{'accY': -400}">
                            <div class="featured-box py-3">
                                <div class="featured-box-background"
                                    style="background-image: url({{asset('frontend/img/demos/seo/generic-1.jpg')}}); background-size: cover; background-position: center;">
                                </div>
                                <div class="box-content px-lg-4 px-xl-5 py-lg-5 m-5"></div>
                            </div>
                        </div>
                        <div class="featured-boxes featured-boxes-modern-style-1 appear-animation"
                            data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="200"
                            data-plugin-options="{'accY': -400}">
                            <div class="featured-box py-5">
                                <div class="featured-box-background"
                                    style="background-image: url({{asset('frontend/img/whywe.jpg')}}); background-size: cover; background-position: center;">
                                </div>
                                <div class="box-content px-lg-4 px-xl-5 py-lg-5 m-5">
                                    <a class="text-decoration-none lightbox" href="#"
                                        data-plugin-options="{'type':'iframe'}">
                                        <div class="py-5"></div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 ps-lg-5">
                        <div class="appear-animation" data-appear-animation="fadeInUpShorter"
                            >
                            <h2 class=" line-height-2 text-7 mb-1">Why does MyEstateShield VI exist?</h2>
                            <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7"></span>
                        </div>
                        <p class="pb-3 mb-4 appear-animation" data-appear-animation="fadeInUpShorter"
                          >At MyEstateShield VI, we passionately believe that every Virgin Islander deserves a well-crafted estate plan. We understand that estate planning can seem daunting, and many individuals may postpone it due to fear, misconceptions, perceived complexity and costs. Our goal is to remove these barriers and provide accessible estate planning solutions and services that enable  you to take control of your financial future and to provide for the people and causes you love.</p>
                        <!-- <a data-hash data-hash-offset="0" data-hash-offset-lg="95" href="#"
							class="btn btn-primary btn-outline btn-rounded font-weight-semibold text-3 btn-px-5 btn-py-2 appear-animation"
							data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1000">Our Plannings</a> -->
                    </div>
                </div>
            </div>

            <div class="container py-5 my-4 second-section">
                <div class="row align-items-center">
                    <div class="col-lg-7 ps-lg-5">
                        <div class="appear-animation" data-appear-animation="fadeInUpShorter"
                            >
                            <h2 class=" line-height-2 text-7 mb-1">What does MyEstateShield VI do?</h2>
                            <!-- <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">
								We allow our customers to create their wills online.</span> -->
                        </div>
                        <p class="pb-3 mb-4 appear-animation" data-appear-animation="fadeInUpShorter"
                            data-appear-animation-delay="800">MyEstateShield VI is the first digital estate planning platform in the United States Virgin Islands.  It is an easy to use service that allows anyone, regardless of your experience or background, to get important estate planning documents prepared quickly, comprehensively and at an affordable cost, with the expert guidance and support of our certified legal and financial professionals by your side.</p>
                        <!-- <a data-hash data-hash-offset="0" data-hash-offset-lg="95" href="#"
							class="btn btn-primary btn-outline btn-rounded font-weight-semibold text-3 btn-px-5 btn-py-2 appear-animation"
							data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1000">Our Plannings</a> -->
                    </div>
                    <div class="col-lg-5 mb-4 mb-md-5 mb-lg-0">
                        <div class="featured-boxes featured-boxes-modern-style-1 custom-image-position-1 d-none d-lg-block appear-animation"
                            data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="200"
                            data-plugin-options="{'accY': -400}">
                            <div class="featured-box py-3">
                                <div class="featured-box-background"
                                    style="background-image: url({{asset('frontend/img/img3.png')}}); background-size: cover; background-position: center;">
                                </div>
                                <div class="box-content px-lg-4 px-xl-5 py-lg-5 m-5"></div>
                            </div>
                        </div>
                        <div class="featured-boxes featured-boxes-modern-style-1 appear-animation"
                            data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="400">
                            <div class="featured-box py-5">
                                <div class="featured-box-background"
                                    style="background-image: url({{asset('frontend/img/img3.png')}}); background-size: cover; background-position: center;">
                                </div>
                                <div class="box-content px-lg-4 px-xl-5 py-lg-5 m-5">
                                    <a class="text-decoration-none lightbox" href="#"
                                        data-plugin-options="{'type':'iframe'}">
                                        <div class="py-5"></div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <section class="section section-height-3  m-0 border-0" style="background-color: #20639b14">
                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-6 pb-sm-4 pb-lg-0 pe-lg-5 mb-sm-5 mb-lg-0">
                            <h2 class="text-color-dark font-weight-normal text-6 mb-2">Who <strong class="font-weight-extra-bold">We Are</strong></h2>
                            <!-- <p class="lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit massa enim. Nullam id varius nunc. </p> -->
                            <p class="pe-5 me-5">Our team of dedicated legal and financial professionals wholeheartedly believes that estate planning should be transparent, effective, and accessible to every Virgin Islander. That’s why we've created a platform that combines the best of both worlds: digital simplicity and expert guidance. Our commitment is to empower you to protect your loved ones, achieve peace of mind, and build a lasting legacy on your own terms.</p>
                        </div>
                        <div class="col-sm-8 col-md-6 col-lg-4 offset-sm-4 offset-md-4 offset-lg-2 position-relative mt-sm-5" >

                            <div class="featured-box-background"

                            style="background-image: url({{asset('frontend/img/1.png')}}); background-size: cover; background-position: center;">
                            <img src="{{asset('frontend/img/3.png')}}" width="350" />
                        </div>
                            <!-- <img src="img/01.png" class="img-fluid position-absolute d-none d-sm-block appear-animation" width="250" data-appear-animation="expandIn" data-appear-animation-delay="300"  alt="" />
                           -->
                            <!-- <img src="img/1.png" class="img-fluid position-absolute d-none d-sm-block appear-animation" width="250" data-appear-animation="expandIn" style="top: -33%; left: -29%;" alt="" />
                            <img src="img/3.png" class="img-fluid position-relative appear-animation mb-2" width="250" data-appear-animation="expandIn" data-appear-animation-delay="600" alt="" />
                        -->
                        </div>
                    </div>
                </div>
            </section>

            <hr>


        </div>
@endsection
@section('script')
    <script>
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
