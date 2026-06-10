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
              background: #f0f4f8; 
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
              height: 100vh; 
              display: flex;
              align-items: center;
              justify-content: center;
              padding: 10px;
          }
          .login-container {
              background: #ffffff;
              border-radius: 16px;
              box-shadow: 0 10px 25px rgba(0,0,0,0.06), 0 4px 10px rgba(0,0,0,0.04);
              overflow-y: auto;
              overflow-x: hidden;
              max-width: 780px; 
              width: 100%;
              display: flex;
              flex-wrap: wrap;
              max-height: 90vh; 
          }
          .login-left {
              background: linear-gradient(135deg, #fff8f5 0%, #ffebe4 100%);
              padding: 20px;
              width: 42%;
              display: flex;
              flex-direction: column;
              justify-content: center;
              align-items: center;
              text-align: center;
          }
          .login-right {
              padding: 25px 35px;
              width: 58%;
              display: flex;
              flex-direction: column;
              justify-content: center;
              background: #fff;
          }
          @media (max-width: 768px) {
              .login-left { display: none; }
              .login-right { width: 100%; padding: 25px; }
          }
          .login-right h1 {
              font-weight: 700;
              color: #4a2a22;
              margin-bottom: 15px;
              font-size: 20px;
          }
          .form-group.mb-3 {
              margin-bottom: 0.8rem !important;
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
              width: 100% !important;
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
              font-size: 12px;
              margin-bottom: 4px;
              text-align: left;
              display: block;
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
              flex: 1 1 calc(50% - 6px);
              transition: all 0.2s ease;
              text-align: center;
              white-space: nowrap;
          }
          .registration-links .btn-full {
              flex: 1 1 100%; 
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
      <section class="sign-in-page">
          <div class="login-container">
              <!-- Left Side -->
              <div class="login-left">
                  <a class="sign-in-logo" href="#" style="margin-bottom: 20px; display: block;">
                      <img src="/admin/uploads/{{ $logo ?? '' }}" class="img-fluid" alt="logo" style="max-height: 35px;">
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
                  <h1 style="margin-bottom:20px;">Retrieve Account PIN</h1>
                  @include('flash::message')
                  
                  <form id="form-wizard1" class="text-center mt-6 w-100" role="form" method="POST" action="retrieve-account-pin">@csrf
                     @if($otp == 'show2')
                     <div class="text-center w-100">
                        <div class="form-card text-left pb-3 w-100">
                           <div class="row justify-content-center w-100 m-0">
                              <div class="col-12 mb-3 px-0 text-left">
                                 <label class="form-label">New Account PIN</label>
                                 <input type="password" name="pin1" onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')" id="pin1" class="form-control" value='{{ $pin1 ?? '' }}'>
                              </div>
                              <div class="col-12 mb-3 px-0 text-left">
                                 <label class="form-label">Confirm Account PIN</label>
                                 <input type="password" name="pin2" onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')" id="pin2" class="form-control" value='{{ $pin2 ?? '' }}'>
                              </div>
                           </div>
                        </div>
                        <button type="submit" name="submit" id='pinsequal' class="btn btn-primary btn-block w-100" value="submitpin">Submit</button>
                        <script>
                            setInterval(function() {
                                var pin1 = document.querySelector("#pin1").value;
                                if(document.querySelector("#pin1").value == document.querySelector("#pin2").value && pin1.length > 0){
                                    document.querySelector('#pinsequal').style.visibility = 'visible';
                                }else{
                                    document.querySelector('#pinsequal').style.visibility = 'hidden';
                                }
                            }, 200);
                        </script>
                     </div>
                     @endif
                     @if($otp == 'show' or $otp == 'show2')
                     <div class="text-center w-100">
                        <div class="form-card text-left pb-3 w-100">
                           <div class="flex flex-wrap -mx-3">
                              <div class="col-12 px-0">
                                 <h3 class="text-center" style="font-size: 16px; margin-bottom: 10px;">Enter OTP</h3>
                                 <p class="text-center" style="font-size: 12px; margin-bottom: 10px;">We have sent you Token OTP via Email ! Please write OTP to proceed!</p>
                              </div>
                           </div>
                           <div class="row justify-content-center w-100 m-0">
                              <div class="col-12 px-0">
                                 <div class="form-group mb-3 text-left">
                                    <input type="text" class="form-control" id="otpcode" name="otp" placeholder="Enter OTP here" value="@if($otp == 'show2'){{ $otprequired ?? '' }}@endif">
                                 </div>
                              </div>
                           </div>
                        </div>
                        <button type="submit" name="submit" id="otpsequal" class="btn btn-primary btn-block w-100" value="submitotp">Submit</button>
                        <div class="clearfix"></div>
                        <p class="text-center" style="font-size: 11px; margin-top: 10px;">Entering the wrong OTP more than 3 times will lead to suspension of the account. You have <span id='attempts'>3</span> attempts left. <br> If you have any problems with acquiring the OTP, Please contact your account Officer, <br>or visit our nearest Branch</p>
                     </div>
                     @endif
                     <div class="text-center w-100">
                        <div class="form-card text-left pb-3 w-100">
                           <div class="row justify-content-center w-100 m-0">
                              <div class="col-12 px-0 form-group mb-3 text-left">
                                 <label class="form-label">Your User ID</label>
                                 <input type="text" name="user" class="form-control" id="validationCustom06" value='{{ $user ?? '' }}'>
                              </div>
                           </div>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary btn-block w-100" value="Next">Submit</button>
                     </div>
                     <div class="w-100" style="display:none;">
                        <div class="form-card w-100">
                           <br><br>
                           <h2 class="text-secondary text-center"><strong>SUCCESS !</strong></h2>
                           <br>
                           <div class="row justify-content-center w-100 m-0">
                              <div class="col-lg-2 col-md-3 col-sm-5 col-5"> <img src="images/page-img/img-success.png" class="fit-image" alt="fit-image"> </div>
                           </div>
                           <br><br>
                        </div>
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
              </div>
          </div>
      </section>
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <script src="js/wow.min.js"></script>
      <script src="js/owl.carousel.min.js"></script>
      <script src="js/custom.js"></script>
      <script>
        jQuery('div.alert').not('.alert-important').delay(10000).fadeOut(15000);
        jQuery("#load").fadeOut();
        jQuery("#loading").delay().fadeOut("");
      </script>
   </body>
</html>
