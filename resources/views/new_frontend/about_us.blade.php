@extends('new_frontend.layouts.master')

@section('title','About Us')

@section('content')

    <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->

         <!----page header----->
         <div class="page_header_default style_one ">
            <div class="parallax_cover">
               <img src="{{ asset('assets/new_frontend/assets/images/banner.webp') }}"  alt="bg_image" class="cover-parallax">
            </div>
            <div class="page_header_content">
               <div class="auto-container">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="banner_title_inner">
                           <div class="title_page">
                              About Us
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="breadcrumbs creote">
                           <ul class="breadcrumb m-auto">
                              <li><a href="{{ url('/') }}">Home</a> </li>
                              <li class="active">About Us</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!----page header----->
         <!--===============PAGE CONTENT==============-->
         <!--===============PAGE CONTENT==============-->
         <div id="content" class="site-content ">
            <!---about--->
            <section class="about-section">
               <!--===============spacing==============-->
               <div class="pd_top_90"></div>
               <!--===============spacing==============-->
               <div class="container">
                  <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="title_all_box style_seven  dark_color">
                            <div class="title_sections">
                                <div class="before_title">
                                    ABOUT US
                                </div>
                                <div class="title">Welcome to the Techno Track</div>
                                <div class="small_text_sub">About Us</div>
                                <p class="description_text">
                                    At Techno Track, we are more than just a GPS tracking company; we are your trusted partner on the road to safety, security, and efficiency. Established with a commitment to deliver top-tier tracking solutions, we have been dedicatedly serving individuals and businesses since our inception. With a deep understanding of the vital role that real-time monitoring plays in today's world, we have consistently strived to offer innovative, reliable, and user-friendly GPS tracking services.
                                </p>
                            </div>
                        </div>
                        <!--===============spacing==============-->
                        <div class="pd_bottom_20"></div>
                        <!--===============spacing==============-->
                        <div class="icon_carousel_box_all">
                            <div class="owl_dots_block theme_carousel owl-theme owl-carousel"
                                data-options='{"loop": true, "margin": 20, "autoheight":true, "lazyload":true, "nav": false, "dots": true, "autoplay": true, "autoplayTimeout": 7000, "smartSpeed": 1800, "responsive":{ "0" :{ "items": "1" }, "768" :{ "items" : "3" } , "1000":{ "items" : "1" }}}'>
                                <div class="icon_caro type_one">
                                    <div class="icon">
                                        <img src="{{ asset('assets/new_frontend/assets/images/shooting-target.png') }}" class="img-fluid svg_image"
                                            alt="icon png" />
                                    </div>
                                    <div class="text">
                                        <h2>
                                            <a href="#">
                                                Our Mision
                                            </a>
                                        </h2>
                                        <p>
                                            At Techno Track, our mission is to provide cutting-edge GPS tracking solutions that empower individuals and businesses to monitor, manage, and secure their assets with precision and ease. We are dedicated to simplifying and enhancing the world of tracking technology, making it accessible and reliable for all our valued clients.
                                        </p>
                                    </div>
                                </div>

                                <div class="icon_caro type_one">
                                    <div class="icon">
                                        <img src="{{ asset('assets/new_frontend/assets/images/focus.png') }}" class="img-fluid svg_image"
                                            alt="icon png" />
                                    </div>
                                    <div class="text">
                                        <h2>
                                            <a href="#">
                                                Our Vision
                                            </a>
                                        </h2>
                                        <p>
                                            Our vision is to revolutionize GPS tracking, ensuring it becomes an indispensable tool for individuals and businesses worldwide. We aspire to lead the industry by consistently delivering cutting-edge technology that enhances safety, security, and efficiency. Our vision is to redefine GPS tracking for a safer and more connected world.
                                        </p>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                       <div class="image_boxes style_two">
                          <img src="{{ asset('assets/new_frontend/assets/images/shape-1.png') }}" class="background_image" alt="image">
                          <div class="image one">
                             <img src="{{ asset('assets/new_frontend/assets/images/about1.webp') }}" class="img-fluid" alt="image">
                          </div>
                          <div class="image two">
                             <img src="{{ asset('assets/new_frontend/assets/images/about2.webp') }}" class="img-fluid" alt="image">
                          </div>
                       </div>
                    </div>
                  </div>
               </div>
               <!--===============spacing==============-->
               <div class="pd_bottom_70"></div>
               <!--===============spacing==============-->
            </section>
            <!---about end--->

            <section class="service-section bg_light_1">
                <!--===============spacing==============-->
                <div class="pd_top_80"></div>
                <!--===============spacing==============-->
                <div class="container">
                   <div class="row align-items-end">
                      <div class="col-lg-8">
                         <div class="title_all_box style_one">
                            <div class="title_sections">
                               <h2 class="title">Vehicles We Track</h2>
                               <p>Discover the wide array of vehicles we monitor, including commercial fleets and personal vehicles, all designed to provide real-time insights for enhanced safety and security.</p>
                            </div>
                         </div>
                      </div>
                      <div class="col-lg-4">
                         <div class="theme_btn_all color_one text-md-end">
                            <a href="{{ route('price_list') }}" target="_blank" rel="nofollow" class="theme-btn one">View All Packages</a>
                            <!--===============spacing==============-->
                            <div class="pd_bottom_30"></div>
                            <!--===============spacing==============-->
                         </div>
                      </div>
                      <!--===============spacing==============-->
                      <div class="pd_bottom_20"></div>
                      <!--===============spacing==============-->
                   </div>
                </div>
                <div class="row">
                   <div class="col-xxl-1 hidden-xl"></div>
                   <div class="col-xxl-10 col-xl-12">
                      <div class="service_caro_section carousel style_one">
                         <div class="swiper-container swiper-initialized swiper-horizontal swiper-free-mode swiper-backface-hidden" data-swiper="{
                            &quot;autoplay&quot;: {
                              &quot;delay&quot;: 6000
                            },
                            &quot;freeMode&quot;: true,
                            &quot;loop&quot;: true,
                            &quot;speed&quot;: 1000,
                            &quot;centeredSlides&quot;: false,
                            &quot;slidesPerView&quot;: 4,
                            &quot;spaceBetween&quot;: 0,
                            &quot;pagination&quot;: {
                              &quot;el&quot;: &quot;.swiper-pagination&quot;,
                              &quot;clickable&quot;: true
                            },

                            &quot;breakpoints&quot;: {
                               &quot;1200&quot;: {
                                  &quot;slidesPerView&quot;: 4
                               },
                               &quot;1024&quot;: {
                                &quot;slidesPerView&quot;: 4
                               },
                              &quot;768&quot;: {
                                &quot;slidesPerView&quot;: 3
                              },
                              &quot;576&quot;: {
                                &quot;slidesPerView&quot;: 1
                              },
                              &quot;0&quot;: {
                                &quot;slidesPerView&quot;: 1
                              }
                            }
                          }">
                            <div class="swiper-wrapper" id="swiper-wrapper-b32aec22532166aa" aria-live="off" style="transition-duration: 0ms; transform: translate3d(-656.5px, 0px, 0px);">
                               <div class="swiper-slide" role="group" aria-label="1 / 6" data-swiper-slide-index="0" style="width: 328.25px;">
                                  <div class="service_carousel style_one">
                                     <div class="image">
                                        <div class="overlay"></div>
                                        <img width="700" height="500" src="{{ asset('assets/new_frontend/assets/images/excahavtor.webp') }}" class="attachment-creote-service-image size-creote-service-image" alt="img">
                                     </div>
                                     <div class="content">
                                        <h2 class="title_service"><a href="{{ route('price_list') }}" rel="bookmark">Excavators</a></h2>
                                     </div>
                                  </div>
                               </div>
                               <div class="swiper-slide swiper-slide-prev" role="group" aria-label="2 / 6" data-swiper-slide-index="1" style="width: 328.25px;">
                                  <div class="service_carousel style_one">
                                     <div class="image">
                                        <div class="overlay"></div>
                                        <img width="500" height="500" src="{{ asset('assets/new_frontend/assets/images/aboutbus.webp') }}" class="attachment-creote-service-image size-creote-service-image" alt="img">
                                     </div>
                                     <div class="content">
                                        <h2 class="title_service"><a href="{{ route('price_list') }}" rel="bookmark">Buses</a></h2>
                                     </div>
                                  </div>
                               </div>
                               <div class="swiper-slide swiper-slide-active" role="group" aria-label="3 / 6" data-swiper-slide-index="2" style="width: 328.25px;">
                                  <div class="service_carousel style_one">
                                     <div class="image">
                                        <div class="overlay"></div>
                                        <img width="500" height="500" src="{{ asset('assets/new_frontend/assets/images/pickup.webp') }}" class="attachment-creote-service-image size-creote-service-image" alt="img">
                                     </div>
                                     <div class="content">
                                        <h2 class="title_service"><a href="{{ route('price_list') }}" rel="bookmark">Trucks</a></h2>
                                     </div>
                                  </div>
                               </div>
                               <div class="swiper-slide swiper-slide-next" role="group" aria-label="4 / 6" data-swiper-slide-index="3" style="width: 328.25px;">
                                  <div class="service_carousel style_one">
                                     <div class="image">
                                        <div class="overlay"></div>
                                        <img width="500" height="500" src="{{ asset('assets/new_frontend/assets/images/r15.webp') }}" class="attachment-creote-service-image size-creote-service-image" alt="img">
                                     </div>
                                     <div class="content">
                                        <h2 class="title_service"><a href="{{ route('price_list') }}" rel="bookmark">Motorcycles</a></h2>
                                     </div>
                                  </div>
                               </div>

                               <div class="swiper-slide" role="group" aria-label="5 / 6" data-swiper-slide-index="4" style="width: 328.25px;">
                                  <div class="service_carousel style_one">
                                     <div class="image">
                                        <div class="overlay"></div>
                                        <img loading="lazy" width="500" height="500" src="{{ asset('assets/new_frontend/assets/images/cng.webp') }}" class="attachment-creote-service-image size-creote-service-image" alt="img">
                                     </div>
                                     <div class="content">
                                        <h2 class="title_service"><a href="{{ route('price_list') }}" rel="bookmark">CNG</a></h2>
                                     </div>
                                  </div>
                               </div>
                               <div class="swiper-slide" role="group" aria-label="6 / 6" data-swiper-slide-index="5" style="width: 328.25px;">
                                  <div class="service_carousel style_one">
                                     <div class="image">
                                        <div class="overlay"></div>
                                        <img width="500" height="500" src="{{ asset('assets/new_frontend/assets/images/aboutcar.webp') }}" class="attachment-creote-service-image size-creote-service-image" alt="img">
                                     </div>
                                     <div class="content">
                                        <h2 class="title_service"><a href="{{ route('price_list') }}" rel="bookmark">Cars</a></h2>
                                     </div>
                                  </div>
                               </div>

                            </div>
                            <div class="p_pagination">
                               <div class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 1"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 2"></span><span class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button" aria-label="Go to slide 3" aria-current="true"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 4"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 5"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 6"></span></div>
                            </div>

                         <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                      </div>
                   </div>
                   <div class="col-xxl-1 hidden-xl"></div>
                </div>
                <!--===============spacing==============-->
                <div class="pd_bottom_80"></div>
                <!--===============spacing==============-->
             </section>

            <!---service--->
            <section class="feature-section">
                <!--===============spacing==============-->
                <div class="pd_top_90"></div>
                <!--===============spacing==============-->
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="title_all_box style_seven text-center dark_color">
                                <div class="title_sections">
                                    <div class="before_title">
                                        Our Journey
                                    </div>
                                    <div class="small_text_sub">Our Journey</div>
                                    <div class="title"> Connecting Bangladesh</div>
                                    <p class="description_text">
                                        At Techno Track, we've embarked on a unique journey marked by innovation and unwavering commitment. Our distinctive path in the GPS tracking industry has been defined by a relentless pursuit of excellence and a mission to redefine what's possible.
                                    </p>
                                </div>
                                <!--===============spacing==============-->
                                <div class="pd_bottom_30"></div>
                                <!--===============spacing==============-->
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="icon_box_new_box type_two ">
                                <span class="borders"></span>
                                <div class="icon_box">
                                    <img src="{{ asset('assets/new_frontend/assets/images/car.png') }}" class="img-fluid svg_image" alt="icon png">
                                    <span class="icon_bg_rotate"></span>
                                </div>
                                <div class="content">
                                    <h2>
                                        <a href="javascript:void(0)">Public Transport</a>
                                    </h2>
                                    <p>We are connected more than 4,230 Public Transport in Bangladesh</p>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="icon_box_new_box type_two ">
                                <span class="borders"></span>
                                <div class="icon_box">
                                    <img src="{{ asset('assets/new_frontend/assets/images/customer-service.png') }}" class="img-fluid svg_image" alt="icon png">
                                    <span class="icon_bg_rotate"></span>
                                </div>
                                <div class="content">
                                    <h2>
                                        <a href="javascript:void(0)">Happy Clients</a>
                                    </h2>
                                    <p>We have more than 1,884 Happy Clients in Bangladesh</p>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="icon_box_new_box type_two ">
                                <span class="borders"></span>
                                <div class="icon_box">
                                    <img src="{{ asset('assets/new_frontend/assets/images/skyline.png') }}" class="img-fluid svg_image" alt="icon png">
                                    <span class="icon_bg_rotate"></span>
                                </div>
                                <div class="content">
                                    <h2>
                                        <a href="javascript:void(0)">Cities covered</a>
                                    </h2>
                                    <p>We Covered more than 65 City in Bangladesh</p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--===============spacing==============-->
                <div class="pd_bottom_80"></div>
                <!--===============spacing==============-->
            </section>
            <!---service end--->
            <section class="expertise">
                <div class="area_of_expertise">
                   <div class="simpleParallax">
                      <img src="{{ asset('assets/new_frontend/assets/images/about4.webp') }}" class="cover-parallax" alt="image">
                   </div>
                   <div class="title_and_video">
                      <div class="auto-container">
                         <div class="row">
                            <div class="col-lg-4">
                            </div>
                            <div class="col-lg-2"></div>
                            <div class="col-lg-6">
                               <div class="title_all_box style_one text-end">
                                  <div class="title_sections">
                                     <h2>Our Trailblazing GPS Journey</h2>
                                     <p>Join us on a remarkable journey through innovation, where we've transformed the GPS tracking landscape. Our trailblazing approach has brought unparalleled precision and security to countless vehicles and assets. With an unwavering focus on customer satisfaction and cutting-edge technology, we're shaping the future of GPS tracking. At Techno Track, our journey is your journey, as we navigate tomorrow together.</p>
                                  </div>
                                  <div class="theme_btn">
                                     <a href="{{ route('about_us') }}" class="theme-btn one">Read more</a>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="expertise">
                      <div class="auto-container">
                         <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 expertise_box">
                               <div class="step_number">
                                  <h1>01.</h1>
                               </div>
                               <h2 class="title"><a href="javascript:void(0)">Innovation at the Core</a>
                               </h2>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 expertise_box">
                               <div class="step_number">
                                  <h1>02.</h1>
                               </div>
                               <h2 class="title">
                                  <a href="javascript:void(0)">Customer-Centric Approach</a>
                               </h2>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 expertise_box">
                               <div class="step_number">
                                  <h1>03.</h1>
                               </div>
                               <h2 class="title">
                                  <a href="javascript:void(0)">Trailblazing Progress</a>
                               </h2>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </section>
             <!--===============spacing==============-->
             <div class="pd_bottom_80"></div>
             <!--===============spacing==============-->
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->

@endsection
