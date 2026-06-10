 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->


<!-- Main Content Wrapper -->
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
            <a class="hover:text-primary transition-colors" href="#">My Account</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">User Profile</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Profile Overview</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">View your account details and manager information.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-lg">
        <!-- Left Column: User & Manager Info -->
        <div class="w-full lg:w-1/3 flex flex-col gap-lg">
            
            <!-- User Information -->
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 overflow-hidden flex flex-col h-full">
                <div class="p-6 border-b border-surface-container-high bg-surface-container-lowest">
                    <h4 class="text-title-lg font-semibold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">person</span>
                        User Information
                    </h4>
                </div>
                <div class="p-6 flex-grow flex flex-col items-center text-center">
                    <?php if(Session::get('cust_photo') == ""){
                        $imgPro = asset('exasset/user.png');
                    }else{
                        $imgPro = "https://".Session::get('bank_url')."/admin/uploads/".Session::get('cust_photo');
                    }
                    ?>
                    <div class="mb-6 relative">
                        <img src="<?= $imgPro ?>" class="w-32 h-32 rounded-full object-cover shadow-sm border-4 border-surface-container-low" alt="user">
                    </div> 
                    <div class="w-full">
                        <h4 class="text-title-lg font-bold text-on-surface mb-1">{{$cust_name}}</h4>
                        <div class="flex items-center justify-center gap-2 text-on-surface-variant mb-1">
                            <span class="material-symbols-outlined text-[18px]">mail</span>
                            <span class="text-body-md">{{$email}}</span>
                        </div>
                        <div class="flex items-center justify-center gap-2 text-on-surface-variant mb-1">
                            <span class="material-symbols-outlined text-[18px]">call</span>
                            <span class="text-body-md">{{$cust_phone_country_code}}{{$cust_phone}}</span>
                        </div>
                        <div class="flex items-start justify-center gap-2 text-on-surface-variant mt-3 p-3 bg-surface-container-low rounded-lg text-left">
                            <span class="material-symbols-outlined text-[18px] mt-0.5 text-primary">location_on</span>
                            <span class="text-body-md flex-1">{{$address}}, {{$country}}, {{$postcode}}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Manager Information -->
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 overflow-hidden flex flex-col h-full">
                <div class="p-6 border-b border-surface-container-high bg-surface-container-lowest">
                    <h4 class="text-title-lg font-semibold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">support_agent</span>
                        Account Manager
                    </h4>
                </div>
                <div class="p-6 flex-grow flex flex-col items-center text-center">
                    <div class="mb-4">
                        <img src="<?= $manager?$manager[0]->photo:'' ?>" class="w-24 h-24 rounded-full object-cover shadow-sm border-4 border-surface-container-low" alt="manager">
                    </div> 
                    <div class="w-full">
                        <h4 class="text-title-md font-bold text-on-surface mb-1"><?= $manager?$manager[0]->name:'' ?></h4>
                        <div class="flex items-center justify-center gap-2 text-on-surface-variant mb-1">
                            <span class="material-symbols-outlined text-[16px]">mail</span>
                            <span class="text-body-sm"><?= $manager?$manager[0]->email :''?></span>
                        </div>
                        <div class="flex items-center justify-center gap-2 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px]">call</span>
                            <span class="text-body-sm"><?= $manager?$manager[0]->countrycode:''?><?= $manager?$manager[0]->phone:'' ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Other Information -->
        <div class="w-full lg:w-2/3">
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 overflow-hidden h-full">
                <div class="p-6 border-b border-surface-container-high bg-surface-container-lowest">
                    <h4 class="text-title-lg font-semibold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">badge</span>
                        Account Details
                    </h4>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        <!-- Detail Item -->
                        <div class="p-4 bg-surface-container-lowest rounded-xl border border-surface-container-low">
                            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Date of Birth</p>
                            <p class="text-body-lg font-medium text-on-surface">{{$dob}}</p>
                        </div>
                        
                        <div class="p-4 bg-surface-container-lowest rounded-xl border border-surface-container-low">
                            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Mother's Maiden Name</p>
                            <p class="text-body-lg font-medium text-on-surface">*********</p>
                        </div>
                        
                        <div class="p-4 bg-surface-container-lowest rounded-xl border border-surface-container-low">
                            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">User ID</p>
                            <p class="text-body-lg font-medium text-on-surface font-mono">{{$user_id}}</p>
                        </div>
                        
                        <div class="p-4 bg-surface-container-lowest rounded-xl border border-surface-container-low">
                            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Customer ID</p>
                            <p class="text-body-lg font-medium text-on-surface font-mono">{{$customer_id}}</p>
                        </div>

                        <div class="p-4 bg-surface-container-lowest rounded-xl border border-surface-container-low md:col-span-2">
                            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Security Question 1</p>
                            <p class="text-body-lg font-medium text-on-surface">{{$q1}}</p>
                        </div>

                        <div class="p-4 bg-surface-container-lowest rounded-xl border border-surface-container-low md:col-span-2">
                            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Security Question 2</p>
                            <p class="text-body-lg font-medium text-on-surface">{{$q2}}</p>
                        </div>

                        <div class="p-4 bg-primary/10 rounded-xl border border-primary/20 md:col-span-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined">payments</span>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-0.5">Maximum Withdrawal Amount</p>
                                    <p class="text-title-lg font-bold text-on-surface">${{ number_format($max_amount, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->