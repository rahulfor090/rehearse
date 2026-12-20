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
                    <div class="sidebar-user-name">{{ Auth::user()->name }} {{ Auth::user()->last_name }}</div>
                    <span class="sidebar-mentor-role"><i class="fa fa-check-circle"></i> Mentor</span>
                </div>
           </div>
            <i class="fa fa-bars toggle-btn" data-toggle="collapse" data-target="#menu-content"></i>                          
            <div class="menu-list">
                <ul id="menu-content" class="menu-content collapse out">
                    <li><a href="{!! route('mentor.dashboard') !!}" title="Dashboard"><i class="fa fa-th-large"></i> <span>Dashboard</span></a></li>
                    <li><a href="{!! route('videos.review') !!}" title="Videos to Review"><i class="fa fa-video-camera"></i> <span>Videos to Review</span></a></li>
                    <li><a href="{!! route('videos.reviewed') !!}" title="Reviewed Videos"><i class="fa fa-check-circle-o"></i> <span>Reviewed Videos</span></a></li>
                    <li><a href="{!! route('mentor.profile') !!}" title="My Account"><i class="fa fa-user"></i> <span>My Account</span></a></li>
                    <li><a href="{!! route('mentor.archieve') !!}" title="Archived Videos"><i class="fa fa-archive"></i> <span>Archived Videos</span></a></li>
                    <li><a href="{!! url('logout') !!}" title="Logout"><i class="fa fa-sign-out"></i> <span>Logout</span></a></li>
                </ul>
            </div>
        </div>
    </div>
</div>	