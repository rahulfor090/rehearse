@extends('layouts.mentor')
@section('title', 'Reviewed Videos')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="borderwhite">
            <div class="bordergrey">
                <div class="regular-black_head"> 
                    <span><i class="fa fa-check-circle-o"></i> Reviewed Videos</span>
                    <span style="font-size: 13px; font-weight: 600; color: #64748b;">
                        Showing {{ $videosdatas->firstItem() ?: 0 }} - {{ $videosdatas->lastItem() ?: 0 }} of {{ $videosdatas->total() }} videos
                    </span>
                </div>
                
                @if(count($videosdatas) > 0)
                    <div class="list-menu">
                        <ul> 
                            @foreach ($videosdatas as $datareviewed)   
                            <?php 
                                $videosdata = $datareviewed->Video()->first(); 
                                $usersinfo = $videosdata->Owner()->first(); 
                                $reviewStatus = $videosdata->getMentorReviewStatus(Auth::user()->id);
                            ?>                                
                            <li>                                       
                                <div class="row">
                                    <div class="col-md-2 col-sm-2 col-xs-3">
                                        @if(!empty($videosdata->video_image) && file_exists(public_path('site/videoimg/'.$videosdata->video_image)))
                                            <div class="circle90">
                                                <img src="{{ asset('site/videoimg/'.$videosdata->video_image) }}" alt="{{ $videosdata->title }}" />
                                            </div>
                                        @else
                                            <div class="circle90" style="display:flex;align-items:center;justify-content:center;background:#eff6ff;color:#2563eb;font-size:32px;">
                                                <i class="fa fa-video-camera"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-10 col-sm-10 col-xs-9">
                                        <div class="row">
                                            <div class="col-md-7 col-sm-7 col-xs-12">
                                                <div class="video-mentee-name">{{$usersinfo->name}} {{$usersinfo->last_name}}</div>
                                                <div class="video-card-title">
                                                    {{$videosdata->title}}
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
                                                    <i class="fa fa-calendar"></i> {{$videosdata->created_at->format('d M Y h:i A')}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt10">
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <p style="color: #64748b; font-size: 13px; margin: 0;">{{ str_limit($videosdata->description, 80, '...') }}</p>
                                            </div>
                                            <div class="col-md-4 col-sm-4 col-xs-12 text-right">
                                                <a href="{{ route('video.detail',$videosdata->id) }}" class="btn-primary"> 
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
                    <div class="mt20 text-center">
                        <nav aria-label="Page navigation">
                            {!! $videosdatas->render() !!}
                        </nav>
                    </div>
                @else
                    <div class="text-center" style="padding: 40px 15px;">
                        <i class="fa fa-folder-open-o" style="font-size: 42px; color: #94a3b8; margin-bottom: 12px; display: block;"></i>
                        <h4 style="color: #475569; font-weight: 600;">No Reviewed Videos Yet</h4>
                        <p style="color: #64748b; font-size: 14px;">Videos that you review will appear here.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@stop