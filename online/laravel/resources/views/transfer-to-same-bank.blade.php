<!-- Header -->
@include('header')
<!-- Sidebar -->
@include('sidebar')
<!-- top navbar -->
@include('topNav')



<!-- Main Content Wrapper -->
<div class="max-w-4xl mx-auto w-full">
        <!-- Header -->
        <div class="mb-lg">
            <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
                <a class="hover:text-primary transition-colors" href="#">Transfer</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-surface font-medium">To <?= $confiG->bank_name ?? 'First Lake Bank' ?></span>
            </div>
            <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Transfer to <?= $confiG->bank_name ?? 'First Lake Bank' ?></h2>
            <p class="text-body-lg font-body-lg text-on-surface-variant">Transfer to other customers of <?= $confiG->bank_name ?? 'First Lake Bank' ?>. <br/><small>* A transfer fee may apply if you use External Transfers.</small></p>
            
            @if ($errors->any())
                <div class="mt-4 p-4 mb-4 text-sm text-error bg-error-container rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @include('flash::message')
        </div>

        <!-- Security Info Box (Top) -->
        <div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant/20 flex gap-md items-start shadow-sm mb-lg">
            <span class="material-symbols-outlined text-secondary shrink-0">lightbulb</span>
            <div>
                <p class="text-body-md font-body-md font-semibold text-on-surface mb-xs">Security Tip</p>
                <p class="text-body-sm text-on-surface-variant">Always verify the recipient's details before confirming a transfer. <?= $confiG->bank_name ?? 'First Lake Bank' ?> will never ask for your PIN or OTP over phone calls.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-lg">
            <!-- Form -->
            <div class="flex flex-col gap-md">
                <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
                    
                    <form id="form-wizard1" method="POST" action="{{ asset('initiate-same-bank-transfer') }}" class="flex flex-col gap-lg">
                        <input type="hidden" name="_token" id="_token" value="<?php echo csrf_token(); ?>" />

                        <!-- From Account -->
                        <div class="flex flex-col gap-xs">
                            <label for="transfer_from" class="font-headline-sm text-body-md text-on-surface">Select Account</label>
                            <div class="relative">
                                <select name="transfer_from" id="transfer_from" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                    <option value="">--Select an Account--</option>
                                    @foreach($accounts as $account)
                                        <option value="{{ $account->account_no }}">{{ $account->account_no }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                            </div>
                        </div>

                        <!-- Beneficiary -->
                        <div class="flex flex-col gap-xs">
                            <label for="beneficiary_account" class="font-headline-sm text-body-md text-on-surface">Select Beneficiary</label>
                            <div class="relative">
                                <select name="beneficiary_account" id="beneficiary_account" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                    <option value="">--Select Beneficiary--</option>
                                    @foreach($Ba_beneficiary as $Ba_bene)
                                        <option value="{{ $Ba_bene->beneficiary_account}}">
                                            <?php 
                                                if($Ba_bene->account){
                                                    echo $Ba_bene->account->account_title. '-' .$Ba_bene->beneficiary_account;
                                                }
                                            ?>
                                        </option>
                                    @endforeach
                                </select>  
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                            </div>
                        </div>

                        <!-- Amount -->
                        <div class="flex flex-col gap-xs">
                            <label for="amount" class="font-headline-sm text-body-md text-on-surface">Amount</label>
                            <div class="relative flex items-center">
                                <div class="absolute left-0 h-full flex items-center pl-md pr-sm border-r border-outline-variant/30 bg-surface-container text-on-surface-variant font-headline-sm rounded-l-lg pointer-events-none">
                                    $
                                </div>
                                <input type="text" name="amount" id="amount" required value="" class="w-full bg-surface-container-low border border-transparent rounded-lg py-4 pl-16 pr-4 font-data-mono text-[24px] text-on-surface focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="0.00" />
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="flex flex-col gap-xs">
                            <label for="description" class="font-headline-sm text-body-md text-on-surface">Description (Optional)</label>
                            <input type="text" name="description" id="description" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="e.g. Monthly rent, Gift..." value="" />
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end gap-md pt-md border-t border-surface-container">
                            <button type="submit" id="submit-first-step-sb" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                                Continue
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</div>

<script>
    function openModal(id){
        $('.bankPopup'+id).modal('show');
    }
</script>

@include('footer')
