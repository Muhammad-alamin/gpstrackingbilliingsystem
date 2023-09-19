<!---==============footer start =================-->
<div class="footer_area sixteen position-relative pd_left_100 pd_right_100  md_pd_left_15 md_pd_right_15" id="footer_contents">
    <div class="inner_section">
        <div class="footer_widgets_wrap bg_op_1 rounded_radius"
            style="background: url({{ asset('assets/new_frontend/assets/images/home-10-content-1.jpg') }});">
            <!--===============spacing==============-->
            <div class="pd_top_90"></div>
            <!--===============spacing==============-->
            <div class="default-container">
                <div class="row">
                    <div class="col-lg-5 col-md-6 col-sm-12">
                        <div class="footer_widgets wid_tit style_one">
                            <div class="fo_wid_title light_color">
                                <h2>Contact information</h2>
                            </div>
                        </div>
                        <!--===============spacing==============-->
                        <div class="pd_bottom_20"></div>
                        <!--===============spacing==============-->
                        <div class="footer_widgets get_in_touch_foo light_color">
                            <div class="get_intouch_inrfo">
                                <div class="foo_cont_inner">
                                    @php($contact = \App\Contact_info::all())
                                @if(count($contact) > 0)
                                @php($contact_data = \App\Contact_info::all()->first())

                                <div class="top">
                                    <h6> Location</h6>
                                    <p class="color_white">
                                        {{$contact_data->address}}
                                    </p>
                                </div>
                                <div class="bottom">
                                    <h6> Contact</h6>
                                    <div class="con_content">
                                        <h5> Sales :</h5>
                                        <i class="fa fa-phone color_white"></i> <a class="color_white" href="tel:{{$contact_data->header_phone_1}}">{{$contact_data->header_phone_1}}</a>

                                    </div>
                                    <div class="con_content">
                                        <h5> Billing :</h5>
                                        <i class="fa fa-phone color_white"></i> <a class="color_white" href="tel:{{$contact_data->header_phone_2}}">{{$contact_data->header_phone_2}}</a>

                                    </div>
                                    <div class="con_content">
                                        <h5> Support :</h5>
                                        <i class="fa fa-phone color_white"></i> <a class="color_white" href="tel:{{$contact_data->header_phone_3}}">{{$contact_data->header_phone_3}}</a>

                                    </div>
                                    <div class="con_content">
                                        <h5> Mail Us :</h5>
                                        <a class="color_white" href="mailto:{{$contact_data->email}}">{{$contact_data->email}}</a>
                                    </div>
                                </div>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <div class="footer_widgets wid_tit style_two">
                            <div class="fo_wid_title light_color">
                                <h2>Quick Links</h2>
                            </div>
                        </div>
                        <!--===============spacing==============-->
                        <div class="pd_bottom_20"></div>
                        <!--===============spacing==============-->
                        <div class="footer_widgets clearfix">
                            <div class="list_item_box style_one light_color">
                                <ul>
                                    <li><a href="#">About Us</a></li>
										<li><a href="{{route('blogs')}}">Blog Posts</a></li>
										<li><a href="#">Servies</a></li>
										<li><a href="{{route('price_list')}}">Pricing</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="footer_widgets wid_tit style_two">
                            <div class="fo_wid_title light_color">
                                <h2>Follow us on facebook</h2>
                                <div>
                                    <iframe height="181" width="280" class="fbplugin" src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FTechnoTrackBD%2F&amp;tabs&amp;width=280&amp;height=181&amp;small_header=false&amp;adapt_container_width=true&amp;hide_cover=false&amp;show_facepile=true&amp;appId" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowtransparency="true" allow="encrypted-media"></iframe>
                                    <iframe class="fblike" src="https://www.facebook.com/plugins/like.php?href=https%3A%2F%2Fweb.facebook.com%2FTechnoTrackBD&width=162&layout=button_count&action=like&size=large&share=true&height=46&appId" width="180" height="46" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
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
            <div class="pd_bottom_50"></div>
            <!--===============spacing==============-->
        </div>
        <div class="footer-copyright">
            <!--===============spacing==============-->
            <div class="pd_top_20"></div>
            <!--===============spacing==============-->
            <div class="default-container">
                <div class="row align-items-center">
                    <div class="col-lg-2 col-md-12">
                        <div class="footer_logo">
                            <a href="{{url('/')}}" class="logo navbar-brand">
                                <img src="{{asset('assets/frontend/images/techno/TechnoLogo.png')}}" alt="TechnoTrack"  class="logo__sticky" title="TechnoTrack" style="height:55px;" />
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div>
                            &copy; <script>document.write(new Date().getFullYear());</script> <a href="{{url('/')}}">TechnoTrack.</a> All Rights
                            Reserved.
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 text-md-end">
                        <div class="social_media_v_one style_two">
                            <ul>
                                <li>
                                    <a href="https://web.facebook.com/TechnoTrackBD"> <span class="fa fa-facebook"></span>
                                        <small>facebook</small>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)"> <span class="fa fa-twitter"></span>
                                        <small>twitter</small>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)"> <span class="fa fa-skype"></span>
                                        <small>skype</small>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)"> <span class="fa fa-instagram"></span>
                                        <small>instagram</small>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)"> <span class="fa fa-youtube"></span>
                                        <small>youtube</small>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--===============spacing==============-->
            <div class="pd_bottom_20"></div>
            <!--===============spacing==============-->
        </div>
    </div>


</div>
<!---==============footer end =================-->
