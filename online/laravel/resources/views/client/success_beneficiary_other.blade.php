 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')>
 <!-- // top navbar -->


<!-- Page Content  -->
<div>
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-primary mb-0">
                  <li class="breadcrumb-item"><a href="#" class="text-white"><i class="ri-home-4-line mr-1 float-left"></i>You Are Here : </a></li>
                  <li class="breadcrumb-item"><a href="#" class="text-white">Manage Beneficary</a></li>
                  <li class="breadcrumb-item active text-white" aria-current="page">Beneficary <Success></Success></li>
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
                                    
            <div class="iq-card iq-card-block  mb-6 d-block" id="mapAfteraccount">
                        <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
                           <div class="mb-2">
                             <h4 class="card-title text-center">Beneficiary Information Summary</h4>
                           </div>
                        </div>
                     

                        <div class="card-action font-size-14 p-3">
                            <h4 style="color: #685e5e;" class="pl-4"> <span class="font-size-14">Name</span> {{$Ba_beneficiary->beneficiary_name}}</h4>
                            <div class="row p-4">
                                <div class="w-full md:w-1/2 px-3">
                                    <p style="margin-bottom: 0px;"><b> Address :</b>{{$Ba_beneficiary->beneficiary_address}}</p>                                
                                </div>
                                <div class="w-full md:w-1/2 px-3">
                                    <p style="margin-bottom: 0px;"><b> Bank Name: </b>{{$Ba_beneficiary->beneficiary_bank_name}}</p>                                
                                </div>
                                
                                <div class="w-full md:w-1/2 px-3">
                                    <p style="margin-bottom: 0px;"><b> Bank Routing: </b>{{$Ba_beneficiary->beneficiary_sort_code}}</p>                                
                                </div>
                                <div class="w-full md:w-1/2 px-3">
                                    <p style="margin-bottom: 0px;"><b> Account Number: </b>{{$Ba_beneficiary->beneficiary_account}}</p>                                
                                </div>

                                <div class="w-full md:w-1/2 px-3">
                                    <p style="margin-bottom: 0px;"><b> Swift Code / BIC: </b>{{$Ba_beneficiary->beneficiary_swift}}</p>                                
                                </div>
                                <div class="w-full md:w-1/2 px-3">
                                    <p style="margin-bottom: 0px;"><b> IBAN (IBAN Beneficiary Only): </b>{{$Ba_beneficiary->beneficiary_iban}}</p>                                
                                </div>

                                <div class="w-full md:w-1/2 px-3">
                                    <p style="margin-bottom: 0px;"><b> Bank Address: </b>{{$Ba_beneficiary->beneficiary_bank_address}}</p>                                
                                </div>
                                <div class="w-full md:w-1/2 px-3">
                                    <p style="margin-bottom: 0px;"><b> Bank Country: </b>{{$Ba_beneficiary->beneficiary_country}}</p>                                
                                </div>

                            </div>

                            @if($Ba_beneficiary->verification==1)
                                <p style="margin-bottom: 0px;" class="pl-4"><b>Status: </b> <span class="text-secondary">Verified</span> </p>
                            @else
                                <p style="margin-bottom: 0px;"class="pl-4"><b>Status: </b> <span class="text-error">Non-verified</span> </p>
                            @endif
                            
                            @if($Ba_beneficiary->verification != 1)
                                <p style="margin-bottom: 0px;"><a type="submit" name="next" class="btn btn-primary action-button float-right" href="{{ asset('email-verification') }}/{{$Ba_beneficiary->id}}">Complete Verification to add Beneficiary</a></p>
                            @endif
                        </div>

                        {{--
                        <div class="p-lg">
                            
                           <div class="tab-content" id="myTabContent">
                              <div class="tab-pane fade active show" id="sameBankBeneficiary" role="tabpanel" aria-labelledby="summary-tab">
                                 
                                 <div class="table-responsive">
                              <table class="w-full text-left border-collapse">
                                 <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"ead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                    <tr>
                                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Name</th>
                                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Swift Code / BIC</th> 
                                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col"> Account no</th>
                                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col"> Bank Name</th>
                                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col"> Bank Country</th>
                                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Status</th>
                                      
                                    </tr>
                                 </thead>
                                 <tbody>
                                    
                                    <tr>
                                       
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{$Ba_beneficiary->beneficiary_name}}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{$Ba_beneficiary->beneficiary_swift}}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $Ba_beneficiary->beneficiary_account }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $Ba_beneficiary->beneficiary_bank_name }}</td>
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $Ba_beneficiary->beneficiary_country }}</td>
                                       @if($Ba_beneficiary->verification==1)
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">Verified</td>
                                       @else
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">Non-verified</td>
                                       @endif
                                        <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                          <a type="submit" name="next" class="btn btn-primary action-button float-right"  
                                          href="{{ asset('email-verification') }}/{{$Ba_beneficiary->id}}">
                                            Complete Verification to add Beneficiary
                                          </a>
                                        </td>
                                    </tr>
                                   
                                 </tbody>

                              </table>
                            
                           </div>
                              </div>
                            
                           </div>
                        </div>
                        --}}
             </div>
         </div>
      </div>
   </div>
</div>
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->