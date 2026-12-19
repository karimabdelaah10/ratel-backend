{{-- «توقيف الحساب»: the button + its confirm step. $account, optional $small. Desktop: a centred card. Phones: a bottom sheet (rendered at the end of the page). --}}
@php
  $sid = 'suspend-'.$account->id;
  $impact = \App\Support\SuspensionImpact::of($account);
  $isTeacher = $account->hasRole('teacher');
  $reopen = (int) old('_suspend') === $account->id && $errors->any();
@endphp
<button type="button" @class(['btn ghost danger', 'sm' => ! empty($small)]) data-confirm-open="{{ $sid }}" aria-haspopup="dialog">{{ ! empty($small) ? 'توقيف' : 'توقيف الحساب' }}</button>
@push('sheets')
  <section class="card confirm-sheet" id="{{ $sid }}" aria-labelledby="{{ $sid }}-t" @if($reopen) data-open-on-load @endif>
    <span class="sheet-grab" aria-hidden="true"></span>
    <div class="card-head"><h2 id="{{ $sid }}-t">توقيف حساب {{ $account->name }}؟</h2>
      <button type="button" class="icon sheet-close" data-confirm-close aria-label="إغلاق"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button></div>
    <p class="muted small">مش هيعرف يسجّل دخول لحد ما تعيد تفعيل الحساب.</p>
    @if($impact['councils'] !== null)
      <dl class="kv confirm-impact">
        <dt>{{ $isTeacher ? 'مجالس شغّالة' : 'مجالس شغّالة هو فيها' }}</dt><dd class="num">{{ $impact['councils'] }}</dd>
        @if($impact['halaqas'] !== null)<dt>حلقات جاية</dt><dd class="num">{{ $impact['halaqas'] }}</dd>@endif
      </dl>
    @endif
    <form method="post" action="{{ route('dashboard.accounts.suspend', $account) }}">@csrf
      <input type="hidden" name="_suspend" value="{{ $account->id }}">
      <label class="field"><span>السبب <small class="muted">اختياري · بيتسجّل في سجل التغييرات</small></span>
        <textarea name="reason" rows="3" maxlength="500">{{ $reopen ? old('reason') : '' }}</textarea></label>
      <div class="confirm-actions">
        <button class="btn danger-solid">تأكيد التوقيف</button>
        <button type="button" class="btn ghost" data-confirm-close>إلغاء</button>
      </div>
    </form>
  </section>
@endpush
