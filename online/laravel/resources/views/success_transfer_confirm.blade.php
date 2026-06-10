@php

$config = DB::table('configs')->where('id', 1)->first();


@endphp

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Success | {{ $config->bank_name }}</title>
  <link rel="icon" type="image/png" href="{{ asset('user_assets/new/assets/images/favicon.png') }}" sizes="16x16">
      
        <!-- Remix Icon Font CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/remixicon.css') }}">
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/bootstrap.min.css') }}">
        <!-- Apex Chart CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/apexcharts.css') }}">
        <!-- Data Table CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/dataTables.min.css') }}">
        <!-- Text Editor CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/editor-katex.min.css') }}">
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/editor.atom-one-dark.min.css') }}">
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/editor.quill.snow.css') }}">
        <!-- Date Picker CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/flatpickr.min.css') }}">
        <!-- Calendar CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/full-calendar.css') }}">
        <!-- Vector Map CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/jquery-jvectormap-2.0.5.css') }}">
        <!-- Popup CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/magnific-popup.css') }}">
        <!-- Slick Slider CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/slick.css') }}">
        <!-- Prism CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/prism.css') }}">
        <!-- File Upload CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/file-upload.css') }}">
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/lib/audioplayer.css') }}">
        <!-- Main CSS -->
        <link rel="stylesheet" href="{{ asset('user_assets/new/assets/css/style.css') }}">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
  <body class="zoom75" style="background-color: #1d2234">



<!-- Modal -->
<div class="" style="width:40%;margin: auto;margin-top:4%;background-color:#1d2234" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog modal-dialog-centered">
        <div class="modal-content radius-16 bg-base">
        <div class="modal-body p-40 text-center">
            <div class="mb-62">
                <img src="{{ asset('user_assets/new/assets/images/auth/pending.png')}}" width="90" alt="">
            </div>
            @if(session('transfer_success_data'))
            <?php $data = session('transfer_success_data'); ?>
            <div style="padding: 20px; background-color: #f8f9fa; border-radius: 12px; border: 1px solid #e9ecef;">
                <h6 style="font-size: 20px; font-weight: 600; color: #343a40; margin-bottom: 16px;">Processing Fund Transfer!</h6>
                <p>Please contact support via email {{ $config->bank_email}}</p>
        
                <p style="font-size: 14px; color: #6c757d; margin: 0;">
                    <strong>Amount Transferred:</strong> 
                    <span style="color: #212529;">{{ number_format($data['amount'], 2) }} 
                     @if($data['currency'] == "btc")
                    </span>
                    <span style="color: #212529;"> ({{ $data['btcEquivalent'] }} BTC)</span>
                     @elseif($data['currency'] == "usdttrc20")
                     USDT
                     @elseif($data['currency'] == "eth")
                     ETH
                     @endif
                </p>
               
                <p style="font-size: 14px; color: #6c757d; margin: 0;">
                    <strong>Sent From:</strong> 
                    <span style="color: #212529;">{{ $data['sent_from'] }}</span>
                </p>
                
                <p style="font-size: 14px; color: #6c757d; margin: 0;">
                    <strong>Sent To:</strong> 
                    <span style="color: #212529;">{{ $data['sent_to'] }}</span>
                </p>
                
                <p style="font-size: 14px; color: #6c757d; margin: 0;">
                    <strong>Transaction ID:</strong> 
                    <span style="color: #212529;">{{ $data['transaction_id'] }}</span>
                </p>
        
                <br>
                <!-- Back to Home Button -->
                <a href="/online" style="display: inline-block; padding: 12px 24px; background-color: #1d2234; color: #fff; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: 600;">
                    Back to Home
                </a>
            </div>
        @else
            <div style="padding: 20px; background-color: #f8d7da; border-radius: 12px; border: 1px solid #f5c6cb;">
                <h6 style="font-size: 20px; font-weight: 600; color: #721c24; margin-bottom: 16px;">Transaction Details Not Available</h6>
                <p style="font-size: 14px; color: #721c24;">Please try again later or contact support if the issue persists.</p>
        
                <!-- Back to Home Button -->
                <a href="/online" style="display: inline-block; padding: 12px 24px; background-color:#1d2234; color: #fff; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: 600;">
                    Back to Home
                </a>
            </div>
        @endif
        
        
          
        </div>
        </div>
    </div>
</div>

<script src="{{ asset('user_assets/new/assets/js/lib/jquery-3.7.1.min.js') }}"></script>
<!-- Bootstrap js -->
<script src="{{ asset('user_assets/new/assets/js/lib/bootstrap.bundle.min.js') }}"></script>
<!-- Apex Chart js -->
<script src="{{ asset('user_assets/new/assets/js/lib/apexcharts.min.js') }}"></script>
<!-- Data Table js -->
<script src="{{ asset('user_assets/new/assets/js/lib/dataTables.min.js') }}"></script>
<!-- Iconify Font js -->
<script src="{{ asset('user_assets/new/assets/js/lib/iconify-icon.min.js') }}"></script>
<!-- jQuery UI js -->
<script src="{{ asset('user_assets/new/assets/js/lib/jquery-ui.min.js') }}"></script>
<!-- Vector Map js -->
<script src="{{ asset('user_assets/new/assets/js/lib/jquery-jvectormap-2.0.5.min.js') }}"></script>
<script src="{{ asset('user_assets/new/assets/js/lib/jquery-jvectormap-world-mill-en.js') }}"></script>
<!-- Popup js -->
<script src="{{ asset('user_assets/new/assets/js/lib/magnifc-popup.min.js') }}"></script>
<!-- Slick Slider js -->
<script src="{{ asset('user_assets/new/assets/js/lib/slick.min.js') }}"></script>
<!-- Prism js -->
<script src="{{ asset('user_assets/new/assets/js/lib/prism.js') }}"></script>
<!-- File Upload js -->
<script src="{{ asset('user_assets/new/assets/js/lib/file-upload.js') }}"></script>
<!-- Audioplayer js -->
<script src="{{ asset('user_assets/new/assets/js/lib/audioplayer.js') }}"></script>

<!-- Main js -->
<script src="{{ asset('user_assets/new/assets/js/app.js') }}"></script>


<script>
    function resendEmail() {
        // Show the loading spinner
        document.getElementById('loading_ani').style.display = 'inline-block';

        // Delay the alert for 3 seconds
        setTimeout(function() {
            // Hide the loading spinner
            document.getElementById('loading_ani').style.display = 'none';

            // Show the alert
            alert('Email sent successfully!');
        }, 3000); // 3000 milliseconds = 3 seconds
    }
</script>
</body>
</html>
