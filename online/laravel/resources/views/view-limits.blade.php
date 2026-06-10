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
            <span class="text-on-surface font-medium">View Limits</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Limits On Your Account</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">For security reasons, there are initial limits on the amount of money you can send, receive, and withdraw. View your current limits below.</p>
    </div>

    <div class="flex flex-col gap-lg">
        <!-- Account Selection Table -->
        <div class="bg-surface rounded-xl shadow-level-1 p-lg border border-outline-variant/20 limit-accounts">
            <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold mb-md">Select an account</h4>
            <div class="overflow-x-auto border border-surface-container-high rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                        <tr>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account No. / Nickname</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Type</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Branch</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($accounts as $key => $account)
                        <tr class="hover:bg-surface-container-lowest transition-colors cursor-pointer" onclick="document.getElementById('account{{$key}}').click()">
                            <td class="p-4 border-b border-surface-container-high text-sm">
                                <label class="flex items-center gap-sm cursor-pointer mb-0">
                                    <input type="radio" class="custom-control-input accent-primary w-4 h-4" name="cust_act_number" id="account{{$key}}" value="{{ $account->account_no }}" @if($key == 0) checked @endif>
                                    <span class="text-on-surface font-semibold">{{ $account->account_no }}</span>
                                </label>
                            </td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface-variant">{{ $account->account_type }}</td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface-variant">{{ $account->branch_name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Limits Table -->
        <div class="bg-surface rounded-xl shadow-level-1 p-lg border border-outline-variant/20">
            <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold mb-md">Active Limits</h4>
            <div class="overflow-x-auto border border-surface-container-high rounded-xl mb-md">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                        <tr>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Type of Limit</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Limit Amount</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody id="limits-body">
                        @foreach($limits as $limit)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $limit->type }} Limit (Monthly)*</td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface font-medium">{{ $limit->account_currency . " " . number_format($limit->limit_amount, 2) }}</td>
                            <td class="p-4 border-b border-surface-container-high text-sm">
                                @if($limit->status == 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                @elseif($limit->status == 1)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Approved</span>
                                @elseif($limit->status == 2)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Rejected</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="text-sm text-on-surface-variant italic">* Your monthly receiving and withdraw limits are reset every month on the anniversary of when you opened your account.</p>
        </div>
    </div>
</div>
<!-- // Page Content -->

<!-- footer -->
@include('footer')
<!-- // footer -->