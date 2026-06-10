<!-- Header -->
@include('header')
<!-- Sidebar -->
@include('sidebar')
<!-- top navbar -->
@include('topNav')

<!-- Main Content Wrapper -->
<div class=" max-w-7xl mx-auto w-full\>
    <div class="max-w-7xl mx-auto w-full">
        <div class="mb-lg flex flex-col md:flex-row justify-between items-start md:items-end gap-md">
            <div>
                <nav class="flex text-sm text-on-surface-variant mb-2">
                    <a class="hover:text-primary transition-colors" href="{{ asset('accounts-summary') }}">My Accounts</a>
                    <span class="mx-2">/</span>
                    <span class="text-on-surface">{{ $account[0]->account_title }}</span>
                </nav>
                <h1 class="text-display-lg font-display-lg text-on-surface flex items-center gap-sm">
                    {{ $account[0]->account_title }}
                    <span class="text-body-md font-body-md font-normal px-2 py-1 bg-surface-container rounded text-on-surface-variant">...{{ substr($account[0]->account_no, -4) }}</span>
                </h1>
            </div>
            <div class="flex gap-md">
                <a href="{{ asset('account-statement') }}" class="px-4 py-2 border-1.5 border-primary text-primary rounded-lg text-body-md font-body-md font-semibold hover:bg-surface-container transition-colors flex items-center gap-xs">
                    <span class="material-symbols-outlined text-[20px]">download</span> Statement
                </a>
                <a href="{{ asset('own-account-transfer') }}" class="px-4 py-2 bg-primary text-white rounded-lg text-body-md font-body-md font-semibold shadow-level-1 hover:shadow-level-2 transition-all flex items-center gap-xs">
                    <span class="material-symbols-outlined text-[20px]">swap_horiz</span> Transfer
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-lg">
            <div class="xl:col-span-8 flex flex-col gap-lg">
                <div class="bg-gradient-to-br from-[#b34020] to-[#8a3118] rounded-2xl p-xl text-white shadow-level-1 relative overflow-hidden border border-[#8a3118]/30">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-secondary-fixed/10 rounded-full blur-2xl translate-y-1/3 -translate-x-1/4"></div>
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-lg">
                        <div>
                            <p class="text-[#ffebe4]/90 text-body-lg font-body-lg mb-1">Available Balance</p>
                            <h2 class="text-display-lg font-display-lg font-bold flex items-baseline gap-xs">
                                <span class="text-headline-md font-headline-md opacity-80 font-normal">{{ $account[0]->account_currency }}</span>
                                <?php echo number_format($account[0]->available_balance, 2); ?>
                            </h2>
                            <p class="text-[#ffebe4]/90 text-body-md font-body-md mt-4 flex items-center gap-xs">
                                <!-- Dummy metric for UI visual parity -->
                                <span class="material-symbols-outlined text-[16px] text-[#10b981]">trending_up</span>
                                <span class="text-[#10b981]">+1.2%</span> vs last month
                            </p>
                        </div>
                        <div class="flex flex-row gap-xl">
                            <div>
                                <p class="text-[#ffebe4]/70 text-label-caps font-label-caps mb-1 font-semibold">Ledger Balance</p>
                                <p class="text-headline-md font-headline-md font-medium text-white/90">{{ $account[0]->account_currency }} <?php echo number_format($account[0]->ledge_balance ?? $account[0]->available_balance, 2); ?></p>
                            </div>
                            <div>
                                <p class="text-[#ffebe4]/70 text-label-caps font-label-caps mb-1 font-semibold">Holds</p>
                                <p class="text-headline-md font-headline-md font-medium text-white/90">{{ $account[0]->account_currency }} 0.00</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl shadow-level-1 flex flex-col overflow-hidden">
                    <div class="p-lg border-b border-outline-variant/50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-md">
                        <h3 class="text-headline-md font-headline-md text-on-surface">Recent Transactions</h3>
                        <div class="flex items-center gap-sm w-full sm:w-auto">
                            <div class="relative flex-1 sm:w-64">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
                                <input class="w-full bg-[#F1F5F9] border-transparent focus:border-primary rounded-lg py-2 pl-10 pr-4 text-body-md font-body-md text-on-surface text-sm" placeholder="Search..." type="text"/>
                            </div>
                            <button class="w-10 h-10 rounded-lg border border-outline-variant text-on-surface-variant flex items-center justify-center hover:bg-surface-container transition-colors">
                                <span class="material-symbols-outlined">filter_list</span>
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface border-b border-outline-variant/50">
                                    <th class="py-3 px-lg text-label-caps font-label-caps text-on-surface-variant font-medium">Date &amp; Time</th>
                                    <th class="py-3 px-lg text-label-caps font-label-caps text-on-surface-variant font-medium">Description</th>
                                    <th class="py-3 px-lg text-label-caps font-label-caps text-on-surface-variant font-medium">Ref/Transaction ID</th>
                                    <th class="py-3 px-lg text-label-caps font-label-caps text-on-surface-variant font-medium text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/50 text-body-md font-body-md">
                                @forelse($transactions as $row)
                                <tr class="hover:bg-surface-container-low transition-colors group cursor-pointer">
                                    <td class="py-4 px-lg text-on-surface-variant whitespace-nowrap">
                                        <?=date("d M Y, h:i A", strtotime($row->datetime));?>
                                    </td>
                                    <td class="py-4 px-lg">
                                        <div class="flex items-center gap-md">
                                            <div class="w-10 h-10 rounded-full {{ $row->type == 'debited' || $row->type == 'charges' ? 'bg-error-container/30 text-error' : 'bg-secondary-container/30 text-secondary' }} flex items-center justify-center">
                                                <span class="material-symbols-outlined">{{ $row->type == 'debited' || $row->type == 'charges' ? 'arrow_upward' : 'arrow_downward' }}</span>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="font-medium text-on-surface">{{ $row->reason ?? 'Transaction' }}</span>
                                                <span class="text-[12px] text-on-surface-variant uppercase">{{ $row->type }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-lg text-on-surface-variant">{{ $row->tran_id }}</td>
                                    <td class="py-4 px-lg text-right text-data-mono font-data-mono font-medium {{ $row->type == 'debited' || $row->type == 'charges' ? 'text-on-surface group-hover:text-error' : 'text-secondary' }} transition-colors">
                                        @if($row->type == 'debited' || $row->type == 'charges')
                                            - {{ $account[0]->account_currency }} <?php echo number_format($row->amount, 2); ?>
                                        @else
                                            + {{ $account[0]->account_currency }} <?php echo number_format($row->amount, 2); ?>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-8 px-lg text-center text-on-surface-variant">No recent transactions.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if(count($transactions) >= 10)
                    <div class="p-md text-center border-t border-outline-variant/50 bg-surface/50">
                        <a href="{{ asset('account-statement') }}" class="text-primary font-semibold text-body-md font-body-md hover:underline decoration-2 underline-offset-4 transition-all">View Full Statement</a>
                    </div>
                    @endif
                </div>
            </div>

            <div class="xl:col-span-4 flex flex-col gap-lg">
                <div class="bg-surface-container-lowest rounded-2xl shadow-level-1 p-lg">
                    <h3 class="text-headline-sm font-headline-sm text-on-surface mb-md">Quick Actions</h3>
                    <div class="grid grid-cols-2 gap-sm">
                        <a href="{{ asset('transfer-to-other-bank') }}" class="flex flex-col items-center justify-center p-md rounded-xl bg-surface hover:bg-surface-container-high border border-transparent hover:border-outline-variant/50 transition-all group">
                            <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-sm group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">swap_horiz</span>
                            </div>
                            <span class="text-body-md font-body-md font-medium text-on-surface text-center">Transfer Money</span>
                        </a>
                        <a href="{{ asset('account-statement') }}" class="flex flex-col items-center justify-center p-md rounded-xl bg-surface hover:bg-surface-container-high border border-transparent hover:border-outline-variant/50 transition-all group">
                            <div class="w-12 h-12 rounded-full bg-[#E8EAF6] text-[#3F51B5] flex items-center justify-center mb-sm group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">receipt_long</span>
                            </div>
                            <span class="text-body-md font-body-md font-medium text-on-surface text-center">Statements</span>
                        </a>
                        <a href="{{ asset('request-loan') }}" class="flex flex-col items-center justify-center p-md rounded-xl bg-surface hover:bg-surface-container-high border border-transparent hover:border-outline-variant/50 transition-all group">
                            <div class="w-12 h-12 rounded-full bg-secondary-container/50 text-secondary flex items-center justify-center mb-sm group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">account_balance</span>
                            </div>
                            <span class="text-body-md font-body-md font-medium text-on-surface text-center">Apply Loan</span>
                        </a>
                        <a href="{{ asset('manage-beneficiaries') ?? '#' }}" class="flex flex-col items-center justify-center p-md rounded-xl bg-surface hover:bg-surface-container-high border border-transparent hover:border-outline-variant/50 transition-all group">
                            <div class="w-12 h-12 rounded-full bg-[#FFF3E0] text-[#E65100] flex items-center justify-center mb-sm group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">person_add</span>
                            </div>
                            <span class="text-body-md font-body-md font-medium text-on-surface text-center">Beneficiaries</span>
                        </a>
                    </div>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl shadow-level-1 p-lg">
                    <h3 class="text-headline-sm font-headline-sm text-on-surface mb-md">Account Details</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-2 border-b border-outline-variant/30">
                            <span class="text-on-surface-variant text-body-md font-body-md">Account Name</span>
                            <span class="text-on-surface font-medium text-body-md font-body-md">{{ $account[0]->account_title }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-outline-variant/30">
                            <span class="text-on-surface-variant text-body-md font-body-md">Account Number</span>
                            <div class="flex items-center gap-xs">
                                <span class="text-on-surface font-medium text-data-mono font-data-mono">{{ $account[0]->account_no }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-outline-variant/30">
                            <span class="text-on-surface-variant text-body-md font-body-md">Currency</span>
                            <span class="text-on-surface font-medium text-body-md font-body-md">{{ $account[0]->account_currency }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-on-surface-variant text-body-md font-body-md">Status</span>
                            @if($account[0]->access == 1)
                                <span class="text-secondary font-medium text-body-md font-body-md">Active</span>
                            @elseif($account[0]->access == 3)
                                <span class="text-error font-medium text-body-md font-body-md">Suspended</span>
                            @elseif($account[0]->access == 2)
                                <span class="text-error font-medium text-body-md font-body-md">Blocked</span>
                            @elseif($account[0]->access == 4)
                                <span class="text-[#E65100] font-medium text-body-md font-body-md">Temp Restricted</span>
                            @else
                                <span class="text-on-surface-variant font-medium text-body-md font-body-md">Unknown</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('footer')
