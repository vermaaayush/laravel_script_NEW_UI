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
<div class="max-w-4xl mx-auto w-full">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
            <a class="hover:text-primary transition-colors" href="#">Account Limits</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">Request Limits</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Request Account Limits</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">For security reasons, there are initial limits on the amount of money you can send, receive, and withdraw from your account. You can request to lift these limits here.</p>
    </div>

    <!-- Form Container -->
    <div class="bg-surface rounded-xl shadow-level-1 p-lg border border-outline-variant/20">
        <form class="needs-validation flex flex-col gap-lg" novalidate="" role="form" method="POST" action="{{ asset('insert-limit-request') }}">
            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <!-- Account Select -->
                <div class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-body-md text-on-surface">Account</label>
                    <div class="relative">
                        <select name="account_no" id="account_no" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                            <option value="">Select Account</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->account_no }}">{{ $account->account_no }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>

                <!-- Limit Type -->
                <div class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-body-md text-on-surface">Type</label>
                    <div class="relative">
                        <select name="type" id="type" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                            <option value="Transfer">Transfer</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>

                <!-- Limit Amount -->
                <div class="flex flex-col gap-xs md:col-span-2">
                    <label class="font-headline-sm text-body-md text-on-surface">Requested Limit Amount</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant font-medium">$</span>
                        <input type="text" name="limit_amount" id="limit_amount" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-8 pr-4 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all decimal-num" placeholder="0.00" value="" />
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end pt-md mt-md border-t border-surface-container">
                <button type="submit" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                    Submit Request
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </div>
        </form>
    </div>
</div>
<!-- // Page Content -->

<!-- footer -->
@include('footer')
<!-- // footer -->