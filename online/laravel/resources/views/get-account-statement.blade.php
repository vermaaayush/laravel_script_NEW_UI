  <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->


 <div>
            <div class="max-w-7xl mx-auto w-full">
               <div class="flex flex-wrap -mx-3">
                  <div class="w-full px-3">
                     <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-primary mb-0">
                           <li class="breadcrumb-item"><a href="#" class="text-white"><i class="ri-home-4-line mr-1 float-left"></i>You Are Here : </a></li>
                           <li class="breadcrumb-item"><a href="#" class="text-white">Account</a></li>
                           <li class="breadcrumb-item"><a href="{{ asset('account-statement') }}" class="text-white">Account Statement</a></li>
                           <li class="breadcrumb-item active text-white" aria-current="page">View Account Statement</li>
                        </ol>
                     </nav>
                     <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
                        <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                           <div class="iq-header-title w-100">
                              <h4 class="card-title row ">
                                 <span class="col-8">Statement of <?=date("d-m-Y", strtotime($start));?> - <?=date("d-m-Y", strtotime($end));?> <br /> Account No. <?=$account[0]->account_no;?></span>
                                 <!-- <span class="col-4 text-right">
                                  <button class="btn btn-secondary mr-auto">Export to Excel</button>
                                 </span> -->
                               </h4>
                           </div>
                        </div>
                        <div class="p-lg">
                           <div class="table-responsive">
                              <table id="datatable" class="table table-striped table-bordered _dataTable" >
                                 <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"ead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                    <tr>
                                   <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap">Date</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" >Narration</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" >Ref/Transaction ID</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" >Reason</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" >Debit</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" >Credit</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" >Balance</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                   @foreach($transactions as $row)
                                 <tr>
                                     <?php $currncyN = DB::table('ba_user_accounts')->where('account_no',$row->act_number)->first(); if($currncyN) { $crnCy = $currncyN->account_currency; }else{ $crnCy = ""; } ?>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"><?=date("d, F, Y", strtotime($row->datetime));?></th>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                       @if($row->type == 'debited')
                                       <!-- BY TRANSFER<br/>NEFT*MAHB000000*AccountHolder -->
                                       Debited
                                       @endif

                                       @if($row->type == 'credited')
                                       <!-- BY TRANSFER<br/>NEFT*MAHB000000*AccountHolder -->
                                       Credited
                                       @endif

                                       @if($row->type == 'charges')
                                       <!-- BY TRANSFER<br/>NEFT*MAHB000000*AccountHolder -->
                                       Charges
                                       @endif
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $row->tran_id }}</td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $row->reason }}</td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                       @if($row->type == 'debited' || $row->type == 'charges')
                                          <?php echo $crnCy.' '.number_format($row->amount, 2); ?>
                                       @endif
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                       @if($row->type == 'credited')
                                          <?php echo $crnCy.' '.number_format($row->amount, 2); ?>
                                       @endif
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"><?php echo $crnCy.' '.number_format($row->balance, 2); ?></td>
                                 </tr>
                                 @endforeach
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>


<!-- footer -->
@include('footer')
<!-- // footer -->