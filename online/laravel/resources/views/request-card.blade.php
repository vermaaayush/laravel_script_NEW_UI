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
            <span class="text-on-surface font-medium">Request Card</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Request Card</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Request a new debit or credit card for your account. A processing fee of N1,000.00 + VAT N50 applies.</p>
        
        @include('flash::message')
    </div>

    <!-- Form -->
    <div class="flex flex-col gap-md">
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <form method="POST" action="{{ asset('insert-card-request') }}" class="flex flex-col gap-lg">
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

                <!-- Account Selection Table -->
                <div class="flex flex-col gap-sm">
                    <label class="font-headline-sm text-body-md text-on-surface">Select an account</label>
                    <div class="overflow-x-auto border border-surface-container-high rounded-xl">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                <tr>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account No. / Nick Name</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Type</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Branch</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($accounts as $key => $account)
                                <tr class="hover:bg-surface-container-lowest transition-colors">
                                    <td class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="cust_act_number" id="account{{$key}}" class="w-4 h-4 text-primary focus:ring-primary border-outline-variant rounded-full cursor-pointer" @if($key == 0) checked @endif value="{{ $account->account_no }}">
                                            <label for="account{{$key}}" class="font-semibold text-on-surface cursor-pointer">{{ $account->account_no }}</label>
                                        </div>
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $account->account_type }}</td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $account->branch_name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <!-- Card Type -->
                    <div class="flex flex-col gap-xs">
                        <label for="card_type" class="font-headline-sm text-body-md text-on-surface">Card Type</label>
                        <div class="relative">
                            <select name="card_type" id="card_type" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                <option value="">Select Card Type</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="Credit Card">Credit Card</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- Card Service Type -->
                    <div class="flex flex-col gap-xs">
                        <label for="card_service_type" class="font-headline-sm text-body-md text-on-surface">Card Service Type</label>
                        <div class="relative">
                            <select name="card_service_type" id="card_service_type" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                <option value="">Select Service Type</option>
                                <option value="American Express">American Express</option>
                                <option value="Discover">Discover</option>
                                <option value="MasterCard">MasterCard</option>
                                <option value="Visa">Visa</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                        </div>
                    </div>
                </div>

                <!-- Brief Comment -->
                <div class="flex flex-col gap-xs">
                    <label for="message" class="font-headline-sm text-body-md text-on-surface">Brief Comment</label>
                    <input type="text" name="message" id="message" value="" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="Any special instructions..." />
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-md border-t border-surface-container mt-sm">
                    <div class="text-error bg-error-container/30 px-3 py-2 rounded-lg text-sm font-semibold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">info</span>
                        Fee: N1,000.00 + VAT N50
                    </div>
                    <button type="submit" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                        Submit Request
                        <span class="material-symbols-outlined text-[18px]">credit_card</span>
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