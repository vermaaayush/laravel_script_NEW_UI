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
                    <li class="breadcrumb-item"><a href="#" class="text-white">User Deposit</a></li>
                </ol>
            </nav>
            <div class="iq-card iq-card-block  mb-6 d-block" >
                <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                    <div class="mb-2">
                        <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold">User Deposit</h4>
                    </div>
                </div>
                <div class="p-lg">
                    @include('flash::message')
                    @if ($errors->any())
                    <div class="bg-error-container text-on-error-container p-4 rounded-lg">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            <br/>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <form method="POST" action="{{ asset('user-deposit') }}" enctype="multipart/form-data"> 
                        @csrf
                        <div class="row align-items-end">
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
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Deposit Method  <a href="#" id="infoBtn" style="display:none;"><i class="fa fa-info-circle"></i></a></label>
                                    <select  class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="dep_method" id="dep_method" required>
                                        <option value="">--Select --</option>
                                        @foreach($methods as $method)
                                            <option value="{{ $method->name}}" data-ins="<?= nl2br($method->description); ?>">{{ $method->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12" id="priceCashDepositCont" style="display:none;">
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Amount</label>
                                    <input type="text" name="amount" id="priceCashDeposit" class="form-control decimal-num" placeholder="Enter Amount" required>
                                </div>
                            </div>
                            <div class="row col-md-12" id="priceBitcoinCont" style="display:none;">
                                <div class="w-full md:w-1/2 px-3">
                                    <div class="mb-6">
                                        <label class="block text-sm font-semibold text-on-surface-variant mb-2">Amount to deposit (USD Only)</label>
                                        <input type="text" name="priceBitcoin" id="priceBitcoin" class="form-control decimal-num" placeholder="Amount to deposit (USD Only)" >
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2 px-3">
                                    <div class="mb-6">
                                        <label class="block text-sm font-semibold text-on-surface-variant mb-2">Exact BTC to send</label>
                                        <input type="text" id="priceBitcointToDeposit" class="form-control decimal-num" placeholder="Exact BTC to send" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12" id="date_of_depoCont" style="display:none;">
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Date of deposit</label>
                                    <input type="date" name="date_of_depo" id="date_of_depo" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="Date of deposit">
                                </div>
                            </div>
                            <div class="col-md-12" id="remarksCashCont" style="display:none;">
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Bank account name you are depositing from</label>
                                    <input type="text" name="bank_account" id="bank_account" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="Bank account name you are depositing from">
                                </div>
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Deposit reference (receipt or reference number)</label>
                                    <input type="text" name="depo_referance" id="depo_referance" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="Deposit reference (receipt or reference number)">
                                </div>
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Upload Bank Receipt</label>
                                    <input type="file" name="fUpload" id="fUploadFile" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" style="height: auto;"/>
                                </div>
                            </div>
                            <div class="col-md-12" id="remarksBitcoin" style="display:none;">
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">BTC hash (Optional)</label>
                                    <textarea type="text" name="remarks_bitcoin" id="remarks_bitcoin" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="BTC hash (Optional)"></textarea>
                                </div>
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Upload Deposit Proof</label>
                                    <input type="file" name="fBitcoin" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" style="height: auto;"/>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-6">
                                    <input type="hidden" name="commissionAmt" id="commissionAmt" value="0" />
                                    <input type="hidden" name="BTCRate" value="<?= $dollerRate ?>" />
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
                        <h4 class="text-headline-sm font-headline-sm text-on-surface font-semibold">Deposit History</h4>
                    </div>
                </div>
                <div class="p-lg">
                    <table class="w-full text-left border-collapse">
                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"ead class="bg-surface-container-low text-on-surface-variant font-semibold">
                            <tr>
                                <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Number</th>
                                <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col" class="text-right">Amount</th>
                                <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col" class="text-center">Deposit Method</th>
                                <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Deposit Details</th>
                                <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col" class="text-center">Status</th>
                                <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col" class="text-center">Deposited At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deposits as $single)
                                <?php $account = DB::table('ba_user_accounts')->where('id',$single->account)->first() ?>
                                <tr>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"><?= $account->account_no ?></td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-right"><?= number_format($single->amount,2) ?></td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-center"><?= $single->deptype ?></td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                        <?php if(!empty($single->bank_account)){ ?>
                                            <b>Bank account name</b>
                                            <p><?= $single->bank_account ?></p>
                                        <?php } ?>
                                        
                                        <?php if(!empty($single->bank_account)){ ?>
                                            <b>Date of deposit</b>
                                            <p><?= date('d F, Y',strtotime($single->date_of_deposit)) ?></p>
                                        <?php } ?>
                                        
                                        <?php if(!empty($single->depo_referance)){ ?>
                                            <b>Deposit reference</b>
                                            <p><?= $single->depo_referance ?></p>
                                        <?php } ?>
                                        
                                        <?php if(!empty($single->file) && $single->deptype != "Bitcoin"){ ?>
                                            <a href="<?= $single->file ?>" download>Download File</a>
                                        <?php } ?>
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-center">
                                        <?php if($single->approved == 0){ ?>
                                            <span class="bg-[#FEF7E0] text-[#B06000] px-2 py-1 rounded-full text-xs font-semibold">Pending</span>
                                        <?php } ?>
                                        <?php if($single->approved == 1){ ?>
                                            <span class="bg-[#E6F4EA] text-[#137333] px-2 py-1 rounded-full text-xs font-semibold">Approved</span>
                                        <?php } ?>
                                        <?php if($single->approved == 2){ ?>
                                            <span class="bg-error-container text-on-error-container px-2 py-1 rounded-full text-xs font-semibold">Rejected</span>
                                        <?php } ?>
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface" class="text-center"><?= date('d F, Y',strtotime($single->created_at)) ?></td>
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
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<div class="modal fade" id="instructionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
    <form method="post" action="deposit-methods-instruction">
        <input type = "hidden" name = "_token" value = "<?php echo csrf_token(); ?>">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-12">
                        <div class="flex flex-wrap -mx-3">
                            <div class="col-md-4">
                                <h5 class="modal-title" >Instructions</h5>
                            </div>
                            <div class="col-md-4 text-center">
                                <button type="button" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2" id="downloadBtn" onclick="CreatePDFfromHTML();">Download Instructions</button>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body downloadableContent">
                    <p class="text-center" id="bitcoinAddress"></p>
                    <p id="dataOfMethod">
                        
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2" data-dismiss="modal">Proceed</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    $(function(){
        var bitCointRate = parseFloat('<?= $dollerRate ?>');
        var Comission = parseFloat('<?= json_decode($coderanita)->comission ?>');
        $('#dep_method').change(function(){
            if($(this).val() == "Cash Deposit"){
                $('#dataOfMethod').html($(this).find(':selected').data('ins'));
                $('#instructionModal').modal('show');
                
                $('#priceCashDeposit').attr('required', 'required');
                $('#bank_account').attr('required', 'required');
                $('#date_of_depo').attr('required', 'required');
                $('#depo_referance').attr('required', 'required');
                $('#date_of_depo').attr('required', 'required');
                $('#fUploadFile').attr('required', 'required');
                $('#bitcoinAddress').hide();
                $('#infoBtn').show();
                $('#remarksCashCont').show();
                $('#priceBitcoinCont').hide();
                $('#priceCashDepositCont').show();
                $('#date_of_depoCont').show();
                $('#downloadBtn').show();
            }else if($(this).val() == "Bitcoin"){
                $('#dataOfMethod').html($(this).find(':selected').data('ins'));
                $('#instructionModal').modal('show');
                
                $('#bitcoinAddress').show();
                $('#infoBtn').show();
                $('#remarksBitcoin').show();
                $('#remarksCashCont').hide();
                $('#priceCashDepositCont').hide();
                $('#priceBitcoinCont').show();
                $('#date_of_depoCont').show();
                
                $('#priceBitcoin').attr('required', 'required');
                $('#date_of_depo').attr('required', 'required');
                
                $('#priceCashDeposit').removeAttr('required');
                $('#bank_account').removeAttr('required');
                $('#fUploadFile').removeAttr('required');
                $('#depo_referance').removeAttr('required');
                $('#downloadBtn').hide();
            }else{
                $('#infoBtn').hide();
                $('#fUploadFile').removeAttr('required');
                $('#bank_account').removeAttr('required');
                $('#date_of_depo').removeAttr('required');
                $('#depo_referance').removeAttr('required');
                $('#remarksCashCont').hide();
                $('#priceCashDepositCont').hide();
                $('#priceBitcoinCont').hide();
                $('#date_of_depoCont').hide();
            }
        });
        $('#infoBtn').click(function(){
            $('#dataOfMethod').html($('#dep_method').find(':selected').data('ins'));
            $('#instructionModal').modal('show');
        });
        
        $('#priceBitcoin').keyup(function(){
            if($(this).val() != ""){
                _price = parseFloat($(this).val());
                comissionIDoller = ((_price * Comission) / 100);
                _price = _price + ((_price * Comission) / 100);
                total = _price * bitCointRate;
                $('#priceBitcointToDeposit').val(total.toFixed(6));
                $('#commissionAmt').val(comissionIDoller.toFixed(2));
            }else{
                $('#priceBitcointToDeposit').val(0);
                $('#commissionAmt').val(0);
            }
        });
    });
    function CreatePDFfromHTML() {
        var HTML_Width = $(".downloadableContent").width();
        var HTML_Height = $(".downloadableContent").height();
        var top_left_margin = 5;
        var PDF_Width = HTML_Width + (top_left_margin * 2);
        var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
        var canvas_image_width = HTML_Width;
        var canvas_image_height = HTML_Height;
    
        var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;
    
        html2canvas($(".downloadableContent")[0]).then(function (canvas) {
            var imgData = canvas.toDataURL("image/jpeg", 1.0);
            var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
            pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
            for (var i = 1; i <= totalPDFPages; i++) { 
                pdf.addPage(PDF_Width, PDF_Height);
                pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
            }
            pdf.save("DepositInstruction.pdf");
        });
    }
</script>
 <!-- footer -->
@include('footer')
<!-- // footer -->