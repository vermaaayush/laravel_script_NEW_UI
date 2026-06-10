 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')>
 <!-- // top navbar -->


<!-- Main Content Wrapper -->
<div class="max-w-4xl mx-auto w-full">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
            <a class="hover:text-primary transition-colors" href="#">User Withdrawals</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">View All Withdrawals</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Withdrawal History</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Review all your previous and pending withdrawal requests.</p>
        
        @include('flash::message')
        @if ($errors->any())
            <div class="bg-error-container text-on-error-container p-4 rounded-lg mt-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Table Container -->
    <div class="bg-surface rounded-xl shadow-level-1 p-lg border border-outline-variant/20">
        <div class="overflow-x-auto border border-surface-container-high rounded-xl">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                    <tr>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Number</th>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap text-right" scope="col">Amount</th>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap text-center" scope="col">Withdraw Method</th>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap text-center" scope="col">Status</th>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap text-right" scope="col">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($withdraws) > 0)
                        @foreach($withdraws as $single)
                            <?php $account = DB::table('ba_user_accounts')->where('id',$single->account)->first() ?>
                            <tr class="hover:bg-surface-container-lowest transition-colors">
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface font-medium">{{ $account->account_no }}</td>
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface font-semibold text-right">{{ number_format($single->amount,2) }}</td>
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="font-medium">{{ $single->withtype }}</span>
                                        <span class="text-xs text-on-surface-variant">{{ $single->withid }}</span>
                                    </div>
                                </td>
                                <td class="p-4 border-b border-surface-container-high text-sm text-center">
                                    @if($single->approved == 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif($single->approved == 1)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Awaiting Confirmation</span>
                                    @elseif($single->approved == 2)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Approved</span>
                                    @elseif($single->approved == 3)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Rejected</span>
                                    @endif
                                </td>
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface-variant text-right">{{ date('d M, Y',strtotime($single->date_of_with)) }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="p-8 text-center text-on-surface-variant text-sm">
                                No withdrawal history found.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table> 
        </div>
    </div>
</div>
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->