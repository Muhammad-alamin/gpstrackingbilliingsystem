@extends('new_frontend.layouts.master')

@section('title','Features')

@section('content')

    <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
            <div class="page_header_default style_one ">
                <div class="parallax_cover">
                   <div class="simpleParallax"><img src="{{ asset('assets/new_frontend/assets/images/banner.webp') }}" alt="bg_image"
                         class="cover-parallax"></div>
                </div>
                <div class="page_header_content">
                   <div class="auto-container">
                      <div class="row">
                         <div class="col-md-12">
                            <div class="banner_title_inner">
                               <div class="title_page">
                                  Our Features
                               </div>
                            </div>
                         </div>
                         <div class="col-lg-12">
                            <div class="breadcrumbs creote">
                               <ul class="breadcrumb m-auto">
                                  <li><a href="{{ url('/') }}">Home</a></li>
                                  <li class="active">Our Features</li>
                               </ul>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <!----header----->
             <!----page-CONTENT----->
             <div id="content" class="site-content">
                <section class="process-section">
                    <!--===============spacing==============-->
                    <div class="pd_top_90"></div>
                    <!--===============spacing==============-->
                    <div class="container">
                       <div class="row">
                          <div class="col-lg-2"></div>
                          <div class="col-lg-12">
                            <div class="title_all_box style_seven text-center dark_color">
                                <div class="title_sections">
                                    <div class="before_title">
                                        Our Features
                                    </div>
                                    <div class="small_text_sub">Our Features</div>
                                    <div class="title">Techno Track Features</div>
                                    <p class="description_text">
                                        Cutting-edge features for precision and control. Real-time tracking, geofencing, alerts, and more. Techno Track keeps you connected and secure.
                                     </p>
                                </div>
                                <!--===============spacing==============-->
                                <div class="pd_bottom_30"></div>
                                <!--===============spacing==============-->
                            </div>
                        </div>
                          <div class="col-lg-2"></div>
                       </div>
                       <div class="row">
                        @foreach($feature as $data)
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="choose_box  type_one">
                               <div class="image_box">
                                  <img src="{{ asset($data->image) }}" class="img-fluid svg_image" alt="icon png">
                               </div>
                               <div class="content_box">
                                  <div class="text_box">
                                     <h2>
                                        <a>
                                            {{$data->name}}</a>
                                     </h2>
                                     <p>{{ $data->description}}</p>

                                     {{-- <a href="#" class="read_more type_one" target="_blank">
                                        Read More <span class="icon-arrow-right"></span>
                                     </a> --}}

                                  </div>
                               </div>
                            </div>
                         </div>
                         @endforeach
                    </div>
                 </section>

                 <section class="tab-section pd_left_100 pd_right_100 md_pd_left_15 md_pd_right_15">
                    <div class="inner_section bg_op_1 rounded_radius" style="background-image:url(assets/images/tab-sec-bg.jpg);">
                        <!--===============spacing==============-->
                        <div class="pd_top_100"></div>
                        <!--===============spacing==============-->
                        <div class="container">
                            <div class="row">
                                <div class="tabs_all_box  tabs_all_box_start type_one">
                                    <div class="tab_over_all_box">
                                        <div class="tabs_header clearfix">
                                            <ul class="showcase_tabs_btns nav-pills nav clearfix">
                                                <li class="nav-item">
                                                    <a class="s_tab_btn nav-link active" data-tab="#tabtabone">01.
                                                        Advanced Tracking Technology</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="s_tab_btn nav-link" data-tab="#tabtabone">02.
                                                        User-Friendly Interface</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="s_tab_btn nav-link" data-tab="#tabtabone">03. Safety and Security</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="s_tab_btn nav-link" data-tab="#tabtabone">04. Cost-Effective</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="s_tab_btn nav-link" data-tab="#tabtabone">05.
                                                        Customized Solutions</a>
                                                </li>
                                            </ul>
                                            @php($contact = \App\Contact_info::all())
                                            @if(count($contact) > 0)
                                            @php($contact_data = \App\Contact_info::all()->first())
                                            <div class="toll_free">
                                                <a href="tel:{{$contact_data->header_phone_1}}"> <i class="icon-phone-call"></i>Call For Free
                                                    Consultation</a>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="s_tab_wrapper">
                                            <div class="s_tabs_content">
                                                <div class="s_tab fade active-tab show" id="tabtabone">
                                                    <div class="tab_content one" style="background-image:url({{ asset('assets/new_frontend/assets/images/cargps.webp') }})">
                                                        <div class="content_image">
                                                            <h6>Why Techno Track</h6>

                                                            <h2>Affordable &amp; Trustable</h2>

                                                            <p>We stay at the forefront of GPS tracking technology, continuously upgrading our systems to provide real-time, accurate, and comprehensive vehicle monitoring.</p>

                                                            <a href="{{ route('about_us') }}" target="_blank" rel="nofollow" class="rd_more">Read More <i class="icon-right-arrow"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--===============spacing==============-->
                        <div class="pd_bottom_90"></div>
                        <!--===============spacing==============-->
                    </div>

                </section>

                <section class="faqs-section">
                    <!--===============spacing==============-->
                    <div class="pd_top_80"></div>
                    <!--===============spacing==============-->
                    <div class="container">
                       <div class="row">
                          <div class="col-lg-12">
                             <div class="title_all_box style_two text-center dark_color">
                                <div class="title_sections two">
                                   <div class="before_title">Find Useful</div>
                                   <h2>Question &amp; Answer</h2>
                                   <p>Check our FAQs for quick answers to frequently asked questions we receive.<br> If you
                                      have
                                      other questions write. </p>
                                </div>
                                <!--===============spacing==============-->
                                <div class="mr_bottom_30"></div>
                                <!--===============spacing==============-->
                             </div>
                          </div>
                       </div>
                       <div class="row">
                          <div class="col-xl-3 col-lg-6 mb-5 mb-lg-5 mb-xl-0">
                             <div class="simple_image_boxes height_360px parallax_cover">
                                <img src="{{ asset('assets/new_frontend/assets/images/cargps2.webp') }}" class="simp_img cover-parallax" alt="image">
                             </div>
                             <!--===============spacing==============-->
                             <div class="mr_bottom_25"></div>
                             <!--===============spacing==============-->
                          </div>
                          <div class="col-xl-3 col-lg-6 mb-5 mb-lg-5 mb-xl-0">
                             <div class="simple_image_boxes height_360px parallax_cover">
                                <img src="{{ asset('assets/new_frontend/assets/images/blog-image-10.jpg') }}" class="simp_img cover-parallax" alt="image">
                             </div>
                             <!--===============spacing==============-->
                             <div class="mr_bottom_25"></div>
                             <!--===============spacing==============-->
                          </div>
                          <div class="col-xl-6 col-lg-12">
                             <div class="faq_section type_one">
                                <div class="block_faq">
                                   <div class="accordion">
                                    @foreach($faq as $data)
                                      <dl>
                                         <dt class="faq_header">
                                            <span class="icon-play"></span> {{$data->title}}
                                         </dt>
                                         <dd class="accordion-content hide">
                                            <p>
                                                {{$data->content}}
                                            </p>
                                         </dd>
                                      </dl>
                                      @endforeach
                                   </div>
                                </div>
                             </div>
                          </div>
                       </div>
                    </div>
                    <!--===============spacing==============-->
                    <div class="pd_bottom_60"></div>
                    <!--===============spacing==============-->
                 </section>
            </div>
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
@endsection
