@php
    $relative = 'storage/manual/' . $file;
    $absolute = public_path($relative);
@endphp
@if (is_file($absolute))
    <img src="{{ asset($relative) }}" alt="{{ $alt }}" class="img-fluid border border-3 {{ $border ?? 'border-primary' }} mb-3 shadow-sm">
@else
    <div class="alert alert-light border mb-3 py-2" role="note">
        <small class="text-muted">マニュアル画像（<code>{{ $file }}</code>）が見つかりません。本番・ローカルでは <code>storage/app/public/manual/</code> に配置し、<code>php artisan storage:link</code> を実行してください。</small>
    </div>
@endif
