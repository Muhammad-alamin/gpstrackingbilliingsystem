@extends('new_frontend.layouts.master')

@section('title','Sign In')

@section('content')

    <!--===============PAGE CONTENT==============-->
         <!--===============PAGE CONTENT==============-->
         <!--===============PAGE CONTENT==============-->
         <div id="content" class="site-content ">

            <div class="no-container">
                <div class="no-row">
                   <div class="full_width_box">

                         <div class="whole_login_content">
                            <div class="register_login">
                               <div class="simpleParallax"><img decoding="async" src="{{ asset('assets/new_frontend/assets/images/login.webp') }}" class="cover-parallax" alt="image"></div>
                               <div class="login_left_side" style="background-color: black">
                                  <div class="login_content_box">
                                     {{-- <a href="index.html" class="login_logo"><img src="{{asset('assets/frontend/images/techno/TechnoLogo.png')}}" alt="TechnoTrack" class="logo_default" title="TechnoTrack" style="height:55px;" /> --}}
                                     </a>
                                     <div class="login_forms_box">
                                        {{-- <h6>Start For Free</h6> --}}
                                        <h2>Sign In Your Account</h2>
                                        <ul class="nav nav-pills mb-3"  role="tablist">
                                           <li class="nav-item" role="presentation">
                                              <a href="{{ route('user_login') }}" class="nav-link @if(request()->routeIs('user_login'))  active @endif"  type="button">Login</a>
                                           </li>
                                           <li class="nav-item" role="presentation">
                                              <a href="{{ route('user_registration') }}" class="nav-link @if(request()->routeIs('user_registration'))  active @endif" type="button">Register</a>
                                           </li>
                                        </ul>
                                        <div class="tab-content" id="pills-tabContent">
                                           <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                              <form class="login-register-form login" action="{{ route('login') }}" method="post">
                                                @csrf
                                                 <p class="form-row">
                                                    <label for="username">Phone Number&nbsp;<span class="required">*</span></label>
                                                    <input type="text" name="phone" pattern=".{11,11}" id="phone" autocomplete="username" value="{{ old('phone') }}" placeholder="Type Registered Phone Number"  style="background-color: #D3D3D3">
                                                 </p>
                                                 <p class="form-row">
                                                    <label for="password">Password&nbsp;<span class="required">*</span></label>
                                                    <input type="password" name="password" id="password" autocomplete="current-password"  placeholder="Type Password" style="background-color: #D3D3D3">
                                                 </p>
                                                 <p class="form-row">
                                                    <label>
                                                       <input  name="rememberme" type="checkbox" id="rememberme" value="forever" > <span>Remember me</span>
                                                    </label>

                                                        <button type="submit" name="login" value="Log in">Sign in</button>
                                                 </p>
                                                 <p class="lost_password">
                                                    <span style="color: #D3D3D3">Don't have an account yet?</span><a href="{{route('user_registration')}}"> Signup</a>
                                                 </p>
                                              </form>
                                           </div>
                                           <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                              <form method="post" class="login-register-form register">
                                                 <p class="form-row">
                                                    <label for="reg_email">Email address&nbsp;<span class="required">*</span></label>
                                                    <input type="email" name="email" id="reg_email" autocomplete="email" value="">
                                                 </p>
                                                 <p>A link to set a new password will be sent to your email address.</p>
                                                 <div class="privacy-policy-text">
                                                    <p>Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our <a href="#" class="woocommerce-privacy-policy-link" target="_blank">privacy policy</a>.</p>
                                                 </div>

                                              </form>
                                           </div>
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
             <div class="pd_bottom_80"></div>
             <!--===============spacing==============-->
            <!--===============PAGE CONTENT==============-->
            <!--===============PAGE CONTENT==============-->

@endsection
