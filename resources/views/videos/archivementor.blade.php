@extends('layouts.mentor')
@section('title', 'Archived Videos')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="borderwhite">
            <div class="bordergrey">
                <div class="regular-black_head"> 
                    <span><i class="fa fa-archive"></i> Archived Videos</span>
                </div>
                <div class="text-center" style="padding: 50px 20px;">
                    <i class="fa fa-archive" style="font-size: 46px; color: #cbd5e1; margin-bottom: 16px; display: block;"></i>
                    <h4 style="color: #475569; font-weight: 600;">No Archived Videos</h4>
                    <p style="color: #64748b; font-size: 14px;">You do not have any archived videos at this time.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@stop