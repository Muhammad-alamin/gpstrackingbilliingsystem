@extends('new_frontend.layouts.master')

@section('title',$post->blog_title)

@section('content')


         <!----header end----->
         <div class="page_header_default style_one blog_single_pageheader">
            <div class="parallax_cover">
               <div class="simpleParallax"><img src="{{ asset('assets/new_frontend/assets/images/banner.webp') }}" alt="bg_image"
                     class="img-fluid"></div>
            </div>
            <div class="page_header_content">
               <div class="auto-container">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="banner_title_inner">
                           <div class="title_page">
                              BLOG
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="breadcrumbs creote">
                           <ul class="breadcrumb m-auto">
                              <li><a href="index.html">Home</a></li>
                              <li class="active">Blog</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="meta_blog_single">
               <div class="auto-container">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="left_side">
                           <div class="comments">
                              <i class="icon-text"></i>
                              <a href="#comment" class="Comments are Closed">Post Comment</a>
                           </div>
                        </div>
                        <div class="right_side">
                           <div class="content_box_auht d-flex">
                              <div class="authour_content">
                                 <h6>Posted By</h6>
                                 <h4>{{$author->name}}</h4>
                                 <br>
                                 <h4>{{date("F j, Y",strtotime($post->created_at))}}</h4>
                              </div>
                              {{-- <div class="authour_image">
                                 <img alt="img"
                                    src="https://secure.gravatar.com/avatar/7ea8dafdb4e8f044dda06278138291dd?s=50&amp;d=mm&amp;r=g"
                                    height="50" width="50">
                              </div> --}}
                           </div>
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
                  <div id="primary" class="content-area service col-lg-8 col-md-12 col-sm-12 col-xs-12">
                     <main id="main" class="site-main" role="main">
                        <!--===============spacing==============-->
                        <div class="pd_top_90"></div>
                        <!--===============spacing==============-->
                        <section class="blog_single_details_outer">
                           <div class="single_content_upper">
                              <div class="blog_feature_image">
                                 <img src="{{asset($post->blog_image)}}" class="wp-post-image" alt="img">
                              </div>
                              <!--===============spacing==============-->
                              <div class="pd_bottom_20"></div>
                              <!--===============spacing==============-->
                              <div class="post_single_content">
                                 <h5>{{$post->blog_title}}</h5>
                                 <!--===============spacing==============-->
                                 <div class="pd_bottom_15"></div>
                                 <!--===============spacing==============-->
                                 <div class="description_box">
                                    <p>{{$post->blog_content}}</p>
                                 </div>
                              </div>
                           </div>
                           <div class="single_content_lower">
                              <div class="tags_and_share" style="border-bottom: 1px solid #e4e7ee; padding-bottom: 50px">
                                 <div class="d-flex">
                                    <div class="tags_content left_one">
                                       <div class="box_tags_psot">
                                          <div class="title">Tags</div>
                                          @php ($tags = explode(',',$post->blog_tags))
                                          @switch(count($tags))

											        @case(1)
                                                        <a class="btn" href="{{route('search/tag',$tags[0])}}">#{{$tags[0]}}</a>

											            @break

											        @case(2)

											            <a class="btn" href="{{route('search/tag',$tags[0])}}">#{{$tags[0]}},</a>

											            <a class="btn" href="{{route('search/tag',$tags[1])}}">#{{$tags[1]}}</a>

											            @break

											        @default

											            <a class="btn" href="{{route('search/tag',$tags[0])}}">#{{$tags[0]}},</a>

											            <a class="btn" href="{{route('search/tag',$tags[1])}}">#{{$tags[1]}},</a>

											            <a class="btn" href="{{route('search/tag',$tags[2])}}">#{{$tags[2]}}</a>

											    @endswitch

                                       </div>
                                    </div>
                                    <div class="share_content right_one">
                                       <div class="share_socail">
                                          <div class="title">Share</div>
                                          <button class="m_icon" title="facebook" data-sharer="facebook"
                                             data-title="blog single" data-url="Blog">
                                             <i class="fa fa-facebook"></i>
                                          </button>
                                          <button class="m_icon" title="twitter" data-sharer="twitter"
                                             data-title="blog single" data-url="Blog">
                                             <i class="fa fa-twitter"></i>
                                          </button>
                                          <button class="m_icon" title="whatsapp" data-sharer="whatsapp"
                                             data-title="blog single" data-url="Blog">
                                             <i class="fa fa-whatsapp"></i>
                                          </button>
                                          <button class="m_icon" title="telegram" data-sharer="telegram"
                                             data-title="blog single" data-url="Blog"
                                             data-to="+44555-03564">
                                             <i class="fa fa-telegram"></i>
                                          </button>
                                          <button class="m_icon" title="skype" data-sharer="skype"
                                             data-url="blog-single.html" data-title="Blog">
                                             <i class="fa fa-skype"></i>
                                          </button>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="tags_and_share" style="border-bottom: 1px solid #e4e7ee; padding-bottom: 50px">
                                <div class="d-flex">
                                   <div class="tags_content left_one">
                                      <div class="box_tags_psot">
                                        <!--===============spacing==============-->
                                        <div class="pd_bottom_15"></div>
                                        <!--===============spacing==============-->

                                        <div class="post-prev col-md-12">

                                            @if($post->id == 1)

                                            @else

                                            <span class="nav-title" style="color: red;">

                                               << Prev Post </span>
                                               <br>
                                               <br>
                                            <a href="{{route('post_id',$post->id-1)}}" rel="prev">

                                                @php($prevPost = \App\Blog_post::where('id',$post->id-1)->first())

                                                <h5>{{str_limit($prevPost->blog_title,50)}}</h5>

                                            </a>

                                            @endif

                                        </div>

                                        <!--===============spacing==============-->
                                        <div class="pd_bottom_15"></div>
                                        <!--===============spacing==============-->

                                        <div class="post-next col-md-12 text-md-right mt-md-0 mt-4">

                                            @if($post->id == $post_count)

                                            @else

                                            <span class="nav-title" style="color: red">

                                                Next Post >></span>
                                            <br>
                                            <br>
                                            <a href="{{route('post_id',$post->id+1)}}" rel="next">

                                                @php($nextPost = \App\Blog_post::where('id',$post->id+1)->first())

                                                <h5>{{str_limit($nextPost->blog_title,50)}}</h5>

                                            </a>

                                            @endif

                                        </div>
                                      </div>
                                   </div>
                                </div>
                             </div>
                             <div class="tags_and_share">
                                <div class="d-flex">
                                   <div class="tags_content left_one">
                                      <div class="box_tags_psot">
                                        <!--===============spacing==============-->
                                        <div class="pd_bottom_15"></div>
                                        <!--===============spacing==============-->
                                        @if(count($cmnt) > 0)

                                        <div class="comments mt-5">

                                            <h4 class="side-title ">Comments : {{count($cmnt)}}</h4>
                                            <br>

                                            {{-- Comments loop --}}

                                            @foreach ($cmnt as $data)

                                            <div class="media" style="margin-bottom: 20px">

                                                <div class="img-circle">

                                                    <img src="{{asset('assets/backend/img/avatar5.png')}}" class="img-fluid" alt="..." style="width: 70px">

                                                </div>

                                                <div class="media-body">

                                                    <div class="time-rply mb-2">

                                                        <a href="#URL" class="name mt-0 mb-1 d-block">{{$data->name}}</a>

                                                        {{date("F j, Y - h:i A",strtotime($data->created_at))}}

                                                    </div>

                                                    {{$data->comment}}

                                                    {{--<div class="reply-last">

                                                        <a href="#reply" class="reply">

                                                            Reply</a>

                                                    </div>

                                                    <div class="media second mt-3 p-2">

                                                        <a class="img-circle img-circle-sm" href="#">

                                                            <img src="assets/images/c3.jpg" class="img-fluid" alt="...">

                                                        </a>

                                                        <div class="media-body">

                                                            <div class="time-rply mb-2">

                                                                <a href="#URL" class="name mt-0 mb-1 d-block">Marko Zaman</a>

                                                                Apr 26, 2020 - 4:02 am





                                                            </div>

                                                            At vero eos et accusamus et iusto odio dignissimos ducimus qui

                                                            blanditiis

                                                            praesentium voluptatum deleniti atque corrupti quos dolores et quas

                                                            molestias

                                                            excepturi sint occaecati cupiditate non provident.

                                                            <div class="reply-last">

                                                                <a href="#reply" class="reply">

                                                                    Reply</a>

                                                            </div>

                                                        </div>

                                                    </div>--}}

                                                </div>

                                            </div>

                                            @endforeach

                                            {{-- //Comments loop --}}

                                        </div>

                                        @else

                                        <div style="margin: 20px auto"><p><span class="sub-title">Be first to leave a comment.</span></p></div>

                                        @endif

                                        <div class="sec_comments padding-t-8 padding-b-3" id="comment">
                                            <div class="container_no">
                                               <div class="row justify-content-center">
                                                  <div class="col-lg-12">
                                                     <div id="respond" class="comment-respond">
                                                        <h3 id="reply-title" class="comment-reply-title">
                                                           Post a comment

                                                     </h3>
                                                     <br>
                                                        <form action="{{route('post_comment')}}" method="post"
                                                           id="commentform" class="comment-form">
                                                           @csrf
                                                           <p class="comment-form-comment"><label for="comment">Leave a
                                                                 Reply</label><textarea placeholder="Write your comment here..."
                                                                 id="comment" name="comment" rows="12"
                                                                 aria-required="true"></textarea></p>
                                                           <p class="comment-form-author">
                                                              <label for="name">Full Name</label>
                                                              <input id="author" placeholder="ex. John Doe" name="name"
                                                                 type="text" value="" size="30" aria-required="true">
                                                           </p>
                                                           <p class="comment-form-email">
                                                              <label for="comment">Email address</label>
                                                              <input id="email" placeholder="ex. john@mail.com" name="email"
                                                                 type="text" value="" size="30" aria-required="true">
                                                           </p>
                                                           <div class="clearfix"></div>
                                                           <p class="form-submit">
                                                              <button name="submit" type="submit" id="submit" class="submit"
                                                                 value="Post  comment">Post Comment </button>

                                                                 <input type="hidden" name="id" value="{{$post->id}}" >
                                                           </p>
                                                        </form>
                                                     </div>
                                                     <!-- #respond -->
                                                  </div>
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
                     </main>
                  </div>
                  <aside id="secondary" class="widget-area all_side_bar col-lg-4 col-md-12 col-sm-12">
                     <div class="side_bar">
                        <!--===============spacing==============-->
                        <div class="pd_top_90"></div>
                        <!--===============spacing==============-->
                        <div class="widgets_grid_box">
                        </div>
                        <div class="widgets_grid_box">
                           <h2 class="widget-title">About Authour</h2>
                           <div class="about_authour_widget">
                              <h3>Hi! I’m {{$author->name}}</h3>
                              <img src="{{asset('assets/backend/img/avatar5.png')}}" alt="authourimage">
                              <p class="para-team mb-0">{{$author->email}}</p>
							<p class="para-team mb-0">+88{{$author->phone}}</p>
                           </div>
                        </div>
                     </div>
                  </aside>
               </div>
            </div>
         </div>

@endsection
