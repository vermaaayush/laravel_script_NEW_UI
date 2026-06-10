<!-- Header -->
@include('header')
<!-- Sidebar -->
@include('sidebar')
<!-- top navbar -->
@include('topNav')

<?php 
    $confiG = DB::table('configs')->where('id','1')->first();
    $popupsN = DB::table('ba_pop_pages')->orderby('id','asc')->get();
    $transfer_control = DB::table('ba_account_holders')->where('user_id', $user_id)->first();
    $transfer_status = DB::table('transfer_suspend_msg')->where('user_id', $user_id)->first();
    
?>

<!-- Main Content Wrapper -->
<div class="max-w-4xl mx-auto w-full">
        <!-- Header -->
        <div class="mb-lg">
            <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
                <a class="hover:text-primary transition-colors" href="#">Transfer</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-surface font-medium">To Other Bank</span>
            </div>
            <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Transfer To Other Bank</h2>
            <p class="text-body-lg font-body-lg text-on-surface-variant">Transfer funds from <?= $confiG->bank_name ?? 'First Lake Bank' ?> to other banks (External/Foreign Transfer). A transfer fee may apply.</p>
            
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
                    
                    <form id="form-wizard1" method="POST" action="{{ asset('initiate-other-bank-transfer') }}" class="flex flex-col gap-lg">
                        <input type="hidden" name="_token" id="_token" value="<?php echo csrf_token(); ?>" />

                        <!-- From Account & Debited From -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                            <div class="flex flex-col gap-xs">
                                <label for="transfer_from" class="font-headline-sm text-body-md text-on-surface">From Account</label>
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
                            
                            <div class="flex flex-col gap-xs">
                                <label for="debit_from" class="font-headline-sm text-body-md text-on-surface">Debited From Account</label>
                                <div class="relative">
                                    <select name="debit_from" id="debit_from" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                        <option value="">--Select an Account--</option>
                                        @foreach($accounts as $account)
                                            <option value="{{ $account->account_no }}">{{ $account->account_no }}</option>
                                        @endforeach
                                    </select>
                                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                                </div>
                            </div>
                        </div>

                        <!-- Beneficiary -->
                        <div class="flex flex-col gap-xs">
                            <label for="receiver_noniban" class="font-headline-sm text-body-md text-on-surface">Select Beneficiary</label>
                            
                            @if (!$Ba_benes->isEmpty())
                                <div class="relative">
                                    <select name="receiver_noniban" id="receiver_noniban" required class="select_tag w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                        <option value="" data-id="">--Select Beneficiary--</option>
                                        @foreach($Ba_benes as $Ba_bene)
                                            <option value="{{ $Ba_bene->beneficiary_account}}" data-id="{{ $Ba_bene->id}}">{{ $Ba_bene->beneficiary_name. '-' .$Ba_bene->beneficiary_account }}</option>
                                        @endforeach    
                                    </select>  
                                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                                </div>
                                <div class="flex justify-end mt-2">
                                    <a href="#" data-toggle="modal" data-target="#benificaryModalCenter" class="flex items-center gap-xs text-primary font-headline-sm text-[13px] hover:underline">
                                        <span class="material-symbols-outlined text-[16px]">add</span> Add More Beneficiary
                                    </a>
                                </div>
                            @else
                                <div class="bg-surface-container-low p-md rounded-lg flex justify-between items-center border border-outline-variant/30">
                                    <span class="text-body-md text-on-surface-variant">You Have No Beneficiary Added</span>
                                    <a href="#" data-toggle="modal" data-target="#benificaryModalCenter" class="flex items-center gap-xs px-4 py-2 bg-primary/10 text-primary rounded-lg font-headline-sm text-[13px] hover:bg-primary/20 transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">add</span> Add Beneficiary
                                    </a>
                                </div>
                            @endif
                        </div>

                        @if (!$Ba_benes->isEmpty())
                        <div id="amount_id" style="display:none" class="flex flex-col gap-lg">
                            <!-- Amount -->
                            <div class="flex flex-col gap-xs">
                                <label for="amount" class="font-headline-sm text-body-md text-on-surface">Amount</label>
                                <div class="relative flex items-center">
                                    <div class="absolute left-0 h-full flex items-center pl-md pr-sm border-r border-outline-variant/30 bg-surface-container text-on-surface-variant font-headline-sm rounded-l-lg pointer-events-none">
                                        $
                                    </div>
                                    <input type="text" name="amount" id="amount" value="{{ old('amount') }}" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-4 pl-16 pr-4 font-data-mono text-[24px] text-on-surface focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="0.00" />
                                    <input type="hidden" name="beneficiary" id="benefe"/>
                                </div>
                            </div>
                            
                            <!-- Remark -->
                            <div class="flex flex-col gap-xs">
                                <label for="remark" class="font-headline-sm text-body-md text-on-surface">Remark/ Purpose of transfer</label>
                                <textarea name="remark" id="remark" required class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all resize-none" placeholder="e.g. Monthly rent, Gift..." rows="2"></textarea>
                            </div>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex items-center justify-end gap-md pt-md border-t border-surface-container">
                            <button type="submit" name="next" value="Next" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                                Next Step
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <br>
    <br>
<!-- Beneficiary Modal -->
<div class="modal fade" id="benificaryModalCenter" tabindex="-1" role="dialog" aria-labelledby="benificaryModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-2xl overflow-hidden shadow-level-2 border-0">
      <div class="modal-header bg-surface text-on-surface border-b border-outline-variant/30 p-lg">
        <h5 class="modal-title font-headline-md font-bold text-primary" id="benificaryModalLongTitle">Add Beneficiary</h5>
        <button type="button" class="close text-on-surface opacity-80 hover:opacity-100" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="text-2xl material-symbols-outlined">close</span>
        </button>
      </div>
      <div class="modal-body p-lg bg-surface text-on-surface">
        <form method="POST" action="{{ asset('add-beneficary') }}" class="flex flex-col gap-lg">
          <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
             <div class="flex flex-col gap-xs md:col-span-2">
                 <label for="bank_type" class="font-headline-sm text-body-md text-on-surface">Select Bank type</label>
                 <select class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-3 px-4 font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none" onChange="fetch_data(this.value)" id="bank_type" name="bank_type" required>
                    <option value="" selected>Select Bank</option>
                    <option value="1"><?= $confiG->bank_name ?? 'First Lake Bank' ?></option>
                    <option value="0">Other bank (Foreign/External Transfer)</option>
                 </select>
             </div>

             <!-- Column 1 -->
             <div class="flex flex-col gap-md">
                 <div style="display:none;" id="beneficiary_name" class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-sm text-on-surface-variant">Beneficiary Name:</label>
                    <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_name" id="beneficiary_name1" required value="{{ old('beneficiary_name') }}" placeholder="Beneficiary name" />
                 </div>
                 <div style="display:none;" id="beneficiary_address" class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-sm text-on-surface-variant">Beneficiary Address:</label>
                    <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_address" id="beneficiary_address1" required value="{{ old('beneficiary_address') }}" placeholder="Beneficiary address" />
                 </div>
                 <div style="display:none;" id="beneficiary_sort_code" class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-sm text-on-surface-variant">Beneficiary Bank Routing / Sort code:</label>
                    <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_sort_code" value="{{ old('beneficiary_sort_code') }}" placeholder="Routing / Sort code" />
                 </div>
             </div>

             <!-- Column 2 -->
             <div class="flex flex-col gap-md">
                 <div style="display:none;" id="beneficiary_swift" class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-sm text-on-surface-variant">Beneficiary Swift Code / BIC:</label>
                    <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_swift" value="{{ old('beneficiary_swift') }}" placeholder="Swift Code / BIC" />
                 </div>
                 <div style="display:none;" id="beneficiary_iban" class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-sm text-on-surface-variant">IBAN (IBAN Beneficiary Only):</label>
                    <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_iban" value="{{ old('beneficiary_iban') }}" placeholder="IBAN" />
                 </div>
                 <div style="display:none;" id="beneficiary_account" class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-sm text-on-surface-variant">Account Number :</label>
                    <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_account" id="beneficiary_account1" required value="{{ old('beneficiary_account') }}" placeholder="Account Number " />
                 </div>
             </div>

             <!-- Column 3 -->
             <div class="flex flex-col gap-md md:col-span-2">
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                     <div style="display:none;" id="beneficiary_bank_name" class="flex flex-col gap-xs">
                        <label class="font-headline-sm text-sm text-on-surface-variant">Beneficiary Bank Name:</label>
                        <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_bank_name" id="beneficiary_bank_name1" required value="{{ old('beneficiary_bank_name') }}" placeholder="Bank Name" />
                     </div>
                     <div style="display:none;" id="beneficiary_bank_address" class="flex flex-col gap-xs">
                        <label class="font-headline-sm text-sm text-on-surface-variant">Beneficiary Bank address:</label>
                        <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_bank_address" id="beneficiary_bank_address1" required value="{{ old('beneficiary_bank_address') }}" placeholder="Bank address" />
                     </div>
                     <div style="display:none;" id="beneficiary_country" class="flex flex-col gap-xs">
                        <label class="font-headline-sm text-sm text-on-surface-variant">Beneficiary Bank Country:</label>
                        <input type="text" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-lg py-2 px-4 focus:border-primary focus:ring-1 focus:ring-primary outline-none" name="beneficiary_country" id="beneficiary_country1" required value="{{ old('beneficiary_country') }}" placeholder="Bank Country" />
                     </div>
                 </div>
             </div>
          </div>
            
          {{session(['TransferToOtherBank' => '1'])}}
          <div class="flex justify-end pt-md border-t border-outline-variant/30 mt-sm">
             <button type="submit" class="bg-primary text-on-primary py-2 px-6 rounded-lg font-headline-sm hover:opacity-90 transition-opacity">Add Beneficiary</button>
          </div>
        </form>
                
        <script>
        function fetch_data(type) {  
          if(type == '1') {
                $('#beneficiary_account').show();
                $("#beneficiary_account").addClass("accountz");
                $('#beneficiary_name1').removeAttr('required');
                $('#beneficiary_name').hide();
                $('#beneficiary_address1').removeAttr('required');
                $('#beneficiary_address').hide();
                $('#beneficiary_sort_code').hide();
                $('#beneficiary_swift').hide();
                $('#beneficiary_iban').hide();
                $('#beneficiary_bank_name1').removeAttr('required');
                $('#beneficiary_bank_name').hide();
                $('#beneficiary_bank_address1').removeAttr('required');
                $('#beneficiary_bank_address').hide();
                $('#beneficiary_country1').removeAttr('required');
                $('#beneficiary_country').hide();
          } else {
                $("#beneficiary_account").removeClass("accountz");
                $('#beneficiary_account').show();
                $('#beneficiary_name').show();
                $('#beneficiary_address').show();
                $('#beneficiary_sort_code').show();
                $('#beneficiary_swift').show();
                $('#beneficiary_iban').show();
                $('#beneficiary_bank_name').show();
                $('#beneficiary_bank_address').show();
                $('#beneficiary_country').show();
          }
        }
        </script>       
      </div>
    </div>
  </div>
</div>
<!-- // Beneficiary Modal -->

<script>
    function openModal(id){
        $('.bankPopup'+id).modal('show');
    }

    $(function(){
        $('#receiver_noniban').change(function(){
            $('#benefe').val($(this).find(':selected').data('id'));
        });
        
        $(".select_tag").on('change', function() {
            document.getElementById("amount_id").style.display = "flex";
        });
    });
</script>

<!-- Transfer Blocked Popup Modal -->
@if(session('transfer_blocked_message'))
<style>
    .transfer-blocked-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeInOverlay 0.3s ease;
    }
    @keyframes fadeInOverlay {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { transform: translateY(40px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .transfer-blocked-popup {
        background: #fff;
        border-radius: 16px;
        padding: 32px 28px 24px;
        max-width: 400px;
        width: 90%;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: slideUp 0.4s ease;
        position: relative;
    }
    .transfer-blocked-popup .error-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #ff4d4f;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        box-shadow: 0 4px 15px rgba(255, 77, 79, 0.4);
    }
    .transfer-blocked-popup .error-icon svg {
        width: 28px;
        height: 28px;
        fill: #fff;
    }
    .transfer-blocked-popup h4 {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 10px;
    }
    .transfer-blocked-popup p {
        font-size: 14px;
        color: #555;
        line-height: 1.6;
        margin-bottom: 24px;
        padding: 0 4px;
    }
    .transfer-blocked-popup .popup-btn {
        display: block;
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 10px;
    }
    .transfer-blocked-popup .popup-btn-primary {
        background: linear-gradient(135deg, #ff4d4f, #e83e3e);
        color: #fff;
        box-shadow: 0 4px 12px rgba(255, 77, 79, 0.3);
    }
    .transfer-blocked-popup .popup-btn-primary:hover {
        background: linear-gradient(135deg, #e83e3e, #d32f2f);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 77, 79, 0.4);
    }
    .transfer-blocked-popup .popup-btn-link {
        background: transparent;
        color: #007bff;
        font-size: 14px;
    }
    .transfer-blocked-popup .popup-btn-link:hover {
        color: #0056b3;
        text-decoration: underline;
    }
</style>
<div class="transfer-blocked-overlay" id="transferBlockedOverlay">
    <div class="transfer-blocked-popup">
        <div class="error-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
            </svg>
        </div>
        <h4>{{ session('transfer_blocked_heading') }}</h4>
        <p>{{ session('transfer_blocked_message') }}</p>
        <button class="popup-btn popup-btn-primary" onclick="document.getElementById('transferBlockedOverlay').style.display='none';">
            Go Back
        </button>
        <button class="popup-btn popup-btn-link" onclick="document.getElementById('transferBlockedOverlay').style.display='none';">
            Done
        </button>
    </div>
</div>
@endif
<!-- // Transfer Blocked Popup Modal -->

<!-- footer -->
@include('footer')
<!-- // footer -->
