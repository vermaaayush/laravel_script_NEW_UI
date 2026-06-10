 <!-- Header -->
@include('header')
 <!-- // Header -->

 <!-- Sidebar -->
@include('sidebar')
 <!-- //  Sidebar -->

 <!-- top navbar -->
@include('topNav')
 <!-- // top navbar -->


<!-- Main Content Wrapper -->
<div class="max-w-4xl mx-auto w-full">
    <!-- Header -->
    <div class="mb-lg">
        <div class="flex items-center gap-sm text-on-surface-variant text-body-md font-body-md mb-xs">
            <a class="hover:text-primary transition-colors" href="#">Cheques</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-medium">Stop Cheque</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Stop Cheque</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Request a stop payment on one or multiple cheques.</p>
        
        @include('flash::message')
    </div>

    <!-- Form -->
    <div class="flex flex-col gap-md">
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <form method="POST" action="{{ asset('insert-stop-cheque') }}" class="flex flex-col gap-lg">
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>" />

                <!-- Account Selection Table -->
                <div class="flex flex-col gap-sm">
                    <label class="font-headline-sm text-body-md text-on-surface">Select an account</label>
                    <div class="overflow-x-auto border border-surface-container-high rounded-xl">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                                <tr>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account No. / Nick Name</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Account Type</th>
                                    <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Branch</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($accounts as $key => $row)
                                <tr class="hover:bg-surface-container-lowest transition-colors">
                                    <td class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="account_no" id="account<?=$key+1;?>" class="w-4 h-4 text-primary focus:ring-primary border-outline-variant rounded-full cursor-pointer" @if($key == 0) checked @endif value="{{ $row->account_no }}">
                                            <label for="account<?=$key+1;?>" class="font-semibold text-on-surface cursor-pointer">{{ $row->account_no }}</label>
                                        </div>
                                    </td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $row->account_type }}</td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface">{{ $row->branch_name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                    <!-- Start Cheque -->
                    <div class="flex flex-col gap-xs">
                        <label for="start_cheque" class="font-headline-sm text-body-md text-on-surface">Start Cheque No.</label>
                        <input type="text" name="start_cheque" id="start_cheque" required value="" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="e.g. 000001" />
                    </div>

                    <!-- End Cheque -->
                    <div class="flex flex-col gap-xs">
                        <label for="end_cheque" class="font-headline-sm text-body-md text-on-surface">End Cheque No.</label>
                        <input type="text" name="end_cheque" id="end_cheque" required value="" class="w-full bg-surface-container-low border border-transparent rounded-lg p-3 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all" placeholder="e.g. 000010" />
                    </div>

                    <!-- Instrument Type -->
                    <div class="flex flex-col gap-xs">
                        <label for="type" class="font-headline-sm text-body-md text-on-surface">Instrument Type</label>
                        <div class="relative">
                            <select name="type" id="type" required class="w-full bg-surface-container-low border border-transparent hover:border-outline-variant focus:border-primary rounded-lg py-3 pl-4 pr-10 font-body-md text-body-md focus:ring-2 focus:ring-primary focus:bg-surface outline-none transition-all appearance-none cursor-pointer">
                                <option value="Normal Cheque">Normal Cheque</option>
                                <option value="Multi City Cheque">Multi City Cheque</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-md pt-md border-t border-surface-container mt-sm">
                    <button type="submit" class="px-8 py-3 rounded-lg bg-primary text-on-primary font-headline-sm hover:opacity-90 shadow-sm transition-opacity flex items-center gap-sm">
                        Submit Request
                        <span class="material-symbols-outlined text-[18px]">send</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- // Page Content -->
      
<!-- footer -->
@include('footer')
<!-- // footer -->