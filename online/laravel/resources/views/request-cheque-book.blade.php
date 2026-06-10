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
            <a class="hover:text-primary transition-colors" href="#">Cheques</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">Request Cheque Book</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Request Cheque Book</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Request a new cheque book for your account. It will be delivered to your address within a few business days.</p>
        
        @include('flash::message')
    </div>

    <!-- Form -->
    <div class="flex flex-col gap-md">
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <form method="POST" action="{{ asset('insert-cheque-book-request') }}" class="flex flex-col gap-lg">
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <!-- Account No -->
                    <div class="flex flex-col gap-xs">
                        <label for="cust_act_number" class="font-headline-sm text-body-md text-on-surface">Account No.</label>
                        <div class="relative">
                            <select name="cust_act_number" id="cust_act_number" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                <option value="">--Select an Account--</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->account_no }}">{{ $account->account_no }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- No of leaves -->
                    <div class="flex flex-col gap-xs">
                        <label for="leaves" class="font-headline-sm text-body-md text-on-surface">No. Of Leaves</label>
                        <input type="number" name="leaves" id="leaves" required value="" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="e.g. 20, 50" />
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="flex flex-col gap-xs">
                    <label for="address" class="font-headline-sm text-body-md text-on-surface">Delivery Address</label>
                    <input type="text" name="address" id="address" required value="" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="Your full delivery address" />
                </div>

                <!-- Message -->
                <div class="flex flex-col gap-xs">
                    <label for="message" class="font-headline-sm text-body-md text-on-surface">Message (Optional)</label>
                    <textarea name="message" id="message" rows="4" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all resize-none" placeholder="Any additional notes..."></textarea>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-md pt-md border-t border-surface-container">
                    <button type="submit" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                        Submit Request
                        <span class="material-symbols-outlined text-[18px]">send</span>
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