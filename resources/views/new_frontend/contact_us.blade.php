@extends('new_frontend.layouts.master')

@section('title','Contact Us')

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
                              Contact Us
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="breadcrumbs creote">
                           <ul class="breadcrumb m-auto">
                              <li><a href="index.html">Home</a> </li>
                              <li class="active">Contact Us</li>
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
                <div class="container">
                <div class="row default_row">
                    <div class="full_width_box">
                        <!--===============spacing==============-->
                        <div class="pd_top_90"></div>
                        <!--===============spacing==============-->
                        @if($contact->count() > 0)
                        <section class="creote-contact-box">
                            <div class="row">
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-4 mb-lg-4 mb-xl-0">
                                <div class="contact_box_content style_one">
                                    <div class="contact_box_inner icon_yes ">
                                        <div class="icon_bx">
                                        <span class="fa fa-headphones"></span>
                                        </div>
                                        <div class="contnet">
                                        <h3>General Enquires</h3>
                                        <p><a href="tel:{{$contact->first()->header_phone_1}}" style="color: black">Sales: {{$contact->first()->header_phone_1}}</a></p>
								        <p><a href="tel:{{$contact->first()->header_phone_3}}" style="color: black">Support: {{$contact->first()->header_phone_3}}</a></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-4 mb-lg-4 mb-xl-0">
                                <div class="contact_box_content style_one">
                                    <div class="contact_box_inner icon_yes">
                                        <div class="icon_bx">
                                        <span class="icon-placeholder"></span>
                                        </div>
                                        <div class="contnet">
                                        <h3> Post Address </h3>
                                        <p>{{$contact->first()->address}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="contact_box_content style_one">
                                    <div class="contact_box_inner icon_yes">
                                        <div class="icon_bx">
                                        <span class="fa fa-envelope-o"></span>
                                        </div>
                                        <div class="contnet">
                                        <h3> Mail us </h3>
                                        <p><a href="mailto:{{$contact->first()->email}}" class="email" style="color: black">{{$contact->first()->email}}</a></p>
                                        <br>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </section>
                        @endif
                        <!--===============spacing==============-->
                        <div class="pd_bottom_70"></div>
                        <!--===============spacing==============-->
                        <section class="contact-section bg_light_1 pd_left_100 pd_right_100 md_pd_left_15 md_pd_right_15">
                            <div class="inner_section rounded_radius bg_op_1" style="background: url({{ asset('assets/new_frontend/assets/images/contact.webp') }});">
                                <!--===============spacing==============-->
                                <div class="pd_top_80"></div>
                                <!--===============spacing==============-->
                                <div class="container">
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="title_all_box style_one light_color">
                                                <div class="title_sections">
                                                    <div class="before_title">Get in Touch with Techno Track</div>
                                                    <h2>Contact us at Techno Track for all your GPS tracking needs and inquiries.</h2>
                                                </div>
                                                <!--===============spacing==============-->
                                                <div class="pd_bottom_20"></div>
                                                <!--===============spacing==============-->
                                            </div>
                                        </div>
                                        <div class="col-lg-6 hidden-lg">
                                        </div>
                                    </div>
                                </div>
                                <!--===============spacing==============-->
                                <div class="pd_bottom_80"></div>
                                <!--===============spacing==============-->
                            </div>
                        </section>

                        <section class="contact-box-sections">
                            <div class="container">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="funfacts">
                                            <!--===============spacing==============-->
                                            <div class="pd_top_80"></div>
                                            <!--===============spacing==============-->
                                            <div class="row gutter_25px">
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                                    <div class="counter-block style_three count-box counted">
                                                        <div class="icon_box icon_yes ">
                                                            <div class="icon">
                                                                <span class="icon-placeholder"></span>
                                                            </div>
                                                        </div>
                                                        <div class="content_box">
                                                            <p>From coast to coast, our coverage is city-wide.</p>
                                                            <h6>
                                                                <div class="coun_ter">
                                                                    <span class="count-text" data-speed="1500" data-stop="65">65</span>
                                                                    <small>+</small>
                                                                </div>
                                                                Cities Covered
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                                    <div class="counter-block style_three count-box counted">
                                                        <div class="icon_box icon_yes ">
                                                            <div class="icon">
                                                                <span class="icon-like"></span>
                                                            </div>
                                                        </div>
                                                        <div class="content_box">
                                                            <p>Experience the Techno Track difference with our satisfied clients.</p>
                                                            <h6>
                                                                <div class="coun_ter">
                                                                    <span class="count-text" data-speed="1500" data-stop="1884">1884</span>
                                                                    <small>+</small>
                                                                </div>
                                                                Satisfied clients
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--===============spacing==============-->
                                            <div class="pd_bottom_25"></div>
                                            <!--===============spacing==============-->
                                            <div class="description_box">
                                                <p>Reach out to us at Techno Track through our contact page to explore our GPS tracking solutions, get answers to your queries, or discuss how we can tailor our services to meet your specific needs. </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="contact_form_box_all type_four mr_top_minus_320 mr_md_top_zero">
                                            <div class="title_all_box style_one text-center dark_color">
                                                <div class="title_sections">
                                                    <div class="before_title">
                                                        Reach Us
                                                    </div>
                                                    <h2>Send a message</h2>
                                                </div>
                                                <!--===============spacing==============-->
                                                <div class="pd_bottom_20"></div>
                                                <!--===============spacing==============-->
                                            </div>
                                            <div class="contact_form_box_inner simple_form">
                                                <div class="contact_form_shortcode">
                                                    <form action="{{ route('contact_us') }}" method="post" class="wpcf7-form init" novalidate="novalidate" data-status="init">
                                                        @csrf
                                                        <div class="row gutter_15px">
                                                            <div class="col-lg-6">
                                                                <label> Your name<br>
                                                                    <input type="text" name="name" id="name" placeholder="You name Sir?" />
                                                                    <i class="fa fa-user"></i><br>
                                                                </label>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label> Phone Number<br>
                                                                    <input type="number" name="phone"  pattern=".{11,11}" id="senderPhone" placeholder="Phone number sir?" required="" />
                                                                    <i class="fa fa-phone"></i><br>
                                                                </label>
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <label> Email<br>
                                                                    <span class="wpcf7-form-control-wrap" data-name="tel-922"><input type="email" name="email" id="senderEmail" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-tel wpcf7-validates-as-tel" aria-invalid="false" placeholder="Enter Your Email" required="" /></span><br>
                                                                    <i class="fa fa-envelope"></i><br>
                                                                </label>
                                                            </div>
                                                            <div class="col-lg-12 text_area">
                                                                <label> Your message (optional)<br>
                                                                    <span class="wpcf7-form-control-wrap" data-name="your-message"><textarea placeholder="How may we help you sir?" name="message" id="senderMessage" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" required=""></textarea></span><br>
                                                                    <i class="fa fa-comments"></i><br>
                                                                </label>
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <button type="submit" value="Submit" class="wpcf7-form-control has-spinner wpcf7-submit">Submit<span class="wpcf7-spinner"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!--===============spacing==============-->
                                            <div class="pd_bottom_20"></div>
                                            <!--===============spacing==============-->
                                            <div class="contact_box_content style_two">
                                                <div class="contact_box_inner color_one">
                                                    <div class="icon_bx">
                                                        <span class="icon-play"></span>
                                                    </div>
                                                    @if($contact->count() > 0)
                                                    <div class="text ">
                                                        <h3> General Enquires </h3>
                                                        <p>
                                                            <a href="tel:{{$contact->first()->header_phone_3}}" style="color: black">Support: {{$contact->first()->header_phone_3}}</a>
                                                            &amp; Email: <a href="mailto:{{$contact->first()->email}}" class="email" style="color: black">{{$contact->first()->email}}</a>
                                                        </p>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>



                                    </div>
                                </div>
                            </div>
                            <!--===============spacing==============-->
                            <div class="pd_bottom_80"></div>
                            <!--===============spacing==============-->
                        </section>

                        <section class="service-section-one">
                            <!--===============spacing==============-->
                            <div class="pd_top_90"></div>
                            <!--===============spacing==============-->
                            <div class="default-container">
                                <div class="row">
                                    <div class="col-lg-7">
                                        <div class="title_all_box style_one  dark_color">
                                            <div class="title_sections left">
                                                <div class="title"> Smart Solutions: Innovation, Practicality, Excellence</div>
                                                <p> Innovation drives us forward, practicality keeps us grounded, and excellence defines our commitment to delivering top-notch solutions.</p>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!--===============spacing==============-->
                                <div class="pd_top_10"></div>
                                <!--===============spacing==============-->
                                <div class="row">
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                        <div class="icon_box_all  style_eight">
                                            <div class="icon_content">
                                                <div class="icon">
                                                    <span class=" icon-support"></span>
                                                </div>
                                                <div class="text_box">
                                                    <h2>
                                                        <a href="#">
                                                            24/7 support
                                                        </a>
                                                    </h2>
                                                    <p>
                                                        Round-the-clock Customer support, 24/7, always there when you need us.
                                                    </p>
                                                </div>
                                            </div>


                                        </div>
                                        <!--===============spacing==============-->
                                <div class="pd_bottom_20"></div>
                                <!--===============spacing==============-->
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                        <div class="icon_box_all  style_eight">
                                            <div class="icon_content">
                                                <div class="icon">
                                                    <span class=" icon-united"></span>
                                                </div>
                                                <div class="text_box">
                                                    <h2>
                                                        <a href="#">
                                                            Experience Team
                                                        </a>
                                                    </h2>
                                                    <p>
                                                        Empower your Experience Team to shape exceptional employee journeys.
                                                    </p>
                                                </div>
                                            </div>


                                        </div>
                                           <!--===============spacing==============-->
                                <div class="pd_bottom_20"></div>
                                <!--===============spacing==============-->
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                        <div class="icon_box_all  style_eight">
                                            <div class="icon_content">
                                                <div class="icon">
                                                    <span class=" icon-solution"></span>
                                                </div>
                                                <div class="text_box">
                                                    <h2>
                                                        <a href="#">
                                                            Smart solutions
                                                        </a>
                                                    </h2>
                                                    <p> Smart Solutions: Where Innovation Meets Practicality.
                                                    </p>
                                                </div>
                                            </div>


                                        </div>
                                           <!--===============spacing==============-->
                                <div class="pd_bottom_20"></div>
                                <!--===============spacing==============-->
                                    </div>
                                </div>
                            </div>
                            <!--===============spacing==============-->
                            <div class="pd_bottom_70"></div>
                            <!--===============spacing==============-->
                        </section>

                        <section class="contact-map-section">
                            <div class="container">
                               <div class="row">
                                  <div class="col-lg-12">
                                     <section class="map-section">
                                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14604.1723446786!2d90.360309!3d23.78148!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c0bf290fd209%3A0xc91883ddd79029ec!2sKallyanpur%20Main%20Rd%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1695460275203!5m2!1sen!2sbd" width="1100" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                     </section>
                                    </div>
                                  </div>
                               </div>
                            </div>
                            <!--===============spacing==============-->
                            <div class="pd_top_90"></div>
                            <!--===============spacing==============-->
                         </section>
                    </div>
                </div>
                </div>
            </div>
             <!--===============spacing==============-->
             <div class="pd_bottom_80"></div>
             <!--===============spacing==============-->
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->

@endsection
