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
            <a class="hover:text-primary transition-colors" href="#">Loans</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">Loan Summary</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Loan Summary</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">View details and status of your loan applications.</p>
        
        @include('flash::message')
    </div>

    <!-- Loan List -->
    <div class="flex flex-col gap-md">
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <div class="overflow-x-auto border border-surface-container-high rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                        <tr>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Loan Account No</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Loan Amount</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Tenure</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">EMI</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $loan)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface font-semibold">{{ $loan->account_no }}</td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $loan->account_currency }} <?php echo number_format($loan->loan_amount, 2); ?></td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $loan->loan_tenure }} Months</td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"><?php echo number_format($loan->loan_emi, 2); ?></td>
                            <td class="p-4 border-b border-surface-container-high text-sm">
                                @if($loan->status == 0)
                                    <span class="px-2 py-1 bg-surface-container-high text-on-surface-variant rounded-md text-xs font-semibold">Pending</span>
                                @elseif($loan->status == 1)
                                    <span class="px-2 py-1 bg-primary-container text-on-primary-container rounded-md text-xs font-semibold">Approved</span>
                                @elseif($loan->status == 2)
                                    <span class="px-2 py-1 bg-error-container text-error rounded-md text-xs font-semibold">Rejected</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-on-surface-variant text-sm">
                                No loan applications found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- // Page Content -->
      


<!-- The Modal -->
<div class="modal" id="confirmPopup">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <h4 class="text-center">Processing is been done, and a customer representative will respond within the next 2 business days</h4>
      </div>
    </div>
  </div>
</div>


<!-- footer -->
@include('footer')
<!-- // footer -->