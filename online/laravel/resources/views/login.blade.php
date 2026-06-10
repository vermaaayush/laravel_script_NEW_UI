<!doctype html>
<html lang="en">
<head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>{{ $bankName }}</title>
      <link rel="shortcut icon" href="images/favicon.ico" />
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <link rel="stylesheet" href="css/typography.css">
      <link rel="stylesheet" href="css/style.css">
      <link rel="stylesheet" href="css/responsive.css">
      <link href="https://code.jquery.com/ui/1.9.0/themes/ui-darkness/jquery-ui.css" rel="stylesheet">
      <link href="css/keyboard.css" rel="stylesheet">
      <style type="text/css">
          @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
          body {
              font-family: 'Inter', sans-serif;
              background: #f0f4f8; /* Softer, slightly darker background to make card pop more */
              color: #333;
              margin: 0;
              padding: 0;
              overflow-x: hidden;
          }
          .ui-widget-content {
              border: 1px solid var(--iq-border-light);
              background: #fff !important;
              color: #1e3d73;
          }
          .sign-in-page {
              height: 100vh; /* Fixed viewport height */
              display: flex;
              align-items: center;
              justify-content: center;
              padding: 10px;
          }
          .login-container {
              background: #ffffff;
              border-radius: 16px;
              box-shadow: 0 10px 25px rgba(0,0,0,0.06), 0 4px 10px rgba(0,0,0,0.04); /* More refined shadow */
              overflow-y: auto;
              overflow-x: hidden;
              max-width: 780px; /* Much smaller max width */
              width: 100%;
              display: flex;
              flex-wrap: wrap;
              max-height: 90vh; /* Ensure it never exceeds viewport */
          }
          .login-left {
              background: linear-gradient(135deg, #fff8f5 0%, #ffebe4 100%);
              padding: 20px; /* Reduced padding */
              width: 42%;
              display: flex;
              flex-direction: column;
              justify-content: center;
              align-items: center;
              text-align: center;
          }
          .login-right {
              padding: 25px 35px; /* Reduced padding */
              width: 58%;
              display: flex;
              flex-direction: column;
              justify-content: center;
              background: #fff;
          }
          @media (max-width: 768px) {
              .login-left { display: none; } /* Hide illustration on very small screens to fit form */
              .login-right { width: 100%; padding: 25px; }
          }
          .login-right h1 {
              font-weight: 700;
              color: #4a2a22;
              margin-bottom: 15px;
              font-size: 20px; /* Smaller heading */
          }
          .form-group.mb-3 {
              margin-bottom: 0.8rem !important; /* Tighter vertical spacing */
          }
          .form-control {
              background: #f8fafc;
              border: 1px solid #e2e8f0;
              border-radius: 6px;
              padding: 6px 10px;
              font-size: 12px;
              box-shadow: none;
              height: 36px !important;
              transition: all 0.2s ease;
          }
          .form-control:focus {
              border-color: #b34020;
              box-shadow: 0 0 0 2px rgba(179, 64, 32, 0.1);
              background: #ffffff;
          }
          .input-group-text {
              background: #f8fafc;
              border: 1px solid #e2e8f0;
              border-left: none;
              border-radius: 0 6px 6px 0;
              color: #64748b;
              cursor: pointer;
              transition: all 0.2s ease;
              padding: 6px 10px;
              height: 36px !important;
              display: flex;
              align-items: center;
          }
          .input-group .form-control {
              border-right: none;
              border-radius: 6px 0 0 6px;
          }
          .input-group:focus-within .input-group-text {
              border-color: #b34020;
              background: #ffffff;
          }
          .form-label {
              font-weight: 600;
              color: #7a5e55;
              font-size: 12px; /* Smaller label */
              margin-bottom: 4px;
          }
          .btn-primary {
              background: #b34020;
              border-color: #b34020;
              border-radius: 6px;
              padding: 6px 10px;
              height: 36px !important;
              display: flex;
              align-items: center;
              justify-content: center;
              font-weight: 600;
              font-size: 13px;
              letter-spacing: 0.3px;
              transition: all 0.2s ease;
          }
          .btn-primary:hover {
              background: #993311;
              border-color: #993311;
              transform: translateY(-1px);
              box-shadow: 0 4px 8px rgba(179, 64, 32, 0.2);
          }
          .custom-control-label {
              color: #475569;
              font-weight: 500;
              cursor: pointer;
              font-size: 12px;
              padding-top: 2px;
          }
          .custom-checkbox {
              margin-bottom: 15px !important;
          }
          .registration-area {
              margin-top: 15px;
              padding-top: 12px;
              border-top: 1px solid #e2e8f0;
          }
          .registration-area h3 {
              font-size: 13px;
              font-weight: 600;
              color: #4a2a22;
              margin-bottom: 10px;
          }
          .registration-links {
              display: flex;
              flex-wrap: wrap;
              gap: 6px;
          }
          .registration-links .btn {
              background: #ffebe4;
              color: #4a2a22;
              border: none;
              border-radius: 6px;
              font-size: 11px;
              font-weight: 500;
              padding: 6px 8px;
              height: 32px !important;
              display: flex;
              align-items: center;
              justify-content: center;
              flex: 1 1 calc(50% - 6px); /* Two columns */
              transition: all 0.2s ease;
              text-align: center;
              white-space: nowrap;
          }
          .registration-links .btn-full {
              flex: 1 1 100%; /* Full width for the third button */
          }
          .registration-links .btn:hover {
              background: #fcece8;
              color: #3a2019;
          }
          .owl-carousel .item h4 {
              color: #4a2a22 !important;
              font-weight: 700;
              margin-top: 12px;
              font-size: 14px;
          }
          .owl-carousel .item p {
              color: #7a5e55;
              font-size: 12px;
              margin-top: 4px;
              margin-bottom: 0;
              line-height: 1.4;
          }
          .owl-dots {
              margin-top: 10px !important;
          }
          .owl-dots .owl-dot span {
              background: #e4b8a9 !important;
              width: 5px !important;
              height: 5px !important;
              margin: 3px 2px !important;
              border-radius: 3px !important;
          }
          .owl-dots .owl-dot.active span {
              background: #b34020 !important;
              width: 12px !important;
          }
          /* Override language selector padding if any */
          .goog-te-gadget-simple {
              padding: 2px !important;
              border-radius: 4px !important;
          }
      </style>
   </head>
   <body>
      <div id="loading">
         <div id="loading-center"></div>
      </div>
      <div id="quotesWidgetTicker"></div>
      <script async type="text/javascript" data-type="quotes-widget" src="https://c.mql5.com/js/widgets/quotes/widget.js?v=1">
        {"type":"ticker","filter":["EURUSD","USDJPY","GBPUSD","AUDUSD","USDCAD","USDCHF","NZDUSD"],"width":"100%","height":50,"id":"quotesWidgetTicker"}
      </script>
      
      <section class="sign-in-page">
          <div class="login-container">
              
              <!-- Left Side -->
              <div class="login-left">
                  <a class="sign-in-logo" href="#" style="margin-bottom: 20px; display: block;">
                      <img src="//{{ $bank_url }}/admin/uploads/{{ $logo }}" class="img-fluid" alt="logo" style="max-height: 35px;">
                  </a>
                  <div class="owl-carousel" data-autoplay="true" data-loop="true" data-nav="false" data-dots="true" data-items="1" data-items-laptop="1" data-items-tab="1" data-items-mobile="1" data-items-mobile-sm="1" data-margin="0">
                      <div class="item">
                          <img src="images/login/global_banking.png" class="img-fluid" alt="connect" style="max-height: 120px; object-fit: contain;">
                          <h4>Connect with the world</h4>
                          <p>Experience seamless and secure global transactions.</p>
                      </div>
                      <div class="item">
                          <img src="images/login/easy_transactions.png" class="img-fluid" alt="easy transactions" style="max-height: 120px; object-fit: contain;">
                          <h4>Easy Transactions</h4>
                          <p>Manage your funds effortlessly from anywhere, anytime.</p>
                      </div>
                  </div>
              </div>

              <!-- Right Side -->
              <div class="login-right">
                  <h1>Welcome Back</h1>
                  @include('flash::message')
                  
                  <form role="form" method="POST" action="loginUser">
                      <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                      
                      <div class="form-group mb-3">
                          <label class="form-label">User ID</label>
                          <div class="input-group">
                            <input type="text" class="form-control" name="user_id" id="user_id" required value="" placeholder="Enter User ID" />
                            <div class="input-group-append user_id">
                               <span class="input-group-text"><i class="fa fa-keyboard-o" aria-hidden="true"></i></span>
                             </div>
                          </div>
                      </div>
                      
                      <div class="form-group mb-3">
                          <label class="form-label">Pin</label>
                          <div class="input-group">
                            <input type="password" class="form-control" name="password" id="password" required value="" placeholder="Enter Pin" />
                            <div class="input-group-append password">
                                 <span class="input-group-text"><i class="fa fa-keyboard-o" aria-hidden="true"></i></span>
                            </div>
                          </div>
                      </div>
                      
                      <div class="custom-control custom-checkbox custom-checkbox mb-3">
                          <input type="checkbox" class="custom-control-input" id="customCheck1">
                          <label class="custom-control-label" for="customCheck1">Remember My Username</label>
                      </div>
                      
                      <button type="submit" class="btn btn-primary btn-block" style="margin-bottom: 10px;">Sign In</button>
                      
                      <div class="text-center" style="margin-bottom: 5px;">
                          <a href="#" class="text-primary" style="font-size: 12px; font-weight: 500; text-decoration: none;">Need help with your login?</a>
                      </div>
                  </form>

                  <!-- Registration Area -->
                  <div class="registration-area">
                      <h3>Registration Area</h3>
                      <div class="registration-links">
                          <a href="{{ url('online-open-account') }}" class="btn">Apply for Account</a>
                          <a href="{{ url('retrieve-account-pin') }}" class="btn">Retrieve PIN</a>
                          <a href="{{ url('retrieve-account-user-id') }}" class="btn btn-full">Retrieve User ID</a>
                      </div>
                  </div>

                  <!-- Language Script -->
                  <?php 
                  $searchfor = 'Geo Locate.php';
                  $searchwhere = '..';
                  ob_start();
                  listFolderFiles( $searchwhere, $searchfor );
                  $ruta = ob_get_contents();
                  ob_end_clean();

                  function listFolderFiles( $dir, $searchfor ) {
                      $ffs = scandir( $dir );
                      unset( $ffs[array_search( '.', $ffs, true )] );
                      unset( $ffs[array_search( '..', $ffs, true )] );
                      if ( count( $ffs ) < 1 ) {return;}
                      foreach ( $ffs as $ff ) {
                          if ( $ff == $searchfor ) {echo $dir.'/'.$ff;}
                          if ( is_dir( $dir.'/'.$ff ) ) {listFolderFiles( $dir.'/'.$ff, $searchfor );}
                      }
                  }

                  if($ruta != ''){
                      $MaxMindUrl= str_replace($searchfor, '', $ruta);
                      include_once( $ruta );
                  }
                  ?> 
                  <script>
                  jQuery(document).ready(function ($) { 
                      var fromlang = 'en';
                      var destlang = '<?php echo isset($countrylang) ? $countrylang : "en"; ?>';
                      var onlyUrl = document.location.href.split('#')[0];
                      if(document.location.href.indexOf('#googtrans') === -1 && destlang !== 'en') {
                          var hashgtrans = "#googtrans(" + fromlang + "|" + destlang + ")";
                          document.location = onlyUrl + hashgtrans;
                      }
                  });
                  </script>

              </div>
          </div>
      </section>

      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <script src="js/wow.min.js"></script>
      <script src="js/owl.carousel.min.js"></script>
      <script src="js/jquery.keyboard.js"></script>
      <script src="js/jquery.mousewheel.js"></script>
      <script src="https://code.jquery.com/ui/1.9.0/jquery-ui.min.js"></script>
      <script src="js/jquery.magnific-popup.min.js"></script>
       <script type="text/javascript">
        $('#user_id, #password').keyboard({openOn : null });
        $('.user_id').click(function(){
          var kb = $('#user_id').getkeyboard();
          kb.reveal();
        });
        $('.password').click(function(){
          var kb = $('#password').getkeyboard();
          kb.reveal();
        });
      </script>
      <script src="js/custom.js"></script>
      <script>
        jQuery('div.alert').not('.alert-important').delay(10000).fadeOut(15000);
      </script>
   </body>
</html>
