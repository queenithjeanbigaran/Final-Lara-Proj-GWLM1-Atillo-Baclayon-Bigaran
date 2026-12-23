<x-app-layout>
<x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Catalog</span><h1>Book categories</h1></div></x-slot>
@include('member2.partials.form-styles')
<div class="page-heading"><p class="eyebrow">MEMBER 2 · RUBIE JANE BACLAYON</p><h2>Book categories</h2><p class="module-muted">Organize the catalog with clear, reusable book categories.</p></div>
@include('member2.partials.flash')
<div class="module-toolbar">
<form class="module-search" method="GET" action="{{ route('book-categories.index') }}" data-live-search>
<input class="form-input" type="search" name="q" value="{{ $q }}" placeholder="Search book categories..." aria-label="Search book categories" autocomplete="off">
<button class="btn-secondary" type="submit">Search</button>
</form>
<a class="btn-primary" href="{{ route('book-categories.create') }}">+ Add category</a>
</div>
<div id="module-results" class="module-card">
<div class="module-table-wrap"><table class="module-table"><thead><tr><th>Category</th><th>Books</th><th>Actions</th></tr></thead><tbody>
@forelse($categories as $item)
<tr>
<td><strong>{{ $item->name }}</strong></td><td>{{ $item->books_count }}</td>
<td><div class="module-actions">
<a class="text-link" href="{{ route('book-categories.show', $item) }}">View</a>
<a class="text-link" href="{{ route('book-categories.edit', $item) }}">Edit</a>
@can('delete-records')
<form method="POST" action="{{ route('book-categories.destroy', $item) }}" onsubmit="return confirm('Delete this record? This action cannot be undone.')">@csrf @method('DELETE')
<button class="text-link" type="submit" style="border:0;background:none;padding:0;color:#b84e42">Delete</button></form>
@endcan
</div></td></tr>
@empty<tr><td colspan="3" class="module-empty">No records found. Add your first record to get started.</td></tr>
@endforelse
</tbody></table></div>
<div class="module-pagination">{{ $categories->links() }}</div>
</div>
<script>
document.addEventListener('DOMContentLoaded',()=>{
 const form=document.querySelector('[data-live-search]'); if(!form)return;
 const input=form.querySelector('input[name="q"]'); let timer;
 input.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(async()=>{
  const url=new URL(form.action,window.location.origin);url.searchParams.set('q',input.value);
  try{const response=await fetch(url,{headers:{'X-Requested-With':'XMLHttpRequest'}});if(!response.ok)return;
   const html=await response.text();const doc=new DOMParser().parseFromString(html,'text/html');const next=doc.querySelector('#module-results');const current=document.querySelector('#module-results');if(next&&current)current.replaceWith(next);
   history.replaceState(null,'',url);
  }catch(error){/* Standard GET search remains available if fetch is unavailable. */}
 },300);});
});
</script>
</x-app-layout>
