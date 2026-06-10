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
            <span class="text-on-surface font-medium">View Cards</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">View Cards</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">View all active and pending cards associated with your accounts.</p>
        
        @include('flash::message')
    </div>

    <!-- Cards List -->
    <div class="flex flex-col gap-md">
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <div class="overflow-x-auto border border-surface-container-high rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                        <tr>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account No</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Card Type</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Status</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Card No</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Message/Comment</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cards as $card)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface font-semibold">{{ $card->cust_act_number }}</td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $card->card_type }}</td>
                            <td class="p-4 border-b border-surface-container-high text-sm">
                                @if($card->status == 0)
                                    <span class="px-2 py-1 bg-surface-container-high text-on-surface-variant rounded-md text-xs font-semibold">Pending</span>
                                @elseif($card->status == 1)
                                    <span class="px-2 py-1 bg-primary-container text-on-primary-container rounded-md text-xs font-semibold">Approved</span>
                                @elseif($card->status == 2)
                                    <span class="px-2 py-1 bg-warning-container text-warning-on-container rounded-md text-xs font-semibold">Suspended</span>
                                @elseif($card->status == 3)
                                    <span class="px-2 py-1 bg-error-container text-error rounded-md text-xs font-semibold">Blocked</span>
                                @endif
                            </td>
                            <td class="p-4 border-b border-surface-container-high text-sm font-data-mono">{{ $card->card_number }}</td>
                            <td class="p-4 border-b border-surface-container-high text-sm text-on-surface-variant">{{ $card->message }}</td>
                            <td class="p-4 border-b border-surface-container-high text-sm">
                                <div class="flex gap-2">
                                    @if($card->status != 3)
                                        <a href="{{ asset('block-card/' . $card->id) }}" class="px-3 py-1.5 bg-error/10 text-error hover:bg-error hover:text-white rounded-lg text-xs font-semibold transition-colors border border-error/20" onclick="return confirm('Are you sure you want to block this card? This action cannot be easily reversed.');">Block</a>
                                    @endif

                                    @if($card->status != 2)
                                        <a href="{{ asset('suspend-card/' . $card->id) }}" class="px-3 py-1.5 bg-warning/10 text-warning hover:bg-warning hover:text-white rounded-lg text-xs font-semibold transition-colors border border-warning/20" onclick="return confirm('Are you sure you want to suspend this card?');">Suspend</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-on-surface-variant text-sm">
                                No cards found.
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