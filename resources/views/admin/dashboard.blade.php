@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
<!-- KPI Summary Cards -->
<div class="row kpi-row">
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-icon blue">
                <i class="fa fa-video-camera"></i>
            </div>
            <div class="kpi-info">
                <div class="kpi-value">{{ \App\Video::count() }}</div>
                <div class="kpi-label">Total Videos</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-icon amber">
                <i class="fa fa-clock-o"></i>
            </div>
            <div class="kpi-info">
                <div class="kpi-value">{{ isset($data["latestadded"]) ? count($data["latestadded"]) : 0 }}</div>
                <div class="kpi-label">Pending Reviews</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-icon green">
                <i class="fa fa-graduation-cap"></i>
            </div>
            <div class="kpi-info">
                <div class="kpi-value">{{ \App\User::where('user_type', 'M')->count() }}</div>
                <div class="kpi-label">Total Mentors</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-icon purple">
                <i class="fa fa-users"></i>
            </div>
            <div class="kpi-info">
                <div class="kpi-value">{{ \App\User::where('user_type', 'U')->count() }}</div>
                <div class="kpi-label">Total Users</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb30">
        <div class="borderwhite">
            <div class="bordergrey">
                <div class="regular-heading"> 
                    <i class="fa fa-clock-o"></i> <span>Videos to Review</span>
                </div>
                @if(isset($data["latestadded"]) and count($data["latestadded"])>0)
                    <div class="list-menu">
                        <ul> 
                            @foreach( $data["latestadded"] as $key => $latestvideos )  
                            <?php 
                                $latestvideo = $latestvideos->Video()->first(); 
                                $usersinfo = $latestvideos->Owner()->first(); 
                            ?>                            
                            <li>                               
                                <div class="row">
                                    <div class="col-md-2 col-sm-2 col-xs-3">
                                        @if(!empty($latestvideo->video_image) && file_exists(public_path('site/videoimg/'.$latestvideo->video_image)))
                                            <img src="{{ asset('site/videoimg/'.$latestvideo->video_image) }}" class="circle50" alt="{{ $latestvideo->title }}"/>
                                        @else
                                            <div class="circle50" style="display:flex;align-items:center;justify-content:center;background:#eff6ff;color:#2563eb;font-size:18px;">
                                                <i class="fa fa-video-camera"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-10 col-sm-10 col-xs-9">
                                        <div class="row">
                                            <div class="col-md-7 col-sm-7 col-xs-12">
                                                <div class="video-mentee-name">{{$usersinfo->name}} {{$usersinfo->last_name}}</div>
                                                <div class="video-card-title">{{$latestvideo->title}}</div>
                                            </div>
                                            <div class="col-md-5 col-sm-5 col-xs-12 text-right">
                                                <div class="video-date-pill">
                                                    <i class="fa fa-calendar-check-o"></i> {{$latestvideo->created_at->format('d M Y')}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt10">
                                            <div class="col-md-12 text-right">
                                                <a href="{{ route('admin.video.show',$latestvideo->id) }}" class="btn-primary"> 
                                                    <i class="fa fa-eye"></i> View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mb10 mt20 text-center">
                        <a href="{{ route('admin.videos') }}" class="btn-outline-primary">
                            <i class="fa fa-list"></i> View All Videos
                        </a>
                    </div>
                @else
                    <div class="mb20 mt30 text-center" style="padding: 30px 10px;">
                        <i class="fa fa-check-circle" style="font-size: 38px; color: #10b981; margin-bottom: 12px; display: block;"></i>
                        <p style="color: #64748b; font-size: 14px;">No unreviewed videos currently waiting.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6 mb30">
        <div class="borderwhite">
            <div class="bordergrey">
                <div class="regular-heading"> 
                    <i class="fa fa-video-camera"></i> <span>Reflection Videos</span>
                </div>
                @if(isset($data["reviewedfile"]) and count($data["reviewedfile"])>0)
                    <div class="list-menu">
                        <ul> 
                            @foreach( $data["reviewedfile"] as $key => $latestvideos )   
                            <?php 
                                $latestvideo = $latestvideos->Video()->first(); 
                                $usersinfo = $latestvideo->Owner()->first();
                                $reviewStatus = $latestvideo->getMentorReviewStatus($latestvideos->user_id); 
                                $mentorUser = \App\User::find($latestvideos->user_id);
                                $reviewAssign = \App\VideoReview::where('video_id', $latestvideo->id)->where('mentor_id', $latestvideos->user_id)->first();
                                $assignDate = $reviewAssign ? $reviewAssign->created_at->format('d M Y') : $latestvideo->created_at->format('d M Y');
                            ?>                        
                            <li>                               
                                <div class="row">
                                    <div class="col-md-2 col-sm-2 col-xs-3">
                                        @if(!empty($latestvideo->video_image) && file_exists(public_path('site/videoimg/'.$latestvideo->video_image)))
                                            <img src="{{ asset('site/videoimg/'.$latestvideo->video_image) }}" class="circle50" alt="{{ $latestvideo->title }}"/>
                                        @else
                                            <div class="circle50" style="display:flex;align-items:center;justify-content:center;background:#f8fafc;color:#64748b;font-size:18px;">
                                                <i class="fa fa-video-camera"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-10 col-sm-10 col-xs-9">
                                        <div class="row">
                                            <div class="col-md-7 col-sm-7 col-xs-12">
                                                <div class="video-mentee-name">{{$usersinfo->name}} {{$usersinfo->last_name}}</div>
                                                <div class="video-card-title">
                                                    {{$latestvideo->title}}
                                                    @if($reviewStatus == 'submitted')
                                                        <span class="badge" style="background-color: #28a745; color: white; font-size: 11px; margin-left: 5px;"><i class="fa fa-check"></i> Submitted</span>
                                                    @elseif($reviewStatus == 'draft')
                                                        <span class="badge" style="background-color: #ffc107; color: black; font-size: 11px; margin-left: 5px;"><i class="fa fa-pencil"></i> Draft</span>
                                                    @else
                                                        <span class="badge" style="background-color: #6c757d; color: white; font-size: 11px; margin-left: 5px;"><i class="fa fa-clock-o"></i> Not Reviewed</span>
                                                    @endif
                                                </div>
                                                @if($mentorUser)
                                                    <div style="color: #64748b; font-size: 11.5px; margin-top: 4px;">
                                                        <strong>Mentor:</strong> {{ $mentorUser->name }} {{ $mentorUser->last_name }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-5 col-sm-5 col-xs-12 text-right">
                                                <div class="video-date-pill">
                                                    <i class="fa fa-book"></i> {{date('d M Y', strtotime($latestvideos->last_comment))}}
                                                </div>
                                                <div class="video-date-pill" style="margin-top: 4px;">
                                                    <i class="fa fa-arrow-circle-right"></i> {{$assignDate}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt10">
                                            <div class="col-md-12 text-right">
                                                <a href="{{ route('admin.video.show',$latestvideo->id) }}" class="btn-outline-primary"> 
                                                    <i class="fa fa-eye"></i> View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mb10 mt20 text-center">
                        <a href="{{ route('admin.videos') }}" class="btn-outline-primary">
                            <i class="fa fa-list"></i> View All Videos
                        </a>
                    </div>
                @else
                    <div class="mb20 mt30 text-center" style="padding: 30px 10px;">
                        <i class="fa fa-folder-open-o" style="font-size: 38px; color: #94a3b8; margin-bottom: 12px; display: block;"></i>
                        <p style="color: #64748b; font-size: 14px;">No reflection videos yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@stop