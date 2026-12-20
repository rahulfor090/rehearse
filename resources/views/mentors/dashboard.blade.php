@extends('layouts.mentor')
@section('title', 'Dashboard')

@section('content')
<!-- KPI Summary Cards -->
<div class="row kpi-row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-icon blue">
                <i class="fa fa-envelope-o"></i>
            </div>
            <div class="kpi-info">
                <div class="kpi-value">{{ isset($data["latestadded"]) ? count($data["latestadded"]) : 0 }}</div>
                <div class="kpi-label">Videos to Review</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-icon green">
                <i class="fa fa-check-circle-o"></i>
            </div>
            <div class="kpi-info">
                <div class="kpi-value">{{ isset($data["reviewedfile"]) ? count($data["reviewedfile"]) : 0 }}</div>
                <div class="kpi-label">Reviewed Videos</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-icon amber">
                <i class="fa fa-pencil-square-o"></i>
            </div>
            <div class="kpi-info">
                <div class="kpi-value">
                    <?php
                        $draftCount = 0;
                        if(isset($data["reviewedfile"])) {
                            foreach($data["reviewedfile"] as $rf) {
                                $v = $rf->Video()->first();
                                if($v && $v->getMentorReviewStatus(Auth::user()->id) == 'draft') $draftCount++;
                            }
                        }
                        echo $draftCount;
                    ?>
                </div>
                <div class="kpi-label">Draft Reviews</div>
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
                            @foreach( $data["latestadded"] as $key => $latestvideo )  
                            <?php 
                                $latestvideoImage = $latestvideo->Video()->first(); 
                                $usersinfo = $latestvideo->Owner()->first(); 
                            ?>                            
                            <li>                               
                                <div class="row">
                                    <div class="col-md-2 col-sm-2 col-xs-3">
                                        @if(!empty($latestvideoImage->video_image) && file_exists(public_path('site/videoimg/'.$latestvideoImage->video_image)))
                                            <img src="{{ asset('site/videoimg/'.$latestvideoImage->video_image) }}" class="circle50" alt="{{ $latestvideo->title }}"/>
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
                                                <a href="{{ route('video.detail',$latestvideo->video_id) }}" class="btn-primary"> 
                                                    <i class="fa fa-play-circle"></i> Start Review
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
                        <a href="{{ route('videos.review') }}" class="btn-outline-primary">
                            <i class="fa fa-list"></i> View All Pending
                        </a>
                    </div>
                @else
                    <div class="mb20 mt30 text-center" style="padding: 30px 10px;">
                        <i class="fa fa-check-circle" style="font-size: 38px; color: #10b981; margin-bottom: 12px; display: block;"></i>
                        <p style="color: #64748b; font-size: 14px; font-weight: 500;">All caught up! You have no pending videos to review.</p>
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
                                $reviewStatus = $latestvideo->getMentorReviewStatus(Auth::user()->id);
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
                                                        <span class="badge badge-submitted"><i class="fa fa-check"></i> Submitted</span>
                                                    @elseif($reviewStatus == 'draft')
                                                        <span class="badge badge-draft"><i class="fa fa-pencil"></i> Draft</span>
                                                    @else
                                                        <span class="badge badge-not-reviewed"><i class="fa fa-clock-o"></i> Not Reviewed</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-5 col-sm-5 col-xs-12 text-right">
                                                <div class="video-date-pill">
                                                    <i class="fa fa-book"></i> {{date('d M Y', strtotime($latestvideos->last_comment))}}
                                                </div>
                                                <div class="video-date-pill" style="margin-top: 4px;">
                                                    <i class="fa fa-arrow-circle-right"></i> {{$latestvideos->created_at->format('d M Y')}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt10">
                                            <div class="col-md-12 text-right">
                                                <a href="{{ route('video.detail',$latestvideo->id) }}" class="btn-outline-primary"> 
                                                    <i class="fa fa-eye"></i> View Feedback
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
                        <a href="{{ route('videos.reviewed') }}" class="btn-outline-primary">
                            <i class="fa fa-list"></i> View All Reviewed
                        </a>
                    </div>
                @else
                    <div class="mb20 mt30 text-center" style="padding: 30px 10px;">
                        <i class="fa fa-folder-open-o" style="font-size: 38px; color: #94a3b8; margin-bottom: 12px; display: block;"></i>
                        <p style="color: #64748b; font-size: 14px;">You have not reviewed any videos yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@stop