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
                                  <li><a href="index.html">Home</a></li>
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
                <!--tab section-->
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
                            <p>Denounce with righteous indignation and dislike men who are beguiled and demoralized by the
                               charms of pleasure.</p>
                            <div class="theme_btn_all color_one">
                               <a href="#" target="_blank" rel="nofollow" class="theme-btn four">Contact Us <i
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
