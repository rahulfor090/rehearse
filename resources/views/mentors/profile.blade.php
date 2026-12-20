@extends('layouts.mentor')
@section('title', 'My Profile')

@section('content')

<?php $profileinfo = $data["userinfo"]->profile()->first(); ?>
<div class="borderwhite">
    <div class="bordergrey">
        <div class="col-md-12">
            <div class="regular-black_head"> 
                <span><i class="fa fa-user"></i> My Profile & Account Settings</span>
            </div>
            
            <div class="row">
                {!! Form::open(['url' => route('mentor.profile'),'method' => 'post', 'name' => 'profile-form','id' => 'profile-form','class'=>'form-horizontal']) !!}
                
                <div class="col-md-6 mb15">
                    <label><i class="fa fa-user-o"></i> First Name</label>
                    <input id="name" name="name" class="form-control" type="text" placeholder="First Name" value="{{(old('name'))? old('name') :$data["userinfo"]->name}}">
                    @if ($errors->has('name'))<span class="itferror">{{ $errors->first('name') }}</span>@endif
                </div>
                
                <div class="col-md-6 mb15">
                    <label><i class="fa fa-user-o"></i> Last Name</label>
                    <input id="last_name" name="last_name" class="form-control" type="text" placeholder="Last Name" value="{{ (old('last_name'))? old('last_name') : $data['userinfo']->last_name}}">
                    @if ($errors->has('last_name'))<span class="itferror">{{ $errors->first('last_name') }}</span>@endif
                </div>

                <div class="col-md-6 mb15">
                    <label><i class="fa fa-briefcase"></i> Total Experience (Years)</label>
                    <input id="total_experience" name="total_experience" class="form-control" type="text" placeholder="e.g. 8" value="{{(old('total_experience'))? old('total_experience') : (isset($profileinfo->total_experience) ? $profileinfo->total_experience : '')}}">
                    @if ($errors->has('total_experience'))<span class="itferror">{{ $errors->first('total_experience') }}</span>@endif
                </div>

                <div class="col-md-6 mb15">
                    <label><i class="fa fa-id-badge"></i> Post / Designation</label>
                    <input id="post_title" name="post_title" class="form-control" type="text" placeholder="e.g. Executive Coach" value="{{(old('post_title'))? old('post_title') : (isset($profileinfo->post_title) ? $profileinfo->post_title : '')}}">
                    @if ($errors->has('post_title'))<span class="itferror">{{ $errors->first('post_title') }}</span>@endif
                </div>

                <div class="col-md-6 mb15">
                    <label><i class="fa fa-phone"></i> Phone Number</label>
                    <input id="phone_no" name="phone_no" class="form-control" type="text" placeholder="Phone Number" value="{{(old('phone_no'))? old('phone_no') : $data['userinfo']->phone_no}}">
                    @if ($errors->has('phone_no'))<span class="itferror">{{ $errors->first('phone_no') }}</span>@endif
                </div>
                    
                <div class="col-md-6 mb15">
                    <label><i class="fa fa-envelope-o"></i> Email Address</label>
                    <input id="emailid" name="emailid" class="form-control" type="email" placeholder="Email Address" value="{{$data["userinfo"]->email}}" readonly style="background-color: #f8fafc;">
                </div>
                
                <div class="col-md-12 mb15">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 18px; margin-top: 10px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <strong style="color: #1e293b; font-size: 14px;"><i class="fa fa-lock" style="color: #3B88B4; margin-right: 6px;"></i> Password & Security</strong>
                            <p style="color: #64748b; font-size: 12px; margin: 2px 0 0 0;">Need to change your login password?</p>
                        </div>
                        <a href="{{ route('mentor.password',$data["userinfo"]->id) }}" class="btn-outline-primary">
                            <i class="fa fa-key"></i> Change Password
                        </a>
                    </div>
                </div>
                
                <div class="col-md-12 mb15">
                    <label><i class="fa fa-align-left"></i> Professional Bio / Description</label>
                    <?php 
                        $descriptions = (old('description')) ? old('description') : (isset($profileinfo->description) ? $profileinfo->description : ""); 
                    ?>
                    {!! Form::textarea('description', $descriptions, ['class'=>'form-control', 'placeholder'=>'Brief professional bio and background...','rows'=>'5'])!!}
                    @if ($errors->has('description'))<span class="itferror">{{ $errors->first('description') }}</span>@endif
                </div>

                <div class="col-md-12 mt20 text-right">
                    <button class="btn-primary" type="submit" name="btnupdate" style="padding: 10px 24px; font-size: 14px;">
                        <i class="fa fa-save"></i> Save Changes
                    </button>
                </div>
                {!! Form::close()!!}
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
@stop