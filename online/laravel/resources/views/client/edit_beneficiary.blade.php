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
                  <li class="breadcrumb-item"><a href="#" class="text-white">Manage Benificiary</a></li>
                  <li class="breadcrumb-item active text-white" aria-current="page">Edit Benificiary</li>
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
                                    <br><br>
                                 <div class="bg-surface rounded-2xl shadow-level-1 border border-outline-variant/30 mb-lg overflow-hidden">
              
               <div class="p-lg">    
           
                       <form class="" method="POST" action="{{ asset('update-beneficary') }}">
                                        <input type = "hidden" name = "_token" value ="<?php echo csrf_token(); ?>">
                                    <input type = "hidden" name = "id" value = "{{$Ba_beneficiary->id}}">
                                        
                                      <div class="col-md-12">
                                       {{--  <div class="flex flex-wrap -mx-3">
                                             <div class="col-md-5">
                                                 <div class="mb-6">
                                                <label class="block text-sm font-semibold text-on-surface-variant mb-2">Select User</label>
                                                <select class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" id="beneficiary_added_by_user_id" name="beneficiary_added_by_user_id"  required>
                                                 
                                                </select>
                                            </div>
                                             </div>
                                         </div> --}}
                                         <div class="flex flex-wrap -mx-3">
                                             <div class="col-md-4">
                                                 <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Beneficiary Name:</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_name" id="ext num" required 
                                            value="{{$Ba_beneficiary->beneficiary_name}}" placeholder="beneficiary name" />
                                         </div>
                                         <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Beneficiary Address:</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_address" id="ext num" required 
                                            value="{{$Ba_beneficiary->beneficiary_address}}" placeholder="beneficiary address" />
                                         </div>
                                         <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Beneficiary Bank Routing / Sort code:</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_sort_code" value="{{$Ba_beneficiary->beneficiary_sort_code}}" id="ext num" required 
                                         placeholder="Beneficiary Bank Routing / Sort code" />
                                         </div>

                                        
                                             </div>
                                             <div class="col-md-4">
                                                 <div class="mb-6">
                                                <label class="block text-sm font-semibold text-on-surface-variant mb-2">Beneficiary Swift Code / BIC:</label>
                                                <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_swift" id="ext num" required 
                                                value="{{$Ba_beneficiary->beneficiary_swift}}"
                                                placeholder="Beneficiary Swift Code / BIC" />
                                            </div>
                                         <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">IBAN (IBAN Beneficiary Only):</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_iban" id="ext num" required 
                                             value="{{$Ba_beneficiary->beneficiary_iban}}"
                                            placeholder="IBAN (IBAN Beneficiary Only):" />
                                         </div>

                                           <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Account Number :</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_account" id="ext num" required 
                                             value="{{$Ba_beneficiary->beneficiary_account}}"
                                            placeholder="Account Number" />
                                         </div>
                                             </div>
                                             <div class="col-md-4">
                                                 <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Beneficiary Bank Name:</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_bank_name" id="ext num" required 
                                             value="{{$Ba_beneficiary->beneficiary_bank_name}}"
                                             placeholder="Beneficiary Bank Name" />
                                         </div>
                                         <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Beneficiary Bank address:</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_bank_address" id="ext num" required 
                                            value="{{$Ba_beneficiary->beneficiary_bank_address}}"
                                            placeholder="Beneficiary Bank address" />
                                         </div>
                                         <div class="mb-6">
                                            <label class="block text-sm font-semibold text-on-surface-variant mb-2">Beneficiary Bank Country:</label>
                                            <input type="text" class="bg-surface-container-low border border-transparent rounded-lg py-3 px-4 w-full text-on-surface font-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" name="beneficiary_country" id="ext num" required 
                                             value="{{$Ba_beneficiary->beneficiary_country}}"
                                            placeholder="Beneficiary Bank Country" />
                                         </div>

                                             </div>

                                         </div>
                                         
                                      </div>

                                      <button type="submit" class="bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2">Edit Beneficiary </button>
                                      

                                    </form>
                        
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