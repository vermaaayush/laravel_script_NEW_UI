@include('header')
<!-- Sidebar -->
@include('sidebar')
<!-- top navbar -->
@include('topNav')



<div class="max-w-4xl mx-auto w-full">
        <!-- Header -->
        <div class="mb-lg">
            <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Own Account Transfer</h2>
            <p class="text-body-lg font-body-lg text-on-surface-variant">Transfer funds between your <?= $confiG->bank_name ?? 'First Lake Bank' ?> accounts.</p>
            @include('flash::message')
        </div>

        <!-- Security Info Box (Top) -->
        <div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant/20 flex gap-md items-start shadow-sm mb-lg">
            <span class="material-symbols-outlined text-secondary shrink-0">verified_user</span>
            <div>
                <p class="text-body-md font-body-md font-semibold text-on-surface mb-xs">Secure Transaction</p>
                <p class="text-body-sm text-on-surface-variant">Your transfer is protected by 256-bit encryption. Internal transfers are usually processed instantly.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-lg">
            <!-- Transfer Form Area -->
            <div class="flex flex-col gap-lg">
                <form id="form-wizard1" method="POST" action="{{ asset('initiate-own-account-transfer') }}">
                    <input type="hidden" name="_token" id="_token" value="<?php echo csrf_token(); ?>" />
                    
                    <!-- Accounts Bento Box -->
                    <div class="bg-surface-container-lowest rounded-2xl shadow-level-1 p-lg border border-outline-variant/20 relative overflow-hidden mb-lg">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4 pointer-events-none"></div>
                        <div class="flex flex-col md:flex-row gap-lg relative z-10">
                            <!-- Transfer From -->
                            <div class="flex-1">
                                <label for="transfer_from" class="block text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-sm">Transfer From</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="material-symbols-outlined text-on-surface-variant">account_balance_wallet</span>
                                    </div>
                                    <select name="transfer_from" id="transfer_from" required onchange="getAccounts();" class="block w-full pl-10 pr-10 py-4 border border-outline-variant/50 bg-surface-container-low rounded-xl text-body-md font-body-md text-on-surface focus:bg-surface-container-lowest focus:border-primary appearance-none transition-all cursor-pointer">
                                        <option value="">--Select an Account--</option>
                                        @foreach($accounts as $account)
                                            <option value="{{ $account->account_no }}">{{ $account->account_no }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="material-symbols-outlined text-on-surface-variant">expand_more</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Swap Icon -->
                            <div class="flex items-center justify-center shrink-0 pt-6">
                                <div class="w-10 h-10 rounded-full bg-surface-container border border-outline-variant/30 flex items-center justify-center text-on-surface-variant shadow-sm">
                                    <span class="material-symbols-outlined transform md:rotate-0 rotate-90">swap_horiz</span>
                                </div>
                            </div>

                            <!-- Transfer To -->
                            <div class="flex-1">
                                <label for="transfer_to" class="block text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-sm">Transfer To</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="material-symbols-outlined text-secondary">savings</span>
                                    </div>
                                    <select name="transfer_to" id="transfer_to" required class="block w-full pl-10 pr-10 py-4 border border-outline-variant/50 bg-surface-container-low rounded-xl text-body-md font-body-md text-on-surface focus:bg-surface-container-lowest focus:border-primary appearance-none transition-all cursor-pointer">
                                        <option value="">--Select an Account--</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="material-symbols-outlined text-on-surface-variant">expand_more</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amount & Details Form -->
                    <div class="bg-surface-container-lowest rounded-2xl shadow-level-1 p-lg border border-outline-variant/20 mb-lg">
                        <div class="grid grid-cols-1 gap-lg">
                            <!-- Amount -->
                            <div>
                                <label for="amount" class="block text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-sm">Amount</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-headline-md font-headline-md text-on-surface-variant">$</span>
                                    </div>
                                    <input type="text" name="amount" id="amount" required class="block w-full pl-10 pr-4 py-4 border-2 border-transparent bg-surface-container-low rounded-xl text-display-lg font-display-lg text-on-surface placeholder:text-outline-variant focus:bg-surface-container-lowest focus:border-primary transition-all" placeholder="0.00" />
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-sm">Description (Optional)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 pt-3 pointer-events-none">
                                        <span class="material-symbols-outlined text-on-surface-variant">edit_note</span>
                                    </div>
                                    <input type="text" name="description" id="description" class="block w-full pl-10 pr-4 py-3 border border-transparent bg-surface-container-low rounded-xl text-body-md font-body-md text-on-surface placeholder:text-outline-variant focus:bg-surface-container-lowest focus:border-primary transition-all" placeholder="e.g., Savings Transfer" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" id="submit-first-step" class="bg-primary text-on-primary py-3 px-8 rounded-xl text-body-lg font-body-lg font-semibold hover:bg-primary/90 hover:shadow-level-2 transition-all flex items-center gap-sm">
                            <span>Continue</span>
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

<script>
    function openModal(id){
        $('.bankPopup'+id).modal('show');
    }
</script>

@include('footer')
<!-- // footer -->