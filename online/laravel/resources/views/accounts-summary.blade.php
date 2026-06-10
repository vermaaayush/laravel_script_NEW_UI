<!-- Header -->
@include('header')
<!-- Sidebar -->
@include('sidebar')
<!-- top navbar -->
@include('topNav')

<!-- Main Content Wrapper -->
<div class=" max-w-7xl mx-auto w-full\>
    <div class="max-w-7xl mx-auto w-full">
        <!-- Header -->
        <div class="mb-lg flex flex-col gap-xs">
            <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Account Summary</h2>
            <p class="text-body-lg font-body-lg text-on-surface-variant">Overview of your bank accounts and balances.</p>
        </div>

        <?php if(isset($_user) && $_user->status_message != NULL && !empty($_user->status_message)){ ?>
            <div class="mb-lg p-md bg-error-container text-error rounded-xl font-body-md border border-error/20 flex items-start gap-sm shadow-sm">
                <span class="material-symbols-outlined shrink-0">warning</span>
                <span><?= $_user->status_message ?></span>
            </div>
        <?php } ?>

        <!-- Accounts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
            @foreach($accounts as $row)
            <div class="bg-surface rounded-2xl shadow-level-1 p-lg border border-outline-variant/30 flex flex-col justify-between hover:shadow-level-2 transition-all duration-300 group relative overflow-hidden">
                <!-- Decorative background -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full blur-2xl -translate-y-1/2 translate-x-1/4 pointer-events-none transition-transform duration-500 group-hover:scale-150"></div>
                
                <div class="flex justify-between items-start mb-lg relative z-10">
                    <div class="flex items-center gap-md">
                        <div class="w-12 h-12 rounded-full bg-primary-container text-primary flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined">account_balance_wallet</span>
                        </div>
                        <div>
                            <h3 class="text-headline-sm font-headline-sm font-semibold text-on-surface">{{ $row->account_no }}</h3>
                            <p class="text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
                                <span class="material-symbols-outlined text-[14px]">store</span>
                                {{ $row->branch_name }}
                            </p>
                        </div>
                    </div>
                    <div>
                        @if($row->access == 1)
                            <span class="px-3 py-1 bg-secondary-container/30 text-secondary text-xs font-semibold rounded-full border border-secondary/20 flex items-center gap-1 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Active
                            </span>
                        @elseif($row->access == 3)
                            <span class="px-3 py-1 bg-error-container text-error text-xs font-semibold rounded-full border border-error/20 flex items-center gap-1 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-error"></span> Suspended
                            </span>
                        @elseif($row->access == 2)
                            <span class="px-3 py-1 bg-error-container text-error text-xs font-semibold rounded-full border border-error/20 flex items-center gap-1 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-error"></span> Blocked
                            </span>
                        @elseif($row->access == 4)
                            <span class="px-3 py-1 bg-[#FFF3E0] text-[#E65100] text-xs font-semibold rounded-full border border-[#E65100]/20 flex items-center gap-1 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#E65100]"></span> Restricted
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col gap-md mb-lg relative z-10 bg-surface-container-lowest rounded-xl p-md border border-outline-variant/20">
                    <div class="flex justify-between items-center border-b border-outline-variant/30 pb-md">
                        <span class="text-body-md font-body-md text-on-surface-variant">Available Balance</span>
                        <div class="text-right flex items-baseline gap-xs">
                            <span class="text-sm font-medium text-on-surface-variant">{{ $row->account_currency }}</span>
                            <span class="text-display-lg-mobile font-display-lg-mobile font-bold text-on-surface"><?php echo number_format($row->available_balance, 2); ?></span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-xs">
                        <span class="text-body-md font-body-md text-on-surface-variant">Ledger Balance</span>
                        <div class="text-right flex items-baseline gap-xs">
                            <span class="text-xs text-on-surface-variant">{{ $row->account_currency }}</span>
                            <span class="text-body-lg font-body-lg font-medium text-on-surface"><?php echo number_format($row->ledge_balance, 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end relative z-10">
                    <a href="{{ asset('account-quicklook/' . $row->id) }}" class="inline-flex items-center justify-center gap-xs text-on-primary bg-primary rounded-xl px-6 py-2.5 font-headline-sm font-semibold hover:opacity-90 hover:shadow-md transition-all">
                        <span>View Transactions</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
    </div>
</div>

@include('footer')
