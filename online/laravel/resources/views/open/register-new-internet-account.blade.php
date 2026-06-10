<!doctype html>
<html lang="en">
<head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>{{ $bankName }}</title>
      <!-- Favicon -->
      <link rel="shortcut icon" href="images/favicon.ico" />
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- Typography CSS -->
      <link rel="stylesheet" href="css/typography.css">
      <!-- Style CSS -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive CSS -->
      <link rel="stylesheet" href="css/responsive.css">
      <link href="https://code.jquery.com/ui/1.9.0/themes/ui-darkness/jquery-ui.css" rel="stylesheet">
      <link href="css/keyboard.css" rel="stylesheet">
      <style type="text/css">
          .ui-widget-content {
    border: 1px solid var(--iq-border-light);
    background: #fff !important;
    color: #1e3d73;
}
.online-support{margin-top: 10px;}
.online-support h3{background: #fe517e;color: #fff; padding-left: 15px;margin-bottom: 10px;border:1px solid transparent;box-shadow: 0px 2px 5px 2px rgba(0,0,0,0.1)}
.online-support .btn-link{color:#fff;border-bottom: 1px solid #fff;border-radius: 0px;}
.input-group-text{font-size: 20px;}
      </style>
   </head>
   <body>
      <!-- loader Start -->
      <div id="loading">
         <div id="loading-center">
         </div>
      </div>
      <!-- loader END -->
        <!-- Sign in Start -->
        <section class="sign-in-page">
            <div class="container p-0">
                <div class="row no-gutters height-self-center">
                  <div class="col-sm-12 align-self-center bg-primary rounded">
                    <div class="row m-0">
                      <div class="col-md-8 bg-white sign-in-page-data">
                          <div class="sign-in-from">
                              <h1 class="mb-0 text-center">Account Registration</h1>
                              <p class="text-center text-dark">{{ $bankName }} Banking Bank Account Registration</p>
                              
                               <div class="flex flex-wrap -mx-3">
                               <div class="col-12 text-dark">
                               	     <h3 class="text-center pb-4">How to register</h3>
        							  <p>
					                     <strong>Registering for online servicing is easy and only takes a few minutes. You will need:</strong>
					                  </p>
					                 <ul>
					                     <li>Your name and address</li>
					                     <li>The sort code or account number of an existing account you have with us -or- Your existing Bank SA Card number (For Card account)</li>
					                 </ul>
					                 <p>
					                    During the registration process you will be asked to choose a unique username for logging into your account.
					                 </p>
					                 <p>
					                    Once you have completed the registration process you will need to activate your account. You will receive an activation letter before the next 7 days. Upon receipt you will be able to complete the easy to follow activation process by following the instructions on the letter.
					                 </p>
					                 <div class="text-center">
					                 	<a href="newaccount-steps" class="bg-error hover:bg-error/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">
					                 		Continue
					                 	</a>
					                 </div>
                               </div>
                            </div>
                          </div>
                      </div>
                       <div class="col-sm-6 col-md-4 text-center sign-in-page-image order-md-3">
                          <div class="sign-in-detail text-white">
                            <a class="sign-in-logo mb-5" href="#"><img src="images/logo-full.png" class="img-fluid" alt="logo"></a>
                            
                               <div class="online-support">
                                <h3>Registration Area</h3>
                                <a href="online-open-account" class="btn btn-danger my-2 d-block">Apply for Account Opening</a>
                                <a href="registration-new-internet-account" class="btn btn-danger mb-2 d-block">Apply for Internet Banking Option</a>
                                <a href="retrieve-accountpin" class="btn btn-danger d-block">Retrieve Account PIN</a>
                                <a href="retrieve-account-userid" class="btn btn-danger my-2 d-block"> Retrieve Account User ID</a>
                              </div>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </section>
        <!-- Sign in END -->
        
      <!-- Optional JavaScript -->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <!-- Counterup JavaScript -->
      <script src="js/waypoints.min.js"></script>
      <script src="js/jquery.counterup.min.js"></script>
            <!-- Slick JavaScript -->
      <script src="js/slick.min.js"></script>
       <!-- Select2 JavaScript -->
      <script src="js/select2.min.js"></script>
      <!-- Wow JavaScript -->
      <script src="js/wow.min.js"></script>
      <!-- Owl Carousel JavaScript -->
      <script src="js/owl.carousel.min.js"></script>
      <script src="js/jquery.keyboard.js"></script>
      <script src="js/jquery.mousewheel.js"></script>
      <!-- <script src="js/jquery.keyboard.extension-caret.js"></script>
      <script src="js/jquery.keyboard.extension-typing.js"></script> -->
      <script src="https://code.jquery.com/ui/1.9.0/jquery-ui.min.js"></script>
      <!-- Magnific Popup JavaScript -->
      <script src="js/jquery.magnific-popup.min.js"></script>
      <!-- Custom JavaScript -->
       <script type="text/javascript">
        $('#username,#password').keyboard({openOn : null });
        
        $('.username').click(function(){
          var kb = $('#username').getkeyboard();
          kb.reveal()
        })
        $('.password').click(function(){
          var kb = $('#password').getkeyboard();
          kb.reveal()
        })
      </script>
      <script src="js/custom.js"></script>

   </body>
</html>