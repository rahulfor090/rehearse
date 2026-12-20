@extends('layouts.admin')
@section('title', 'Profile')

@push('styles-head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
<style>
    .img-container img {
        max-width: 100%;
    }
    #photo-preview {
        object-fit: cover;
    }
</style>
@endpush

@section('content')

<?php $profileinfo = $data["userinfo"]->profile()->first(); ?>
<div class="borderwhite">
    <div class="bordergrey">
            <div class="col-md-12">
            <div class="regular-black_head"> <i class="fa fa-video-camera">&nbsp;</i>Edit profile
                <div class="border-lightgrey mt5"></div>    
            </div>
            <div class="row">

            {!! Form::open(['url' => route('admin.mentors.update',$data["userinfo"]->id),'method' => 'post', 'name' => 'profile-form','id' => 'profile-form','class'=>'form-horizontal', 'files' => true]) !!}
            <div class="col-md-6">
            <label><i class="fa fa-file-text">&nbsp;</i>First Name</label>
            <input id="name" name="name" class="form-control" type="text" placeholder="First Name" value="{{(old('name'))? old('name') :$data["userinfo"]->name}}">
            @if ($errors->has('name'))<span class="itferror">{{ $errors->first('name') }}</span>@endif
            </div>
            
            <div class="col-md-6">
            <label><i class="fa fa-file-text">&nbsp;</i>Last Name</label>
            <input id="last_name" name="last_name" class="form-control" type="text" placeholder="Last Name" value="{{ (old('last_name'))? old('last_name') : $data['userinfo']->last_name}}">
            @if ($errors->has('last_name'))<span class="itferror">{{ $errors->first('last_name') }}</span>@endif
            </div>


            <div class="col-md-6">
                <label><i class="fa fa-file-text">&nbsp;</i>Total Experience</label>
                <input id="total_experience" name="total_experience" class="form-control" type="text" placeholder="Your Experience" value="{{(old('total_experience'))? old('total_experience') : $profileinfo->total_experience}}">
                @if ($errors->has('total_experience'))<span class="itferror">{{ $errors->first('total_experience') }}</span>@endif
            </div>

             <div class="col-md-6">
                <label><i class="fa fa-file-text">&nbsp;</i>Post Title</label>
                <input id="post_title" name="post_title" class="form-control" type="text" placeholder="Your Post title" value="{{(old('post_title'))? old('post_title') : $profileinfo->post_title}}">
                @if ($errors->has('post_title'))<span class="itferror">{{ $errors->first('post_title') }}</span>@endif
            </div>


            <div class="col-md-6">
                <label><i class="fa fa-file-text">&nbsp;</i>Phone No</label>
                <input id="phone_no" name="phone_no" class="form-control" type="text" placeholder="Phone Number" value="{{(old('phone_no'))? old('phone_no') : $data['userinfo']->phone_no}}">
                @if ($errors->has('phone_no'))<span class="itferror">{{ $errors->first('phone_no') }}</span>@endif
            </div>
                
            <div class="col-md-6">
                <label><i class="fa fa-file-text">&nbsp;</i>Email Id</label>
                <input id="email" name="email" class="form-control" type="email" placeholder="Your Email" value="{{$data["userinfo"]->email}}">
            </div>

            <div class="col-md-6">
                <label><i class="fa fa-picture-o">&nbsp;</i>Profile Photo</label>
                <div class="row">
                    <div class="col-xs-4" style="margin-bottom: 5px;">
                        <?php if(!empty($data["userinfo"]->user_photo)){ ?>
                            <img id="photo-preview" src="{{asset('siteimage/users/'.$data['userinfo']->user_photo)}}" width="70" height="70" class="img-thumbnail img-circle" />
                        <?php }else{ ?>
                            <img id="photo-preview" src="{{asset('images/profile.png')}}" width="70" height="70" class="img-thumbnail img-circle" />
                        <?php } ?>
                    </div>
                    <div class="col-xs-8">
                        <input id="user_photo" name="user_photo" type="file" class="form-control" onchange="previewImage(this)">
                        <input type="hidden" name="cropped_image" id="cropped_image">
                        @if ($errors->has('user_photo'))<span class="itferror">{{ $errors->first('user_photo') }}</span>@endif
                    </div>
                </div>
            </div>

            
            
            <div class="col-md-12">
                <label><i class="fa fa-file-text">&nbsp;</i>Detail</label>
                <?php 
                $descriptions = (old('phone_no'))? old('phone_no') : (isset($profileinfo->description)?$profileinfo->description:""); ?>
                {!! Form::textarea('description', $descriptions, ['class'=>'form-control', 'placeholder'=>'Discription','rows'=>'6'])!!}
                @if ($errors->has('description'))<span class="itferror">{{ $errors->first('description') }}</span>@endif
            </div>
            <div class="clearfix"></div>                                
            <div class="mb10 mt30 text-right col-md-12">
                <button class="btn bg-primary" type="submit" name="btnupdate">Submit</button>
            </div>

           {!! Form::close()!!}
           </div>
            </div>
            
            <div class="clearfix"></div>
    </div>
</div>

<!-- Crop Modal -->
<div class="modal fade" id="cropModal" tabindex="-1" role="dialog" aria-labelledby="cropModalLabel" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="cropModalLabel">Crop & Adjust Profile Photo</h4>
      </div>
      <div class="modal-body">
        <div class="img-container" style="max-height: 400px; overflow: hidden; background-color: #f7f7f7;">
          <img id="image-to-crop" src="" style="max-width: 100%;">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="btn-crop-done">Crop & Apply</button>
      </div>
    </div>
  </div>
</div>

@push('scripts-footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
var cropper;
var imageToCrop = document.getElementById('image-to-crop');
var cropModal = jQuery('#cropModal');
var croppedImageInput = document.getElementById('cropped_image');
var photoPreview = document.getElementById('photo-preview');
var userPhotoInput = document.getElementById('user_photo');

function previewImage(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        
        // Validate it's an image
        if (!file.type.match(/^image\//)) {
            alert('Please select an image file.');
            input.value = '';
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            imageToCrop.src = e.target.result;
            cropModal.modal('show');
        };
        reader.readAsDataURL(file);
    }
}

cropModal.on('shown.bs.modal', function () {
    cropper = new Cropper(imageToCrop, {
        aspectRatio: 1, // 1:1 Square
        viewMode: 1,
        autoCropArea: 0.9,
        responsive: true,
        restore: false,
        checkCrossOrigin: false
    });
}).on('hidden.bs.modal', function () {
    if (cropper) {
        cropper.destroy();
        cropper = null;
    }
});

jQuery('#btn-crop-done').on('click', function () {
    if (cropper) {
        var canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });
        
        if (canvas) {
            var dataUrl = canvas.toDataURL('image/jpeg', 0.9);
            croppedImageInput.value = dataUrl;
            photoPreview.src = dataUrl;
            cropModal.modal('hide');
        }
    }
});
</script>
@endpush
@stop