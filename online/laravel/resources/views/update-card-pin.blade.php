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
            <a class="hover:text-primary transition-colors" href="#">Cards</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">Update Card PIN</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Update Card PIN</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Securely update the PIN for your debit or credit cards.</p>
        
        @include('flash::message')
    </div>

    <!-- Form -->
    <div class="flex flex-col gap-md">
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <form id="form-wizard1" method="POST" action="{{ asset('update-card-pin-db') }}" class="flex flex-col gap-lg">
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <!-- Account Selection -->
                    <div class="flex flex-col gap-xs">
                        <label for="account" class="font-headline-sm text-body-md text-on-surface">Select Account No.</label>
                        <div class="relative">
                            <select name="account" id="account" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                <option value="">--Select an Account--</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->account_no }}">{{ $account->account_no }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- Card Selection -->
                    <div class="flex flex-col gap-xs">
                        <label for="card" class="font-headline-sm text-body-md text-on-surface">Card No.</label>
                        <div class="relative">
                            <select name="card" id="card" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                <option value="">--Select an Account First--</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                    <!-- Old Pin -->
                    <div class="flex flex-col gap-xs">
                        <label for="old_pin" class="font-headline-sm text-body-md text-on-surface">Old PIN</label>
                        <input type="password" name="old_pin" id="old_pin" required value="" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="****" />
                    </div>

                    <!-- New Pin -->
                    <div class="flex flex-col gap-xs">
                        <label for="new_pin" class="font-headline-sm text-body-md text-on-surface">New PIN</label>
                        <input type="password" name="new_pin" id="new_pin" required value="" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="****" />
                    </div>

                    <!-- Confirm New Pin -->
                    <div class="flex flex-col gap-xs">
                        <label for="confirm_new_pin" class="font-headline-sm text-body-md text-on-surface">Confirm New PIN</label>
                        <input type="password" name="confirm_new_pin" id="confirm_new_pin" required value="" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="****" />
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-md pt-md border-t border-surface-container mt-sm">
                    <button type="submit" name="next" value="Next" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                        Update PIN
                        <span class="material-symbols-outlined text-[18px]">lock_reset</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->