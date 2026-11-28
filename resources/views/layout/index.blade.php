<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="">
    <link rel="image_src" href="" />
    <link rel="canonical" href="" />

    <title>Automated Library Management System</title>

    <link type="text/css" href="{{ asset('static/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link type="text/css" href="{{ asset('static/bootstrap/css/bootstrap-responsive.min.css') }}" rel="stylesheet">
    <link type="text/css" href="{{ asset('static/css/theme.css') }}" rel="stylesheet">
    <link type="text/css" href="{{ asset('static/images/icons/css/font-awesome.css') }}" rel="stylesheet">
    <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>

    @include('common.script_top')

</head>
<body>

    @include('layout.template_navbar')

<div class="wrapper">
    <div class="container">
        <div class="row">

            @include('layout.template_leftbar')

            <div class="span9">

            @include('account.message')
            @yield('content')

            </div>
        </div>
    </div>    
</div>

    @include('layout.template_footer')
    

<script src="{{ asset('static/scripts/jquery-1.9.1.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('static/scripts/jquery-ui-1.10.1.custom.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('static/bootstrap/js/bootstrap.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('static/scripts/underscore-min.js') }}" type="text/javascript"></script>

<script src="{{ asset('static/custom/js/script.common.js') }}" type="text/javascript"></script>

@include('common.script_bottom')

<script type="text/template" id="alert_box">
    @include('underscore.alert_box')
</script>

</body>
</html>