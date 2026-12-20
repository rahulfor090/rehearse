<div class="modal-dialog">
    <div class="modal-content">
        <!-- Begin # DIV Form -->
        <div id="div-forms" >
        
            <!-- Begin | Register Form -->
            {!! Form::open(['url' => 'register','method' => 'post', 'name' => 'register-form','id' => 'register-form']) !!}
                <div class="modal-body">
                    <div id="div-register-msg">
                        <div id="icon-register-msg" class="fa fa-chevron-right"></div>
                        <span id="text-register-msg">Register an account.</span>
                    </div>

                    <div id="messagedt"></div>
                    <div class="clearfix"></div>
                    
                    <div class="row marginbtn">
                    <div class="col-md-12">
                    <div class="col-md-3 col-sm-3">
                        <div class="row">
<!--                            <label>Account Type : </label>-->
                        </div>
                    </div>

                    <div class="col-md-9col-sm-9">
                        <div class="row">

                            <div class="radio radio-primary radio-inline hide">
                                <input id="userradio" value="U" name="accounttype" type="radio" checked="">
                                <label for="userradio"> User </label>
                            </div>

                            <!--
                            <div class="radio radio-primary radio-inline">
                                <input id="menterradio" value="M" name="accounttype" type="radio">
                                <label for="menterradio"> Mentor </label>
                            </div>
                            -->
                        </div>
                    </div>
                    </div>
                    </div>
                    <div class="clearfix"></div>
				
                    <label>First Name*</label>
                    <input id="firstName" name="name" class="form-control" type="text" placeholder="First Name" >
                    <label>Last Name*</label>
                    <input id="firstName" name="last_name" class="form-control" type="text" placeholder="Last Name" >
                    <label>Company Name</label>
                    <input id="firstName" name="company" class="form-control" type="text" placeholder="Company Name" >
                    
                    <label>Phone Number*</label>
                    <input id="phoneNo" name="phone_no" class="form-control" type="text" placeholder="Phone Number" >
                    
                    <label>Email Address*</label>
                    <input id="emailAddress" name="email" class="form-control" type="text" placeholder="Email Address" >
                    
                    <label>Password*</label>
                    <input id="password" name="password" class="form-control" type="password" placeholder="Password" >
                    
                    <label>Confirm Password*</label>
                    <input id="confirmpassword" name="confirm-password" class="form-control" type="password" placeholder="Confirm Password" >
                    <label>* Mandatory fields</label>
                     <div class="mt20">
                        <button type="submit" class="btn btn-primary btn-lg btn-block">Register</button>
                    </div>
                </div>
                <div class="modal-footer modalfooter-bg">
                   
                   <div class="text-center">
                        
                        If you are register please Click here&nbsp;<a data-href="{!! url('login') !!}" id="register_login_btn" class="btn-link semi_bold itfs-pop-up">LOGIN</a>
                   <!--
                        <button id="register_lost_btn" type="button" class="btn btn-link">Lost Password?</button>-->
                    </div>
                </div>
            {!! Form::close() !!}
            <!-- End | Register Form -->
            
        </div>
        <!-- End # DIV Form -->
    </div>

    <script type="text/javascript">
        jQuery(document).ready(function(){
            jQuery("#register-form").submit(function(){
                
                jQuery('label.error').remove();
                jQuery(".form-control").removeClass("errors");

                jQuery.ajax({
                    url:"{!! url('register') !!}",
                    method:"POST",
                    dataType:"json",
                    data:jQuery("#register-form").serialize(),
                    success:function(res){
                        console.log(res);
                        
                        if(res.status=="success"){
                            window.location.href="{!! url('/') !!}";
                        }else{
                            
                            jQuery("#messagedt").html('<div class="alert alert-danger alert-dismissable"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>'+res.message+'</div>');
                            jQuery.each(res.errors, function(i, v) {
                                var msg = '<label class="error" for="'+i+'">'+v+'</label>';
                                jQuery('input[name="' + i + '"]').addClass('errors').after(msg);
                            });
                        }
                    }
                });
                return false;
            });


        });
    </script>
</div>