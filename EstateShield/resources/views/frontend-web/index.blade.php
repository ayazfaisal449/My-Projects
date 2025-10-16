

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
		<div role="main" class="main ">

			<div class="container position-relative py-5 container-header" id="home">
				<svg class="custom-svg-style-1" viewBox="0 0 180 470" x="0px" y="0px" width="100%" height="100%">
					<g>
						<path id="shape_one_start" opacity="0.5" fill="#05DA93"
							d="M 847.5703 23.7939 C 847.5703 23.7939 581.8154 -245.1675 394.2842 33.9375 C 305.4043 166.2183 345.0537 358.8125 253.5615 364.6631 C 162.0684 370.5146 129.5303 342.542 70.9883 383.9072 C 3.0254 431.9297 17.8926 499.2158 17.8926 499.2158 L 847.5703 499.2158 L 847.5703 23.7939 Z" />
						<path id="shape_one_end" opacity="0.5" fill="#ddaee7"
							d="m847.5703,24.7939c0,0 -85.7549,-346.9614 -273.2861,-67.8564c149.1201,176.2808 52.7695,313.875 -46.7227,312.7256c-99.4922,-1.1494 -59.0312,107.8789 -117.5732,149.2441c-67.9629,48.0225 -186.0957,167.3086 -207.0957,167.3086l644.6777,-86l0,-475.4219z"
							style="visibility:hidden" />

						<path id="shape_two_start" opacity="0.8" fill="#05DA93"
							d="M 847.5703 239.9771 C 847.5703 239.9771 806.873 141.5913 733.1348 164.937 C 622.249 200.0459 648.416 318.083 566.6426 342.042 C 484.8682 365.999 247.9814 345.0283 168.6406 371.8037 C 89.1008 398.5781 85.5703 499.3408 85.5703 499.3408 L 847.5693 499.3408 L 847.5703 239.9771 Z" />
						<path id="shape_two_end" opacity="0.149" fill="#ddaee7"
							d="m907.5703,89.9771c0,0 29.3027,-9.3858 -95.4355,112.9599c-124.7382,122.3457 -254.7188,64.146 -100.4922,167.105c-45.7734,102.959 -79.6612,61.9863 -209.002,106.7617c-129.3408,44.7754 -218.0703,21.5371 -218.0703,21.5371l761.999,0l0.001,-265.3637z"
							style="visibility:hidden" />
					</g>
				</svg>
				<div class="row align-items-center  pt-4 p-relative z-index-1 mt-5">
					<div class="col-lg-6 pt-lg-0 mt-lg-0 mb-5 mb-lg-0">
						<div class=" text-main mb-0 mt-5">
							<h1 class=" line-height-2 text-7 mb-1 font-weight-bold">	USVI Wills & Trusts Made Simple</h1>
							<!-- <h4 class="mb-md-0 font-weight-normal  mb-xl-1">

							</h4> -->
						</div>


						<div class=" text-main mt-4 ">
							<h2 class="line-height-2 text-6  mb-0">
								Leave A Legacy Not A Mess
							</h2>
						</div>
						<p class="text-3 mb-3  mt-3 mb-md-2">
							Regardless of where you are in your life, MyEstateShield is here to
							provide you with the peace of mind of knowing your affairs are in order.
						</p>
						<p class="text-3 mb-3  mt-3 mb-md-2">
							We've all seen the utter chaos that ensues when someone we know or love passes without a written
							estate plan. Don't leave your loved ones to navigate legal nightmares, family in-fighting
							and financial uncertainty.

						</p>

						<p class="text-3 mb-0">

							A well-crafted estate plan ensures your assets are distributed as you wish, minimizes
							confusion, and provides clear guidance for your family. It's not just about planning for the
							future; it's about securing peace of mind today. Take action now to protect what matters
							most – start getting your estate plan in place today.
						</p>
						<div class="mt-4">
							<a href="{{route('frontend.take.quiz')}}"
								class="btn btn-primary btn-outline btn-rounded font-weight-semibold text-4 btn-px-5 btn-py-2">Get
								Started Now</a>
						</div>
					</div>
					<div class="col-lg-6 text-center mt-5 rounded-4  d-none d-sm-block"
						data-appear-animation="fadeInRightShorter" data-appear-animation-delay="50">
						<img src="{{asset('frontend/img/homepage.png')}}" class="img-fluid rounded-4" alt="" data-plugin-float-element
							data-plugin-options="{'startPos': 'none', 'speed': 8, 'transition': true, 'horizontal': true}" />
					</div>
				</div>
			</div>


			<!-- <section class="section bg-secondary border-0 m-0">
					<div class="container">
						<div class="row align-items-center">
							<div class="col-lg-3 ">
								<h2 class="font-weight-semibold line-height-3 text-6 text-lg-5 text-xl-6 mb-3 mb-lg-0 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="1000">Get your free instant SEO audit now</h2>
							</div>
							<div class="col-lg-9">
								<form class="custom-form-style-1" method="post">
									<div class="row">
										<div class="form-group col-lg-5 mb-lg-0 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="1200">
											<input type="text" class="form-control" value="" placeholder="YOUR WEBSITE URL*" required>
										</div>
										<div class="form-group col-lg-4 mb-lg-0 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="1400">
											<input type="email" class="form-control" value="" placeholder="EMAIL*" required>
										</div>
										<div class="form-group col-lg-3 mb-lg-0 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="1600">
											<input type="submit" class="btn btn-primary btn-outline  text-3 h-100 rounded-0 btn-px-4" value="Get your Report">
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</section> -->
			<div class="row mt-5">
				<div class="col text-center">
					<h2 class=" line-height-2 text-7 mb-1">Who Needs An Estate Plan?</h2>
					<!-- <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">Services</span> -->
				</div>
			</div>
			<div class="container py-5 my-4 second-section" id="about">
				<div class="row align-items-center">
					<div class="col-lg-5 mb-4 mb-md-5 mb-lg-0">
						<div class="featured-boxes featured-boxes-modern-style-1 custom-image-position-1 d-none d-lg-block appear-animation"
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="50"
							data-plugin-options="{'accY': -400}">
							<div class="featured-box py-3">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/demos/seo/generic-1.jpg')}}); background-size: cover; background-position: center;">
								</div>

							</div>
						</div>
						<div class="featured-boxes featured-boxes-modern-style-1 appear-animation"
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="50"
							data-plugin-options="{'accY': -400}">
							<div class="featured-box py-5">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/paren&child.png')}}); background-size: cover; background-position: center;">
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
							data-appear-animation-delay="50">
							<h2 class=" line-height-2 text-7 mb-1">Parents With Minor Children</h2>

						</div>
						<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
							data-appear-animation-delay="50">Embarking on the journey of parenthood is a life-changing
							experience. As a proactive parent, your aspirations for your child(ren)’s well-being drive
							every choice you make. For parents of minors, MyEstateShield offers more than just legal
							documentation, it empowers you to make important decisions that safeguard their future.<a
								onclick="javascript:ShowHide('HiddenDiv')" class="text-decoration-underline"
								style="color: blue;"> Learn more… </a></p>
						<div class="mid" id="HiddenDiv" style="display: none;">
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Nominating Guardians and Trustees</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Selecting guardians and trustees are pivotal decisions
								in your child's journey. Our platform recognizes that your child's well-being hinges on
								these decisions. By empowering you to nominate these individuals methodically (vs
								emotionally), we help you ensure that your child's care and financial security are
								entrusted to those who share your values and intentions.</p>
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Ensuring Continuity</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">We understand that your child's life should experience
								minimal disruptions. MyEstateShield is more than just legal provisions; it's a testament
								to your commitment to their uninterrupted growth. By creating a seamless transition
								plan, you ensure that your child's education, values, financial provision and support
								system remain intact.</p>
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Brightest Future Assurance</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Your child's potential is limitless, and you're
								determined to provide them with the best opportunities. MyEstateShield allows you to
								document your desires for their future and access financial solutions to help make it a
								reality. By offering guidance, solutions, and support, we help you craft a blueprint for
								your child's success.</p>

						</div>
					</div>
				</div>
			</div>

			<div class="container py-5 my-4 second-section" id="about">
				<div class="row align-items-center">
					<div class="col-lg-7 ps-lg-5">
						<div class="appear-animation" data-appear-animation="fadeInUpShorter"
							data-appear-animation-delay="50">
							<h2 class=" line-height-2 text-7 mb-1">Parent With Adult Children & Grandchildren</h2>
							<!-- <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">
								We allow our customers to create their wills online.</span> -->
						</div>
						<p class="pb-3 mb-4 appear-animation" data-appear-animation="fadeInUpShorter"
							data-appear-animation-delay="800">As parents with adult children and beloved grandchildren,
							you have become the torchbearers of your family's legacy by creating a roadmap for
							prosperity and continuity. MyEstateShield doesn't just capture legal matters; it's a
							testament to your commitment to preserving your family's values and ensuring a harmonious
							future. We understand that your primary focus is on nurturing generational bonds and leaving
							a lasting impact. <a onclick="javascript:ShowHideOne('HiddenDiv-one')"
								class="text-decoration-underline" style="color: blue;"> Learn more… </a></p>
						<div class="middle" id="HiddenDiv-one" style="display: none;">
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Crafting a Multigenerational Blueprint</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Your role is not just about today; it's about the
								legacy you leave behind. Our platform acknowledges the complexity of multigenerational
								relationships. By enabling you to create a comprehensive estate plan, we help you ensure
								that your adult children, grandchildren, and their future needs are accounted for.</p>
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Ensuring a Seamless Transition</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">MyEstateShield involves tools to ensure your assets
								get to future generations without necessary and costly delays of probate court
								procedures. In addition, by documenting your wishes for care, education, resources and
								philanthropic objectives that you wish to impart, you’ll ensure a seamless transition
								for generations to come.</p>
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Perpetuating Family Values</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Your values have been the cornerstone of your family.
								Our platform understands the significance of this continuity. MyEstateShield offers you
								an easy way to express your wishes in a manner that reflects the values that drive you.
							</p>

						</div>
					</div>
					<div class="col-lg-5 mb-4 mb-md-5 mb-lg-0">
						<div class="featured-boxes featured-boxes-modern-style-1 custom-image-position-1 d-none d-lg-block appear-animation"
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="50"
							data-plugin-options="{'accY': -400}">
							<div class="featured-box py-3">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/children&adult.png')}}); background-size: cover; background-position: center;">
								</div>
								<div class="box-content px-lg-4 px-xl-5 py-lg-5 m-5"></div>
							</div>
						</div>
						<div class="featured-boxes featured-boxes-modern-style-1 appear-animation"
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="50">
							<div class="featured-box py-5">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/parent&adult.jpg')}}); background-size: cover; background-position: center;">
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




			<div class="container py-5 my-4 second-section" id="about">
				<div class="row align-items-center">
					<div class="col-lg-5 mb-4 mb-md-5 mb-lg-0">
						<div class="featured-boxes featured-boxes-modern-style-1 custom-image-position-1 d-none d-lg-block appear-animation"
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="50"
							data-plugin-options="{'accY': -400}">
							<div class="featured-box py-3">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/demos/seo/generic-1.jpg')}}); background-size: cover; background-position: center;">
								</div>
								<div class="box-content px-lg-4 px-xl-5 py-lg-5 m-5"></div>
							</div>
						</div>
						<div class="featured-boxes featured-boxes-modern-style-1 appear-animation"
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="50">
							<div class="featured-box py-5">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/essentialworker.jpg')}}); background-size: cover; background-position: center;">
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
							data-appear-animation-delay="600">
							<h2 class="line-height-1 text-7  mb-1 ">The Essential Worker</h2>
							<!-- <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">
								We allow our customers to create their wills online.</span> -->
						</div>
						<p class="pb-3 mb-4 appear-animation" data-appear-animation="fadeInUpShorter"
							data-appear-animation-delay="50">Essential workers like you are the heartbeat of our
							communities. Due to your demanding work schedules, you have limited time for personal
							affairs. We've designed our platform to streamline the estate planning process and offer you
							the security you deserve, both simply and efficiently.<a
								onclick="javascript:ShowHideTwo('HiddenDiv-two')" class="text-decoration-underline"
								style="color: blue;"> Learn more… </a> </p>
						<div class="middle-one" id="HiddenDiv-two" style="display: none;">
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Streamlining Your Efforts</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">We know balancing essential work and personal affairs
								is a difficult feat due to your demanding work schedule. Your time is extremely
								valuable, and so is your family's future. By providing a digital platform for estate
								planning services from any laptop or smartphone, we help you ensure that safeguarding
								your loved ones doesn't overly consume your scarce time. Simply share your preferences
								on our user-friendly onboarding portal and we’ll take care of the rest. </p>
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Simplifying the Process </h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">MyEstateShield simplifies estate planning, offering
								USVI compliant step-by-step guidance that respects your demanding schedule. In addition,
								the "Best of Both Worlds" feature included in each plan, offers tailored guidance from
								our experienced team of legal and financial experts allows you to make informed
								decisions for your family’s future.</p>
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Ensuring Your Loved Ones' Security</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="50">Your dedication shines in everything you do, including
								planning for your family's future. By creating MyEstateShield plan, you are investing in
								your family's well-being without sacrificing your demanding schedule. </p>

						</div>
					</div>


				</div>
			</div>

			<div class="container  second-section" id="about">
				<div class="row align-items-center">
					<div class="col-lg-7 ps-lg-5">
						<div class="appear-animation" data-appear-animation="fadeInUpShorter"
							data-appear-animation-delay="600">
							<h2 class=" line-height-2 text-7 mb-1">
								The Business or Property Owner</h2>
							<!-- <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">
								We allow our customers to create their wills online.</span> -->
						</div>
						<p class="pb-3 mb-4 appear-animation" data-appear-animation="fadeInUpShorter"
							data-appear-animation-delay="800">As a wealth builder, your focused pursuit of the bigger
							picture has taken you this far. Along the journey, ensuring your family's well-being has
							always been a priority. We recognize the complexities you navigate and your aspiration for a
							lasting legacy after all of your sacrifice and success. MyEstateShield is designed to help
							you simply tailor your estate plan to align with your unique needs, coupled with expert
							advice to guide you along the way.<a onclick="javascript:ShowHideThree('HiddenDiv-three')"
								class="text-decoration-underline" style="color: blue;"> Learn more… </a></p>
						<div class="middle-one" id="HiddenDiv-three" style="display: none;">
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="800">Securing Multigenerational Wealth</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="800">Your financial acumen shapes your family's trajectory.
								Our expert advisors recognize the nuances of wealth building and transfer. By offering
								tailored estate planning services, we ensure that your wealth continues to benefit your
								family for generations. </p>
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="800">Aligning Wealth and Legacy </h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="800">Your financial acumen shapes your family's trajectory.
								Our expert advisors recognize the nuances of wealth building and transfer. By offering
								tailored estate planning services, we ensure that your wealth continues to benefit your
								family for generations. </p>
							<h2 class=" line-height-2 text-4  mb-0" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="800">Crafting a Indelible Impact</h2>
							<p class=" appear-animation" data-appear-animation="fadeInUpShorter"
								data-appear-animation-delay="800">Your commitment to financial growth extends far beyond
								numbers; it's about the legacy you leave. MyEstateShield provides tools to ensure that
								your family's values, aspirations, and financial security are interconnected. By
								creating a comprehensive plan, you’ll ensure that your wealth continues to bless the
								people and causes you love. </p>

						</div>
					</div>
					<div class="col-lg-5 mb-4 mb-md-5 mb-lg-0">
						<div class="featured-boxes featured-boxes-modern-style-1 custom-image-position-1 d-none d-lg-block appear-animation"
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="200"
							data-plugin-options="{'accY': -400}">
							<div class="featured-box py-3">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/essentialworker.jpg')}}); background-size: cover; background-position: center;">
								</div>
								<div class="box-content px-lg-4 px-xl-5 py-lg-5 m-5"></div>
							</div>
						</div>
						<div class="featured-boxes featured-boxes-modern-style-1 appear-animation"
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="400">
							<div class="featured-box py-5">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/owner.jpg')}}); background-size: cover; background-position: center;">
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
			<div class="container py-5 my-4 second-section" id="about">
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
							data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="400">
							<div class="featured-box py-5">
								<div class="featured-box-background"
									style="background-image: url({{asset('frontend/img/careGiver.jpg')}}); background-size: cover; background-position: center;">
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
							data-appear-animation-delay="600">
							<h2 class=" line-height-2 text-7 mb-1">The Caregiver</h2>
							<!-- <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">
								We allow our customers to create their wills online.</span> -->
						</div>
						<p class="pb-3 mb-4 appear-animation" data-appear-animation="fadeInUpShorter"
							data-appear-animation-delay="800">Providing care and support for your elderly parent or
							loved one with special needs is an enormous and often thankless responsibility. It also presents
							unique challenges. Our platform is designed to ease your journey, offering tailored estate
							planning solutions that address your loved one’s well-being. With MyEstateShield , you can
							create comprehensive legal documents to ensure their future security and comfort. From
							guardianship arrangements to specialized instructions, we're here to support you in
							safeguarding your loved one's care while providing the peace of mind you both deserve. Start
							MyEstateShield today and navigate the future with confidence.</p>

					</div>
				</div>
			</div>
			<hr>

			<div class="container py-5 mb-5" id="solutions">
				<div class="row">
					<div class="col text-center">
						<h2 class=" line-height-2 text-7 mb-1">USVI Estate Planning At Your Finger Tips</h2>
						<!-- <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">Services</span> -->
					</div>
				</div>
				<div class="content-grid">
					<div class="row  text-center">
						<div class="col-md-6 col-lg-4  flex-column p-5">
							<span class="material-symbols-outlined" style="color: #ff9900; font-size: 80px;">
								quick_reference_all
							</span>
							<h3 class="font-weight-semibold text-transform-none text-5 mb-3">Best-Of-Both-Worlds</h3>
							<p class="mb-0">We seamlessly blend digital speed and convenience with expert advice and
								support throughout the estate planning experience. </p>
						</div>
						<div class="col-md-6 col-lg-4  flex-column p-5">
							<span class="material-symbols-outlined" style="color: #ff9900; font-size: 80px;">
								contact_support
							</span>
							<h3 class="font-weight-semibold text-transform-none text-5 mb-3">Cover All Angles</h3>
							<p class="mb-0">With each MyEstateShield plan, our team of experts is by your side, guiding
								you through both the legalities and money matters of your estate plan.</p>
						</div>
						<div class="col-md-6 col-lg-4  flex-column p-5">
							<span class="material-symbols-outlined" style="color: #ff9900; font-size: 80px;">
								payments
							</span>
							<h3 class="font-weight-semibold text-transform-none text-5 mb-3">Affordable Prices & Payment
								Plans
							</h3>
							<p class="mb-0">Your estate planning, your budget. Dive into our affordable options and
								hassle-free monthly payment plans.</p>
						</div>

					</div>
				</div>
			</div>

		</div>


		<div class="jutify-content-center text-center py-5" style="background-color: #20639b14" id="pricing">
			<h2 class=" line-height-2 text-7 mb-1">Leave Your Affairs In Order Not Chaos</h2>
			<!-- <p class=" text-transform-none text-2-3 mb-3">Select the product that's right for you and create an account.</p> -->

			<h6 class="font-weight-semibold line-height-2 text-4-5 mb-3">Which Estate Plan Is Best For You?</h6>
			<div class="box-container mb-3">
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
			<!-- <h6 class="font-weight-semibold line-height-2 text-4-5 mb-1">Get the peace of mind you deserve.</h6> -->
			<!-- <p class=" text-transform-none text-3-4 mb-3 mt-3">Find out by taking a sample quiz</p> -->
			<a data-hash data-hash-offset="0" href="{{route('frontend.take.quiz')}}"
				class="btn btn-primary btn-outline btn-rounded font-weight-semibold text-4 btn-px-5 btn-py-2 mt-3">Take
				the quiz</a>
		</div>


		<div class="container py-4 mt-5 mb-5">

			<div class="row">
				<div class="col">

					<h2 class="font-weight-normal text-7 mb-2">Frequently Asked Questions </h2>
					<!-- <p class="lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur pellentesque
						neque eget diam posuere porta. Quisque ut nulla at nunc <a href="#">vehicula</a> lacinia. Proin
						adipiscing porta tellus, ut feugiat nibh adipiscing sit amet. In eu justo a felis faucibus
						ornare vel id metus. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere
						cubilia Curae; In eu libero ligula.</p> -->



					<div class="toggle toggle-primary m-0" data-plugin-toggle>


						<section class="toggle">
							<a class="toggle-title">About Estate Planning In General </a>
							<div class="toggle-content mx-3">
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0"> What is estate
									planning?</h6>
								<p class="mx-1">Estate planning involves crafting a comprehensive strategy to manage
									assets after your passing. It's about securing your family's future and minimizing
									legal complexities.</p>

								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0">Why do I need an estate plan?</h6>
								<p class="mx-1">Estate planning secures your family's financial well-being, protects your assets, minimizes
                                     taxes, and lets you dictate decisions as well as decision-makers if you're incapacitated.</p>

								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0">When should I start estate planning?</h6>
								<p class="mx-1">Certain key life events such as starting a family, marriage, divorce, or acquiring substantial
                                     assets can often be triggers for estate planning. Remember, it’s never too early to start your estate plan ... but it can be too late. Death is unpredictable, and dying without a plan in place can have very terrible consequences. </p>

								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0">What documents are included in an estate plan?</h6>
								<p class="mx-1">Common documents include wills, living wills, trusts, powers of
									attorney, and beneficiary designations on accounts.</p>
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0">Can I do estate
									planning on my own?</h6>
								<p class="mx-1">While some aspects can be done independently, expert guidance ensures
									your plan is legally compliant, tax-efficient, and personalized. This is where our
									Best-Of-Both-Worlds feature shines because our platform blends digital convenience
									and efficiency with expert guidance from our legal and financial advisors. </p>
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0"> Can't I just write a will or trust myself?</h6>
								<p class="mx-1">When it comes to writing estate documents, what you don't know can hurt you and your family. Getting
                                     professionally drafted estate documents ensures legal compliance. In addition, seeking expert guidance to help
                                      you navigate through critical decisions is priceless. For these reasons, we strongly recommend and provide legal
                                       and financial experts with every MyEstateShield plan to ensure you get it right.</p>
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0">What happens if I
									don't have an estate plan?</h6>
								<p class="mx-1">Without a plan, assets may be distributed according to state laws
									through a process called probate. This can become a time-consuming and costly legal
									mess.</p>
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0"> What Is Probate & Why
									Should It Be Avoided?</h6>
								<p class="mx-1">Probate is the legal process that validates a will, assesses an estate's
									assets and debts, and oversees the distribution of assets to beneficiaries. It's
									supervised by a court to ensure a fair execution of the deceased person's wishes.
									Probate can be time-consuming, costly, and public. It may lead to family disputes
									and substantial delays in asset distribution. Avoiding probate through trusts and
									other strategies can expedite the transfer of assets, minimize legal fees, and
									maintain privacy. Personal consultation with attorneys and financial advisors
									included in MyEstateShield can help you navigate these probate avoidance strategies
									based on your specific situation.
								</p>

							</div>
						</section>

						<section class="toggle">
							<a class="toggle-title">About MyEstateShield </a>
							<div class="toggle-content mx-3">
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0"> Is this legally binding? </h6>
								<p class="mx-1">MyEstateShield plan documents are built by USVI attorneys and customized by you.
                                     Every plan is legally compliant, based on the laws of The United States Virgin Islands. In addition,
                                      you’ll receive expert personal guidance from locally licensed attorneys and financial advisors.
                                       To ensure your estate plan documents are legally binding, carefully review and sign the documents
                                        along with the witnesses you select. When it comes to a MyEstateShield trust plan, to make your
                                         trust effective, it must be “funded”. This is done by having assets titled in the name of the
                                          trust or by designating the trust as a beneficiary of certain assets (e.g. real estate, vehicles, bank accounts,
                                           life insurance policies, investment accounts, retirement accounts, etc.). Detailed instructions on “funding”
                                            your trust are included in the MyEstateShield trust package.</p>

								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0">Is the app complex for beginners?<h6>
								<p class="mx-1">MyEstateShield’s intuitive interface and step-by-step guidance make estate planning easy,
                                     even for beginners. You'll confidently navigate the process with our legal and financial expert support backing you up.</p>
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0">How long does the process take?</h6>
								<p>Your estate plan is a serious exercise and requires intention and thoughtfulness. It typically takes
                                     most people about 45-60 minutes to complete their onboarding profile. This involves telling us about yourself,
                                      your loved ones, and your assets, as well as, making decisions about your wishes. If you need to take a break,
                                       you can save your progress and come back later to complete it without a problem.</p>
                                       <p>After you've completed your onboarding profile, you, your assigned attorney, and your financial advisor will
                                         collaborate to finalize the plan. We aim to have your documents completed in 1 week after the consultations and
                                          supporting documents are provided.</p>
                                          <p>In your MyEstateShield portal, you can track the progress and action items to complete your plan. It is very
                                             important that you perform any agreed-upon tasks and provide any additional information requested as quickly as possible to avoid delays.</p>
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0"> How is my information
									secured?</h6>
								<p class="mx-1">MyEstateShield employs best-in-class encryption, ensuring your data is
									kept safe. We employ a multi-layered security infrastructure to protect your
									personal information throughout the planning journey.</p>
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0"> Are payment plans
									available?</h6>
								<p class="mx-1">MyEstateShield offers affordable plans and flexible payment options that
									cater to various needs. We offer payment plans to align with our mission to make
									estate planning and settlement affordable and accessible for every Virgin Islander.
									That said, the included expert guidance offers long-term benefits in tax/legal
									savings and accurate asset distribution that far outweigh the costs.</p>
								<h6 class="font-weight-semibold line-height-2 text-4-5 mt-1 mb-0">Can an estate plan be changed?</h6>
								<p class="mx-1">Certainly. Life changes, and so should your plan. A marriage, new child, adoption, divorce,
                                     new assets, or death of a key person among many other factors can trigger a need for a change to your estate plan.
                                      Having regular check-ins with your financial advisor and attorney is advisable to ensure your estate plan stays
                                       aligned with your goals and life circumstances. One annual review is included in your purchase of a MyEstateShield
                                        estate plan. Thereafter, annual estate reviews and unlimited plan changes are just a few of the fantastic benefits
                                         of our MyEstateGuard® program exclusively for customers of MyEstateShield to obtain ongoing estate protection.
                                          When changes are needed, just reach out to us and we’ve got your back.</p>


							</div>
						</section>






					</div>

				</div>

			</div>

		</div>

		<hr class="solid my-5">
		<!-- <div class="container py-4 my-5" id="news">
			<div class="row">
				<div class="col text-center">
					<h2 class=" line-height-2 text-7 mb-3">Resources</h2>

				</div>
			</div>
			<div class="row">
				<div class="col-md-4 mb-5 mb-md-0">
					<article>
						<a href="{{route('frontend.resource.detail')}}" class="text-decoration-none">
							<span class="thumb-info thumb-info-no-borders custom-thumb-info-style-1 pb-2 mb-2 mb-md-4">
								<span class="thumb-info-wrapper">
									<img src="{{asset('frontend/img/free-will-6.jpg')}}" class="img-fluid" alt="">

								</span>
							</span>
						</a>
						<h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="#"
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

								</span>
							</span>
						</a>
						<h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="#"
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

								</span>
							</span>
						</a>
						<h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-2"><a href="#"
								class="text-color-dark text-decoration-none">Before
								Writing a Will - 7 Things You Must Know</a></h2>
						<p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi facilisis, tortor
							vel euismod elementum, sapien risus...</p>
					</article>
				</div>
			</div>
			<div class="row mt-5">
				<div class="col text-center">
					<a href="{{route('frontend.resources')}}"
						class="btn btn-primary btn-outline btn-rounded font-weight-semibold text-4 btn-px-5 btn-py-2">View
						More</a>
				</div>
			</div>
		</div> -->

		<!-- <section class="section border-0 m-0">
					<div class="container">
						<div class="row">
							<div class="col">
								<div class="owl-carousel owl-theme carousel-center-active-item mb-0" data-plugin-options="{'responsive': {'0': {'items': 1}, '476': {'items': 1}, '768': {'items': 5}, '992': {'items': 5}, '1200': {'items': 5}}, 'autoplay': true, 'autoplayTimeout': 1000, 'stagePadding': 0, 'dots': false, 'nav': false}">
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
					<h2 class=" text-center text-7 mb-4">Get a Quote</h2>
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
@endsection
@section('script')
    	<script>
		function ShowHide(divId) {
			if (document.getElementById(divId).style.display == 'none') {
				document.getElementById(divId).style.display = 'block';
			}
			else {
				document.getElementById(divId).style.display = 'none';
			}
		}
		function ShowHideOne(divId) {
			if (document.getElementById(divId).style.display == 'none') {
				document.getElementById(divId).style.display = 'block';
			}
			else {
				document.getElementById(divId).style.display = 'none';
			}
		}
		function ShowHideTwo(divId) {
			if (document.getElementById(divId).style.display == 'none') {
				document.getElementById(divId).style.display = 'block';
			}
			else {
				document.getElementById(divId).style.display = 'none';
			}
		}
		function ShowHideThree(divId) {
			if (document.getElementById(divId).style.display == 'none') {
				document.getElementById(divId).style.display = 'block';
			}
			else {
				document.getElementById(divId).style.display = 'none';
			}
		}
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

<body data-plugin-scroll-spy data-plugin-options="{'target': '#header'}">

