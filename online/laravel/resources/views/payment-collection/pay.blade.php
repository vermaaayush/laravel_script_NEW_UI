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
<!-- Main Content Wrapper -->
<div class="max-w-4xl mx-auto w-full">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
            <a class="hover:text-primary transition-colors" href="#">Payment & Collection</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">Pay Invoices</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Pay Invoice</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Select an invoice and submit your payment securely.</p>
        
        @include('flash::message')
    </div>

    <!-- Form Container -->
    <div class="bg-surface rounded-xl shadow-level-1 p-lg border border-outline-variant/20">
        <form method="POST" action="pay-invoice" enctype="multipart/form-data" class="flex flex-col gap-lg"> 
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <!-- Invoice Select -->
                <div class="flex flex-col gap-xs md:col-span-2">
                    <label class="font-headline-sm text-body-md text-on-surface">Invoice</label>
                    <div class="relative">
                        <select name="invoice" id="invoiceDropDown" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                            <option value="">--Select Invoice--</option>
                            @foreach($list as $single)
                                <option value="{{ $single->id }}" data-id="<?= $single->id ?>" data-amount="<?= number_format($single->price,2) ?>" data-paid="<?= number_format($single->paid,2) ?>" data-option="<?= $single->pay_option ?>">{{ $single->name }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>
                
                <!-- Invoice Amount -->
                <div class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-body-md text-on-surface">Invoice Amount</label>
                    <input type="text" name="amountToPay" id="amountToPay" class="w-full bg-surface-container-high border border-transparent rounded-lg p-3 font-body-md text-body-md text-on-surface-variant cursor-not-allowed outline-none" placeholder="Amount to pay" readonly>
                </div>
                
                <!-- Paid Amount -->
                <div class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-body-md text-on-surface">Already Paid Amount</label>
                    <input type="text" name="paidAmt" id="paidAmount" class="w-full bg-surface-container-high border border-transparent rounded-lg p-3 font-body-md text-body-md text-on-surface-variant cursor-not-allowed outline-none" placeholder="Paid" readonly>
                </div>
                
                <!-- Payment Method -->
                <div class="flex flex-col gap-xs md:col-span-2">
                    <div class="flex items-center gap-2">
                        <label class="font-headline-sm text-body-md text-on-surface">Payment Method</label>
                        <a href="#" id="infoBtn" style="display:none;" class="text-primary hover:text-primary/80 transition-colors flex items-center" title="Payment Instructions">
                            <span class="material-symbols-outlined text-[18px]">info</span>
                        </a>
                    </div>
                    <div class="relative">
                        <select name="paymentMethod" id="paymentMethod" required class="w-full bg-surface-container-low border border-transparent rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>
                
                <!-- Payment Amount -->
                <div class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-body-md text-on-surface">Payment Amount</label>
                    <input type="number" step="any" name="paymentAmount" id="paymentAmount" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all decimal-num" placeholder="0.00" required>
                </div>
                
                <!-- BTC to Send -->
                <div class="flex flex-col gap-xs" id="btcAmountContainer" style="display:none;">
                    <label class="font-headline-sm text-body-md text-on-surface">BTC To Send</label>
                    <input type="text" name="btcToSend" id="btcToSend" class="w-full bg-surface-container-high border border-transparent rounded-lg p-3 font-body-md text-body-md text-on-surface-variant cursor-not-allowed outline-none" placeholder="0.000000" readonly>
                </div>
            </div>

            <!-- Bank Details (Hidden initially) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-md" id="remarksCashCont" style="display:none;">
                <div class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-body-md text-on-surface">Bank account name</label>
                    <input type="text" name="bank_account" id="bank_account" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="Account you are depositing from">
                </div>
                <div class="flex flex-col gap-xs">
                    <label class="font-headline-sm text-body-md text-on-surface">Deposit Reference</label>
                    <input type="text" name="depo_referance" id="depo_referance" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="Receipt or ref number">
                </div>
            </div>

            <!-- BTC Hash -->
            <div class="flex flex-col gap-xs" id="bitHash" style="display:none;">
                <label class="font-headline-sm text-body-md text-on-surface">BTC hash (Optional)</label>
                <textarea name="remarks_bitcoin" id="remarks_bitcoin" rows="2" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all resize-y" placeholder="Enter transaction hash..."></textarea>
            </div>
            
            <!-- Upload Proof -->
            <div class="flex flex-col gap-xs border-t border-surface-container pt-md">
                <label class="font-headline-sm text-body-md text-on-surface">Upload Payment Proof</label>
                <input type="file" name="fBitcoin" class="w-full bg-surface-container-low border border-transparent rounded-lg p-2 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-container file:text-on-primary-container hover:file:bg-primary/20 cursor-pointer text-on-surface-variant"/>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end pt-md">
                <input type="hidden" name="payid" id="payId" />
                <input type="hidden" name="comission" id="commissionAmt" />
                <input type="hidden" name="btcrate" value="<?= $dollerRate ?>" />
                <input type="hidden" name="type" value="new" />
                <button type="submit" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                    Submit Payment
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </div>
        </form>
    </div>
</div>
<!-- // Page Content -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<?php $payMethodB = DB::table('ba_payment_methods')->where('id','1')->first(); ?>
<?php $payMethodBit = DB::table('ba_payment_methods')->where('id','2')->first(); ?>
<div class="modal fade" id="paymentInfo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
    <input type = "hidden" name = "_token" value = "<?php echo csrf_token(); ?>">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="col-md-12">
                    <div class="flex flex-wrap -mx-3">
                        <div class="col-md-4">
                            <h5 class="modal-title" >Payment Instructions</h5>
                        </div>
                        <div class="col-md-4 text-center">
                            <button type="button" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2" onclick="CreatePDFfromHTML();" id="downloadBtn">Download Instructions</button>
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
                <div class="col-md-12" id="bitcoin">
                    <p class="text-center"><b>Bitcoin Wallet Address : <?= json_decode($coderanita)->bitwallet ?></b></p>
                    <br><br>
                    <?= nl2br($payMethodBit->description) ?>
                </div>
                <p class="col-md-12" id="bank">
                    <?= nl2br($payMethodB->description) ?>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2" data-dismiss="modal">Proceed</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(function(){
        var bitCointRate = parseFloat('<?= $dollerRate ?>');
        var Comission = parseFloat('<?= json_decode($coderanita)->pccomission ?>');
        $('#infoBtn').click(function(){
            if($('#paymentMethod').val() != ''){
                if($('#paymentMethod').val() == 'bank'){
                    $('#bank').show();
                    $('#bitcoin').hide();
                    $('#paymentInfo').modal('show');
                    $('#downloadBtn').show();
                }else{
                    $('#bank').hide();
                    $('#bitcoin').show();
                    $('#paymentInfo').modal('show');
                    $('#downloadBtn').hide();
                }
            }
        });
        $('#paymentMethod').change(function(){
            if($('#paymentMethod').val() != ''){
                $('#infoBtn').show();
                if($('#paymentMethod').val() == 'bitcoin'){
                    $('#bank').hide();
                    $('#bitcoin').show();
                    $('#paymentInfo').modal('show');
                    $('#bitHash').show();
                    $('#btcAmountContainer').show();
                    $('#bitHash').find('label').html('BTC hash (Optional)');
                    $('#remarksCashCont').hide();
                    $('#bank_account').removeAttr('required');
                    $('#depo_referance').removeAttr('required');
                    $('#downloadBtn').hide();
                }else{
                    $('#bank').show();
                    $('#bitcoin').hide();
                    $('#paymentInfo').modal('show');
                    $('#btcAmountContainer').hide();
                    $('#bitHash').show();
                    $('#bitHash').find('label').html('Bank Deposit Details (Optional)');
                    $('#remarksCashCont').show();
                    $('#bank_account').attr('required', 'required');
                    $('#depo_referance').attr('required', 'required');
                    $('#downloadBtn').show();
                }
            }else{
                $('#infoBtn').hide();
                $('#bitHash').hide();
                $('#btcAmountContainer').hide();
            }
        });    
        $('#invoiceDropDown').change(function(){
            if($(this).val() != ""){
                $('#amountToPay').val($(this).find(':selected').data('amount'));
                $('#paidAmount').val($(this).find(':selected').data('paid'));
                $('#payId').val($(this).find(':selected').data('id'));
                if($(this).find(':selected').data('option') == 'both'){
                    option = '<option value="">--Select--</option><option value="bank">Bank</option><option value="bitcoin">Bitcoin</option>';
                }else if($(this).find(':selected').data('option') == 'bank'){
                    option = '<option value="">--Select--</option><option value="bank">Bank</option>';
                }else{
                    option = '<option value="">--Select--</option><option value="bitcoin">Bitcoin</option>';
                }
                $('#paymentMethod').html('');
                $('#paymentMethod').html(option);
            }
        });
        $('#paymentAmount').keyup(function(){
            if($(this).val() != ""){
                _price = parseFloat($(this).val());
                comissionIDoller = ((_price * Comission) / 100);
                _price = _price + ((_price * Comission) / 100);
                total = _price * bitCointRate;
                $('#btcToSend').val(total.toFixed(6));
                $('#commissionAmt').val(comissionIDoller.toFixed(2));
            }else{
                $('#btcToSend').val(0);
                $('#commissionAmt').val(0);
            }
        });
    })
    function CreatePDFfromHTML() {
        var HTML_Width = $(".downloadableContent").width();
        var HTML_Height = $(".downloadableContent").height();
        var top_left_margin = 0;
        var PDF_Width = HTML_Width + (top_left_margin * 2);
        var PDF_Height = (PDF_Width * 2) + (top_left_margin * 2);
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
            pdf.save("PaymentInstruction.pdf");
        });
    }
</script>
@include('footer')