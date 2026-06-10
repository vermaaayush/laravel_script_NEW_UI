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
        <!-- Header -->
        <div class="mb-lg">
            <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
                <a class="hover:text-primary transition-colors" href="#">Transfer</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-surface font-medium">Resume Pending Transfer</span>
            </div>
            <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Resume Pending Transfer</h2>
        </div>
        
        <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
               <div class="p-lg">
                   <div class="table-responsive">
                        <table class="w-full text-left border-collapse">
                              <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                 <tr>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">From Account</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">To Account</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Transaction Type</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Amount</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 @foreach($transactions as $transaction)
                                 <tr>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap">{{ $transaction->act_number }}</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"><?= $transaction->other_transactions?$transaction->other_transactions[0]->act_number:'' ?></th>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                      @if($transaction->international == 1)
                                          International
                                       @else
                                          Local
                                       @endif
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $transaction->amount }}</td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                       @if($transaction->international == 1)
                                       <a href="{{ asset('resume-international-transfer/' . $transaction->tran_id) }}" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">Resume</a>
                                       @endif

                                       @if($transaction->international == 0)
                                       <a href="{{ asset('resume-local-transfer/' . $transaction->tran_id) }}" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">Resume</a>
                                       @endif
                                       <!-- <a href="#" class="bg-error hover:bg-error/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">Delete</a> -->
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