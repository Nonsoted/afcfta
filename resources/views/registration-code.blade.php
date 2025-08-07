<html class="loaded" lang="en" data-textdirection="ltr">
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="AFCTA">
    <meta name="keywords" content="Community Banks In Nigeria, Community Bank,Social Bankings, Top Rated banks">
    <meta name="author" content="AFCTA">
    <title>AFCTA - Become An Exporter</title>


    <link rel="apple-touch-icon" href="../app-assets/images/ico/apple-icon-120.png">

    <link href="https://fonts.googleapis.com/css?family=Muli:300,300i,400,400i,600,600i,700,700i%7CComfortaa:300,400,700"
          rel="stylesheet">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <style type="text/css">
        .buttonload {
            background-color: #4CAF50; /* Green background */
            border: none; /* Remove borders */
            color: white; /* White text */
            padding: 8px 10px; /* Some padding */
            font-size: 15px /* Set a font size */;
        }
    </style>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

</head>

<body class="horizontal-layout horizontal-menu 1-column bg-full-screen-image blank-page blank-page pace-done menu-collapsed"
      data-open="hover" data-menu="horizontal-menu" data-color="bg-gradient-x-purple-blue" data-col="1-column" style=""
      data-new-gr-c-s-check-loaded="14.1152.0" data-gr-ext-installed="">
<div class="pace  pace-inactive">
    <div class="pace-progress" data-progress-text="100%" data-progress="99"
         style="transform: translate3d(100%, 0px, 0px);">
        <div class="pace-progress-inner"></div>
    </div>
    <div class="pace-activity"></div>
</div>
<!-- BEGIN: Content-->

<form method="post" action="/registration-code">
    @csrf
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-wrapper-before"></div>
            <div class="content-header row">
            </div>
            <div class="gradiant-background">
                <section class="flexbox-container">
                    <div class="col-12 d-flex align-items-center justify-content-center">

                        <div class="col-lg-4 col-md-6 col-10 box-shadow-2 p-0">

                            <div class="card border-grey border-lighten-3 px-1 py-1 m-0" style="border-radius:20px">
                                <div class="card-header border-0">
                                    <div class="text-center mb-1">
                                        <img src="{{'images/afctalogo.png'}}" height="35%" width="35%"
                                             alt="branding logo">
                                    </div>
                                    <div class="font-large-1  text-center">
                                        Become An Exporter
                                    </div>
                                </div>

                                <div class="card-content">

                                    <div class="card-body">
                                        @if( session()->has('errors'))
                                            <div class="alert alert-danger" role="alert">
                                                {{session()->get('errors')->first()}}
                                            </div>

                                        @endif

                                        <input type="hidden" name="email" value="{{request()->input('email')}}">
                                        <div class="form-group position-relative has-icon-left">
                                            <h1> Email Sent</h1>
                                            <br>
                                            <h3> Please check your Inbox or Spam Folder and kindly enter the six digits verification code sent to your email.</h3>
                                            <h5> After verification, you will be taken to your profile to finish the registration.</h5>
                                            <fieldset class="form-group position-relative has-icon-left">

                                                <input name="code" type="tel"
                                                       class="form-control round" placeholder="Code"
                                                       style="font-size:Large;">

                                                <div class="form-control-position">
                                                    <i class="ft-email"></i>

                                                </div>
                                            </fieldset>
                                        </div>

                                        <div class="form-group text-center">

                                            <br>
                                            <button type="submit" name="btnSubmit"
                                                    class="btn round btn-glow gradiant-background col-12 mr-1 mb-1 white buttonload"
                                                    style="height:45px;">Verify</button>


                                        </div>


                                    </div>


                                    <p class="card-subtitle text-muted text-right font-small-3 mx-2 my-1">
                                        <a id="HyperLink1" href="/register">Back to Home&nbsp;&nbsp;&nbsp;</a>
                                        <span>Already an exporter ?
                            <a href="/manage" class="card-link">Sign In</a>
                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->

</form>


</body><!-- END: Body-->

</html>
