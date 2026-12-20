@extends('layouts.default')
@section('title', 'About Us')

@push('scripts-footer')
<script>
    jQuery(document).ready(function($){
		jQuery('.multi-item-carousel').carousel({ interval: false });
		jQuery('.multi-item-carousel .item').each(function(){
		  var next = jQuery(this).next();
		  if (!next.length) { next = jQuery(this).siblings(':first'); }
		  next.children(':first-child').clone().appendTo(jQuery(this));
		  
		  if (next.next().length>0) {
			next.next().children(':first-child').clone().appendTo(jQuery(this));
		  } else {
			jQuery(this).siblings(':first').children(':first-child').clone().appendTo(jQuery(this));
		  }
		});
	});
</script>
@endpush

@section('content')
<section>
    <div class="inner-banner">
    	<div class="left-inner"></div>
        <div class="right-bg right-inner">
        	<img src="images/profile-bg.jpg"/>
        
        </div>
        <div class="inner-banner-content">
        	<div class="col-md-5">
            	
                <div class=" mt40 res-text-center480 res-width480">
               <h1>About Us</h1>
               <div class="borderwhite-b10 mb10"></div>
                <p><strong>“TRANSFORMING LEADERSHIP THROUGH THEATRE”</strong></p>

<p>
We are a community of experienced facilitators, coaches, therapists, business evangelists, number crunchers, storytellers, some of us meditate & dance in the morning, others write proposals & solve puzzles, but the one thing we have in common is that theatre changed us. So, when we talk to you about transforming leadership (and life) through theatre, we don’t speak textbook, we speak after having experienced the profound, life changing stuff for ourselves.
</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
  <div class="container ">
	   <div class="text-center marginbottom margintop from-bottom">
    		<div class="title-heading mb40">
                <h3 class="heading-color">Rehearse</h3>
                <h4 class="heading-color">Reflecting your potential</h4>
                <div class="title-border">
                    <div class="title-box"></div>
                </div>
            </div>
    	<p class="small-text italic mb10">"Theatre Professionals HRD introduces a cloud based feedback software that supports learners in creating powerful presentations.</p>

<p class="small-text italic mb10">Rehearse adds immense value by the simple yet powerful means of making space for feedback.</p>

<p class="small-text italic mb10">In order to receive feedback, participants can now upload videos of presentations they have made.</p>

<p class="small-text italic mb10">They can also choose consultants / mentors from Theatre Professionals HRD from whom they would like to receive feedback.</p>
<p class="small-text italic mb10">This tool is a medium through which observations can be shared in an effective and efficient manner. </p>

<p class="small-text italic mb10">Rehearse allows:</p>

<p class="small-text italic mb10">-Recording and sharing moment-to-moment feedback </p>

<p class="small-text italic mb10">-A Theatre Professionals HRD facility which makes it easier to comprehend feedback </p>

<p class="small-text italic mb10">- Storing analysis for future reference "</p>

       
    </div>
  </div>
</section>

<!-- <section class="blue-bgIm">
  <div class="container ">
  	<div class="mt90 mb90 from-bottom">
    		<div class="title-heading mb30 from-bottom">
                <h3 class="white-text">Living Our Values</h3>
                <div class="title-border2">
                    <div class="title-box"></div>
                </div>
            </div>
            <p class=" text-center white-text">Our Purpose is to Unlock People’s Potential and Inspire Greater Impact.
As a company, we also have a higher purpose than just to make a profit or pay the rent! Maynard Leigh exists to promote meaning, humanity and vitality in the workplace.
Our five core values have underpinned our ethos and culture.
</p>
    		
            <div class="clearfix"></div>
    </div>
  </div>
</section> -->

<?php /* ?>
<section>
  <div class="container ">
	 <div class="mt80 mb80 from-bottom">
    		<div class="title-heading  mb30">
                <h3 class="heading-color ">Our Client</h3>
                <div class="title-border">
                    <div class="title-box"></div>
                </div>
            </div>
          
     			<div class="col-md-12">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="carousel slide multi-item-carousel" id="theCarousel">
                        <div class="carousel-inner">

                        @foreach ($data["ourmentor"] as $kk=>$mprofile) 
                          <div class="item {{($kk==0)?'active':''}}">
                              <div class="col-xs-4">
                                <a href="{!! route('profiledetail',$mprofile->username) !!}">
                                  <?php if(!empty($mprofile->user_photo)){ ?>
                                        <img height="300" src="{{asset('siteimage/users/'.$mprofile->user_photo)}}" class="img-responsive imgclient"/>
                                    <?php }else{ ?>
                                        <img height="300" src="{{asset('images/profile.png')}}" class="img-responsive imgclient"/>
                                    <?php } ?>
                                </a>
                              </div>
                          </div>
                        @endforeach 
                          <!--  Example item end -->
                        </div>
                        <a class="left carousel-control" href="#theCarousel" data-slide="prev"><i class="glyphicon glyphicon-chevron-left"></i></a>
                        <a class="right carousel-control" href="#theCarousel" data-slide="next"><i class="glyphicon glyphicon-chevron-right"></i></a>
                      </div>
                    </div>
                  </div>
    		</div>           
    	</div>
    </div>
</section>
<?php */ ?>
@stop
