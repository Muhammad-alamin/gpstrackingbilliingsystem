@extends('new_frontend.layouts.master')

@if(isset($tag))

@section('title',$tag)

@else

@section('title','TechnoBlog')

@endif

@section('content')

<div class="page_header_default style_one">
    <div class="parallax_cover">
       <div class="simpleParallax"><img src="{{ asset('assets/new_frontend/assets/images/banner.webp') }}" alt="bg_image" class="cover-parallax"></div>
    </div>
    <div class="page_header_content">
       <div class="auto-container">
          <div class="row">
             <div class="col-md-12">
                <div class="banner_title_inner">
                   <div class="title_page">
                    Latest Posts
                   </div>
                </div>
             </div>
             <div class="col-lg-12">
                <div class="breadcrumbs creote">
                   <ul class="breadcrumb m-auto">
                      <li><a href="index.html">Home</a></li>
                      <li class="active">Latest Posts</li>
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
    <div class="auto-container">
       <div class="row default_row">
          <div id="primary" class="content-area  col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <section class="blog_post_section one_column style_two">
                   <!--===============spacing==============-->
                   <div class="pd_top_90"></div>
                   <!--===============spacing==============-->
                   <div class="grid_show_case grid_layout clearfix">
                    @if(count($posts)>0)

                    @foreach($posts as $blogs)
                      <div class="grid_box _card">
                         <div class="news_box default_style list_view has_images">
                            <div class="image img_hover-1">
                               <img width="750" height="420" src="{{asset($blogs->blog_image)}}" class="img-fluid" alt="img">
                            </div>
                            <div class="content_box">
                               <div class="date">
                                  <span class="date_in_number">{{date("F j, Y",strtotime($blogs->created_at))}}</span>
                               </div>
                               <div class="source">
                                  <h2 class="title"><a href="{{route('post_id',$blogs->id)}}" rel="bookmark">{{$blogs->blog_title}}</a></h2>
                                  <p class="short_desc">{{str_limit($blogs->blog_content,200)}}...</p>
                                  <a href="{{route('post_id',$blogs->id)}}" class="link__go">Read More</a>
                               </div>
                               @php($author = \App\User::where('id',$blogs->created_by)->first())
                               <div class="auhtour_box">
                                  <img alt="img" src="{{asset('assets/backend/img/avatar5.png')}}"  height="60" width="60" class="img-fluid">
                                  <div class="contnet_a">
                                     <p>POSTED BY</p>
                                     <h4>
                                        {{$author->name}}
                                     </h4>
                                  </div>
                               </div>
                            </div>
                         </div>
                      </div>
                      @endforeach

					    @else

						    <div style="margin: 10px auto;"><p>No posts yet</p></div>

						@endif
                   </div>
                   <div class="row">
                      <div class="col-lg-12">
                         <nav aria-label="Page navigation example">
                            <ul class="pagination text-center">
                               <li class="active">
                                  <a href="javascript:void(0)">1</a>
                               </li>
                               <li>
                                  <a href="javascript:void(0)">2</a>
                               </li>
                               <li class="next_link">
                                  <a href="javascript:void(0)">
                                     <div class="nav-next"><i class="fas fa-angle-right"></i></div>
                                  </a>
                               </li>
                            </ul>
                         </nav>
                      </div>
                   </div>
                   <!--===============spacing==============-->
                   <div class="pd_bottom_70"></div>
                   <!--===============spacing==============-->
                </section>
          </div>
       </div>
    </div>
 </div>

@endsection
