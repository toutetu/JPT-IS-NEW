{{--
  本番（Laravel Cloud 等）ではデプロイのたびに storage/app/public が空に近い状態になりやすく、
  storage:link だけでは画像が消えます。固定のマニュアル画像は public/images/manual/ にコミットしてください。
  互換のため、storage 経由（storage:link 済み）のパスもフォールバックします。
--}}
@php
    $inPublic = 'images/manual/' . $file;
    $absPublic = public_path($inPublic);
    $inStorage = 'storage/manual/' . $file;
    $absStorage = public_path($inStorage);
@endphp
@if (is_file($absPublic))
    <img src="{{ asset($inPublic) }}" alt="{{ $alt }}" class="img-fluid border border-3 {{ $border ?? 'border-primary' }} mb-3 shadow-sm">
@elseif (is_file($absStorage))
    <img src="{{ asset($inStorage) }}" alt="{{ $alt }}" class="img-fluid border border-3 {{ $border ?? 'border-primary' }} mb-3 shadow-sm">
@else
    <div class="alert alert-light border mb-3 py-2" role="note">
        <small class="text-muted">
            マニュアル画像（<code>{{ $file }}</code>）が見つかりません。
            本番ではリポジトリの <code>public/images/manual/{{ $file }}</code> に配置してデプロイしてください（Laravel Cloud でデプロイ後も消えません）。
            ローカル開発では <code>storage/app/public/manual/</code> ＋ <code>php artisan storage:link</code> でも利用できます。
        </small>
    </div>
@endif
