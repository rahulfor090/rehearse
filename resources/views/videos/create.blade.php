@extends('layouts.user')
@section('title', 'Video')

@push('scripts-footer')
<script>
    
    function ValidateSize(file) {
        var FileSize = file.files[0].size / 1024 / 1024; // in MB
        if (FileSize > 700) {
            alert('File size exceeds 700 MB');
            $(file).val(''); //for clearing with Jquery
        } 
    }
    
    jQuery(document).ready(function($){

       $("#video-form").submit(function(){
            $("#video-form").ajaxSubmit({ 
                    target:   "#targetLayer", 
                    dataType: "json",
                    beforeSend:function(){ 
                        $("#video_progress_bar_block").removeClass("hide");

                        $("#video_progress_box").removeClass("hide"); 
                        $("#video_progress_loader").addClass("hide"); 

                        $("#video_progress_bar").html("0% Complete"); 
                    },
                    beforeSubmit: function() {
                        $("#video_progress_bar_block").removeClass("hide");
                        $("#video_progress_bar").html("0% Complete");                         
                    },
                    uploadProgress: function (event, position, total, percentComplete){                             
                        
                        if(percentComplete>=100){
                           $("#video_progress_box").addClass("hide"); 
                           $("#video_progress_loader").removeClass("hide"); 
                        }else{
                            $("#video_progress_bar").css({width:percentComplete+'%'}).html(percentComplete+"% Completed");
                        }
                        
                        
                    },
                    success:function (resdt){
                        $("#video_progress_bar_block").addClass("hide");                            
                        

                       if(resdt!=null || resdt.status){
                        console.log(resdt);
                            if(resdt.status=="success")
                                window.location.href=resdt.redirect;
                            else{
                                $("label.errorstring").remove();
                                $.each(resdt.errors,function(k,dt){
                                    console.log(k+dt[0]);
                                    $("#"+k).parent().append("<label class='errorstring error'>"+dt[0]+"</label>");
                                });
                                
                            }
                        }                           
                    },
                    resetForm: false 
                });
                return false;
            });
        });
</script>
@endpush

@section('content')
<div class="borderwhite">
    <div class="bordergrey">
        <div class="col-md-12">
            <div class="regular-black_head"> <i class="fa fa-video-camera">&nbsp;</i>Add  Video
                <div class="border-lightgrey mt5"></div>    
            </div>

            <div class="model_back hide" id="video_progress_bar_block">
                <div class="model_data">
                    <div class="progress progress_videos" id="video_progress_box">
                        <div id="video_progress_bar" class="progress-bar progress-bar-success progress-bar-striped uploadprog active" role="progressbar"
                    aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">0% Complete</div>
                    </div>
                    <div class="text-center" id="video_progress_loader"><i class="fa fa-refresh fa-4x fa-spin"></i></div>
                    <div class="text-center">Video Uploading...</div>
                </div>
            </div>
           
                <div class="col-md-12">
                   
                    <div class="col-md-12"> 
                        {!! Form::open(['url' => 'video','method' => 'post', 'name' => 'video-form','id' => 'video-form','class'=>'form-horizontal']) !!}
                            
                         <div class="form-group">   
                            <div class="col-md-12">
                            <label>Context*</label>
                            <textarea required="required" id="background" name="background" class="form-control"  placeholder="Context" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                            <label>Description* (e.g. Who is the audience? What is the room setup?)</label>
                            <textarea required="required" id="description" name="description" class="form-control"  placeholder="Description (e.g. Who is the audience? What is the room setup?)" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                            <label>Purpose*</label>
                            <textarea required="required" id="ask_question" name="ask_question" class="form-control"  placeholder="Purpose" rows="2"></textarea>
                            </div>
                        </div>
                            <div class="clearfix "></div>
                        <div class="form-group">
                            <div class="col-md-6 col-xs-6">
                                 <label><i class="fa fa-file-video-o">&nbsp;</i>Upload a video* </label>
                                <label class="browse btn btn-primary" id="video_file_upload" >
                                    <input type="file" id="video_file_upload" name="video_file_upload" required="" class="file" onchange="ValidateSize(this)"  accept=".mp4,.webm,.ogv">
                                <i class="fa fa-folder-open"> &nbsp;</i>Browse</label>
                            </div> 

                            <div class="col-md-6 col-xs-6">
                                <br/><br/>
                                <input type="submit" class="btn btn-primary" value="Upload Video" name="uploadbtn" id="uploadbtn">
                            </div>
                        </div>

                        {!! Form::close() !!}
                    </div>
<!--                    <p>(Note. Video file types are allowed only mp4,webm and ogv format and file size should be less than 700 MB.)</p>-->
                    <p>(Note. Video file size should be less than 700 MB.)</p>
                    <div class="clearfix"></div>
                    <div id="targetLayer" class="hide"></div>
            </div>
        </div> 
        <div class="clearfix"></div>
     </div>
</div> 
@stop