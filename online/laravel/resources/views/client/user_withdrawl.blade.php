 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->


<!-- content -->
<!-- Page Content  -->
<div>
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-primary mb-0">
                  <li class="breadcrumb-item"><a href="#" class="text-white"><i class="ri-home-4-line mr-1 float-left"></i>You Are Here : </a></li>
                  <li class="breadcrumb-item"><a href="#" class="text-white">User Withdrawal</a></li>
               </ol>
            </nav>
           <!--  <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
               <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                  <div class="mb-2">
                     <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold">Request Cheque Book</h4>
                  </div>
               </div>
               <div class="p-lg">
                    
               </div>
            </div> -->
            <div class="iq-card iq-card-block  mb-6 d-block" >
                        <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                           <div class="mb-2">
                              <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold">User Withdrawal</h4>
                           </div>
                        </div>
                        <div class="p-lg">
                            @include('flash::message')
                                    @if ($errors->any())
                                    <div class="bg-error-container text-on-error-container p-4 rounded-lg">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li><br/>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <form method="POST" action="{{ asset('add-withdrawl') }}" id="withSubmit">
                                  @csrf
                                   <div class="row align-items-end">
                                    
                                    {{-- <div class="col-md-12">
                                      <div class="bg-error-container text-on-error-container p-4 rounded-lg" role="alert">
                                          <div class="iq-alert-text">You Have No Access to withrawal Money!</div>
                                       </div>
                                    </div> --}}
                                    <div class="col-md-12">
                                      {{--  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                                       tempor incididunt ut labore et dolore magna aliqua. </p> --}}<br/>
                                       <div class="mb-6">
                                          <label class="block text-sm font-semibold text-on-surface-variant mb-2">Maximum Amount To be Withrawal</label>
                                          <input type="text" id="maxWithdraw" name="max_amount"  class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" value="{{$amount->max_amount}}" readonly>
                                       </div>
                                    </div>
                                    <div class="col-md-12">
                                       <div class="mb-6">
                                          <label class="block text-sm font-semibold text-on-surface-variant mb-2">Account</label>
                                          <select  class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="account_no" id="account_no" required>
                                             <option value="">--Select Account--</option>
                                              @foreach($users as $Ba_bene)
                                              <option value="{{ $Ba_bene->id}}">{{ $Ba_bene->account_no }}</option>
                                              @endforeach
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-md-12">
                                       <div class="mb-6">
                                          <label class="block text-sm font-semibold text-on-surface-variant mb-2">Amount</label>
                                          <input type="text" name="amount" id="amountWith" class="form-control decimal-num" placeholder="Enter Amount" required>
                                          <p id="errorAmount" style="color:red;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Withdrawal Method</label>
                                            <select class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="pay_method" id="pay_method" required>
                                                <option value="">-- Select --</option>
                                                <?php foreach(json_decode($coderanita) as $withkey => $withvalue){ ?> 
                                                <?php $getDisbled = DB::table('ba_withdraw_method_endi')->where('mid',$withvalue->id)->first() ?>
                                                <?php if(!$getDisbled){ ?>
                                                    <option value="<?= $withvalue->name ?>" data-title="<?= $withvalue->title ?>"><?= $withvalue->name ?></option>    
                                                <?php } } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2"></label>
                                            <input type="text" name="wallet_id" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" value="" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                       <div class="mb-6">
                                       <button type="submit" class="btn btn-primary btn-lg">Submit </button>
                                    </div>
                                    </div>
                                 </div>
                                </form>
             </div>
         </div>
         <div class="iq-card iq-card-block  mb-6 d-block" >
            <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                <div class="mb-2">
                    <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold">Withdraw History</h4>
                </div>
            </div>
            <div class="p-lg">
                <table class="w-full text-left border-collapse">
                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"ead class="bg-surface-container-low text-on-surface-variant font-semibold">
                        <tr>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Number</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col" class="text-right">Amount</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col" class="text-center">Withdraw Method</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col" class="text-center">Status</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col" class="text-center">Withdraw At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($withdraws as $single)
                            <?php $account = DB::table('ba_user_accounts')->where('id',$single->account)->first() ?>
                            <tr>
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"><?= $account->account_no ?></td>
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-right"><?= number_format($single->amount,2) ?></td>
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-center">
                                    <?= $single->withtype ?><br>
                                    <small><?= $single->withid ?></small>
                                </td>
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-center">
                                    <?php if($single->approved == 0){ ?>
                                        <span class="bg-[#FEF7E0] text-[#B06000] px-2 py-1 rounded-full text-xs font-semibold">Pending</span>
                                    <?php } ?>
                                    <?php if($single->approved == 1){ ?>
                                        <span class="bg-[#FEF7E0] text-[#B06000] px-2 py-1 rounded-full text-xs font-semibold">awaiting confirmation</span>
                                    <?php } ?>
                                    <?php if($single->approved == 2){ ?>
                                        <span class="bg-[#E6F4EA] text-[#137333] px-2 py-1 rounded-full text-xs font-semibold">Approved</span>
                                    <?php } ?>
                                    <?php if($single->approved == 3){ ?>
                                        <span class="bg-error-container text-on-error-container px-2 py-1 rounded-full text-xs font-semibold">Rejected</span>
                                    <?php } ?>
                                </td>
                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-center"><?= date('d F, Y',strtotime($single->date_of_with)) ?></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table> 
            </div>    
        </div>
      </div>
   </div>
</div>
<!-- // Page Content -->
<!-- end  content -->

<script>
    $(function(){
        $('#pay_method').change(function(){
           _this = $(this);
           if(_this.val() != ""){
               $('#walletText').html($(this).find(':selected').data('title'));
               $('#wallet_id').attr('placeholder',$(this).find(':selected').data('title'));
           }else{
               $('#walletText').html('');
               $('#wallet_id').attr('placeholder',"");
           }
        });
        $('#withSubmit').submit(function(){
            _max = parseFloat($('#maxWithdraw').val());
            _amount = parseFloat($('#amountWith').val());
            if(_amount > _max){
                $('#amountWith').focus();
                $('#errorAmount').html('Max Withdraw Is '+_max);
                return false;
            }else{
                $('#errorAmount').html('');
            }
        });
    })
</script>
 <!-- footer -->
@include('footer')
<!-- // footer -->