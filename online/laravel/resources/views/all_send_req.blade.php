@php


    $user_id = session()->get('user_id');

$trans_data = DB::table('transactions')
    ->where('user_id', $user_id)
    ->where('subject', 'Fund Transfer')  // Add this where clause
    ->orderBy('created_at', 'desc')  // You can keep the ordering or remove it if you don't want it
    ->get();  // This will fetch all records for the given user_id and subject 'Fund Transfer'


    
    

@endphp

 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->


<!-- Page Content  -->
<div>
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-lg">
        <div>
            <h1 class="text-display-lg font-display-lg text-on-surface mb-xs">All Send Requests</h1>
            <p class="text-body-lg font-body-lg text-on-surface-variant">View all your cryptocurrency send requests.</p>
        </div>
    </div>

            <div class="bg-surface rounded-2xl soft-shadow border border-surface-container-high mb-lg overflow-hidden">
               
               
               <div class="p-lg">
                 

                   <div class="table-responsive">
                         <table class="w-full text-left border-collapse">
                <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"ead class="bg-surface-container-low text-on-surface-variant font-semibold" class="bg-surface-container-low text-on-surface-variant font-semibold">
                    <tr>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Date & Time</th>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Transaction ID</th>

                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Amount</th>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Address</th>
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trans_data as $transaction)
                        <tr>
                             <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                <span class=" d-block font-weight-medium">{{ \Carbon\Carbon::parse($transaction->created_at)->format('H:i:s') }}</span>
                                <span class="text-outline text-sm">{{ \Carbon\Carbon::parse($transaction->created_at)->format('Y-m-d') }}</span>
                            </td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                <span class=" d-block font-weight-medium">{{ $transaction->tr_id }}</span>
                            </td>

                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                <span class=" d-block font-weight-medium">${{ number_format($transaction->amount) }}</span>
                            </td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                <span class=" d-block font-weight-medium">{{ $transaction->sent_from }}</span>
                            </td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-center">
                                @if ($transaction->status == 'Debit')
                                    <span class="bg-error-container text-on-error-container px-2 py-1 rounded-full text-xs font-semibold">Debit</span>
                                @elseif ($transaction->status == 'Pending')
                                    <span class="bg-[#FEF7E0] text-[#B06000] px-2 py-1 rounded-full text-xs font-semibold">Pending</span>
                                @elseif ($transaction->status == 'Credit')
                                    <span class="bg-[#E6F4EA] text-[#137333] px-2 py-1 rounded-full text-xs font-semibold">Credit</span>
                                @elseif ($transaction->status == 'Reject')
                                    <span class="bg-error-container text-on-error-container px-2 py-1 rounded-full text-xs font-semibold">Reject</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
                     </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->