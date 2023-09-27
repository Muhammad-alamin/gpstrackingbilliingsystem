<!DOCTYPE html>
<html lang="en-US">
@include('new_frontend.layouts._head')
<body class="home theme-creote page-home-default-one">
    <div id="page" class="page_wapper hfeed site">
        {{-- <div class="style-switcher">
            <a href="#" id="switcher-toggler"><i class="fa fa-cog"></i></a>
            <h3>Color Skins</h3>
            <ul id="colorschemeOptions" title="Switch Color" data-css-path="assets/css/scss/elements/color-switcher/">
                <li>
                    <a href="#" data-theme="color" style="background-color: #078586;"> </a>
                </li>
                <li>
                    <a href="#" data-theme="color1" style="background-color: #e5102a;"> </a>
                </li>
                <li>
                    <a href="#" data-theme="color2" style="background-color: #3ead3c;"> </a>
                </li>
                <li>
                    <a href="#" data-theme="color3" style="background-color: #fed000;"> </a>
                </li>
                <li>
                    <a href="#" data-theme="color4" style="background-color: #ff5538;"> </a>
                </li>
                <li>
                    <a href="#" data-theme="color5" style="background-color: #246af4;"> </a>
                </li>
            </ul>
        </div> --}}
        <div id="wrapper_full" class="content_all_warpper">
            <!----page-header----->
            {{-- <div class="mini_cart_togglers fixed_cart">
                <div class="mini-cart-count">
                    0
                </div>
                <i class="icon-shopping-cart"></i>
            </div> --}}
            <!----preloader----->
            <div class="preloader-wrap">
                <div class="preloader"style="background-color: white; background-image:url({{ asset('assets/new_frontend/assets/images/gpsloader2.gif') }})">
                </div>
                <div class="overlay"></div>
            </div>
            <!----preloader end----->
            @include('new_frontend.layouts._topNav')
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
            @yield('content')
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->
        </div>
        @include('new_frontend.layouts._footer')
   <!---==============mobile menu =================-->
   <div class="crt_mobile_menu">
    <div class="menu-backdrop"></div>
    <nav class="menu-box">
       <div class="close-btn"><i class="icon-close"></i></div>
       {{-- <form role="search" method="get" action="#">
          <input type="search" class="search" placeholder="Search..." value="" name="s" title="Search" />
          <button type="submit" class="sch_btn"> <i class="icon-search"></i></button>
       </form> --}}
       <div class="menu-outer">
          <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
       </div>
    </nav>
 </div>
 <!---==============mobile menu end =================-->
 <!---==============search popup =================-->
 {{-- <div id="search-popup" class="search-popup">
    <div class="close-search"><i class="fa fa-times"></i></div>
    <div class="popup-inner">
       <div class="overlay-layer"></div>
       <div class="search-form">
          <fieldset>
             <form role="search" method="get" action="#">
                <input type="search" class="search" placeholder="Search..." value="" name="s" title="Search" />
                <button type="submit" class="sch_btn"> <i class="icon-search"></i></button>
             </form>
          </fieldset>
       </div>
    </div>
 </div> --}}
 <!---==============search popup end =================-->
 <!---==============modal popup =================-->
 <div class="modal_popup one">
    <div class="modal-popup-inner">
       <div class="close-modal"><i class="fa fa-times"></i></div>
       <div class="modal_box">
          <div class="row">
             <div class="col-lg-5 col-md-12 form_inner">
                <div class="form_content">

                      <form class="contact-form" method="post" action="{{ route('contact_us') }}">
                        @csrf
                         <p>
                            <label> Your name<br />
                              <input type="text" name="name" value="" size="40"   aria-required="true" aria-invalid="false" placeholder="You name Sir?" />
                              <br />
                               <i class="fa fa-user"></i><br />
                            </label>
                         </p>
                         <p>
                            <label> Phone Number<br />
                              <input type="number" name="phone" pattern=".{11,11}" value="" size="40"   aria-required="true" aria-invalid="false" placeholder="May we have your phone number sir?" required="" />
                              <br />
                               <i class="fa fa-phone"></i><br />
                            </label>
                         </p>
                         <p><label> Your email<br />
                             <input type="email" name="email" value="" size="40" aria-required="true" aria-invalid="false"  placeholder="Enter your email" required="" />
                             <br />
                            <i class="fa fa-envelope"></i><br />
                            </label>
                         </p>
                         <p>
                            <label> Your message<br />
                               <textarea name="message"  cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea"  aria-invalid="false" placeholder="How may we help you sir?" required=""></textarea>
                               <br />
                               <i class="fa fa-comments"></i><br />
                            </label>
                         </p>
                         <p><button type="submit" value="Submit" >Submit</button></p>

                      </form>

                </div>
             </div>
             <div class="col-lg-7 col-md-12 about_company_inner">
                <div class="abt_content">
                   <div class="logo">
                      <img src="{{asset('assets/frontend/images/techno/TechnoLogo.png')}}" alt="TechnoTrack" class="company_logo_modal">
                   </div>
                   <div class="text">
                      <p> At Techno Track, our vision is simple yet powerful: to create a world where vehicle tracking is seamless, reliable, and accessible to all. We believe that through innovative technology and unwavering commitment to our clients, we can transform the way people interact with their vehicles, making their journeys safer, more efficient, and ultimately, more enjoyable.</p>
                      <a href="javascript:void(0)">Read More</a>
                   </div>
                   <div class="post_contet_modal">
                      <h2> Our Services</h2>
                      <div class="post_enable">
                         <div class="modal_post_grid">
                            <a href="javascript:void(0)">
                               <img width="852" height="812" src="{{ asset('assets/new_frontend/assets/images/cng.webp') }}"
                                  class="main_img wp-post-image" alt="img" />
                            </a>
                         </div>
                         <div class="modal_post_grid">
                            <a href="javascript:void(0)">
                               <img width="852" height="812" src="{{ asset('assets/new_frontend/assets/images/aboutcar.webp') }}"
                                  class="main_img wp-post-image" alt="img" />
                            </a>
                         </div>
                         <div class="modal_post_grid">
                            <a href="javascript:void(0)">
                               <img width="852" height="812" src="{{ asset('assets/new_frontend/assets/images/pickup.webp') }}"
                                  class="main_img wp-post-image" alt="img" />
                            </a>
                         </div>
                         <div class="modal_post_grid">
                            <a href="javascript:void(0)">
                               <img width="852" height="812" src="{{ asset('assets/new_frontend/assets/images/r15.webp') }}"
                                  class="main_img wp-post-image" alt="img" />
                            </a>
                         </div>
                         <div class="modal_post_grid">
                            <a href="javascript:void(0)">
                               <img width="852" height="812" src="{{ asset('assets/new_frontend/assets/images/aboutbus.webp') }}"
                                  class="main_img wp-post-image" alt="img" />
                            </a>
                         </div>
                      </div>
                   </div>
                   <div class="copright">
                    &copy; <script>document.write(new Date().getFullYear());</script> <a href="{{url('/')}}">TechnoTrack.</a> All Rights
                    Reserved.
                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>
 </div>
 <!---==============modal popup end=================-->
 <!---==============cart=================-->
 <div class="side_bar_cart" id="mini_cart">
    <div class="cart_overlay"></div>
    <div class="cart_right_conten">
       <div class="close">
          <div class="close_btn_mini"><i class="icon-close"></i></div>
       </div>
       <div class="cart_content_box">
          <div class="contnet_cart_box">
             <div class="widget_shopping_cart_content">
                <p class="woocommerce-mini-cart__empty-message">No products in the cart.</p>
             </div>
          </div>
       </div>
    </div>
 </div>
 <!---==============cart=================-->

</div>
<!-- Back to top with progress indicator-->
<div class="prgoress_indicator">
 <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
    <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
 </svg>
</div>
@include('new_frontend.layouts._jsScript')
</body>
</html>
