<!DOCTYPE html>
<html lang="en">
     <?php 
            $confiG = DB::table('configs')->where('id','1')->first();
            $popupsN = DB::table('ba_pop_pages')->orderby('id','asc')->get();
        ?>
<head>
    
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title> <?= $confiG->bank_name ?></title>
      <!-- Favicon -->
      <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" />
      
      <!-- Stitch Design System Scripts & Fonts -->
      <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
      <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
      
      <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "background": "#fff8f5",
                        "surface": "#ffffff",
                        "surface-bright": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#fff8f5",
                        "surface-container": "#fff8f5",
                        "surface-container-high": "#ffebe4",
                        "surface-container-highest": "#fcece8",
                        "primary": "#b34020",
                        "on-primary": "#ffffff",
                        "primary-container": "#ffebe4",
                        "on-primary-container": "#b34020",
                        "secondary": "#a0746b",
                        "on-secondary": "#ffffff",
                        "secondary-container": "#fdf5f2",
                        "on-secondary-container": "#a0746b",
                        "tertiary": "#d9534f",
                        "on-tertiary": "#ffffff",
                        "tertiary-container": "#fdf1f0",
                        "on-tertiary-container": "#d9534f",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a",
                        "on-background": "#4a2a22",
                        "on-surface": "#4a2a22",
                        "on-surface-variant": "#7a5e55",
                        "outline": "#d39d89",
                        "outline-variant": "#fbe5dd",
                        "inverse-surface": "#4a2a22",
                        "inverse-on-surface": "#fff8f5",
                        "inverse-primary": "#e4b8a9",
                        "surface-dim": "#fdf5f2",
                        "surface-tint": "#b34020"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "2xl": "1.25rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "sm": "12px",
                        "container-margin-mobile": "16px",
                        "container-margin-desktop": "48px",
                        "xs": "4px",
                        "lg": "24px",
                        "base": "8px",
                        "md": "16px",
                        "gutter": "20px",
                        "xl": "32px"
                    },
                    "fontFamily": {
                        "headline-md": ["Manrope"],
                        "body-md": ["Manrope"],
                        "body-lg": ["Manrope"],
                        "label-caps": ["Manrope"],
                        "headline-sm": ["Manrope"],
                        "display-lg-mobile": ["Manrope"],
                        "display-lg": ["Manrope"],
                        "data-mono": ["JetBrains Mono"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-caps": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "700" }],
                        "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }],
                        "display-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "display-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "data-mono": ["14px", { "lineHeight": "20px", "fontWeight": "500" }]
                    }
                }
            }
        }
      </script>
      <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined.fill {
            font-variation-settings: 'FILL' 1;
        }
        
        /* Custom Scrollbar for a cleaner look */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #d39d89; /* outline */
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #b34020; /* primary */
        }

        .soft-shadow {
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.04);
        }
        .soft-shadow-hover:hover {
            box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
            transition: all 0.2s ease-in-out;
        }
        
        .pie-chart-gradient {
            background: conic-gradient(
                #b34020 0% 40%, 
                #8bb35e 40% 65%, 
                #eebb55 65% 85%, 
                #d9534f 85% 95%, 
                #fbe5dd 95% 100%
            );
        }
        /* Overrides for sweetalert and other dynamic elements to look decent without bootstrap */
        .swal2-popup { font-family: 'Manrope', sans-serif !important; }

        /* Minimal Bootstrap Modal Styles for legacy JS */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            width: 100%;
            height: 100%;
            overflow: hidden;
            outline: 0;
            background: rgba(0,0,0,0.5);
        }
        .modal.show {
            display: block;
            overflow-x: hidden;
            overflow-y: auto;
        }
        .modal-dialog {
            position: relative;
            width: auto;
            margin: 1.75rem auto;
            max-width: 800px;
            pointer-events: none;
            transform: translate(0, -50px);
            transition: transform 0.3s ease-out;
        }
        .modal.show .modal-dialog {
            transform: none;
        }
        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 100%;
            pointer-events: auto;
            background-clip: padding-box;
            outline: 0;
        }
        .modal-backdrop {
            display: none !important;
        }

        /* Premium Glassmorphism */
        .glass-panel {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }
        .dark .glass-panel {
            background: rgba(74, 42, 34, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }

        /* Dynamic Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }

        /* Animated Gradient Background */
        .premium-gradient-bg {
            background: linear-gradient(-45deg, #fff8f5, #ffebe4, #fdf5f2, #fff8f5);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }
        .dark .premium-gradient-bg {
            background: linear-gradient(-45deg, #4a2a22, #3a2019, #4a2a22, #3a2019);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
      </style>
      
      <!-- Keep jQuery for legacy scripts -->
      <script src="{{ asset('js/jquery.min.js') }}"></script>
   </head>
   <body class="premium-gradient-bg text-on-surface font-body-md antialiased min-h-screen transition-colors duration-500">
      <!-- loader Start -->
      <div id="loading" class="hidden">
         <div id="loading-center">
         </div>
      </div>
      <!-- loader END -->
      <!-- Wrapper Start -->
