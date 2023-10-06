@extends('new_frontend.layouts.master')

@section('title','Pricing Plan')

@section('content')

    <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
            <div class="page_header_default style_one ">
                <div class="parallax_cover">
                   <div class="simpleParallax"><img src="{{ asset('assets/new_frontend/assets/images/banner.webp') }}" alt="bg_image"
                         class="cover-parallax">
                    </div>
                </div>
                <div class="page_header_content">
                   <div class="auto-container">
                      <div class="row">
                         <div class="col-md-12">
                            <div class="banner_title_inner">
                               <div class="title_page">
                                  Pricing Packages
                               </div>
                            </div>
                         </div>
                         <div class="col-lg-12">
                            <div class="breadcrumbs creote">
                               <ul class="breadcrumb m-auto">
                                  <li><a href="{{ url('/') }}">Home</a></li>
                                  <li class="active">Pricing Packages</li>
                               </ul>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!----header----->
             <!----page-CONTENT----->
             <div id="content" class="site-content ">
                <!--tab section-->
                <section class="tab-section">
                   <!--===============spacing==============-->
                   <div class="pd_top_90"></div>
                   <!--===============spacing==============-->
                   <div class="container">
                      <div class="row">
                         <div class="col-lg-12">
                            <div class="title_all_box style_one text-center dark_color">
                               <div class="title_sections">
                                  <div class="before_title"> Flexible Plan</div>
                                  <h2>Perfect for Small & Large Brands</h2>
                               </div>
                            </div>
                         </div>
                      </div>
                      <div class="row gutter_40px">
                         <div class="col-lg-12">
                            <div class="price_plan_with_tab price_tb_style_one">
                               <!--===============spacing==============-->
                                <div class="pd_bottom_50"></div>

                               <div class="tab-content price_tab_content" id="myTabContent">
                                  <div class="tab-pane fade active show" id="home" role="tabpanel"
                                     aria-labelledby="home-tab">
                                     <div class="row">
                                        @foreach($price as $key=>$data)
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                           <div class="price_plan_box style_one">
                                            @if($data->id == 4)
                                              <div class="tag">Popular</div>
                                              @endif
                                              <div class="inner_box">
                                                 <div class="top">
                                                    <h2>{{$data->name}}</h2>
                                                    {{-- <p>Pricing plan for startup company</p> --}}
                                                 </div>
                                                 <div class="mid">
                                                    <h4>{{$data->monthly_charge}}<span>৳</span><span style="color: black">/ Monthly</span></h4>
                                                    <p>Device Price - {{$data->device_price}}৳ / <span>Yearly</span></p>
                                                 </div>
                                                 <div class="bottom">
                                                    @php($sub_cat = \App\Price_sub_category::where('price_id',$data->id)->get())
                                                    <ul>
                                                        @foreach($sub_cat as $sub_data)
                                                        @if($sub_data->active_status == 1)
                                                       <li>
                                                          <span> {{$sub_data->name}}</span>
                                                          <i class="fa fa-check" style="color: green"></i>
                                                       </li>
                                                       @else
                                                       <li>
                                                          <span> {{$sub_data->name}}</span>
                                                          <i class="fa fa-times"></i>
                                                       </li>
                                                       @endif
                                                       @endforeach
                                                    </ul>
                                                    @if(\Illuminate\Support\Facades\Auth::check())
                                                    <a href="{{route('user.payment',$data->id)}}" target="_blank" rel="nofollow" class="theme-btn one">Buy Now</a>
                                                    @else
                                                    <a href="{{route('guest_customer_order',$data->id)}}" target="_blank" rel="nofollow" class="theme-btn one">Buy Now</a>
                                                    @endif
                                                 </div>
                                              </div>
                                           </div>
                                        </div>
                                        @endforeach
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                   <!--===============spacing==============-->
                   <div class="pd_bottom_70"></div>
                   <!--===============spacing==============-->
                </section>
                <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->
                <!--tab section-->
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="title_all_box style_seven text-center dark_color">
                                <div class="title_sections">
                                    <div class="title">Our Web App</div>
                                    <div class="small_text_sub">Our Web App</div>
                                </div>
                            </div>
                         </div>
                    </div>
                 </div>
                <section class="slider style_page_fourteen nav_position_one position-relative">
                    <div class="banner_carousel owl-carousel owl_nav_block owl_dots_none theme_carousel owl-theme owl-loaded owl-drag" data-options="{&quot;loop&quot;: true, &quot;margin&quot;: 0, &quot;autoheight&quot;:true, &quot;lazyload&quot;:true, &quot;nav&quot;: true, &quot;dots&quot;: true, &quot;autoplay&quot;: true, &quot;autoplayTimeout&quot;: 7000, &quot;smartSpeed&quot;: 1800, &quot;responsive&quot;:{ &quot;0&quot; :{ &quot;items&quot;: &quot;1&quot; }, &quot;768&quot; :{ &quot;items&quot; : &quot;1&quot; } , &quot;1000&quot;:{ &quot;items&quot; : &quot;1&quot; }}}">
                    <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(-2686px, 0px, 0px); transition: all 1.8s ease 0s; width: 9401px;"><div class="owl-item cloned" style="width: 1343px;"><div class="slide-item-content">
                        <div class="slide-item content_left">
                            <div class="medium-container">
                               <div class="row align-items-center">
                                  <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                                   <div class="image-layer" style="background-image:url({{ asset('assets/new_frontend/assets/images/web_app.webp') }})">
                                   </div>
                                  </div>
                               </div>
                            </div>
                         </div>
                       </div></div><div class="owl-item cloned" style="width: 1343px;"><div class="slide-item-content">
                        <div class="slide-item content_left">
                            <div class="medium-container">
                               <div class="row align-items-center">
                                  <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                                   <div class="image-layer" style="background-image:url({{ asset('assets/new_frontend/assets/images/web_app.webp') }})">
                                   </div>
                                  </div>

                               </div>
                            </div>
                         </div>
                       </div></div><div class="owl-item active" style="width: 1343px;"><div class="slide-item-content">
                        <div class="slide-item content_left">
                            <div class="medium-container">
                               <div class="row align-items-center">
                                  <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                                   <div class="image-layer" style="background-image:url({{ asset('assets/new_frontend/assets/images/web_app.webp') }})">
                                   </div>
                                  </div>

                               </div>
                            </div>
                         </div>
                       </div></div><div class="owl-item" style="width: 1343px;"><div class="slide-item-content">
                        <div class="slide-item content_left">
                            <div class="medium-container">
                               <div class="row align-items-center">
                                  <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                                   <div class="image-layer" style="background-image:url({{ asset('assets/new_frontend/assets/images/web_app.webp') }})">
                                   </div>
                                  </div>

                               </div>
                            </div>
                         </div>
                       </div></div><div class="owl-item" style="width: 1343px;"><div class="slide-item-content">
                        <div class="slide-item content_left">
                            <div class="medium-container">
                               <div class="row align-items-center">
                                  <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                                   <div class="image-layer" style="background-image:url({{ asset('assets/new_frontend/assets/images/web_app.webp') }})">
                                   </div>
                                  </div>

                               </div>
                            </div>
                         </div>
                       </div></div><div class="owl-item cloned" style="width: 1343px;"><div class="slide-item-content">
                        <div class="slide-item content_left">
                            <div class="medium-container">
                               <div class="row align-items-center">
                                  <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                                   <div class="image-layer" style="background-image:url({{ asset('assets/new_frontend/assets/images/web_app.webp') }})">
                                   </div>
                                  </div>

                               </div>
                            </div>
                         </div>
                       </div></div><div class="owl-item cloned" style="width: 1343px;"><div class="slide-item-content">
                          <div class="slide-item content_left">
                             <div class="medium-container">
                                <div class="row align-items-center">
                                   <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                                    <div class="image-layer" style="background-image:url({{ asset('assets/new_frontend/assets/images/web_app.webp') }})">
                                    </div>
                                   </div>

                                </div>
                             </div>
                          </div>
                       </div></div></div></div><div class="owl-nav"><button type="button" role="presentation" class="owl-prev"><span aria-label="Previous">‹</span></button><button type="button" role="presentation" class="owl-next"><span aria-label="Next">›</span></button></div><div class="owl-dots"><button role="button" class="owl-dot active"><span></span></button><button role="button" class="owl-dot"><span></span></button><button role="button" class="owl-dot"><span></span></button></div></div>
                 </section>
                 <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="title_all_box style_one text-center dark_color">
                               <div class="title_sections">
                                <div class="theme_btn_all color_one">
                                    <a href="http://176.9.100.216/" target="_blank" rel="nofollow" class="theme-btn three">Visit Our Web App</a>
                                 </div>
                               </div>
                            </div>
                         </div>
                    </div>
                 </div>
                 <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->

                <section class="project-section bg_op_1 bg_light_1" style="background: url(assets/images/projects/project-background-6-min.jpg);">
                    <div class="pd_bottom_90"></div>
                    <!--===============spacing==============-->
                    <div class="col-lg-12">
                        <div class="title_all_box style_seven text-center dark_color">
                            <div class="title_sections">
                                <div class="title">Our Mobile App</div>
                                <div class="small_text_sub">Our Mobile App</div>
                            </div>
                        </div>
                     </div>
                     <div class="pd_bottom_90"></div>
                    <!--===============spacing==============-->
                    <div class="medium-container">
                       <div class="row">
                          <div class="col-lg-12">
                             <div class="project_caro_section carousel style_three ">
                                <div class="swiper-container swiper-initialized swiper-horizontal swiper-backface-hidden" data-swiper="{
                                   &quot;autoplay&quot;: {
                                     &quot;delay&quot;: 6000
                                   },
                                   &quot;freeMode&quot;: false,
                                   &quot;loop&quot;: true,
                                   &quot;speed&quot;: 1000,
                                   &quot;centeredSlides&quot;: false,
                                   &quot;slidesPerView&quot;: 4,
                                   &quot;spaceBetween&quot;: 10,
                                   &quot;pagination&quot;: {
                                     &quot;el&quot;: &quot;.swiper-pagination&quot;,
                                     &quot;clickable&quot;: true
                                   },
                                   &quot;breakpoints&quot;: {
                                      &quot;1200&quot;: {
                                         &quot;slidesPerView&quot;: 4
                                      },
                                      &quot;1024&quot;: {
                                       &quot;slidesPerView&quot;: 3
                                      },
                                     &quot;768&quot;: {
                                       &quot;slidesPerView&quot;: 2
                                     },
                                     &quot;576&quot;: {
                                       &quot;slidesPerView&quot;: 1
                                     },
                                     &quot;0&quot;: {
                                       &quot;slidesPerView&quot;: 1
                                     }
                                   }
                                 }">
                                   <div class="swiper-wrapper" id="swiper-wrapper-4e77c43b0ef1d312" aria-live="off" style="transition-duration: 0ms; transform: translate3d(-1293px, 0px, 0px);">

                                   <div class="swiper-slide" role="group" aria-label="3 / 10" data-swiper-slide-index="2" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img width="742" height="495" src="{{ asset('assets/new_frontend/assets/images/app.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide" role="group" aria-label="4 / 10" data-swiper-slide-index="3" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img loading="lazy" width="999" height="665" src="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide" role="group" aria-label="5 / 10" data-swiper-slide-index="4" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img width="746" height="497" src="{{ asset('assets/new_frontend/assets/images/app.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide swiper-slide-prev" role="group" aria-label="6 / 10" data-swiper-slide-index="5" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img loading="lazy" width="999" height="665" src="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide swiper-slide-active" role="group" aria-label="7 / 10" data-swiper-slide-index="6" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img width="746" height="497" src="{{ asset('assets/new_frontend/assets/images/app.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide swiper-slide-next" role="group" aria-label="8 / 10" data-swiper-slide-index="7" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img width="742" height="495" src="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide" role="group" aria-label="9 / 10" data-swiper-slide-index="8" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img loading="lazy" width="999" height="665" src="{{ asset('assets/new_frontend/assets/images/app.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide" role="group" aria-label="10 / 10" data-swiper-slide-index="9" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img width="746" height="497" src="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide" role="group" aria-label="1 / 10" data-swiper-slide-index="0" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img loading="lazy" width="999" height="665" src="{{ asset('assets/new_frontend/assets/images/app.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div><div class="swiper-slide" role="group" aria-label="2 / 10" data-swiper-slide-index="1" style="width: 313.25px; margin-right: 10px;">
                                         <div class="project_post style_nine">
                                            <div class="image">
                                               <img width="746" height="497" src="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" class="img-fluid" alt="img">
                                               <div class="image_zoom_box ">
                                                  <a href="{{ asset('assets/new_frontend/assets/images/app2.webp') }}" data-fancybox="gallery"><span class="fa fa-plus zoom_icon"></span></a>
                                               </div>
                                            </div>
                                         </div>
                                      </div></div>
                                   <div class="p_pagination">
                                      <div class="pswiper-pagination"></div>
                                   </div>

                                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                             </div>
                          </div>
                       </div>
                    </div>
                    <div class="pd_bottom_90"></div>
                    <!--===============spacing==============-->
                 </section>
                 <div class="pd_bottom_70"></div>
                 <!--===============spacing==============-->

                 <section class="tabs_all_box tabs_all_box_start type_two">
                   <div class="tab_over_all_box">
                      <div class="s_tab_wrapper">
                         <div class="s_tabs_content">
                            <div class="s_tab fade active-tab show" id="twotabtabone">
                               <div class="tab_content one">
                                  <div class="row">
                                    <div class="col-xl-2 col-lg-2 col-md-12 col-sm-6 col-xs-6 mb-5 mb-lg-0 mb-xl-0">
                                     </div>
                                     <div class="col-xl-8 col-lg-8 col-md-12 col-sm-6 col-xs-6 mb-5 mb-lg-0 mb-xl-0">
                                        <div class="image_boxes style_three align-item">
                                            <img src="{{ asset('assets/new_frontend/assets/images/sslpayment.webp') }}" class="background_image" alt="image">
                                         </div>
                                     </div>
                                     <div class="col-xl-2 col-lg-2 col-md-12 col-sm-6 col-xs-6 mb-5 mb-lg-0 mb-xl-0">
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </section>
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->
                <!---call to action--->
                <section class="call-to-action mr_bottom_minus_140 position-relative z_99">
                   <div class="container">
                      <div class="call_to_action style_two">
                         <div class="image">
                            <img src="{{ asset('assets/new_frontend/assets/images/call-to-pric-bg-1.jpg') }}" class="img-fluid" alt="image">
                         </div>
                         <div class="auto-container">
                            <div class="row">
                               <div class="col-lg-8">
                                  <div class="left_content">
                                     <div class="main_content">
                                        <h1>For More Information About Our Prcing &amp; Plans</h1>
                                        <div class="bottom_content">
                                            @php($contact = \App\Contact_info::all())
                                            @if(count($contact) > 0)
                                            @php($contact_data = \App\Contact_info::all()->first())
                                           <div class="call_content">
                                              <span class="icon-phone-call1 icon"></span>
                                              <div class="content_bx">
                                                 <h2>Get In Touch</h2>
                                                 <p> Email: {{$contact_data->email}} &amp; Phone: {{$contact_data->header_phone_1}} </p>
                                              </div>
                                           </div>
                                           @endif
                                        </div>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-4">
                                  <div class="image_right">
                                     <img src="{{ asset('assets/new_frontend/assets/images/cal-img.png') }}" alt="image">
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </section>
                <!---client--->
                <section class="client-brand">
                <!--===============spacing==============-->
                <div class="pd_top_90"></div>
                <!--===============spacing==============-->
                <!--===============spacing==============-->
                <div class="pd_top_90"></div>
                <!--===============spacing==============-->
                <!--===============spacing==============-->
                <div class="pd_top_90"></div>
                <!--===============spacing==============-->
                   <div class="container">
                      <div class="row">
                         <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-xs-12 mb-3 mb-lg-0 mb-xl-0">
                            <div class="title_all_box style_one  dark_color">
                               <div class="title_sections left">
                                  <div class="before_title">List of Our</div>
                                  <h2>Device Partners</h2>
                               </div>
                            </div>
                         </div>
                         <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <p>We proudly partner with leading device manufacturers to ensure top-tier quality and performance for our tracking solutions.</p>
                            <div class="theme_btn_all color_one">
                               <a href="{{ route('contact') }}" target="_blank" rel="nofollow" class="theme-btn four">Contact Us <i
                                     class="icon-right-arrow"></i></a>
                            </div>
                         </div>
                      </div>
                      <!--===============spacing==============-->
                      <div class="pd_bottom_20"></div>
                      <!--===============spacing==============-->
                      <div class="row">
                         <div class="col-lg-12">
                          <div class="client_logo_carousel type_one">
                             <div class="swiper-container" data-swiper='{
                                "autoplay": {
                                  "delay": 6000
                                },
                                "freeMode": false,
                                "loop": true,
                                "speed": 1000,
                                "centeredSlides": false,
                                "slidesPerView": 4,
                                "spaceBetween": 30,
                                "pagination": {
                                  "el": ".swiper-pagination",
                                  "clickable": true
                                },
                                "navigation": {
                                  "nextEl": ".swiper-button-next",
                                  "prevEl": ".swiper-button-prev"
                                },
                                "breakpoints": {
                                   "1200": {
                                      "slidesPerView": 4
                                   },
                                   "1024": {
                                    "slidesPerView": 3
                                   },
                                  "768": {
                                    "slidesPerView": 2
                                  },
                                  "400": {
                                    "slidesPerView": 2
                                  },
                                  "0": {
                                    "slidesPerView": 1
                                  }
                                }
                              }'>
                              @php($partners= \App\partner_showcase::where('status', 1)->where('partner_type', 1)->take(9)->inRandomOrder()->get())

                                @if(count($partners)>0)
                                <div class="swiper-wrapper">
                                    @foreach($partners as $partners)
                                    <div class="swiper-slide">
                                        <div class="image">
                                        <img src="{{ $partners->image }}" alt="clients-logo" class="img-fluid" />
                                        </div>
                                    </div>

                                    @endforeach
                                </div>
                                @endif
                             </div>
                          </div>
                          </div>
                       </div>
                   </div>
                <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->
                </section>
                <!---client--->
             </div>
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
@endsection
