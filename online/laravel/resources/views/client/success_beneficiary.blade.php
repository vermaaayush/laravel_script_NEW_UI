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
                             
                           </div>
                        </div>
                        <div class="p-lg">
                           <div class="tab-content" id="myTabContent">
                              <div class="tab-pane fade active show" id="sameBankBeneficiary" role="tabpanel" aria-labelledby="summary-tab">
                                 <h4 class="card-title text-center">Add Beneficary Success</h4>
                                 <div class="table-responsive">
                              <table class="w-full text-left border-collapse">
                                 <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap"ead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                    <tr>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Name</th>
                                     
                                        <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col"> Account no</th>
                                       <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Status</th>
                                      
                                    </tr>
                                 </thead>
                                 <tbody>
                                    
                                    <tr>
                                       
                                        <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{$Ba_beneficiary->account->account_title}}</td>
                                    
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $Ba_beneficiary->beneficiary_account }}</td>
                                       @if($Ba_beneficiary->verification==1)
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">Verified</td>
                                       @else
                                       <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">Non-verified</td>
                                       @endif
                                        <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">
                                          <a type="submit" name="next" class="btn btn-primary action-button float-right"  
                                          href="{{ asset('email-verification') }}/{{$Ba_beneficiary->id}}">
                                            Next
                                          </a>
                                        </td>
                                    </tr>
                                   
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
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->