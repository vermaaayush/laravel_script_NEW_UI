 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')>
 <!-- // top navbar -->
                <?php 
                    $confiG = DB::table('configs')->where('id','1')->first();
                    $popupsN = DB::table('ba_pop_pages')->orderby('id','asc')->get();
                ?>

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
                    <span class="text-on-surface font-medium">Manage Beneficiaries</span>
                </div>
                <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Manage Beneficiaries</h2>
            </div>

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
                                    
            <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden" id="mapAfteraccount">
                        <div class="p-lg border-b border-outline-variant/30 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                           <div class="w-full md:w-auto overflow-x-auto">
                              <ul class="flex border-b border-surface-container flex-nowrap min-w-max" id="myTab" role="tablist">
                                 <li class="mr-2">
                                    <a class="inline-block py-3 px-4 font-headline-sm text-sm text-primary border-b-2 border-primary cursor-pointer transition-colors" id="addBeneficiary" onclick="switchTab('same')" role="tab" aria-controls="sameBankBeneficiary" aria-selected="true"><?= $confiG->bank_name ?> Beneficiary List</a>
                                 </li>
                                 <li class="mr-2">
                                    <a class="inline-block py-3 px-4 font-headline-sm text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-t-lg cursor-pointer transition-colors" id="listBenificiary" onclick="switchTab('other')" role="tab" aria-controls="otherBankBeneficiary" aria-selected="false">Other Bank Beneficiary List</a>
                                 </li>
                              </ul>
                           </div>
                           <div>
                                <a href="add-beneficiaries" class="bg-primary hover:bg-primary/90 text-white font-semibold py-2 px-6 rounded-lg transition-colors flex items-center justify-center gap-2 whitespace-nowrap shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">add</span> Add Beneficiary
                                </a>
                           </div>
                        </div>
                        <div class="p-lg">
                           <div class="tab-content" id="myTabContent">
                              <div id="sameBankBeneficiary" role="tabpanel" aria-labelledby="summary-tab">
                                 <h4 class="card-title text-center"> <?= $confiG->bank_name ?> Beneficiary List</h4>
                                 <div class="table-responsive">
                              {{-- <table class="w-full text-left border-collapse">
                                 <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"ead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                    <tr>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">S.no</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Name</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Number</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    @foreach($same_bank_beneficiaries as $key => $beneficiary)
                                    <tr>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $key + 1 }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $beneficiary->beneficiary_name }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $beneficiary->beneficiary_account }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                          <!-- <button class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">Modify</button> -->
                                          <a href="{{ asset('delete-beneficiary/' . $beneficiary->id) }}" class="bg-error hover:bg-error/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2" onclick="return confirm('Are you sure you want to delete beneficiary?');">Delete</a>
                                       </td>
                                    </tr>
                                    @endforeach
                                 </tbody>
                              </table> --}}
                              <table class="w-full text-left border-collapse">
                                        <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                            <tr>
                                           
                                             <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Name</th>
                                             <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Number</th>
                                              <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Status</th>
                                             <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Action</th>
                                                   
                                            </tr>
                                        </thead>
                                        <tbody>

                                             @foreach ($Ba_beneficiary as $ivr)
                                            
                                             @if ($ivr->bank_type== '1')
                                                
                                                 <tr>
                                               <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{$ivr->account->account_title}}</td>
                                               
                                                 <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"> {{ $ivr->beneficiary_account }} </td>
                                                  @if ($ivr->verification== '1')
                                                  <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"> Verified </td>
                                                  @else
                                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">Non-Verified</td>
                                                  @endif
                                                
                                                 
                                                <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"> 
                                                     @if ($ivr->verification== '1')
                                                    <a href="del-beneficary/{{$ivr->id}}"
                                                        style="color: white;  text-decoration: none;"><button type="button" class="btn btn-danger btn-sm"
                                                        style="font-size: smaller;">DELETE</button>
                                                    </a>
                                                  @else
                                                    <a href="edit-beneficiary-same/{{$ivr->id}}"
                                                        style="color: white;  text-decoration: none;"><button type="button" class="btn btn-success btn-sm"
                                                        style="font-size: smaller;">EDIT</button>
                                                    </a>
                                                    <a href="del-beneficary/{{$ivr->id}}"
                                                        style="color: white;  text-decoration: none;"><button type="button" class="btn btn-danger btn-sm"
                                                        style="font-size: smaller;">DELETE</button>
                                                    </a>
                                                     <a href="success_beneficiary/{{$ivr->id}}"
                                                        style="color: white;  text-decoration: none;"><button type="button" class="btn btn-success btn-sm"
                                                        style="font-size: smaller;">Verified</button>
                                                    </a>
                                                  @endif
                                                    
                                                     
                                                </td>
                                                                                             
                                            </tr>
                                             @endif
                                            @endforeach
                                       
                                        </tbody>
                                    </table>
                           </div>
                              </div>
                              <div class="hidden" id="otherBankBeneficiary" role="tabpanel" aria-labelledby="listBenificiary">
                                <!-- <h2>Benificiary List</h2> -->
                                @include('flash::message')
                                <h4 class="card-title text-center">Other Bank Beneficiary List</h4>
                                <div class="table-responsive">
                              <table class="w-full text-left border-collapse">
                                 <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                    <tr>
                                      
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Name</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Status</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Beneficiary Bank Routing / Sort code</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Beneficiary Swift Code / BIC</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">IBAN (IBAN Beneficiary Only)</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Number</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Bank Name</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Bank Address</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Country</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    @foreach($Ba_beneficiary as $ivr)
                                        @if ($ivr->bank_type== '0')
                                    <tr>
                                       
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $ivr->beneficiary_name }}</td>
                                        @if ($ivr->verification== '1')
                                          <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"> Verified </td>
                                            @else
                                          <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">Non-Verified</td>
                                         @endif
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $ivr->beneficiary_sort_code }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $ivr->beneficiary_swift }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $ivr->beneficiary_iban }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $ivr->beneficiary_account }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $ivr->beneficiary_bank_name }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $ivr->beneficiary_bank_address }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $ivr->beneficiary_country }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                            @if ($ivr->verification== '1')
                                           <a href="del-beneficary/{{$ivr->id}}" class="bg-error hover:bg-error/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2" onclick="return confirm('Are you sure you want to delete beneficiary?');">Delete</a>
                                            @else
                                         
                                           <a href="edit-beneficiary/{{$ivr->id}}"
                                                        style="color: white;  text-decoration: none;"><button type="button" class="btn btn-success btn-sm"
                                                        style="font-size: smaller;">EDIT</button>
                                                    </a>
                                          <!-- <button class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">Modify</button> -->
                                          <a href="del-beneficary/{{$ivr->id}}" class="bg-error hover:bg-error/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2" onclick="return confirm('Are you sure you want to delete beneficiary?');">Delete</a>
                                           <a href="success_beneficiary_other/{{$ivr->id}}"
                                                        style="color: white;  text-decoration: none;"><button type="button" class="btn btn-success btn-sm"
                                                        style="font-size: smaller;">Verified</button>
                                                    </a>
                                         @endif
                                          
                                       </td>
                                    </tr>
                                    @endif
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
   </div>
</div>

<script>
    function switchTab(tab) {
        const tabSameBank = document.getElementById('addBeneficiary');
        const tabOtherBank = document.getElementById('listBenificiary');
        const paneSameBank = document.getElementById('sameBankBeneficiary');
        const paneOtherBank = document.getElementById('otherBankBeneficiary');

        if (tab === 'same') {
            paneSameBank.classList.remove('hidden');
            paneOtherBank.classList.add('hidden');
            
            tabSameBank.className = 'inline-block py-3 px-4 font-headline-sm text-sm text-primary border-b-2 border-primary cursor-pointer transition-colors';
            tabOtherBank.className = 'inline-block py-3 px-4 font-headline-sm text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-t-lg cursor-pointer transition-colors';
        } else {
            paneOtherBank.classList.remove('hidden');
            paneSameBank.classList.add('hidden');
            
            tabOtherBank.className = 'inline-block py-3 px-4 font-headline-sm text-sm text-primary border-b-2 border-primary cursor-pointer transition-colors';
            tabSameBank.className = 'inline-block py-3 px-4 font-headline-sm text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-t-lg cursor-pointer transition-colors';
        }
    }
</script>
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->