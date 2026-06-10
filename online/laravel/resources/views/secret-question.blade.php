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
              overflow: hidden;
              max-width: 450px; 
              width: 100%;
              padding: 40px 35px;
              text-align: center;
          }
          .logo-img {
              max-height: 45px;
              margin-bottom: 25px;
          }
          .question-text {
              font-weight: 600;
              color: #4a2a22;
              font-size: 16px;
              margin-bottom: 20px;
          }
          .form-group.mb-3 {
              margin-bottom: 1rem !important;
          }
          .form-control {
              background: #f8fafc;
              border: 1px solid #e2e8f0;
              border-radius: 6px;
              padding: 6px 10px;
              font-size: 13px;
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
              width: 100%;
          }
          .btn-primary:hover {
              background: #993311;
              border-color: #993311;
              transform: translateY(-1px);
              box-shadow: 0 4px 8px rgba(179, 64, 32, 0.2);
          }
          .info-text {
              color: #7a5e55;
              font-size: 12px;
              font-weight: 500;
              margin-top: 15px;
              margin-bottom: 0;
          }
          .ui-widget-content {
              border: 1px solid var(--iq-border-light);
              background: #fff !important;
              color: #1e3d73;
          }
      </style>
   </head>
   <body>
      <div id="loading">
         <div id="loading-center"></div>
      </div>
      
      <section class="sign-in-page">
          <div class="login-container">
              
              <!-- Logo (Using same path structure as login page) -->
              <img src="//{{ isset($bank_url) ? $bank_url : Session::get('bank_url') }}/admin/uploads/{{ $logo }}" class="img-fluid logo-img" alt="Bank Logo">
              
              <h3 class="question-text">{{ $question }}</h3>
              
              <form role="form" method="POST" action="validate-secret-question">
                  <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                  <input type="hidden" name="question_no" id="question_no" value="{{ $question_no }}" />
                  
                  <div class="form-group mb-3">
                      <div class="input-group">
                        <input type="text" class="form-control" name="answer" id="answer" required value="" placeholder="Your Answer" />
                        <div class="input-group-append answer">
                           <span class="input-group-text"><i class="fa fa-keyboard-o" aria-hidden="true"></i></span>
                         </div>               
                      </div>
                  </div>
                  
                  <button type="submit" class="btn btn-primary mt-4">Submit Answer</button>
                  
                  <p class="info-text">(You chose this answer during registration)</p>
              </form>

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
              <style>/**/#google_translate_element {display: none !important; }</style>

          </div>
      </section>

      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <script src="js/wow.min.js"></script>
      <script src="https://code.jquery.com/ui/1.9.0/jquery-ui.min.js"></script>
      <script src="js/jquery.keyboard.js"></script>
      <script src="js/jquery.magnific-popup.min.js"></script>
      <script type="text/javascript">
        $('#answer').keyboard({openOn : null });
        $('.answer').click(function(){
          var kb = $('#answer').getkeyboard();
          kb.reveal()
        });
      </script>
      <script src="js/custom.js"></script>
   </body>
</html>
