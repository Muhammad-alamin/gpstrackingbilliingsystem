@extends('new_frontend.layouts.master')

@section('title','Devices')

@section('content')

    <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
            <section class="about-section">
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
                                      Tracking Devices
                                   </div>
                                </div>
                             </div>
                             <div class="col-lg-12">
                                <div class="breadcrumbs creote">
                                   <ul class="breadcrumb m-auto">
                                      <li><a href="{{ url('/') }}">Home</a></li>
                                      <li class="active">Tracking Devices</li>
                                   </ul>
                                </div>
                             </div>
                          </div>
                       </div>
                    </div>
                 </div>
                <!--===============spacing==============-->
                <div class="pd_top_70"></div>
                <!--===============spacing==============-->
                <div class="container">
                   <div class="row">
                    @foreach($device as $data)
                      <div class="col-lg-6 col-md-6 col-sm-12">
                         <div class="image_box_new type_one clearfix">
                            <div class="image_one">
                               <img src="{{ $data->image }}" class="img-fluid height_570px object-fit-cover" alt="img">
                            </div>
                         </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-12">
                         <div class="title_all_box style_six  dark_color">
                            <div class="title_sections">
                               <div class="before_title">
                                  <span class="icon-briefcase icon"></span>
                                  Our Devices
                               </div>
                               <div class="title"> {{$data->device_name}}</div>
                               <p class="description_text">
                                {{$data->description}}
                               </p>
                            </div>
                         </div>
                         <!--===============spacing==============-->
                         <div class="pd_bottom_30"></div>
                         <!--===============spacing==============-->

                         <div class="row gutter_25px">
                            <div class="col-lg-4 col-md-4 col-ms-12">
                               <div class="theme_btn_all color_one">
                                  <a href="{{ route('about_us') }}" target="_blank" rel="nofollow" class="theme-btn one">
                                     Learn More </a>
                               </div>
                                <!--===============spacing==============-->
                         <div class="pd_bottom_25"></div>
                         <!--===============spacing==============-->
                            </div>
                            <div class="col-lg-7 col-md-7 col-sm-12">
                                <div class="extra_content image_with_content dark_color">
                                   <div class="simple_image">
                                      <img src="{{ asset('assets/new_frontend/assets/images/bangladesh.png') }}" alt="img">
                                      <h2> Since 2012, Operating <br> in Bangladesh.</h2>
                                   </div>
                                </div>

                             </div>
                         </div>
                      </div>
                      @endforeach
                   </div>
                </div>
                <!--===============spacing==============-->
                <div class="pd_bottom_80"></div>
                <!--===============spacing==============-->
             </section>

             <section class="faq-section bg_op_1 position-relative" style="background: url({{ asset('assets/new_frontend/assets/images/footer-bg-two.jpg') }});">
                <div class="position_absolute top curve_shape_top_2">
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                      <path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z">
                      </path>
                      <path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z">
                      </path>
                      <path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z">
                      </path>
                   </svg>
                </div>
                <div class="container-fluid pd_zero">
                   <div class="row">
                      <div class="col-lg-6 col-sm-12 col-xs-12  pd_left_100 pd_right_100 md_pd_left_15 md_pd_right_15">
                         <!--===============spacing==============-->
                         <div class="pd_top_110"></div>
                         <!--===============spacing==============-->
                         <div class="title_all_box style_six light_color">
                            <div class="title_sections">
                               <div class="title">Discover Our Devices</div>
                            </div>
                         </div>
                         <!--===============spacing==============-->
                         <div class="pd_bottom_20"></div>
                         <!--===============spacing==============-->
                         <div class="faq_box_all  border_enable">
                            <dl class="accordion faqs_accordion type_one light_color">
                               <dt class="article-title active">
                                  <div class="title_box">
                                     <span class="faq_no">1 </span>How Do I Install Techno Track's GPS Tracking Devices on My Vehicles?


                                  </div>
                               </dt>
                               <dd class="accordion-content hide" style="display: block;">Installing our GPS tracking devices is a straightforward process. We provide detailed installation instructions with each device.
                               </dd>
                               <dt class="article-title">
                                  <div class="title_box">
                                     <span class="faq_no">2 </span>Can I Monitor Multiple Vehicles Simultaneously with Techno Track's Devices?
                                  </div>
                               </dt>
                               <dd class="accordion-content hide" style="display: none;">
                                Yes, absolutely. Our GPS tracking devices are designed to support the monitoring of multiple vehicles simultaneously.
                               </dd>
                               <dt class="article-title">
                                  <div class="title_box">
                                     <span class="faq_no">3 </span> How Often Is the Location Data Updated in Real-Time?
                                  </div>
                               </dt>
                               <dd class="accordion-content hide" style="display: none;">
                                Our GPS tracking devices provide real-time location updates, and the frequency of updates can be customized to suit your needs.
                               </dd>
                               <dt class="article-title">
                                  <div class="title_box">
                                     <span class="faq_no">4 </span> Are Techno Track's Devices Compatible with Mobile Devices and Different Operating Systems? </div>
                               </dt>
                               <dd class="accordion-content hide" style="display: none;">
                                Yes, our GPS tracking devices are compatible with a wide range of mobile devices and operating systems.
                               </dd>
                            </dl>
                         </div>
                         <!--===============spacing==============-->
                         <div class="pd_bottom_110"></div>
                         <!--===============spacing==============-->
                      </div>
                      <div class="col-lg-6 col-sm-12 col-xs-12 position-relative z_99" style="background-image: url({{ asset('assets/new_frontend/assets/images/cargps2.webp') }});">

                      </div>

                   </div>
                </div>
                <div class="position_absolute curve_shape_bottom_2">
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                      <path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z">
                      </path>
                      <path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z">
                      </path>
                      <path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z">
                      </path>
                   </svg> </div>
             </section>
             <!--===============spacing==============-->
             <div class="pd_bottom_80"></div>
             <!--===============spacing==============-->
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
@endsection
