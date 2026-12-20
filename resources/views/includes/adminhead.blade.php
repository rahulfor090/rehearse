<meta charset="utf-8">
<title>@yield('title','The Rehearse')</title>
<meta name="description" content="the rehearse video sharing">
<meta name="author" content="the mirror,mirror">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="/images/logonew.png"/>
<link rel="icon" type="image/png" href="http://rehearse.theatreprofessionals.co.in/images/logonew.png"/>
<link href="{{ asset('public/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{URL::asset('public/css/font-awesome.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('public/css/itf_popup_min.css')}}" rel="stylesheet">
<link href="{{URL::asset('public/css/anmation.css')}}" rel="stylesheet">
<link href="{{URL::asset('public/css/menu.css')}}" rel="stylesheet">
<link href="{{URL::asset('public/css/admin.css')}}" rel="stylesheet">
<link href="{{URL::asset('public/css/responsive.css')}}" rel="stylesheet">
<link href="{{ asset('public/css/admin-new.css') }}" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Montserrat:100,300,400,500,600,700&display=swap" rel="stylesheet"> 

@stack('scripts-headers') 

<script src="{{URL::asset('public/js/modernizr-custom.min.js')}}"  type="text/javascript"></script>
<script src="{{URL::asset('public/js/jquery-3.1.1.min.js')}}" type="text/javascript"></script>
