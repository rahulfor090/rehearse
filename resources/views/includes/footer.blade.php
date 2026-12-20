<?php //print_r($bottommentorprofile); ?>
<footer class="footer">
	<div class="container">
		<div class="footer-top">
			<div class="col-md-12">

			<ul class="footer_menus">
				<li><a href="{!! url('/') !!}">Home</a></li>
				<li><a href="{!! url('about') !!}">About Us</a></li>
<!--				<li><a href="#">FAQ</a></li>-->
				<li><a href="{!! url('contact') !!}">Contact Us</a></li>
				<!-- <li><a href="#">Privacy Policy</a></li>	 -->			
			</ul>
			</div>
			<div class="clearfix"></div>
		</div>

	</div>
	<div class="border-b10"></div>
	<div class="container">
		<div class="row footer-bottom">
			<div class="col-md-6 col-sm-6 col-xs-6 res-width360 res-margin">Copyright &copy; Rehearse. All rights reserved {{@date("Y")}}</div>
			<div class="col-md-6 col-sm-6 col-xs-6 res-width360 res-margin text-right">Designed By : <a href="http://www.itfosters.com" class="white-text" target="_blank">IT Fosters</a></div>
		</div>
	</div>
</footer>
</main>

<div class="model_back hide" id="itf_progress_bar_block">
    <div class="model_data">
        <div class="progress itf_progress">
            <div id="itf_progress_bar" class="progress-bar progress-bar-success progress-bar-striped uploadprog active" role="progressbar"
        aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">0%</div>
        </div>
        <div class="text-center" id="itf_progress_msg"></div>
    </div>
    <div class="hide" id="itftargetLayer"></div>
</div>

<script src="{{URL::asset('public/js/bootstrap.min.js')}}"  type="text/javascript"></script>
<script src="{{URL::asset('public/js/itf_popup.min.js')}}"  type="text/javascript"></script>
<script src="{{URL::asset('public/js/parallax.min.js')}}" type="text/javascript"></script>
<script src="{{URL::asset('public/js/jquery.easing.min.js')}}"  type="text/javascript"></script>
<script src="{{URL::asset('js/jquery.form.min.js')}}" type="text/javascript"></script>
<script src="{{URL::asset('public/js/main.js')}}"  type="text/javascript"></script>
<script type="text/javascript">
	jQuery(document).ready(function(){
		jQuery("#frmnewsletters").submit(function(){
            jQuery.ajax({
                url:"{{url('newsletter')}}",
                method:"POST",
                dataType:"json",
                data:jQuery("#frmnewsletters").serialize(),
                success:function(res){
                    jQuery('label.error').remove();
                    jQuery(".form-control").removeClass("errors");

                    if(res.status=="success"){
                        jQuery("#newslettermsgs").html(res.message);
                        jQuery("#newslettermsgs")[0].reset();
                    }else{
                        jQuery.each(res.errors, function(i, v) {
                            jQuery('input[name="' + i + '"]').addClass('errors');
                        });
                    }
                }
            });
            return false;
        });
	});
</script>
<!--<script>
      jQuery(function() {
        // Initializes and creates emoji set from sprite sheet
        window.emojiPicker = new EmojiPicker({
          emojiable_selector: '[data-emojiable=true]',
          //assetsPath: 'http://localhost/themirror/public/img',
          assetsPath: '/public/img',
          popupButtonClasses: 'fa fa-smile-o'
        });
        // It can be called as many times as necessary; previously converted input fields will not be converted again
        window.emojiPicker.discover();
      });
    </script>-->
@stack('scripts-footer') 