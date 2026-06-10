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
            <span class="text-on-surface font-medium">Partially Paid Invoices</span>
        </div>
        <h2 class="text-display-lg font-display-lg text-on-surface mb-xs">Partially Paid Invoices</h2>
        <p class="text-body-lg font-body-lg text-on-surface-variant">View invoices that have partial payments made against them.</p>
        
        @include('flash::message')
    </div>

    <!-- Invoice List -->
    <div class="flex flex-col gap-md">
        <div class="bg-surface rounded-xl shadow-level-1 p-lg flex flex-col gap-xl border border-outline-variant/20">
            <div class="overflow-x-auto border border-surface-container-high rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low text-on-surface-variant font-semibold">
                        <tr>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Date</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Invoice Number</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Total Amount</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Amount Paid</th>
                            <th class="p-4 border-b border-surface-container-high text-sm whitespace-nowrap" scope="col">Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($list as $single)
                            @if($single->paid != $single->price)
                                <tr class="hover:bg-surface-container-lowest transition-colors">
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface whitespace-nowrap"><?= date("d M Y", strtotime($single->dt)); ?></td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface font-semibold"><?= $single->name ?></td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface"><?= $single->currency ?> <?= number_format($single->price,2) ?></td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface text-primary font-medium"><?= $single->currency ?> <?= number_format($single->paid,2) ?></td>
                                    <td class="p-4 border-b border-surface-container-high text-sm text-on-surface-variant"><?= $single->descr ?></td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-on-surface-variant text-sm">
                                    No partially paid invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table> 
            </div>    
        </div>
    </div>
</div>
<!-- // Page Content -->
@include('footer')