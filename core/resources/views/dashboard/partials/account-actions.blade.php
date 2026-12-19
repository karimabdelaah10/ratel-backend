{{-- suspend / reactivate and reset password for one account. $account, $canStatus, $canReset --}}
@if($canStatus || $canReset)
  <div class="acct-actions">
    @if($canStatus && $account->status->value === 'active')
      @include('dashboard.partials.suspend-sheet', ['account' => $account])
    @elseif($canStatus && $account->status->value === 'suspended')
      <form method="post" action="{{ route('dashboard.accounts.reactivate', $account) }}">@csrf
        <button class="btn gold">إعادة تفعيل الحساب</button></form>
    @endif
    @if($canReset)
      <form method="post" action="{{ route('dashboard.accounts.reset-password', $account) }}" onsubmit="return confirm('هيتعمل كلمة مرور جديدة{{ $account->children()->exists() ? ' لكل الأسرة' : '' }} وتتعرض مرة واحدة بس. كمّل؟')">@csrf
        <button class="btn ghost">إعادة تعيين كلمة المرور</button></form>
    @endif
  </div>
@endif
