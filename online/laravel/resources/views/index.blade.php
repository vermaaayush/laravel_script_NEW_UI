<!-- Header -->
@include('header')
<!-- Sidebar -->
@include('sidebar')
<!-- top navbar -->
@include('topNav')

@php
    $user_id = session()->get('user_id');

    $trans_data = DB::table('transactions')
    ->where('user_id', $user_id)
    ->orderBy('created_at', 'desc')
    ->take(10)
    ->get();

    $wallets = DB::table('wallets')->where('user_id', $user_id)->get();

    $walletData = [
        'btc' => [
            'wallet' => $wallets->where('currency', 'btc')->first(),
            'fund' => $btc_fund ?? 0
        ],
        'eth' => [
            'wallet' => $wallets->where('currency', 'eth')->first(),
            'fund' => $eth_fund ?? 0
        ],
        'usdt' => [
            'wallet' => $wallets->where('currency', 'usdttrc20')->first(),
            'fund' => $usdt_fund ?? 0
        ],
    ];
@endphp

<div class="max-w-7xl mx-auto w-full">
    <!-- Ticker Tape -->
    <div class="mb-8 rounded-xl overflow-hidden border border-surface-container-high bg-surface-container-lowest">
        <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
                "symbols": [
                    {"proName": "BITSTAMP:BTCUSD", "title": "Bitcoin"},
                    {"description": "BTC", "proName": "CME:BTC1!"},
                    {"description": "ETH", "proName": "MARKETSCOM:ETHEREUM"},
                    {"description": "ETHF", "proName": "CME:ETH1!"},
                    {"description": "USDT", "proName": "CRYPTOCAP:USDT"},
                    {"description": "USDT.D", "proName": "CRYPTOCAP:USDT.D"}
                ],
                "showSymbolLogo": true,
                "isTransparent": true,
                "displayMode": "adaptive",
                "colorTheme": "light",
                "locale": "en"
            }
            </script>
        </div>
    </div>

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-lg">
        <div>
            <h1 class="text-display-lg font-display-lg text-on-surface mb-xs">Dashboard</h1>
            <p class="text-body-lg font-body-lg text-on-surface-variant">Welcome back, {{ Session::get('cust_name') }}</p>
        </div>
        <div class="flex items-center gap-sm">
            <a href="{{ asset('account-statement') }}" class="bg-surface-container-high text-on-surface px-4 py-2 rounded-lg font-semibold hover:bg-surface-container-highest transition-colors flex items-center gap-xs">
                <span class="material-symbols-outlined text-[18px]">visibility</span>
                View Statement
            </a>
            <a href="{{ asset('own-account-transfer') }}" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-semibold hover:opacity-90 transition-opacity flex items-center gap-xs">
                <span class="material-symbols-outlined text-[18px]">add</span>
                New Transfer
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-base mb-xl">
        <!-- Balance -->
        <div class="bg-gradient-to-r from-[#b34020] to-[#8a3118] rounded-2xl p-6 lg:p-8 flex flex-col justify-between border border-[#8a3118]/30 shadow-lg relative overflow-hidden group col-span-1 lg:col-span-2">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end w-full gap-6 relative z-10 h-full">
                <div class="flex flex-col gap-1">
                    <span class="text-[15px] text-[#ffebe4]/90 font-medium tracking-wide">Available Balance</span>
                    <div class="flex items-baseline gap-1 mt-1">
                        <span class="text-2xl text-[#ffebe4]/80 tracking-wide"><?php echo $currency ?? 'CAD'; ?></span>
                        <span class="text-[42px] leading-tight font-bold text-white tracking-tight" id="total_balance"><?php echo number_format($balance ?? 0, 2, '.', ','); ?></span>
                    </div>
                    <div class="flex items-center gap-1.5 text-[#10b981] mt-2 text-sm font-medium">
                        <span class="material-symbols-outlined text-[16px] font-bold">north_east</span>
                        <span>+1.2% vs last month</span>
                    </div>
                </div>

                <div class="flex gap-10 md:pb-3">
                    <div class="flex flex-col gap-1.5">
                        <span class="text-[13px] text-[#ffebe4]/70 font-semibold tracking-wide">Ledger Balance</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-base text-[#ffebe4]/90"><?php echo $currency ?? 'CAD'; ?></span>
                            <span class="text-[22px] text-white font-medium"><?php echo number_format($balance ?? 0, 2, '.', ','); ?></span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <span class="text-[13px] text-[#ffebe4]/70 font-semibold tracking-wide">Holds</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-base text-[#ffebe4]/90"><?php echo $currency ?? 'CAD'; ?></span>
                            <span class="text-[22px] text-white font-medium">0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Quick Info -->
        <div class="bg-surface-container-lowest rounded-2xl p-6 lg:p-8 flex flex-col justify-between border border-surface-container-high soft-shadow relative overflow-hidden group">
            <div class="flex flex-col gap-4 h-full justify-center">
                
                <!-- Account Type -->
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-on-surface-variant flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] text-secondary">category</span>
                        </div>
                        Account Type
                    </span>
                    <span class="text-base font-bold text-on-surface"><?php echo $actype ?? ''; ?></span>
                </div>
                
                <div class="h-px w-full bg-surface-container-highest/50 my-1"></div>

                <!-- Payment Due -->
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-on-surface-variant flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-error/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] text-error">event_upcoming</span>
                        </div>
                        Payment Due Today
                    </span>
                    <span class="text-base font-bold text-on-surface"><?php echo $currency ?? '$'; ?><?php echo number_format($pay_due ?? 0, 2, '.', ','); ?></span>
                </div>

                <div class="h-px w-full bg-surface-container-highest/50 my-1"></div>

                <!-- Crypto Wallet -->
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-on-surface-variant flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-tertiary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] text-tertiary">wallet</span>
                        </div>
                        Live Crypto Wallet
                    </span>
                    <span class="text-base font-bold text-on-surface" id="total_live_wallet_balance">$0.00</span>
                </div>

            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-base">
        <!-- Left Column: Charts -->
        <div class="lg:col-span-2 flex flex-col gap-base">
            <!-- Market Overview Chart -->
            <div class="bg-surface-container-lowest rounded-2xl p-lg border border-surface-container-high soft-shadow h-[500px]">
                <h3 class="text-title-lg font-title-lg font-bold text-on-surface mb-4">Market Overview</h3>
                <div class="h-[calc(100%-2rem)] w-full rounded-lg overflow-hidden">
                    <iframe scrolling="no" allowtransparency="true" frameborder="0" src="https://s.tradingview.com/embed-widget/market-overview/?locale=en#%7B%22colorTheme%22%3A%22light%22%2C%22dateRange%22%3A%2212m%22%2C%22showChart%22%3Atrue%2C%22largeChartUrl%22%3A%22%22%2C%22isTransparent%22%3Atrue%2C%22width%22%3A%22100%25%22%2C%22height%22%3A%22100%25%22%2C%22plotLineColorGrowing%22%3A%22rgba(25%2C%20118%2C%20210%2C%201)%22%2C%22plotLineColorFalling%22%3A%22rgba(25%2C%20118%2C%20210%2C%201)%22%2C%22gridLineColor%22%3A%22rgba(240%2C%20243%2C%20250%2C%201)%22%2C%22scaleFontColor%22%3A%22rgba(120%2C%20123%2C%20134%2C%201)%22%2C%22belowLineFillColorGrowing%22%3A%22rgba(33%2C%20150%2C%20243%2C%200.12)%22%2C%22belowLineFillColorFalling%22%3A%22rgba(33%2C%20150%2C%20243%2C%200.12)%22%2C%22symbolActiveColor%22%3A%22rgba(33%2C%20150%2C%20243%2C%200.12)%22%2C%22tabs%22%3A%5B%7B%22title%22%3A%22Indices%22%2C%22symbols%22%3A%5B%7B%22s%22%3A%22FOREXCOM%3ASPXUSD%22%2C%22d%22%3A%22S%26P%20500%22%7D%2C%7B%22s%22%3A%22FOREXCOM%3ANSXUSD%22%2C%22d%22%3A%22Nasdaq%20100%22%7D%2C%7B%22s%22%3A%22FOREXCOM%3ADJI%22%2C%22d%22%3A%22Dow%2030%22%7D%2C%7B%22s%22%3A%22BITSTAMP%3ABTCUSD%22%2C%22d%22%3A%22BTC_USD%22%7D%2C%7B%22s%22%3A%22INDEX%3ANKY%22%2C%22d%22%3A%22Nikkei%20225%22%7D%2C%7B%22s%22%3A%22INDEX%3ADEU30%22%2C%22d%22%3A%22DAX%20Index%22%7D%2C%7B%22s%22%3A%22FOREXCOM%3AUKXGBP%22%2C%22d%22%3A%22FTSE%20100%22%7D%5D%2C%22originalTitle%22%3A%22Indices%22%7D%2C%7B%22title%22%3A%22Commodities%22%2C%22symbols%22%3A%5B%7B%22s%22%3A%22CME_MINI%3AES1!%22%2C%22d%22%3A%22E-Mini%20S%26P%22%7D%2C%7B%22s%22%3A%22CME%3A6E1!%22%2C%22d%22%3A%22Euro%22%7D%2C%7B%22s%22%3A%22COMEX%3AGC1!%22%2C%22d%22%3A%22Gold%22%7D%2C%7B%22s%22%3A%22NYMEX%3ACL1!%22%2C%22d%22%3A%22Crude%20Oil%22%7D%2C%7B%22s%22%3A%22NYMEX%3ANG1!%22%2C%22d%22%3A%22Natural%20Gas%22%7D%2C%7B%22s%22%3A%22CBOT%3AZC1!%22%2C%22d%22%3A%22Corn%22%7D%5D%2C%22originalTitle%22%3A%22Commodities%22%7D%2C%7B%22title%22%3A%22Bonds%22%2C%22symbols%22%3A%5B%7B%22s%22%3A%22CME%3AGE1!%22%2C%22d%22%3A%22Eurodollar%22%7D%2C%7B%22s%22%3A%22CBOT%3AZB1!%22%2C%22d%22%3A%22T-Bond%22%7D%2C%7B%22s%22%3A%22CBOT%3AUB1!%22%2C%22d%22%3A%22Ultra%20T-Bond%22%7D%2C%7B%22s%22%3A%22EUREX%3AFGBL1!%22%2C%22d%22%3A%22Euro%20Bund%22%7D%2C%7B%22s%22%3A%22EUREX%3AFBTP1!%22%2C%22d%22%3A%22Euro%20BTP%22%7D%2C%7B%22s%22%3A%22EUREX%3AFGBM1!%22%2C%22d%22%3A%22Euro%20BOBL%22%7D%5D%2C%22originalTitle%22%3A%22Bonds%22%7D%2C%7B%22title%22%3A%22Forex%22%2C%22symbols%22%3A%5B%7B%22s%22%3A%22FX%3AEURUSD%22%7D%2C%7B%22s%22%3A%22FX%3AGBPUSD%22%7D%2C%7B%22s%22%3A%22FX%3AUSDJPY%22%7D%2C%7B%22s%22%3A%22FX%3AUSDCHF%22%7D%2C%7B%22s%22%3A%22FX%3AAUDUSD%22%7D%2C%7B%22s%22%3A%22FX%3AUSDCAD%22%7D%5D%2C%22originalTitle%22%3A%22Forex%22%7D%5D%2C%22utm_source%22%3A%22divipholio.com%22%2C%22utm_medium%22%3A%22widget%22%2C%22utm_campaign%22%3A%22market-overview%22%7D" style="box-sizing: border-box; height: 100%; width: 100%;"></iframe>
                </div>
            </div>

            <!-- BTC Chart -->
            <div class="bg-surface-container-lowest rounded-2xl p-lg border border-surface-container-high soft-shadow h-[400px]">
                <h3 class="text-title-lg font-title-lg font-bold text-on-surface mb-4">Bitcoin Technicals</h3>
                <div class="h-[calc(100%-2rem)] w-full rounded-lg overflow-hidden">
                    <iframe id="tradingview_6116c" src="https://s.tradingview.com/widgetembed/?frameElementId=tradingview_6116c&amp;symbol=BITSTAMP%3ABTCUSD&amp;interval=D&amp;hidesidetoolbar=0&amp;symboledit=1&amp;saveimage=1&amp;toolbarbg=ffffff&amp;details=1&amp;studies=CMF%40tv-basicstudies%1FIchimokuCloud%40tv-basicstudies%1FMACD%40tv-basicstudies%1FMF%40tv-basicstudies%1FMASimple%40tv-basicstudies%1FPivotPointsHighLow%40tv-basicstudies%1FROC%40tv-basicstudies&amp;theme=light&amp;style=1&amp;timezone=Etc%2FUTC&amp;withdateranges=1&amp;showpopupbutton=1&amp;studies_overrides=%7B%7D&amp;overrides=%7B%7D&amp;enabled_features=%5B%5D&amp;disabled_features=%5B%5D&amp;showpopupbutton=1&amp;locale=en&amp;utm_source=divipholio.com&amp;utm_medium=widget&amp;utm_campaign=chart&amp;utm_term=BITSTAMP%3ABTCUSD" style="width: 100%; height: 100%; margin: 0 !important; padding: 0 !important;" frameborder="0" allowtransparency="true" scrolling="no" allowfullscreen=""></iframe>
                </div>
            </div>
        </div>

        <!-- Right Column: Recent Transactions & Actions -->
        <div class="flex flex-col gap-base">
            <!-- Recent Transactions -->
            <div class="bg-surface-container-lowest rounded-2xl p-lg border border-surface-container-high soft-shadow flex-1">
                <div class="flex justify-between items-center mb-md">
                    <h3 class="text-title-lg font-title-lg font-bold text-on-surface">Recent Transactions</h3>
                    <a href="{{ asset('transactionslist') }}" class="text-primary font-semibold text-sm hover:underline">View All</a>
                </div>
                <div class="flex flex-col gap-0">
                    @if(count($trans_data) > 0)
                        @foreach($trans_data as $tx)
                        <div class="flex items-center justify-between py-3 border-b border-surface-container-high last:border-0 hover:bg-surface-container-lowest transition-colors group px-2 -mx-2 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $tx->type == 'credit' ? 'bg-success-container text-on-success-container' : 'bg-error-container text-on-error-container' }}">
                                    <span class="material-symbols-outlined text-[20px]">{{ $tx->type == 'credit' ? 'arrow_downward' : 'arrow_upward' }}</span>
                                </div>
                                <div>
                                    <p class="text-body-md font-body-md font-semibold text-on-surface line-clamp-1">{{ $tx->description ?? 'Transaction' }}</p>
                                    <p class="text-label-sm font-label-sm text-outline-variant">{{ date('M d, Y', strtotime($tx->created_at)) }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-body-md font-body-md font-bold {{ $tx->type == 'credit' ? 'text-success' : 'text-on-surface' }}">
                                    {{ $tx->type == 'credit' ? '+' : '-' }}{{ $currency ?? '$' }}{{ number_format($tx->amount, 2) }}
                                </p>
                                <p class="text-label-sm font-label-sm text-outline-variant">{{ ucfirst($tx->status ?? 'Completed') }}</p>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="py-8 text-center text-on-surface-variant flex flex-col items-center gap-2">
                            <span class="material-symbols-outlined text-4xl text-surface-container-highest">receipt_long</span>
                            <p>No recent transactions</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-surface-container-lowest rounded-2xl p-lg border border-surface-container-high soft-shadow">
                <h3 class="text-title-lg font-title-lg font-bold text-on-surface mb-md">Quick Actions</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ asset('own-account-transfer') }}" class="flex flex-col items-center justify-center gap-2 p-4 bg-surface-container rounded-xl hover:bg-surface-container-high transition-colors text-on-surface">
                        <span class="material-symbols-outlined text-primary text-2xl">sync_alt</span>
                        <span class="text-sm font-semibold">Transfer</span>
                    </a>
                    <a href="{{ asset('account-statement') }}" class="flex flex-col items-center justify-center gap-2 p-4 bg-surface-container rounded-xl hover:bg-surface-container-high transition-colors text-on-surface">
                        <span class="material-symbols-outlined text-secondary text-2xl">description</span>
                        <span class="text-sm font-semibold">Statement</span>
                    </a>
                    <a href="{{ asset('request-loan') }}" class="flex flex-col items-center justify-center gap-2 p-4 bg-surface-container rounded-xl hover:bg-surface-container-high transition-colors text-on-surface">
                        <span class="material-symbols-outlined text-tertiary text-2xl">account_balance</span>
                        <span class="text-sm font-semibold">Loan</span>
                    </a>
                    <a href="{{ asset('view-cards') }}" class="flex flex-col items-center justify-center gap-2 p-4 bg-surface-container rounded-xl hover:bg-surface-container-high transition-colors text-on-surface">
                        <span class="material-symbols-outlined text-error text-2xl">credit_card</span>
                        <span class="text-sm font-semibold">Cards</span>
                    </a>
                </div>
            </div>

            <div class="rounded-2xl overflow-hidden mt-4 shadow-sm border border-surface-container-high">
                <img src="<?= asset('images/dashboard1.png') ?>" id="imgDash" class="w-full object-cover h-32" />
            </div>
        </div>
    </div>

    <!-- Hidden Crypto Wallet Code -->
    <div style="display:none">
        <div id="crypto-wallets-hidden">
        <?php foreach ($wallets as $wallet):
            $currency = strtolower($wallet->currency);
            if ($currency == 'eth') { $fund = $eth_fund ?? 0; }
            elseif ($currency == 'btc') { $fund = $btc_fund ?? 0; }
            elseif ($currency == 'usdttrc20') { $fund = $usdt_fund ?? 0; }
            else { $fund = 0; }
        ?>
            <span id="amount-{{ $wallet->id }}">{{ $fund }}</span>
            <span id="trade-value-{{ $wallet->id }}"></span>
        <?php endforeach; ?>
        </div>
    </div>

</div> <!-- Close max-w-7xl mx-auto w-full -->
@include('footer')

<script>
  function updatePrices() {
      const apiUrl = "{{ asset('proxy2.php') }}"; 
      fetch(apiUrl)
          .then(response => response.json())
          .then(data => {
              let totalBalance = 0;

              <?php foreach ($wallets as $wallet): ?>
                  (function() {
                      const currencyType = "{{ strtolower($wallet->currency) }}"; 
                      const amount = parseFloat(document.getElementById('amount-{{ $wallet->id }}').textContent || 0);
                      const tradeValueElement = document.getElementById('trade-value-{{ $wallet->id }}');

                      if (currencyType === 'btc' && data.btc_price_in_usd) {
                          const tradeValue = amount * data.btc_price_in_usd;
                          if(tradeValueElement) tradeValueElement.innerHTML = `<span class="${tradeValue > 0 ? 'text-success' : 'text-danger'}">$${tradeValue.toFixed(2)}</span>`;
                          totalBalance += tradeValue;
                      } else if (currencyType === 'eth' && data.ethereum) {
                          const tradeValue = amount * data.ethereum.usd;
                          if(tradeValueElement) tradeValueElement.innerHTML = `<span class="${tradeValue > 0 ? 'text-success' : 'text-danger'}">$${tradeValue.toFixed(2)}</span>`;
                          totalBalance += tradeValue;
                      } else if (currencyType === 'usdttrc20') {
                          const tradeValue = amount;
                          if(tradeValueElement) tradeValueElement.innerHTML = `<span class="${tradeValue > 0 ? 'text-success' : 'text-danger'}">$${tradeValue.toFixed(2)}</span>`;
                          totalBalance += tradeValue;
                      }
                  })();
              <?php endforeach; ?>

              const totalBalanceElement = document.getElementById('total_live_wallet_balance');
              if (totalBalanceElement) {
                  let availableBalance = parseFloat("<?php echo $balance ?? 0; ?>");
                  let total_balance = (totalBalance + availableBalance).toFixed(2);
                  
                  const totalBalanceSpan = document.getElementById('total_balance');
                  if(totalBalanceSpan) totalBalanceSpan.innerText = parseFloat(total_balance).toLocaleString('en-US', {minimumFractionDigits: 2});
                  
                  totalBalanceElement.innerHTML = `$${totalBalance.toLocaleString('en-US', {minimumFractionDigits: 2})}`;
              }
          })
          .catch(error => console.error('Error fetching data:', error));
  }

  window.onload = function() {
      updatePrices();
      setInterval(updatePrices, 10000); 
  };
</script>

<script type="text/javascript">
function changeRandomimage() {
    var imageArray = ["<?php echo asset('images/dashboard1.png') ?>","<?php echo asset('images/dashboard2.png') ?>"];
    var randomImage = Math.floor(Math.random() * imageArray.length);
    const imgEl = document.getElementById('imgDash');
    if(imgEl) {
        imgEl.src = imageArray[randomImage];
    }
}
changeRandomimage();
</script>