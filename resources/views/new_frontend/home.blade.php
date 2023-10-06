@extends('new_frontend.layouts.master')

@section('title','Home')

@section('content')

    <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
            <div id="content" class="site-content ">
                <section class="slider style_four nav_position_one">
                    <div class="owl-carousel owl_nav_block owl_dots_none theme_carousel owl-theme"
                      data-options='{"loop": true, "margin": 0, "autoheight":true, "lazyload":true, "nav": true, "dots": true, "autoplay": true,  "smartSpeed": 1800, "responsive":{ "0" :{ "items": "1" }, "768" :{ "items" : "1" } , "1000":{ "items" : "1" }}}'>

                      <!-- Slider Item 1 with Video -->
                      <div class="slide-item-content">
                        <div class="slide-item content_left">
                          <!-- Video Layer -->
                          <div class="video-layer" style="max-height: 550px; overflow: hidden;">
                            <video autoplay loop muted style="width: 100%;">
                              <source src="{{asset('assets/frontend/images/techno/ban27082020techno.mp4')}}" type="video/mp4">
                            </video>
                          </div>
                          <div class="auto-container">
                            <!-- ... (rest of the content remains the same) -->
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>
                <!--===============spacing==============-->
                 <div class="pd_bottom_70"></div>
                 @if(count($feature) > 0)
                <!--feature-->
                <section class="creote-icon-box">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="title_all_box style_seven text-center dark_color">
                                <div class="title_sections">
                                    <div class="before_title">
                                        Most Popular
                                    </div>
                                    <div class="small_text_sub">Most Popular</div>
                                    <div class="title">Our Quality Services</div>
                                    <p class="description_text">
                                    </p>
                                </div>
                                <!--===============spacing==============-->
                                <div class="pd_bottom_30"></div>
                                <!--===============spacing==============-->
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach($feature as $key=>$data)
                        @break($key==6)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-xs-12 mb-4">
                            <div class="icon_box_all style_five dark_color_one" style="height: 300px; width: 100%;">
                                <div class="icon_content">
                                    <div class="icon">
                                        <img src="{{ asset($data->image) }}" height="70px" style="color: #e5102a" />
                                    </div>
                                    <div class="text_box">
                                        <h2 style="color: #e5102a">{{$data->name}}</h2>
                                        <p>{{ strlen($data->description) > 50 ? substr($data->description, 0, 50) . '...' : $data->description }}</p>
                                    </div>
                                    <div class="hover_content">
                                        <div class="content">
                                            <div class="inner">
                                                <p>{{ $data->description }}</p>
                                                <a href="{{route('feature')}}" class="read_more">Read More <span class="icon-right-arrow-long"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif
                 <!--===============spacing==============-->
                 <div class="pd_bottom_50"></div>
                <!---feature end-->

                <!--service start-->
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
                                            Our Introduction
                                        </div>
                                        <div class="small_text_sub">Our Introduction</div>
                                        <div class="title">The Best Tracking Services</div>
                                        <p class="description_text">
                                        </p>
                                    </div>
                                    <!--===============spacing==============-->
                                    <div class="pd_bottom_30"></div>
                                    <!--===============spacing==============-->
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            @foreach($service as $key=>$data)

                            @break($key== 4)

                            @if ($loop->odd)

                                @if($loop->last)

                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="simple_image_boxes style_two bg_op_1" style="background-image: url(assets/images/banner-bgs-10-1.png);">
                                       <div class="parallax_cover">
                                          <img src="{{$data->image}}" class="img-fluid" alt="TechnoTrack">
                                       </div>
                                    </div>
                                 </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="title_all_box style_one  dark_color">
                                        <div class="title_sections left">
                                            <div class="title">{{$data->title}}</p>
                                        </div>
                                        <div class="content_box">
                                            <p>{{str_limit($data->description,600)}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <div class="theme_btn_all color_one">
                                       <a href="{{ route('price_list') }}" target="_blank" rel="nofollow" class="theme-btn one">Read More</a>
                                    </div>
                                 </div>

                                @endif

                            @else

                                @if($loop->last)

                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="simple_image_boxes style_two bg_op_1" style="background-image: url(assets/images/banner-bgs-10-1.png);">
                                       <div class="parallax_cover">
                                          <img src="{{$data->image}}" class="img-fluid" alt="TechnoTrack">
                                       </div>
                                    </div>
                                 </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="title_all_box style_one  dark_color">
                                        <div class="title_sections left">
                                            <div class="title">{{$data->title}}</p>
                                        </div>
                                        <div class="content_box">
                                            <p>{{str_limit($data->description,1000)}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <div class="theme_btn_all color_one">
                                       <a href="{{ route('price_list') }}" target="_blank" rel="nofollow" class="theme-btn one">Read More</a>
                                    </div>
                                 </div>

                                @endif

                            @endif

                            @endforeach

                        </div>
                    </div>
                    <!--===============spacing==============-->
                    <div class="pd_bottom_80"></div>
                    <!--===============spacing==============-->
                </section>
                <!---service end-->

                <!-- price list start -->
                <section class="service-section bg_light_1">
                    <!--===============spacing==============-->
                       <div class="pd_top_80"></div>
                    <!--===============spacing==============-->
                       <div class="container">
                          <div class="row">
                             <div class="col-lg-12">
                                <div class="title_all_box style_one text-center dark_color">
                                   <div class="title_sections">
                                      <div class="before_title">Price List</div>
                                      <h2>Our Packages</h2>
                                      <p>Our pricing is competitive and flexible, ensuring that you can find the right package to suit your budget and tracking needs. <br> Get in touch with our team for detailed pricing information and to explore how our packages can benefit your organization.</p>
                                   </div>
                                </div>
                             </div>
                          </div>
                          <div class="row">
                            @foreach($price as $key=>$data)

                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="pricing_plan_box type_one">
                                    @if ($data->icon == "recomended")
                                    <div class="tags">Recommended</div>
                                    @elseif ($data->icon == "most_recomended")
                                    <div class="tags">Most Recommended</div>
                                    @elseif ($data->icon == "popular_pack")
                                    <div class="tags">Popular Pack</div>
                                    @endif
                                   <div class="pricing_plan_box_inner">
                                      <div class="upper_content">
                                         <div class="title_s">
                                            <h2>{{$data->name}} Pack</h2>
                                         </div>
                                         <div class="price_rs">
                                            <h6><small>{{$data->monthly_charge}}৳</small> / <span>Monthly</span></h6>
                                         </div>
                                         <p>Device Price - {{$data->device_price}}৳ / <span>Yearly</span></p>
                                      </div>

                                      @php($sub_cat = \App\Price_sub_category::where('price_id',$data->id)->get())
                                      <div class="lower_content">
                                         <ul>
                                            @foreach($sub_cat as $key=>$sub_data)

                                            @break($key == 6)

                                                @if($sub_data->active_status == 1)

                                                <li>
                                                    <span class="yes_ico fa fa-check-circle-o" style="color: green"></span>
                                                    {{$sub_data->name}}

                                                 </li>

                                                @else

                                                <li>
                                                    <span class="no_ico fa fa-times-circle-o" style="color: red"></span>
                                                    {{$sub_data->name}}

                                                 </li>

                                                @endif

                                            @endforeach
                                         </ul>
                                      </div>
                                      <div class="theme_btn_all color_one">
                                        <a href="{{route('price_list')}}" target="_blank" rel="nofollow" class="theme-btn four" style="color: red">Read More<i class="icon-right-arrow"></i></a>
                                     </div>
                                     <br>

                                        @if(\Illuminate\Support\Facades\Auth::check())

                                        <div class="get_start_button theme_btn_all">
                                            <a href="{{route('user.payment',$data->id)}}" target="_blank" rel="nofollow" class="theme-btn one">Buy Now<span class="icon-arrow-right"></span></a>
                                        </div>
                                        @else
                                        <div class="get_start_button theme_btn_all">
                                            <a href="{{route('guest_customer_order',$data->id)}}" target="_blank" rel="nofollow" class="theme-btn one">Buy Now<span class="icon-arrow-right"></span></a>
                                        </div>
                                        @endif
                                   </div>
                                </div>
                             </div>
	    				@endforeach

                          </div>
                       </div>
                    <!--===============spacing==============-->
                       <div class="pd_bottom_60"></div>
                    <!--===============spacing==============-->
                </section>
                <!-- price list end -->

                <!-- process start -->
                <!--===============spacing==============-->
                <div class="pd_bottom_80"></div>
                <!--===============spacing==============-->

                <section class="tabs_all_box tabs_all_box_start type_two">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="title_all_box style_two text-center dark_color">
                                <div class="title_sections two">
                                   <div class="before_title"> Our Process</div>
                                   <h2>How It Works</h2>
                                   <p></p>
                                   <br>
                                </div>
                             </div>
                        </div>
                     </div>
                   <div class="tab_over_all_box">
                      <div class="tabs_header clearfix">
                         <ul class="showcase_tabs_btns nav-pills nav clearfix">
                            <li class="nav-item">
                               <a class="s_tab_btn nav-link active" data-tab="#twotabtabone">Book Service</a>
                            </li>
                            <li class="nav-item">
                               <a class="s_tab_btn nav-link" data-tab="#twotabtabtwo">Service Delivery</a>
                            </li>
                            <li class="nav-item">
                               <a class="s_tab_btn nav-link" data-tab="#twotabtabtthree">Payment & Track</a>
                            </li>
                         </ul>
                      </div>
                      <div class="s_tab_wrapper">
                         <div class="s_tabs_content">
                            <div class="s_tab fade active-tab show" id="twotabtabone">
                               <div class="tab_content one">
                                  <div class="row">
                                     <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-xs-12 mb-5 mb-lg-0 mb-xl-0">
                                        <div class="image_boxes style_three">
                                            <img src="{{ asset('assets/new_frontend/assets/images/1st.webp') }}" class="background_image" alt="image">
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                        <div class="content_bx">
                                           <h2>Book Service</h2>
                                           <ul>
                                              <li>Compare and pick your package that best suits you from our versatile options available <a href="https://www.technotrack.com.bd/price_list" style="color:#e5102a" target="_blank">HERE</a>!</li>
                                              <li> Order from our 24/7 accessable sales team available at your service via our official <a href="https://www.facebook.com/TechnoTrackBD" style="color:#e5102a" target="_blank">facebook page</a></li>
                                              <li>Or call us at <a href="tel:01712212518" style="color:#e5102a">01712212518</a> whenever you need!</li>
                                           </ul>
                                           <a href="{{ route('price_list') }}" target="_blank" rel="nofollow" class="theme-btn two">Read More</a>
                                        </div>
                                     </div>
                                  </div>
                               </div>
                            </div>
                            <div class="s_tab fade" id="twotabtabtwo">
                               <div class="tab_content one">
                                  <div class="row">
                                     <div class="col-lg-6 col-md-12 col-sm-12">
                                        <div class="image_boxes style_three">
                                           <img src="{{ asset('assets/new_frontend/assets/images/2nd.webp') }}" alt="img">
                                        </div>
                                     </div>
                                     <div class="col-lg-6 col-md-12 col-sm-12">
                                        <div class="content_bx">
                                           <h2>Service Delivery</h2>
                                           <p>
                                           </p>
                                           <ul>
                                              <li>
                                                Soon as you place your order a TechnoTrack agent will contact you to confirm your order! Once confirmed a technitian will be at your service no matter wherever your are, at our cost!
                                              </li>
                                              <li>
                                                Our technitian will help you with installing the app and guide you through how it works.
                                              </li>
                                           </ul>
                                           <a href="{{ route('price_list') }}" target="_blank" rel="nofollow" class="theme-btn two">
                                           Read More
                                           </a>
                                        </div>
                                     </div>
                                  </div>
                               </div>
                            </div>
                            <div class="s_tab fade" id="twotabtabtthree">
                               <div class="tab_content one">
                                  <div class="row">
                                     <div class="col-lg-6 col-md-12 col-sm-12">
                                        <div class="image_boxes style_three">
                                           <img src="{{ asset('assets/new_frontend/assets/images/3rd.webp') }}" alt="img">
                                        </div>
                                     </div>
                                     <div class="col-lg-6 col-md-12 col-sm-12">
                                        <div class="content_bx">
                                           <h2>Payment & Track</h2>
                                           <p>
                                           </p>
                                           <ul>
                                              <li>
                                                Once installed you may pay by cash, bKash, Nagad or Rocket for the installed device.
                                              </li>
                                              <li>
                                                A monthly service charge is also payable by your convenient payment method mentioned above.
                                              </li>
                                              <li>
                                                 Management of Employee Performance
                                              </li>
                                              <li>
                                                <span class="rainbow-text">Congratulations!</span> We made it together. Now let's track the vehicle using our tracking <a href="http://176.9.100.216/authentication/create" style="color: #e5102a;" target="_blank">tools</a>
                                              </li>
                                           </ul>
                                           <a href="{{ route('price_list') }}" target="_blank" rel="nofollow" class="theme-btn two">
                                           Read More
                                           </a>
                                        </div>
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </section>
                <!--===============spacing==============-->
                <div class="pd_bottom_80"></div>
                <!--===============spacing==============-->
                <!--process end -->

                <section class="process-section">
                    <!--===============spacing==============-->
                    <div class="pd_top_60"></div>
                    <!--===============spacing==============-->
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6 m-auto">
                                <div class="title_all_box style_seven text-center dark_color">
                                    <div class="title_sections">
                                        <div class="before_title">
                                            Our Service Range
                                        </div>
                                        <div class="title">Vehicles We Track</div>
                                        <div class="small_text_sub">Our Service Range</div>
                                    </div>
                                    <!--===============spacing==============-->
                                    <div class="pd_bottom_40"></div>
                                    <!--===============spacing==============-->
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            @foreach($coverages as $data)
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 10px">
                                    <div class="choose_box type_two">
                                        <div class="icon_box">
                                            <div class="icon_image">
                                                <img src="{{ $data->image }}" class="img-fluid svg_image" alt="icon png">
                                            </div>
                                            <span class="icon_bg_rotate"></span>
                                        </div>
                                        <div class="content_box">
                                            <h2>
                                                <a href="#">
                                                    {{ $data->name }}
                                                </a>
                                            </h2>
                                            {{-- <p>Alienssa pentalim ex arcu, ac ultricies tortor ultricies pellentesque.</p> --}}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <!--===============spacing==============-->
                    <div class="pd_bottom_60"></div>
                    <!--===============spacing==============-->
                </section>

                <!-- Device Partner start-->
                <!--===============spacing==============-->
                <section class="client_logo_carousel type_one">
                    <div class="swiper-container" data-swiper='{
                        "loop": true,
                        "autoplay": {
                          "delay": 5000
                        },
                        "speed": 1000,
                        "centeredSlides": false,
                        "slidesPerView": 5,
                        "spaceBetween": 50,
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
                            "slidesPerView": 5
                          },
                          "1024": {
                            "slidesPerView": 4
                          },
                          "768": {
                            "slidesPerView": 3
                          },
                          "576": {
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
                      <div class="p_pagination">
                         <div class="swiper-pagination"></div>
                      </div>

                   </div>
                </section>
                <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->
                <!-- Device Partner End -->

                <!-- Telecom Partner start -->
                <section class="team-section bg_light_1 position-relative">
                    <div class="position_absolute curve_shape_top_1" style="background-color: black" data-negative="false">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 283.5 27.8" preserveAspectRatio="none">
                            <path class="elementor-shape-fill" d="M283.5,9.7c0,0-7.3,4.3-14,4.6c-6.8,0.3-12.6,0-20.9-1.5c-11.3-2-33.1-10.1-44.7-5.7	s-12.1,4.6-18,7.4c-6.6,3.2-20,9.6-36.6,9.3C131.6,23.5,99.5,7.2,86.3,8c-1.4,0.1-6.6,0.8-10.5,2c-3.8,1.2-9.4,3.8-17,4.7	c-3.2,0.4-8.3,1.1-14.2,0.9c-1.5-0.1-6.3-0.4-12-1.6c-5.7-1.2-11-3.1-15.8-3.7C6.5,9.2,0,10.8,0,10.8V0h283.5V9.7z M260.8,11.3	c-0.7-1-2-0.4-4.3-0.4c-2.3,0-6.1-1.2-5.8-1.1c0.3,0.1,3.1,1.5,6,1.9C259.7,12.2,261.4,12.3,260.8,11.3z M242.4,8.6	c0,0-2.4-0.2-5.6-0.9c-3.2-0.8-10.3-2.8-15.1-3.5c-8.2-1.1-15.8,0-15.1,0.1c0.8,0.1,9.6-0.6,17.6,1.1c3.3,0.7,9.3,2.2,12.4,2.7	C239.9,8.7,242.4,8.6,242.4,8.6z M185.2,8.5c1.7-0.7-13.3,4.7-18.5,6.1c-2.1,0.6-6.2,1.6-10,2c-3.9,0.4-8.9,0.4-8.8,0.5	c0,0.2,5.8,0.8,11.2,0c5.4-0.8,5.2-1.1,7.6-1.6C170.5,14.7,183.5,9.2,185.2,8.5z M199.1,6.9c0.2,0-0.8-0.4-4.8,1.1	c-4,1.5-6.7,3.5-6.9,3.7c-0.2,0.1,3.5-1.8,6.6-3C197,7.5,199,6.9,199.1,6.9z M283,6c-0.1,0.1-1.9,1.1-4.8,2.5s-6.9,2.8-6.7,2.7	c0.2,0,3.5-0.6,7.4-2.5C282.8,6.8,283.1,5.9,283,6z M31.3,11.6c0.1-0.2-1.9-0.2-4.5-1.2s-5.4-1.6-7.8-2C15,7.6,7.3,8.5,7.7,8.6	C8,8.7,15.9,8.3,20.2,9.3c2.2,0.5,2.4,0.5,5.7,1.6S31.2,11.9,31.3,11.6z M73,9.2c0.4-0.1,3.5-1.6,8.4-2.6c4.9-1.1,8.9-0.5,8.9-0.8	c0-0.3-1-0.9-6.2-0.3S72.6,9.3,73,9.2z M71.6,6.7C71.8,6.8,75,5.4,77.3,5c2.3-0.3,1.9-0.5,1.9-0.6c0-0.1-1.1-0.2-2.7,0.2	C74.8,5.1,71.4,6.6,71.6,6.7z M93.6,4.4c0.1,0.2,3.5,0.8,5.6,1.8c2.1,1,1.8,0.6,1.9,0.5c0.1-0.1-0.8-0.8-2.4-1.3	C97.1,4.8,93.5,4.2,93.6,4.4z M65.4,11.1c-0.1,0.3,0.3,0.5,1.9-0.2s2.6-1.3,2.2-1.2s-0.9,0.4-2.5,0.8C65.3,10.9,65.5,10.8,65.4,11.1	z M34.5,12.4c-0.2,0,2.1,0.8,3.3,0.9c1.2,0.1,2,0.1,2-0.2c0-0.3-0.1-0.5-1.6-0.4C36.6,12.8,34.7,12.4,34.5,12.4z M152.2,21.1	c-0.1,0.1-2.4-0.3-7.5-0.3c-5,0-13.6-2.4-17.2-3.5c-3.6-1.1,10,3.9,16.5,4.1C150.5,21.6,152.3,21,152.2,21.1z">
                            </path>
                            <path class="elementor-shape-fill" d="M269.6,18c-0.1-0.1-4.6,0.3-7.2,0c-7.3-0.7-17-3.2-16.6-2.9c0.4,0.3,13.7,3.1,17,3.3	C267.7,18.8,269.7,18,269.6,18z">
                            </path>
                            <path class="elementor-shape-fill" d="M227.4,9.8c-0.2-0.1-4.5-1-9.5-1.2c-5-0.2-12.7,0.6-12.3,0.5c0.3-0.1,5.9-1.8,13.3-1.2	S227.6,9.9,227.4,9.8z">
                            </path>
                            <path class="elementor-shape-fill" d="M204.5,13.4c-0.1-0.1,2-1,3.2-1.1c1.2-0.1,2,0,2,0.3c0,0.3-0.1,0.5-1.6,0.4	C206.4,12.9,204.6,13.5,204.5,13.4z">
                            </path>
                            <path class="elementor-shape-fill" d="M201,10.6c0-0.1-4.4,1.2-6.3,2.2c-1.9,0.9-6.2,3.1-6.1,3.1c0.1,0.1,4.2-1.6,6.3-2.6	S201,10.7,201,10.6z">
                            </path>
                            <path class="elementor-shape-fill" d="M154.5,26.7c-0.1-0.1-4.6,0.3-7.2,0c-7.3-0.7-17-3.2-16.6-2.9c0.4,0.3,13.7,3.1,17,3.3	C152.6,27.5,154.6,26.8,154.5,26.7z">
                            </path>
                            <path class="elementor-shape-fill" d="M41.9,19.3c0,0,1.2-0.3,2.9-0.1c1.7,0.2,5.8,0.9,8.2,0.7c4.2-0.4,7.4-2.7,7-2.6	c-0.4,0-4.3,2.2-8.6,1.9c-1.8-0.1-5.1-0.5-6.7-0.4S41.9,19.3,41.9,19.3z">
                            </path>
                            <path class="elementor-shape-fill" d="M75.5,12.6c0.2,0.1,2-0.8,4.3-1.1c2.3-0.2,2.1-0.3,2.1-0.5c0-0.1-1.8-0.4-3.4,0	C76.9,11.5,75.3,12.5,75.5,12.6z">
                            </path>
                            <path class="elementor-shape-fill" d="M15.6,13.2c0-0.1,4.3,0,6.7,0.5c2.4,0.5,5,1.9,5,2c0,0.1-2.7-0.8-5.1-1.4	C19.9,13.7,15.7,13.3,15.6,13.2z">
                            </path>
                        </svg>
                    </div>
                    <!--===============spacing==============-->
                    <div class="pd_top_130"></div>
                    <!--===============spacing==============-->
                    <div class="large-container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="title_all_box style_five text-center light_color">
                                   <div class="title_sections five">
                                      <div class="before_title">Evaluation of</div>
                                      <h2>Our Telecom Partners</h2>
                                   </div>
                                   <!--===============spacing==============-->
                                   <div class="pd_bottom_20"></div>
                                   <!--===============spacing==============-->
                                </div>
                             </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                               <div class="time_line_section style_two">
                                  <div class="swiper-container" data-swiper='{
                                        "autoplay": {
                                          "delay": 6000
                                        },
                                        "freeMode": false,
                                        "loop": true,
                                        "speed": 1000,
                                        "centeredSlides": false,
                                        "slidesPerView": 3,
                                        "spaceBetween": 30,
                                        "pagination": {
                                          "el": ".swiper-pagination",
                                          "clickable": true
                                        },

                                        "breakpoints": {
                                           "1200": {
                                              "slidesPerView": 3
                                           },
                                           "1024": {
                                            "slidesPerView": 3
                                           },
                                          "768": {
                                            "slidesPerView": 2
                                          },
                                          "576": {
                                            "slidesPerView": 1
                                          },
                                          "0": {
                                            "slidesPerView": 1
                                          }
                                        }
                                      }'>
                                      @php($partners= \App\partner_showcase::where('status', 1)->where('partner_type', 2)->take(9)->inRandomOrder()->get())

                                    @if(count($partners)>0)
                                     <div class="swiper-wrapper">
                                        @foreach($partners as $partners)
                                        <div class="swiper-slide">
                                           <div class="event_box type_two">
                                              <div class="date_box ">
                                                @if ($partners->name == "GrameenPhone")
                                                <h6>Since 2010</h6>
                                                @elseif ($partners->name == "Robi")
                                                <h6>Since 2012</h6>
                                                @elseif ($partners->name == "Banglalink")
                                                <h6>Since 2011</h6>
                                                @elseif ($partners->name == "Teletalk")
                                                <h6>Since 2015</h6>
                                                @endif
                                              </div>
                                              <div class="content_box ">
                                                 <div class="image">
                                                    <img src="{{ $partners->image }}" alt="img">
                                                 </div>
                                                 @if ($partners->name == "GrameenPhone")

                                                 <div class="c_box">
                                                    <h2>
                                                       <a href="javascript:void(0)" target="_blank" rel="nofollow">
                                                          Grammen Phone </a>
                                                    </h2>
                                                    <p> We're proud to partner with Grameenphone, a leading telecom provider, to enhance our GPS tracking services and bring top-quality connectivity to our customers.
                                                    </p>
                                                 </div>
                                                @elseif ($partners->name == "Robi")

                                                 <div class="c_box">
                                                    <h2>
                                                       <a href="javascript:void(0)" target="_blank" rel="nofollow">
                                                          Robi Telecom </a>
                                                    </h2>
                                                    <p> Collaborating with Robi Telecom signifies our commitment to delivering top-notch GPS tracking services to a wider audience.
                                                    </p>
                                                 </div>
                                                @elseif ($partners->name == "Banglalink")

                                                 <div class="c_box">
                                                    <h2>
                                                       <a href="javascript:void(0)" target="_blank" rel="nofollow">
                                                          Banglalink</a>
                                                    </h2>
                                                    <p> Banglalink is our trusted telecom partner, renowned for its commitment to providing reliable and innovative telecommunications services in Bangladesh.
                                                    </p>
                                                 </div>
                                                @elseif ($partners->name == "Teletalk")

                                                 <div class="c_box">
                                                    <h2>
                                                       <a href="javascript:void(0)" target="_blank" rel="nofollow">
                                                          Teletalk </a>
                                                    </h2>
                                                    <p>Our strong telecom partner, ensuring dependable connectivity for our GPS tracking services.
                                                    </p>
                                                 </div>
                                                @endif
                                              </div>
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
                    <div class="pd_bottom_120"></div>
                    <!--===============spacing==============-->
                    <div class="position_absolute curve_shape_bottom_1" data-negative="false">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 283.5 27.8" preserveAspectRatio="none">
                            <path class="elementor-shape-fill" d="M283.5,9.7c0,0-7.3,4.3-14,4.6c-6.8,0.3-12.6,0-20.9-1.5c-11.3-2-33.1-10.1-44.7-5.7	s-12.1,4.6-18,7.4c-6.6,3.2-20,9.6-36.6,9.3C131.6,23.5,99.5,7.2,86.3,8c-1.4,0.1-6.6,0.8-10.5,2c-3.8,1.2-9.4,3.8-17,4.7	c-3.2,0.4-8.3,1.1-14.2,0.9c-1.5-0.1-6.3-0.4-12-1.6c-5.7-1.2-11-3.1-15.8-3.7C6.5,9.2,0,10.8,0,10.8V0h283.5V9.7z M260.8,11.3	c-0.7-1-2-0.4-4.3-0.4c-2.3,0-6.1-1.2-5.8-1.1c0.3,0.1,3.1,1.5,6,1.9C259.7,12.2,261.4,12.3,260.8,11.3z M242.4,8.6	c0,0-2.4-0.2-5.6-0.9c-3.2-0.8-10.3-2.8-15.1-3.5c-8.2-1.1-15.8,0-15.1,0.1c0.8,0.1,9.6-0.6,17.6,1.1c3.3,0.7,9.3,2.2,12.4,2.7	C239.9,8.7,242.4,8.6,242.4,8.6z M185.2,8.5c1.7-0.7-13.3,4.7-18.5,6.1c-2.1,0.6-6.2,1.6-10,2c-3.9,0.4-8.9,0.4-8.8,0.5	c0,0.2,5.8,0.8,11.2,0c5.4-0.8,5.2-1.1,7.6-1.6C170.5,14.7,183.5,9.2,185.2,8.5z M199.1,6.9c0.2,0-0.8-0.4-4.8,1.1	c-4,1.5-6.7,3.5-6.9,3.7c-0.2,0.1,3.5-1.8,6.6-3C197,7.5,199,6.9,199.1,6.9z M283,6c-0.1,0.1-1.9,1.1-4.8,2.5s-6.9,2.8-6.7,2.7	c0.2,0,3.5-0.6,7.4-2.5C282.8,6.8,283.1,5.9,283,6z M31.3,11.6c0.1-0.2-1.9-0.2-4.5-1.2s-5.4-1.6-7.8-2C15,7.6,7.3,8.5,7.7,8.6	C8,8.7,15.9,8.3,20.2,9.3c2.2,0.5,2.4,0.5,5.7,1.6S31.2,11.9,31.3,11.6z M73,9.2c0.4-0.1,3.5-1.6,8.4-2.6c4.9-1.1,8.9-0.5,8.9-0.8	c0-0.3-1-0.9-6.2-0.3S72.6,9.3,73,9.2z M71.6,6.7C71.8,6.8,75,5.4,77.3,5c2.3-0.3,1.9-0.5,1.9-0.6c0-0.1-1.1-0.2-2.7,0.2	C74.8,5.1,71.4,6.6,71.6,6.7z M93.6,4.4c0.1,0.2,3.5,0.8,5.6,1.8c2.1,1,1.8,0.6,1.9,0.5c0.1-0.1-0.8-0.8-2.4-1.3	C97.1,4.8,93.5,4.2,93.6,4.4z M65.4,11.1c-0.1,0.3,0.3,0.5,1.9-0.2s2.6-1.3,2.2-1.2s-0.9,0.4-2.5,0.8C65.3,10.9,65.5,10.8,65.4,11.1	z M34.5,12.4c-0.2,0,2.1,0.8,3.3,0.9c1.2,0.1,2,0.1,2-0.2c0-0.3-0.1-0.5-1.6-0.4C36.6,12.8,34.7,12.4,34.5,12.4z M152.2,21.1	c-0.1,0.1-2.4-0.3-7.5-0.3c-5,0-13.6-2.4-17.2-3.5c-3.6-1.1,10,3.9,16.5,4.1C150.5,21.6,152.3,21,152.2,21.1z">
                            </path>
                            <path class="elementor-shape-fill" d="M269.6,18c-0.1-0.1-4.6,0.3-7.2,0c-7.3-0.7-17-3.2-16.6-2.9c0.4,0.3,13.7,3.1,17,3.3	C267.7,18.8,269.7,18,269.6,18z">
                            </path>
                            <path class="elementor-shape-fill" d="M227.4,9.8c-0.2-0.1-4.5-1-9.5-1.2c-5-0.2-12.7,0.6-12.3,0.5c0.3-0.1,5.9-1.8,13.3-1.2	S227.6,9.9,227.4,9.8z">
                            </path>
                            <path class="elementor-shape-fill" d="M204.5,13.4c-0.1-0.1,2-1,3.2-1.1c1.2-0.1,2,0,2,0.3c0,0.3-0.1,0.5-1.6,0.4	C206.4,12.9,204.6,13.5,204.5,13.4z">
                            </path>
                            <path class="elementor-shape-fill" d="M201,10.6c0-0.1-4.4,1.2-6.3,2.2c-1.9,0.9-6.2,3.1-6.1,3.1c0.1,0.1,4.2-1.6,6.3-2.6	S201,10.7,201,10.6z">
                            </path>
                            <path class="elementor-shape-fill" d="M154.5,26.7c-0.1-0.1-4.6,0.3-7.2,0c-7.3-0.7-17-3.2-16.6-2.9c0.4,0.3,13.7,3.1,17,3.3	C152.6,27.5,154.6,26.8,154.5,26.7z">
                            </path>
                            <path class="elementor-shape-fill" d="M41.9,19.3c0,0,1.2-0.3,2.9-0.1c1.7,0.2,5.8,0.9,8.2,0.7c4.2-0.4,7.4-2.7,7-2.6	c-0.4,0-4.3,2.2-8.6,1.9c-1.8-0.1-5.1-0.5-6.7-0.4S41.9,19.3,41.9,19.3z">
                            </path>
                            <path class="elementor-shape-fill" d="M75.5,12.6c0.2,0.1,2-0.8,4.3-1.1c2.3-0.2,2.1-0.3,2.1-0.5c0-0.1-1.8-0.4-3.4,0	C76.9,11.5,75.3,12.5,75.5,12.6z">
                            </path>
                            <path class="elementor-shape-fill" d="M15.6,13.2c0-0.1,4.3,0,6.7,0.5c2.4,0.5,5,1.9,5,2c0,0.1-2.7-0.8-5.1-1.4	C19.9,13.7,15.7,13.3,15.6,13.2z">
                            </path>
                        </svg>
                    </div>
                </section>
                <!-- Telecom Partner End -->
                <!--===============spacing==============-->
                <div class="pd_bottom_120"></div>
                <!--===============spacing==============-->
                <section class="tabs_all_box tabs_all_box_start type_two">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="title_all_box style_one text-center dark_color">
                               <div class="title_sections">
                                  <h2>We cover cities nationwide</h2>
                                  <p>
                                    Catering to diverse urban landscapes, our GPS tracking services span across cities nationwide, providing you with comprehensive coverage. Whether your assets are in bustling metropolitan areas or quiet towns, we've got you covered, ensuring you can monitor and manage them effectively.
                                  </p>
                               </div>
                            </div>
                         </div>
                     </div>
                   <div class="tab_over_all_box">
                      <div class="s_tab_wrapper">
                         <div class="s_tabs_content">
                            <div class="s_tab fade active-tab show" id="twotabtabone">
                               <div class="tab_content one">
                                  <div class="row">
                                     <div class="col-xl-12 col-lg-12 col-md-12 col-sm-6 col-xs-6 mb-5 mb-lg-0 mb-xl-0">
                                        <div class="image_boxes style_three">
                                            <img src="{{ asset('assets/new_frontend/assets/images/homepageimage.webp') }}" class="background_image" alt="image">
                                         </div>
                                     </div>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                </section>

                <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->
                <!--blog post start-->
                @php($posts = \App\Blog_post::where('blog_status', 1)->inRandomOrder()->get())

                @if(count($posts)>0)
                <section class="blog_post_section three_column style_seven">
                    <div class="col-lg-6 m-auto">
                        <div class="title_all_box style_seven text-center dark_color">
                            <div class="title_sections">
                                <div class="before_title">
                                    View Posts
                                </div>
                                <div class="title">Our Latest Posts</div>
                                <div class="small_text_sub">View Posts</div>
                            </div>
                            <!--===============spacing==============-->
                            <div class="pd_bottom_40"></div>
                            <!--===============spacing==============-->
                        </div>
                    </div>

                    <div class="grid_show_case grid_layout clearfix">
                        @foreach($posts as $blogs)
                        <div class="grid_box _card">
                            <div class="news_box style_seven">
                                <div class="image_box ">
                                    <img src="{{asset($blogs->blog_image)}}" alt="img">
                                </div>
                                <div class="content_box">
                                    <h2 class="title"><a href="{{route('post_id',$blogs->id)}}" rel="bookmark">{{$blogs->blog_title}}</a></h2>
                                    <p class="short_desc">{{str_limit($blogs->blog_content,200)}}…</p>
                                    <a href="{{route('post_id',$blogs->id)}}" class="read_more ">Read more<i class="icon-right-arrow-long"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                 </section>
                 <!--style seven-->

                <!--blog post end-->
                @endif
                <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->

                <!---our records post start-->
                 <section class="service-section-two pd_left_100 pd_right_100 md_pd_left_15 md_pd_right_15">
                    <div class="inner_section bg_light_1 rounded_radius">
                        <!--===============spacing==============-->
                        <div class="pd_top_80"></div>
                        <!--===============spacing==============-->
                        <div class="default-container">
                            <div class="row">
                                <div class="col-lg-6 m-auto">
                                    <div class="title_all_box style_seven text-center dark_color">
                                        <div class="title_sections">
                                            <div class="before_title">
                                                Our Records
                                            </div>
                                            <div class="title" style="font-size: 35px">Connecting Bangladesh</div>
                                            <div class="small_text_sub">Our Records</div>
                                        </div>
                                        <!--===============spacing==============-->
                                        <div class="pd_bottom_40"></div>
                                        <!--===============spacing==============-->
                                    </div>
                                </div>
                            </div>
                            <section class="section__counter three_column">
                                <div class="grid_show_case grid_layout clearfix" style="position: relative; height: 209px;">
                                   <div class="grid_box _card" style="position: absolute; left: 0px; top: 0px;">
                                      <div class="counter-block style_one count-box counted">
                                         <div class="icon_box icon_yes">
                                            <div class="icon">
                                                <img src="{{asset('assets/backend/img/records/car.png')}}" alt="img">
                                            </div>
                                            <div class="coun_ter">
                                               <span class="count-text" data-speed="1500" data-stop="{{count($cars)+982}}">{{count($cars)+982}}</span>
                                               <small>+</small>
                                            </div>
                                         </div>
                                         <div class="content_box">
                                            <h6>Cars connected</h6>
                                         </div>
                                      </div>
                                   </div>
                                   <div class="grid_box _card" style="position: absolute; left: 379.953px; top: 0px;">
                                      <div class="counter-block style_one count-box counted">
                                         <div class="icon_box icon_yes">
                                            <div class="icon">
                                                <img src="{{asset('assets/backend/img/records/motorcycle.png')}}" alt="img">
                                            </div>
                                            <div class="coun_ter">
                                               <span class="count-text" data-speed="1500" data-stop="{{count($motorcycle)+714}}">{{count($motorcycle)+714}}</span>
                                               <small>+</small>
                                            </div>
                                         </div>
                                         <div class="content_box">
                                            <h6>Motorbikes secured</h6>
                                         </div>
                                      </div>
                                   </div>
                                   <div class="grid_box _card" style="position: absolute; left: 759.906px; top: 0px;">
                                      <div class="counter-block style_one count-box counted">
                                         <div class="icon_box   icon_yes ">
                                            <div class="icon">
                                                <img src="{{asset('assets/backend/img/records/truck.png')}}" alt="img">
                                            </div>
                                            <div class="coun_ter">
                                               <span class="count-text" data-speed="1500" data-stop="{{count($truck)+653}}">{{count($truck)+653}}</span>
                                               <small>+</small>
                                            </div>
                                         </div>
                                         <div class="content_box">
                                            <h6>Trucks connected</h6>
                                         </div>
                                      </div>
                                   </div>
                                </div>
                             </section>
                             <section class="section__counter three_column">
                                <div class="grid_show_case grid_layout clearfix" style="position: relative; height: 209px;">
                                   <div class="grid_box _card" style="position: absolute; left: 0px; top: 0px;">
                                      <div class="counter-block style_one count-box counted">
                                         <div class="icon_box icon_yes">
                                            <div class="icon">
                                                <img src="{{asset('assets/backend/img/records/excavator.png')}}" alt="img">
                                            </div>
                                            <div class="coun_ter">
                                               <span class="count-text" data-speed="1500" data-stop="{{count($excavator)+count($cng)+304}}">{{count($excavator)+count($cng)+304}}</span>
                                               <small>+</small>
                                            </div>
                                         </div>
                                         <div class="content_box">
                                            <h6>Excavators tracked</h6>
                                         </div>
                                      </div>
                                   </div>
                                   <div class="grid_box _card" style="position: absolute; left: 379.953px; top: 0px;">
                                      <div class="counter-block style_one count-box counted">
                                         <div class="icon_box icon_yes">
                                            <div class="icon">
                                                <img src="{{asset('assets/backend/img/records/happy_client.png')}}" alt="img">
                                            </div>
                                            <div class="coun_ter">
                                               <span class="count-text" data-speed="1500" data-stop="{{count($users)+584}}">{{count($users)+584}}</span>
                                               <small>+</small>
                                            </div>
                                         </div>
                                         <div class="content_box">
                                            <h6>Happy Clients</h6>
                                         </div>
                                      </div>
                                   </div>
                                   <div class="grid_box _card" style="position: absolute; left: 759.906px; top: 0px;">
                                      <div class="counter-block style_one count-box counted">
                                         <div class="icon_box   icon_yes ">
                                            <div class="icon">
                                                <img src="{{asset('assets/backend/img/records/city.png')}}" alt="img">
                                            </div>
                                            <div class="coun_ter">
                                               <span class="count-text" data-speed="1500" data-stop="65">65</span>
                                               <small>+</small>
                                            </div>
                                         </div>
                                         <div class="content_box">
                                            <h6>Cities covered</h6>
                                         </div>
                                      </div>
                                   </div>
                                </div>
                             </section>
                        </div>
                        <!--===============spacing==============-->
                        <div class="pd_bottom_60"></div>
                        <!--===============spacing==============-->
                    </div>
                </section>
                <!---our records post end-->

                <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->

                <!-- testimonial start -->
                <section  class="testimonial-section bg_op_1">
                    <!--===============spacing==============-->
                    <div class="pd_top_90"></div>
                    <!--===============spacing==============-->
                       <div class="container">
                          <div class="row">
                            <div class="col-lg-6 m-auto">
                                <div class="title_all_box style_seven text-center dark_color">
                                    <div class="title_sections">
                                        <div class="before_title">
                                            Customer Reviews
                                        </div>
                                        <div class="title" style="font-size: 35px">See What Our Clients Speak</div>
                                        <div class="small_text_sub">Customer Reviews</div>
                                    </div>
                                    <!--===============spacing==============-->
                                    <div class="pd_bottom_40"></div>
                                    <!--===============spacing==============-->
                                </div>
                            </div>
                          </div>

                          <div class="row">
                             <div class="col-lg-9 m-auto">
                                <div class="testimonial_sec style_v2_two">
                                   <div class="swiper-container" data-swiper='{
                                      "autoplay": {
                                        "delay": 6000
                                      },
                                      "freeMode": false,
                                      "loop": true,
                                      "speed": 1000,
                                      "centeredSlides": false,
                                      "slidesPerView": 1,
                                      "spaceBetween": 30,
                                      "pagination": {
                                        "el": ".swiper-pagination",
                                        "clickable": true
                                      },
                                      "navigation": {
                                         "nextEl": ".next-single-one",
                                         "prevEl": ".prev-single-one"
                                       },
                                      "breakpoints": {
                                         "1200": {
                                            "slidesPerView": 1
                                         },
                                         "1024": {
                                          "slidesPerView": 1
                                         },
                                        "768": {
                                          "slidesPerView": 1
                                        },
                                        "576": {
                                          "slidesPerView": 1
                                        },
                                        "0": {
                                          "slidesPerView": 1
                                        }
                                      }
                                    }'>
                                      <div class="swiper-wrapper">
                                        @foreach($testimonials as $data)
                                         <div class="swiper-slide">
                                            <div class="testimonial_box clearfix">
                                               <div class="authour_details">
                                                  <div class="c_image">
                                                     <img src="{{ $data->client_image }}" alt="image">
                                                  </div>
                                                  <div class="comment" style="color: black">
                                                    {{$data->client_fedback}}
                                                  </div>
                                                  <div class="details clearfix">
                                                     <div class="c_content">
                                                        <div class="content_in">
                                                           <h2 style="color: black">- {{$data->client_name}}</h2>
                                                        </div>
                                                     </div>
                                                  </div>
                                               </div>
                                            </div>
                                         </div>
                                         @endforeach
                                      </div>
                                   </div>
                                   <div class="arrows">
                                      <div class="prev-single-one"></div>
                                      <div class="next-single-one"></div>
                                   </div>
                                </div>
                          </div>
                          </div>
                       </div>
                    <!--===============spacing==============-->
                    <div class="pd_bottom_80"></div>
                    <!--===============spacing==============-->
                    </section>
                    <!--testimonial end-->
                <!-- testimonial end -->

                <!--===============spacing==============-->
                <div class="pd_bottom_70"></div>
                <!--===============spacing==============-->
            </div>
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
@endsection
