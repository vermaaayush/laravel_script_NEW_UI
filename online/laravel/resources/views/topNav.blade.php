<?php 
    DB::table('ba_account_holders')->where('user_id',Session::get('user_id'))->update(['login_time' => date('Y-m-d H:i:s')]);  
    $_modules = DB::table('ba_enable_disable_module')->where('id','1')->first(); 
    $confiG = DB::table('configs')->where('id','1')->first();  
    
    if(Session::get('cust_photo') == ""){
        $imgPro = asset('exasset/user.png');
    }else{
        $imgPro = "https://".Session::get('bank_url')."/admin/uploads/".Session::get('cust_photo');
    }
?>

<!-- Main Content Area Wrapper -->
<div class="flex flex-col lg:ml-[280px] min-h-screen transition-all w-full lg:w-[calc(100%-280px)]">
    <!-- TopNavBar -->
    <header class="sticky top-0 h-[72px] backdrop-blur-xl bg-surface-bright/85 flex justify-between items-center px-4 lg:px-8 z-30 border-b border-surface-container-high w-full transition-all duration-300">
        <!-- Search & Translate & Mobile Menu -->
        <div class="flex-1 max-w-2xl flex items-center gap-3">
            <!-- Mobile Menu Toggle -->
            <button onclick="toggleMobileSidebar()" class="lg:hidden shrink-0 w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined">menu</span>
            </button>

            <!-- Search Bar -->
            <div class="hidden md:flex relative items-center w-full h-10 rounded-full focus-within:ring-2 focus-within:ring-[#b34020]/30 bg-white border border-outline-variant/30 focus-within:border-[#b34020] overflow-hidden self-center justify-center transition-all duration-300 shadow-sm focus-within:shadow-md">
                <div class="grid place-items-center h-full w-12 text-[#b34020]">
                    <span class="material-symbols-outlined text-[20px]">search</span>
                </div>
                <input class="peer h-full w-full outline-none text-sm font-body-md text-on-surface !bg-transparent !border-0 focus:!ring-0 pr-4 placeholder-outline-variant/70 shadow-none" id="search" placeholder="Search for transactions, accounts..." type="text">
            </div>

            <!-- Google Translate Integration -->
            <div id="google_translate_element" class="hidden md:block ml-2 relative z-50"></div>
            <script type="text/javascript">
                function googleTranslateElementInit() {
                    new google.translate.TranslateElement({
                        pageLanguage: 'en',
                        IncludedLanguage: 'es',
                        autoDisplay: true,
                        includedLanguages: ''
                    }, 'google_translate_element');
                }
            </script>
            <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
            <style>
                .goog-te-combo { 
                    padding: 4px 8px !important; 
                    font-size: 12px !important; 
                    border-radius: 6px !important; 
                    border: 1px solid #cbd5e1 !important; 
                    color: #0f172a !important; 
                    background-color: #f8fafc !important; 
                    height: 32px !important; 
                    margin: 0 !important; 
                    outline: none !important;
                }
                .goog-te-gadget { 
                    font-size: 0px !important; 
                    color: transparent !important; 
                }
                .goog-te-gadget > span { 
                    display: none !important; 
                }
                .goog-logo-link { display: none !important; }
                .goog-te-banner-frame.skiptranslate { display: none !important; }
                .skiptranslate iframe { display: none !important; }
                body { top: 0px !important; }
            </style>
        </div>

        <!-- Actions & Profile -->
        <div class="flex items-center gap-2 ml-4 relative">
            <!-- Session Timer -->
            <div class="hidden md:flex items-center gap-2 bg-error-container/20 border border-error/20 rounded-full px-4 py-1.5 mr-2" title="Session Timeout">
                <span class="material-symbols-outlined text-[16px] text-error animate-pulse">timer</span>
                <span id="countdown" class="text-sm font-bold text-error tracking-wide font-mono"></span>
                <input type="hidden" id="logout_time" value="{{ $confiG->logout_time }}">
            </div>

            <div class="h-8 w-px bg-surface-container-high hidden md:block mx-1"></div>

            <button onclick="toggleTopNav('notifications-dropdown')" class="relative w-11 h-11 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors">
                <span class="material-symbols-outlined text-[24px]">notifications</span>
                <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-error rounded-full border-2 border-surface-bright"></span>
            </button>

            <!-- Notifications Dropdown -->
            <div id="notifications-dropdown" class="hidden absolute top-[60px] right-14 w-[340px] bg-surface/95 backdrop-blur-xl shadow-level-3 rounded-2xl border border-surface-container-high overflow-hidden z-50 transition-all duration-200 origin-top-right">
                <div class="bg-surface p-4 border-b border-surface-container-high flex items-center justify-between">
                    <h5 class="mb-0 text-on-surface font-semibold text-title-md">Notifications</h5>
                    <button class="text-primary text-sm font-semibold hover:underline">Mark all read</button>
                </div>
                <div class="max-h-[350px] overflow-y-auto">
                    <?php $noti = DB::table('notifications')->where('customer',Session::get('id'))->orderBy('id', 'desc')->limit(10); ?>
                    <?php if($noti->count() > 0){ ?>
                        @foreach($noti->get() as $row)
                            <?php $msg = DB::table('msg')->where('id',$row->msg_id)->first(); ?>         
                            <a href="#" class="flex gap-3 p-4 border-b border-surface-container-high hover:bg-surface-container-low transition-colors group">
                                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0 group-hover:bg-primary group-hover:text-white transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </div>
                                <div>
                                    <h6 class="text-sm font-semibold text-on-surface mb-0.5 line-clamp-2 leading-tight">{{$msg->msg}}</h6>
                                    <div class="flex items-center gap-2 text-xs text-outline-variant mt-1">
                                        <span class="font-medium text-primary">{{$msg->sender}}</span>
                                        <span class="w-1 h-1 rounded-full bg-outline-variant/50"></span>
                                        <span>{{$msg->date}}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    <?php }else{ ?>
                        <div class="p-8 flex flex-col items-center justify-center text-center">
                            <div class="w-16 h-16 bg-surface-container rounded-full flex items-center justify-center mb-3">
                                <span class="material-symbols-outlined text-[32px] text-outline-variant">notifications_off</span>
                            </div>
                            <p class="text-on-surface font-semibold mb-1">All caught up!</p>
                            <p class="text-sm text-outline-variant">You have no new notifications.</p>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- Profile Trigger -->
            <div onclick="toggleTopNav('profile-dropdown')" class="flex items-center gap-3 pl-2 pr-1 py-1 rounded-full hover:bg-surface-container-high cursor-pointer transition-colors group border border-transparent hover:border-surface-container-highest">
                <div class="hidden md:flex flex-col items-end pl-2">
                    <span class="text-[11px] font-bold text-[#b34020] uppercase tracking-wider">{{ Session::get('time_msg') ?? 'Hello' }}</span>
                    <span class="text-sm font-bold text-on-surface leading-tight">{{ Session::get('cust_name') }}</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-[#ffebe4] shadow-sm overflow-hidden border-2 border-[#b34020]/30 group-hover:border-[#b34020] transition-colors p-0.5 flex items-center justify-center">
                    <img alt="Profile" class="w-full h-full object-cover rounded-full" src="{{ $imgPro }}">
                </div>
                <span class="material-symbols-outlined text-outline-variant group-hover:text-on-surface transition-colors hidden md:block">expand_more</span>
            </div>

            <!-- Profile Dropdown -->
            <div id="profile-dropdown" class="hidden absolute top-[60px] right-0 w-[280px] bg-surface/95 backdrop-blur-xl shadow-level-3 rounded-2xl border border-surface-container-high overflow-hidden z-50 transition-all duration-200 origin-top-right">
                <div class="p-5 flex items-center gap-4 bg-surface-container-lowest border-b border-surface-container-high">
                    <div class="w-12 h-12 rounded-full bg-[#ffebe4] overflow-hidden shadow-sm shrink-0 border-2 border-[#b34020]/30 p-0.5 flex items-center justify-center">
                        <img alt="Profile" class="w-full h-full object-cover rounded-full" src="{{ $imgPro }}">
                    </div>
                    <div>
                        <h5 class="font-bold text-on-surface mb-0.5">{{ Session::get('cust_name') }}</h5>
                        <p class="text-xs text-[#b34020]/80 font-mono">IP: {{ Session::get('login_ip') }}</p>
                    </div>
                </div>
                
                <div class="py-2">
                    <a href="{{asset('viewProfile')}}" class="flex items-center gap-3 px-5 py-3 hover:bg-[#ffebe4]/30 transition-colors group">
                        <div class="w-8 h-8 rounded-full bg-[#ffebe4] flex items-center justify-center text-[#b34020] group-hover:text-[#8a3118] group-hover:bg-[#f6d5c8] transition-colors">
                            <span class="material-symbols-outlined text-[18px]">person</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-[#4a2a22] group-hover:text-[#b34020] transition-colors">My Profile</p>
                            <p class="text-[11px] text-[#8a3118]/70">View personal details</p>
                        </div>
                    </a>
                    <a href="{{asset('editProfile')}}" class="flex items-center gap-3 px-5 py-3 hover:bg-[#ffebe4]/30 transition-colors group">
                        <div class="w-8 h-8 rounded-full bg-[#ffebe4] flex items-center justify-center text-[#b34020] group-hover:text-[#8a3118] group-hover:bg-[#f6d5c8] transition-colors">
                            <span class="material-symbols-outlined text-[18px]">manage_accounts</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-[#4a2a22] group-hover:text-[#b34020] transition-colors">Edit Profile</p>
                            <p class="text-[11px] text-[#8a3118]/70">Update your information</p>
                        </div>
                    </a>
                </div>
                
                <div class="p-3 bg-surface-container-lowest border-t border-surface-container-high mt-1">
                    <a href="logout-user" class="flex items-center justify-center gap-2 w-full py-2.5 bg-error/10 hover:bg-error/20 text-error rounded-xl font-bold transition-colors">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        Sign Out
                    </a>
                </div>
            </div>
        </div>
    </header>

<!-- Global Content Wrapper -->
<main class="flex-1 p-4 lg:p-container-margin-desktop pb-10 overflow-y-auto bg-surface-container-low dark:bg-inverse-surface">

<script type="text/javascript">
    // Mobile Sidebar Toggle
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        
        if (sidebar.classList.contains('-translate-x-full')) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }
    }

    // Dropdown toggles
    function toggleTopNav(id) {
        const el = document.getElementById(id);
        const allDropdowns = ['notifications-dropdown', 'profile-dropdown'];
        allDropdowns.forEach(d => {
            if (d !== id) document.getElementById(d).classList.add('hidden');
        });
        el.classList.toggle('hidden');
    }

    // Close dropdowns on outside click
    window.addEventListener('click', function(e) {
        if (!e.target.closest('#notifications-dropdown') && !e.target.closest('[onclick="toggleTopNav(\\\'notifications-dropdown\\\')"]')) {
            document.getElementById('notifications-dropdown')?.classList.add('hidden');
        }
        if (!e.target.closest('#profile-dropdown') && !e.target.closest('[onclick="toggleTopNav(\\\'profile-dropdown\\\')"]')) {
            document.getElementById('profile-dropdown')?.classList.add('hidden');
        }
    });

    // Logout Countdown Timer
    var count = false;
    $(document).ready(function() {
        var counter = $('#logout_time').val();
        countdown("countdown", counter, 0);
    });

    function countdown(elementName, minutes, seconds) {
        var element, endTime, hours, mins, msLeft, time;
        count = true;

        function twoDigits(n) {
            return (n <= 9 ? "0" + n : n);
        }

        function updateTimer() {
            msLeft = endTime - (+new Date);
            if (msLeft < 1000) {
                $.ajax({
                    type:'get',
                    url:"{{ asset('logout-user') }}",
                    success:function(response) {
                        location.reload();
                    }
                });
            } else {
                time = new Date(msLeft);
                hours = time.getUTCHours();
                mins = time.getUTCMinutes();
                if(element) {
                    element.innerHTML = (hours ? hours + ':' + twoDigits(mins) : mins) + ':' + twoDigits(time.getUTCSeconds());
                }
                setTimeout(updateTimer, time.getUTCMilliseconds() + 500);
            }
        }
        element = document.getElementById(elementName);
        if(element) {
            endTime = (+new Date) + 1000 * (60*parseInt(minutes) + parseInt(seconds)) + 500;
            updateTimer();
        }
    }
</script>