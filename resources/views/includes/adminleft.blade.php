@push('scripts-footer')
<script>
    jQuery(document).ready(function(){
       jQuery("#profile_file_upload").on("change",function(){
            jQuery("#profile_img_form").ajaxSubmit({ 
                    target:   "#itftargetLayer", 
                    dataType: "json",
                    beforeSend:function(){ 
                        jQuery("#itf_progress_bar_block").removeClass("hide");
                        jQuery("#itf_progress_bar").html("0%"); 
                    },
                    beforeSubmit: function() { console.log("Before"); },
                    uploadProgress: function (event, position, total, percentComplete){                             
                        jQuery("#itf_progress_bar").css({width:percentComplete+'%'}).html(percentComplete+"%");
                    },
                    success:function (resdt){
                        jQuery("#itf_progress_bar_block").addClass("hide");    
                        if(resdt.status=="success"){
                          jQuery(".pimgchange>img").attr("src","{{asset('siteimage/users')}}/"+resdt.imagename+"?t="+new Date());
                        }
                    },
                    resetForm: false 
                });
                return false;
            });
        });
</script>
@endpush
<div class="borderwhite">
    <div class="bordergrey">
        <div class="nav-side-menu">
            <div class="text-center">
                <div class="circle130 pimgchange">
                    <?php if(!empty(Auth::user()->user_photo)): ?>
                        <img src="{{asset('siteimage/users/'.Auth::user()->user_photo)}}" alt="{{ Auth::user()->name }}" />
                    <?php else: ?>
                        <img src="{{asset('images/profile.png')}}" alt="{{ Auth::user()->name }}" />
                    <?php endif; ?>
                    <span class="profileimgchnage" title="Change Profile Photo">
                    {!! Form::open(['route' => array('profilephoto'),'method' => 'post', 'name' => 'profile_img_form','id' => 'profile_img_form']) !!}<input name="profile_file_upload" id="profile_file_upload" class="file" type="file">{!! Form::close() !!}
                    <i class="fa fa-camera-retro fa-lg"></i></span>
                </div>
                <div class="sidebar-mentor-info">
                    <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                    <span class="sidebar-mentor-role" style="background: #fef2f2; color: #991b1b;"><i class="fa fa-shield"></i> Administrator</span>
                </div>
           </div>
            <i class="fa fa-bars toggle-btn" data-toggle="collapse" data-target="#menu-content"></i>                          
            <div class="menu-list">
                <ul id="menu-content" class="menu-content collapse out">
                    <li><a href="{!! route('admin.dashboard') !!}"><i class="fa fa-th-large"></i> <span>Dashboard</span></a></li>
                    <li><a href="{!! route('admin.users') !!}"><i class="fa fa-users"></i> <span>Users</span></a></li>
                    <li><a href="{!! route('admin.mentors') !!}"><i class="fa fa-graduation-cap"></i> <span>Mentors</span></a></li>
                    <li><a href="{!! route('admin.videos') !!}"><i class="fa fa-video-camera"></i> <span>Videos</span></a></li>                         
                    <li><a href="{!! route('admin.category') !!}"><i class="fa fa-tags"></i> <span>Category</span></a></li>
                    <li><a href="{!! route('admin.package') !!}"><i class="fa fa-cube"></i> <span>Package</span></a></li>
                    <li><a href="{!! route('admin.coupon') !!}"><i class="fa fa-ticket"></i> <span>Coupons</span></a></li>
                    <li><a href="{!! url('logout') !!}"><i class="fa fa-sign-out"></i> <span>Logout</span></a></li>
                </ul>
            </div>
        </div>
    </div>
</div>