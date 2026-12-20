@extends('layouts.user')
@section('title', 'Video Show')

@push('scripts-headers')
<style type="text/css" href="{{URL::asset('css/videoplay.css')}}" rel="stylesheet"></style>
@endpush

@push('scripts-footer')



@endpush

@section('content')
<div class="borderwhite" ng-app="itfmirrors">
    <div class="bordergrey" ng-controller="HomeCtrl as controller" >
        <div class="col-md-12">
            

            
                
            <span>You don't have any video right now.</span>

                 


                <div class="clearfix"></div>
            

        </div> 
        <div class="clearfix"></div>
     </div>
</div> 
@stop