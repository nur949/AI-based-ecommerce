@extends('admin.layout')
@section('title', 'Import products')
@section('pretitle', 'Products')

@section('content')
<div class="row row-cards">
    <div class="col-lg-5">
        <form class="card" method="POST" action="{{ route('admin.products.import.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="card-header"><h3 class="card-title">Upload a CSV</h3></div>
            <div class="card-body">
                <p class="text-secondary small">One product per row. Images are downloaded from the links in <code>image_url</code> and <code>gallery_urls</code>, resized and saved as WebP. A row with an existing SKU (or the same name) updates that product.</p>
                <div class="mb-3">
                    <label class="form-label required" for="file">CSV file</label>
                    <input class="form-control" id="file" name="file" type="file" accept=".csv,text/csv" required>
                    <small class="form-hint">Up to 20 MB. From Excel: File &gt; Save As &gt; CSV UTF-8.</small>
                </div>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" name="replace_images" value="1">
                    <span class="form-check-label">Replace images of products that already exist</span>
                </label>
            </div>
            <div class="card-footer d-flex flex-wrap gap-2">
                <button class="btn btn-primary">Start import</button>
                <a href="{{ route('admin.products.import.template') }}" class="btn btn-outline-secondary">Download template</a>
            </div>
        </form>

        <div class="card mt-3">
            <div class="card-header"><h3 class="card-title">Columns</h3></div>
            <div class="card-body small">
                <p class="mb-2"><b>Required:</b> <code>name</code>, <code>price</code>, and <code>image_url</code> for new products.</p>
                <p class="mb-2"><b>Optional:</b> @foreach (array_diff($columns, ['name', 'price', 'image_url']) as $c)<code>{{ $c }}</code>@if (! $loop->last), @endif @endforeach</p>
                <ul class="mb-0 ps-3 text-secondary">
                    <li><code>gallery_urls</code>: several links separated by <code>|</code>.</li>
                    <li><code>skin_types</code>: comma list of oily, dry, combination, sensitive, acne-prone, all.</li>
                    <li>Missing brands and categories are created. <code>active</code> 0 hides the product.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        @if ($run = request('run') ? $imports->firstWhere('id', (int) request('run')) : null)
            <div class="card mb-3" id="import-run" data-url="{{ route('admin.products.import.run', $run) }}">
                <div class="card-header"><h3 class="card-title">Importing {{ $run->original_name }}</h3></div>
                <div class="card-body">
                    <div class="progress mb-2" style="height:10px"><div class="progress-bar" id="import-bar" style="width:0%"></div></div>
                    <p class="mb-1" id="import-count">Starting...</p>
                    <ul class="small text-danger mb-0 ps-3" id="import-errors"></ul>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header"><h3 class="card-title">Recent imports</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>File</th><th class="text-end">Rows</th><th class="text-end">New</th><th class="text-end">Updated</th><th class="text-end">Failed</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($imports as $im)
                        <tr>
                            <td class="small">{{ $im->original_name }}<div class="text-secondary">{{ dhaka_time($im->created_at) }}{{ $im->user ? ' / '.$im->user->name : '' }}</div></td>
                            <td class="text-end">{{ $im->processed }}/{{ $im->total }}</td>
                            <td class="text-end">{{ $im->created }}</td>
                            <td class="text-end">{{ $im->updated }}</td>
                            <td class="text-end {{ $im->failed ? 'text-danger' : '' }}">{{ $im->failed }}</td>
                            <td>
                                @if ($im->isDone())<span class="badge bg-green-lt">Done</span>
                                @else<a href="{{ route('admin.products.import', ['run' => $im->id]) }}" class="badge bg-yellow-lt">Continue</a>@endif
                            </td>
                        </tr>
                        @if ($im->errors)
                            <tr><td colspan="6" class="small text-secondary pt-0"><details><summary>{{ count($im->errors) }} problems</summary><ul class="mb-0 ps-3">@foreach (array_slice($im->errors, 0, 30) as $err)<li>{{ $err }}</li>@endforeach</ul></details></td></tr>
                        @endif
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-5">No imports yet. Download the template, fill it in and upload it.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  var box = document.getElementById('import-run');
  if (!box) return;
  var token = document.querySelector('meta[name="csrf-token"]').content;
  var bar = document.getElementById('import-bar'), count = document.getElementById('import-count'), list = document.getElementById('import-errors');
  function step() {
    fetch(box.dataset.url, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (d) {
        var pct = d.total ? Math.round(d.processed / d.total * 100) : 100;
        bar.style.width = pct + '%';
        count.textContent = d.processed + ' of ' + d.total + ' rows: ' + d.created + ' new, ' + d.updated + ' updated, ' + d.failed + ' failed' + (d.done ? '. Finished.' : '...');
        list.innerHTML = '';
        (d.errors || []).forEach(function (e) { var li = document.createElement('li'); li.textContent = e; list.appendChild(li); });
        if (!d.done) setTimeout(step, 200);
      })
      .catch(function (e) { count.textContent = 'Paused (' + e.message + '). Reload the page to continue where it stopped.'; });
  }
  step();
})();
</script>
@endpush
