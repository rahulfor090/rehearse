@extends('layouts.user')
@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-6 mb30 height400">
        <div class="borderwhite">
            <div class="bordergrey">
                <div class="text-center regular-heading"> <i class="fa fa-video-camera">&nbsp;</i>Uploaded Videos</div>
                @if(isset($data["latestadded"]) and count($data["latestadded"])>0)
                    <div class="list-menu">
                            <ul> 
                             @foreach( $data["latestadded"] as $key => $latestvideo )                       	
                                <li>                               
                                    <div class="row">
                                        <div class="col-md-2 col-sm-2 col-xs-12">
                                        
                                            <img src="{{ asset("site/videoimg/".$latestvideo->video_image) }}" class="circle50"/>
                                        </div>
                                        <div class="col-md-10 col-sm-10 col-xs-12">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-6 col-xs-7">
                                                    {{$latestvideo->title}}
                                                </div>
                                                <div class="col-md-6 col-sm-6 col-xs-5 text-right">
                                                <i class="fa fa-upload"></i> 
                                                {{$latestvideo->created_at->format('d M Y')}}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 col-sm-6 col-xs-7">
                                                    @if(!(isset($latestvideo->assingdated) and !empty($latestvideo->assingdated)))
                                                   
                                                   
                                                   
                                                   {{ Form::open(['method' => 'DELETE','route' => ['video.destroy', $latestvideo->id],'class'=>'form-btns itfdeletefrm']) }}
                                                        {{ Form::hidden('id', $latestvideo->id) }}
                                                        {!! Form::button('<i class="fa fa-trash"></i>', ['class' => 'btn','type'=>'submit']) !!}
                                                    {{ Form::close() }}
                                                   
                                                   
                                                   
                                                     @endif
                                                </div>
                                                <div class="col-md-6 col-sm-6 col-xs-5 text-right">
                                                <i class="fa fa-arrow-circle-right"></i> 
                                                @if(isset($latestvideo->assingdated) and !empty($latestvideo->assingdated))
                                                {{date('d M Y', strtotime($latestvideo->assingdated))}}
                                                @else
                                                <a href="{{ route('video.show',$latestvideo->id) }}" class="mr10"> Get Second Thoughts</a>
                                                
                                                @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p>{{str_limit($latestvideo->description,20,'...')}}</p>
                                                </div>
                                                 @if((isset($latestvideo->assingdated) and !empty($latestvideo->assingdated)))
                                                <div class="col-md-6 text-right mt5">
                                                <a href="{{ route('video.show',$latestvideo->id) }}" class="mr10"> <i class="fa fa-eye">&nbsp;</i>View</a>
                                                </div>
                                                 @endif
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                </li>
                                @endforeach
                            </ul>
                        
                    </div>
                    @if(isset($data["latestadded"]) and count($data["latestadded"])>10)
                    <div class="mb10 mt30 text-center">
                        <a  href="{{ route('video.index') }}" class="btn bg-primary">Show More</a>
                    </div>
                    @endif
                @else
                    <div class="mb10 mt30 text-center">
                        <p>You have not added new video.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6 mb30 height400">
        <div class="borderwhite">
            <div class="bordergrey">
                <div class="text-center regular-heading"> <i class="fa fa-video-camera">&nbsp;</i>Reflections </div>
                    @if(isset($data["reviewedfile"]) and count($data["reviewedfile"])>0)
                    <div class="list-menu">
                            <ul> 
                             <?php //echo "<pre>";print_r($data["reviewedfile"]);die; ?>
                             @foreach( $data["reviewedfile"] as $key => $latestvideo )                           
                                <li>                               
                                    <div class="row">
                                        <div class="col-md-2 col-sm-2 col-xs-12">
                                            <img src="{{ asset("site/videoimg/".$latestvideo->video_image) }}" class="circle50"/>
                                        </div>
                                        <div class="col-md-10 col-sm-10 col-xs-12">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-6 col-xs-7">
                                                    {{$latestvideo->title}}
                                                </div>
                                                <div class="col-md-6 col-sm-6 col-xs-5 text-right">
                                                <i class="fa fa-book"></i>{{date('d M Y', strtotime($latestvideo->last_comment))}}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 col-sm-6 col-xs-7">
                                                    
                                                </div>
                                                <div class="col-md-6 col-sm-6 col-xs-5 text-right">
                                                <i class="fa fa-arrow-circle-right"></i>{{date('d M Y', strtotime($latestvideo->assingdated))}}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 col-sm-6 col-xs-7">
                                                    
                                                </div>
                                                <div class="col-md-6 col-sm-6 col-xs-5 text-right">
                                                <i class="fa fa-upload"></i>{{$latestvideo->created_at->format('d M Y')}}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p>{{str_limit($latestvideo->description,20,'...')}}</p>
                                                </div>
                                                <div class="col-md-6 text-right mt5">
                                                <a href="{{ route('video.show',$latestvideo->id) }}" class="mr10"> <i class="fa fa-eye">&nbsp;</i>View</a>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                </li>
                                @endforeach
                            </ul>
                        
                    </div>
                     @if(isset($data["reviewedfile"]) and count($data["reviewedfile"])>10)
                    <div class="mb10 mt30 text-center">
                        <a  href="{{ route('video.reviewed') }}" class="btn bg-primary">Show More</a>
                    </div>
                      @endif
                @else
                    <div class="mb10 mt30 text-center">
                        <p>You have no file Reviewd.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@stop
