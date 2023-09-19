
<!----header----->
<div class="header_area" id="header_contents">
        <header class="header header_default style_one style_two_remade get_sticky_header"  style="padding-top: 4px">
            <div class="auto-container">
               <div class="row align-items-center">
                  <div class="col-lg-2 col-md-9 col-sm-9 col-xs-9 logo_column">
                     <div class="header_logo_box">
                        <a href="{{url('/')}}" class="logo navbar-brand">
                            <img src="{{asset('assets/frontend/images/techno/TechnoLogo.png')}}" alt="TechnoTrack" class="logo_default" title="TechnoTrack" style="height:55px;" />
                            <img src="{{asset('assets/frontend/images/techno/TechnoLogo.png')}}" alt="TechnoTrack"  class="logo__sticky" title="TechnoTrack" style="height:55px;" />

                        </a>
                     </div>
                  </div>
                  <div class="col-lg-10 col-md-3 col-sm-3 col-xs-3 menu_column">
                     <div class="navbar_togglers hamburger_menu">
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                     </div>
                     <div class="header_content_collapse">
                        <div class="header_menu_box">
                           <div class="navigation_menu">
                              <ul id="myNavbar" class="navbar_nav">
                                 <li class="menu-item menu-item-has-children  @if(request()->routeIs('/'))  active @endif dropdown_full position-static mega_menu nav-item">
                                    <a href="{{url('/')}}" class="">
                                       <span>Home</span>
                                    </a>
                                </li>
                                <li class="menu-item menu-item-has-children  @if(request()->routeIs('feature'))  active @endif nav-item">
                                    <a href="{{route('feature')}}" class="dropdown-toggle nav-link">
                                       <span>Features</span>
                                    </a>
                                 <div class=""></div></li>
                                 <li class="menu-item menu-item-has-children  @if(request()->routeIs('price_list'))  active @endif nav-item">
                                    <a href="{{route('price_list')}}" class="dropdown-toggle nav-link">
                                       <span>Pricing</span>
                                    </a>
                                 <div class=""></div></li>
                                 <li class="menu-item menu-item-has-children  @if(request()->routeIs('our_devices'))  active @endif nav-item">
                                    <a href="{{route('our_devices')}}" class="dropdown-toggle nav-link">
                                       <span>Tracking Device</span>
                                    </a>
                                 </li>
                                 <li class="menu-item  menu-item-has-children  nav-item">
                                    <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                       <span>Bill Pay</span>
                                    </a>
                                 <div class=""></div></li>
                                 <li class="menu-item  menu-item-has-children  @if(request()->routeIs('contact'))  active @endif nav-item">
                                    <a href="{{route('contact')}}" class="dropdown-toggle nav-link">
                                       <span>Contact Us</span>
                                    </a>
                                 <div class="dropdown-btn"></div></li>
                                 <li class="menu-item  menu-item-has-children dropdown nav-item">
                                    <a href="../shop.html" class="dropdown-toggle nav-link">
                                       <span>Login</span>
                                    </a>
                                    <ul class="dropdown-menu">
                                       <li class="menu-item nav-item">
                                          <a href="{{route('user_login')}}" class="dropdown-item nav-link">
                                             <span>Client Login</span>
                                          </a>
                                       </li>
                                       <li class="menu-item  nav-item">
                                          <a href="{{route('user_registration')}}" class="dropdown-item nav-link">
                                             <span>Registration</span>
                                          </a>
                                       </li>
                                       <li class="menu-item  nav-item">
                                        <a href="http://176.9.100.216/" target="_blank" class="dropdown-item nav-link">
                                           <span>GPS Server Login</span>
                                        </a>
                                        </li>
                                    </ul>
                                 <div class="dropdown-btn"><span class="fa fa-angle-down"></span></div></li>
                              </ul>
                           </div>
                        </div>
                        <div class="header_right_content">
                           <ul>
                              <li>
                                 <button type="button" class="contact-toggler"><i class="icon-bar"></i></button>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </header>
    <!-- end of the loop -->
</div>
<!----header end----->
