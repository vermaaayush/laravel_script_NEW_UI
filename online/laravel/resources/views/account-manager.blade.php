 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->


<!-- Page Content  -->
<div>
   <div class="max-w-7xl mx-auto w-full">
      <div class="flex flex-wrap -mx-3">
         <div class="w-full px-3">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-lg">
        <div>
            <h1 class="text-display-lg font-display-lg text-on-surface mb-xs">My Account Manager</h1>
            <p class="text-body-lg font-body-lg text-on-surface-variant">View and contact your dedicated account manager.</p>
        </div>
    </div>

            <div class="bg-surface rounded-2xl soft-shadow border border-surface-container-high mb-lg overflow-hidden">
               <div class="p-lg border-b border-surface-container-high flex justify-between items-center">
                  <div class="mb-2">
                     <h4 class="text-title-lg font-title-lg text-on-surface font-bold">Manager Details</h4>
                  </div>
               </div>
               <div class="p-lg">
                  <div class="bg-primary/10 text-primary p-4 rounded-lg flex gap-3 items-center mb-6" role="alert">
                     <div class="material-symbols-outlined">info</div>
                     <div>Please find below the information about your account manager, you can contact your account officers using the details below:</div>
                  </div>
                  <div class="flex flex-col md:flex-row gap-6 items-start">
                        <div class="w-full md:w-1/4 shrink-0">
                           @if(isset($am[0]))
                           <img src="{{ $am[0]->photo }}" class="w-full h-auto rounded-xl soft-shadow object-cover" alt="Account Manager">
                           @else
                           <img src="{{ asset('images/user/05.jpg') }}" class="w-full h-auto rounded-xl soft-shadow object-cover" alt="Account Manager">
                           @endif
                        </div>
                        <div class="w-full md:w-3/4">
                           <div class="flex flex-col gap-4">
                              <div>
                                  <h4 class="text-headline-md font-headline-md text-on-surface font-bold">Manager Name</h4>
                                  <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">@if(isset($am[0])) {{ $am[0]->name }} @else Unassigned @endif</p>
                              </div>
                              <div class="flex items-center gap-2 text-on-surface-variant">
                                  <span class="material-symbols-outlined text-[20px]">call</span>
                                  <span class="text-body-lg">Call Me : @if(isset($am[0])) {{ $am[0]->countrycode . " " . $am[0]->phone }} @else N/A @endif</span>
                              </div>
                              @if(isset($am[0]))
                              <div class="mt-4">
                                  <a href="mailto:{{ $am[0]->email }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-semibold hover:opacity-90 transition-opacity inline-flex items-center gap-2 w-fit">
                                      <span class="material-symbols-outlined text-[20px]">mail</span>
                                      Send Email
                                  </a>
                              </div>
                              @endif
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