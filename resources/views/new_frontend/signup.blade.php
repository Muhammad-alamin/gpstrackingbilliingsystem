@extends('new_frontend.layouts.master')

@section('title','Sign Up')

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
                               <div class="simpleParallax"><img decoding="async" src="{{ asset('assets/new_frontend/assets/images/signup.webp') }}" class="cover-parallax" alt="image"></div>
                               <div class="login_left_side" style="background-color: black; max-width:600px;">
                                  <div class="login_content_box">
                                     {{-- <a href="index.html" class="login_logo"><img src="{{asset('assets/frontend/images/techno/TechnoLogo.png')}}" alt="TechnoTrack" class="logo_default" title="TechnoTrack" style="height:55px;" /> --}}
                                     </a>
                                     <div class="login_forms_box">
                                        {{-- <h6>Start For Free</h6> --}}
                                        <h2>Register New Account</h2>
                                        <ul class="nav nav-pills mb-3"  role="tablist">
                                           <li class="nav-item" role="presentation">
                                              <a href="{{ route('user_login') }}" class="nav-link @if(request()->routeIs('user_login'))  active @endif"  type="button">Login</a>
                                           </li>
                                           <li class="nav-item" role="presentation">
                                              <a href="{{ route('user_registration') }}" class="nav-link @if(request()->routeIs('user_registration'))  active @endif" type="button">Register</a>
                                           </li>
                                        </ul>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <section class="contact_form_box_all type_three">
                                               <div class="contact_form_box_inner simple_form">
                                                  <div class="contact_form_shortcode">
                                                     <div role="form" class="wpcf7">
                                                        <form action="{{route('user_registration_store')}}" method="post" class="wpcf7-form init">
                                                            @csrf
                                                           <div class="row">
                                                              <div class="col-lg-12">
                                                                <p class="form-row">
                                                                    <p class="text-head">Name  <span class="text-danger">*</span></p>
                                                                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" value="{{ old('name') }}" style="background-color: #D3D3D3">
                                                                    @if ($errors->has('name'))
                                                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                                                    @endif                                                                 </p>
                                                              </div>
                                                              <div class="col-lg-12" style="color: white">
                                                                <p class="text-head">Address  <span class="text-danger">*</span></p><br>
                                                                    <input type="text" class="form-control" id="par_add" name="par_add" placeholder="Enter your address details"  autocomplete="off" value="{{ old('par_add') }}" style="background-color: #D3D3D3">
                                                                    @if ($errors->has('par_add'))
                                                                        <span class="text-danger">{{ $errors->first('par_add') }}</span>
                                                                    @endif
                                                              </div>
                                                              <div class="col-lg-6">
                                                                <p class="text-head">Email  <span class="text-danger">*</span></p><br>
                                                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your valid email address" value="{{ old('email') }}" autocomplete="off" style="background-color: #D3D3D3">
                                                                    @if ($errors->has('email'))
                                                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                                                    @endif
                                                              </div>
                                                              <div class="col-lg-6">
                                                                <p class="text-head">Mobile Number  <span class="text-danger">*</span></p><br>
                                                                    <input type="text" pattern=".{11,11}" max="11" class="form-control" id="phone" name="phone" placeholder="017XXXXXXXX" autocomplete="off" style="background-color: #D3D3D3">
                                                                    @if ($errors->has('phone'))
                                                                    <span class="text-danger">{{ $errors->first('phone') }}</span>
                                                                    @endif
                                                              </div>
                                                              <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <p class="text-head">Password  <span class="text-danger">*</span></p>
                                                                    <input type="password" class="form-control" id="password" name="password" placeholder="Your password" autocomplete="off" style="background-color: #D3D3D3">
                                                                </div>
                                                                @if ($errors->has('password'))
                                                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                                                @endif
                                                             </div>
                                                             <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <p class="text-head">Retype Password  <span class="text-danger">*</span></p>
                                                                    <input type="password" class="form-control" id="password-confirm" name="password_confirmation" placeholder="Confirm password" autocomplete="new-password" style="background-color: #D3D3D3">
                                                                </div>
                                                             </div>
                                                             <div class="col-lg-12">
                                                                <div class="mb-3">
                                                                    <p class="text-head">Vehicle Registration number  <span class="text-danger">*</span></p>
                                                                    <input type="text" class="form-control"  placeholder="Vehicle Registration Number"  name="car_number" style="background-color: #D3D3D3">
                                                                </div>
                                                             </div>
                                                             <div class="col-lg-12">
                                                                <div class="mb-3">
                                                                    <p class="text-head">Vehicle Type  <span class="text-danger">*</span></p>
                                                                    <input type="text" class="form-control"  placeholder="Vehicle Brand & Model" id="car_model" name="car_model" value="{{ old('car_model') }}" style="background-color: #D3D3D3">
                                                                    @if ($errors->has('car_model'))
                                                                        <span class="text-danger">{{ $errors->first('car_model') }}</span>
                                                                 @endif
                                                             </div>
                                                              <div class="col-lg-12">
                                                                <button type="submit" name="login" value="Log in">Submit</button>
                                                              </div>
                                                           </div>

                                                        </form>
                                                     </div>
                                                  </div>
                                               </div>
                                            </section>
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
