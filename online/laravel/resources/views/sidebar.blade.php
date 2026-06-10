<!-- SideNavBar -->
<?php 
    $_modules = DB::table('ba_enable_disable_module')->where('id','1')->first();
    $confiG = DB::table('configs')->where('id','1')->first();
    $popupsN = DB::table('ba_pop_pages')->orderby('id','asc')->get();
?>
<!-- Sidebar overlay (mobile) -->
<div id="sidebar-overlay" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-on-surface/50 z-40 hidden lg:hidden"></div>

<nav id="sidebar" class="bg-surface w-[280px] h-screen fixed left-0 top-0 overflow-y-auto bg-surface-container-low dark:bg-inverse-surface border-r border-outline-variant flex flex-col gap-base py-lg z-50 transition-transform duration-300 -translate-x-full lg:translate-x-0">
    <!-- Header -->
    <div class="px-lg pb-md flex items-center gap-sm">
        <a href="{{ asset('/') }}" class="header-logo block w-full">
            <img src="/admin/uploads/{{ $confiG->logo }}" alt="{{ $confiG->bank_name }}" class="max-h-12 w-auto object-contain">
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 flex flex-col gap-xs mt-sm">
        <!-- Dashboard -->
        <a href="{{ asset('/') }}" class="{{ ($main ?? '') == 'dashboard' ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} rounded-lg mx-2 px-4 py-3 flex items-center gap-sm transition-colors">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>

        <!-- My Account -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-account')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">account_balance_wallet</span>
                    <span>My Account</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-account">chevron_right</span>
            </button>
            <div id="nav-account" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('accounts-summary') }}" class="hover:text-primary {{ $page == 'accounts-summary' ? 'text-primary font-semibold' : '' }}">Accounts Summary</a>
                <a href="{{ asset('account-statement') }}" class="hover:text-primary {{ $page == 'account-statement' ? 'text-primary font-semibold' : '' }}">Account Statement</a>
                <a href="{{ asset('additional-accounts') }}" class="hover:text-primary {{ $page == 'additional-accounts' ? 'text-primary font-semibold' : '' }}">Additional Accounts</a>
                <a href="{{ asset('account-manager') }}" class="hover:text-primary {{ $page == 'account-manager' ? 'text-primary font-semibold' : '' }}">Account Manager</a>
                <a href="{{ asset('statement-to-thirdparty') }}" class="hover:text-primary {{ $page == 'statement-to-thirdparty' ? 'text-primary font-semibold' : '' }}">Statement to Third Party</a>
                <a href="{{ asset('spend-analysis') }}" class="hover:text-primary {{ $page == 'spend-analysis' ? 'text-primary font-semibold' : '' }}">Spend Analysis</a>
            </div>
        </div>

        <!-- Portfolio -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-portfolio')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">pie_chart</span>
                    <span>Portfolio</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-portfolio">chevron_right</span>
            </button>
            <div id="nav-portfolio" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('portfolio') }}" class="hover:text-primary {{ $page == 'portfolio' ? 'text-primary font-semibold' : '' }}">Portfolio Summary</a>
                <a href="{{ asset('all_crypto_history') }}" class="hover:text-primary {{ $page == 'all_crypto_history' ? 'text-primary font-semibold' : '' }}">Portfolio History</a>
                <a href="{{ asset('all_send_req') }}" class="hover:text-primary {{ $page == 'all_send_req' ? 'text-primary font-semibold' : '' }}">All Send Requests</a>
                <a href="{{ asset('martketplace') }}" class="hover:text-primary {{ $page == 'martketplace' ? 'text-primary font-semibold' : '' }}">Marketplace</a>
                <a href="{{ asset('news') }}" class="hover:text-primary {{ $page == 'news' ? 'text-primary font-semibold' : '' }}">News</a>
            </div>
        </div>

        <?php if($_modules->transfer == 1){ ?>
        <!-- Transfer -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-transfer')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">swap_horiz</span>
                    <span>Transfer</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-transfer">chevron_right</span>
            </button>
            <div id="nav-transfer" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('own-account-transfer') }}" class="hover:text-primary {{ $page == 'own-account-transfer' ? 'text-primary font-semibold' : '' }}">Own Account</a>
                <a href="{{ asset('transfer-to-same-bank') }}" class="hover:text-primary {{ $page == 'transfer-to-same-bank' ? 'text-primary font-semibold' : '' }}">Same Bank</a>
                <a href="{{ asset('transfer-to-other-bank') }}" class="hover:text-primary {{ $page == 'transfer-to-other-bank' ? 'text-primary font-semibold' : '' }}">Other Banks</a>
                <a href="{{ asset('resume-pending-transfer') }}" class="hover:text-primary {{ $page == 'resume-pending-transfer' ? 'text-primary font-semibold' : '' }}">Pending Transfers</a>
                <a href="{{ asset('manage-beneficiaries') }}" class="hover:text-primary {{ $page == 'manage-beneficiaries' ? 'text-primary font-semibold' : '' }}">Beneficiaries</a>
            </div>
        </div>
        <?php } ?>

        <?php if($_modules->cheque == 1){ ?>
        <!-- Cheques -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-cheques')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">payments</span>
                    <span>Cheques</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-cheques">chevron_right</span>
            </button>
            <div id="nav-cheques" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('request-cheque-book') }}" class="hover:text-primary {{ $page == 'request-cheque-book' ? 'text-primary font-semibold' : '' }}">Request Book</a>
                <a href="{{ asset('stop-cheque') }}" class="hover:text-primary {{ $page == 'stop-cheque' ? 'text-primary font-semibold' : '' }}">Stop Cheque</a>
            </div>
        </div>
        <?php } ?>

        <?php if($_modules->cards == 1){ ?>
        <!-- Cards -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-cards')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">credit_card</span>
                    <span>Cards</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-cards">chevron_right</span>
            </button>
            <div id="nav-cards" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('request-card') }}" class="hover:text-primary {{ $page == 'request-card' ? 'text-primary font-semibold' : '' }}">Request Card</a>
                <a href="{{ asset('view-cards') }}" class="hover:text-primary {{ $page == 'view-cards' ? 'text-primary font-semibold' : '' }}">View Cards</a>
                <a href="{{ asset('update-card-pin') }}" class="hover:text-primary {{ $page == 'update-card-pin' ? 'text-primary font-semibold' : '' }}">Update PIN</a>
            </div>
        </div>
        <?php } ?>

        <?php if($_modules->loans == 1){ ?>
        <!-- Loans -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-loans')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">account_balance</span>
                    <span>Loans</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-loans">chevron_right</span>
            </button>
            <div id="nav-loans" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('loan-summary') }}" class="hover:text-primary {{ $page == 'loan-summary' ? 'text-primary font-semibold' : '' }}">Summary</a>
                <a href="{{ asset('request-loan') }}" class="hover:text-primary {{ $page == 'request-loan' ? 'text-primary font-semibold' : '' }}">Request Loan</a>
            </div>
        </div>
        <?php } ?>

        <?php if($_modules->payment_collection == 1){ ?>
        <!-- Payment & Collection -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-payments')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span>Payment & Collection</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-payments">chevron_right</span>
            </button>
            <div id="nav-payments" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('pay-invoice') }}" class="hover:text-primary">Pay Invoice</a>
                <a href="{{ asset('payment-pending') }}" class="hover:text-primary">Unpaid Invoices</a>
                <a href="{{ asset('payment-part') }}" class="hover:text-primary">Partially Paid Invoices</a>
                <a href="{{ asset('payment-full') }}" class="hover:text-primary">Paid Invoices</a>
            </div>
        </div>
        <?php } ?>

        <?php if($_modules->account_limit == 1){ ?>
        <!-- Account Limits -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-limits')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">manage_accounts</span>
                    <span>Account Limits</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-limits">chevron_right</span>
            </button>
            <div id="nav-limits" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('request-limit') }}" class="hover:text-primary">Request Limits</a>
                <a href="{{ asset('view-limits') }}" class="hover:text-primary">View Limits</a>
            </div>
        </div>
        <?php } ?>

        <?php if($_modules->withdraw == 1){ ?>
        <!-- User Withdrawals -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-withdraw')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">outbox</span>
                    <span>User Withdrawals</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-withdraw">chevron_right</span>
            </button>
            <div id="nav-withdraw" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('view-drawls') }}" class="hover:text-primary {{ Request::is('view-drawls') ? 'text-primary font-semibold' : '' }}">View Withdrawals</a>
            </div>
        </div>
        <?php } ?>

        <?php if($_modules->feedback == 1){ ?>
        <!-- Customer Feedback -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-feedback')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">forum</span>
                    <span>Customer Feedback</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-feedback">chevron_right</span>
            </button>
            <div id="nav-feedback" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('all-messages') }}" class="hover:text-primary {{ $page == 'all-messages' ? 'text-primary font-semibold' : '' }}">View Messages</a>
                <a href="{{ asset('send-message') }}" class="hover:text-primary {{ $page == 'send-message' ? 'text-primary font-semibold' : '' }}">Send Message</a>
            </div>
        </div>
        <?php } ?>

        <?php if($_modules->system_config == 1){ ?>
        <!-- System Config -->
        <div class="nav-group">
            <button onclick="toggleNav('nav-config')" class="w-full text-on-surface-variant hover:text-on-surface px-4 py-3 mx-2 transition-colors flex items-center justify-between hover:bg-surface-container-high rounded-lg group">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined">settings</span>
                    <span>System Config</span>
                </div>
                <span class="material-symbols-outlined text-[16px] transition-transform" id="icon-nav-config">chevron_right</span>
            </button>
            <div id="nav-config" class="hidden flex-col pl-12 pr-4 py-2 gap-2 text-sm text-on-surface-variant">
                <a href="{{ asset('transaction-alert-activation') }}" class="hover:text-primary {{ $page == 'transaction-alert-activation' ? 'text-primary font-semibold' : '' }}">Alert Activation</a>
                <a href="{{ asset('reset-secret') }}" class="hover:text-primary {{ $page == 'reset-secret' ? 'text-primary font-semibold' : '' }}">Reset Secret</a>
                <a href="{{ asset('password-update') }}" class="hover:text-primary {{ $page == 'password-update' ? 'text-primary font-semibold' : '' }}">PIN Update</a>
                <a href="{{ asset('update-verification') }}" class="hover:text-primary {{ $page == 'update-verification' ? 'text-primary font-semibold' : '' }}">Verification Info</a>
            </div>
        </div>
        <?php } ?>

    </div>

    <!-- CTA & Footer -->
    <div class="px-4 mt-4 mb-4">
        <div class="bg-surface-container p-4 rounded-2xl flex flex-col items-center text-center">
            <div class="w-12 h-12 bg-primary-container rounded-full flex items-center justify-center text-primary mb-3">
                <span class="material-symbols-outlined fill">shield_lock</span>
            </div>
            <h4 class="text-headline-sm font-headline-sm text-on-surface mb-1">Secure Banking</h4>
            <p class="text-label-caps font-label-caps text-on-surface-variant mb-3 lowercase normal-case">Your security is our priority</p>
        </div>
    </div>
</nav>

<script>
    function toggleNav(id) {
        const el = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        if (el.classList.contains('hidden')) {
            el.classList.remove('hidden');
            el.classList.add('flex');
            icon.classList.add('rotate-90');
        } else {
            el.classList.add('hidden');
            el.classList.remove('flex');
            icon.classList.remove('rotate-90');
        }
    }
</script>