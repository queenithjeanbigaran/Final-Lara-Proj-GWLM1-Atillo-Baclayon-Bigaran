<x-app-layout>
<x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Catalog</span><h1>Library members</h1></div></x-slot>
@include('member2.partials.form-styles')
<div class="page-heading"><p class="eyebrow">MEMBER 2 · RUBIE JANE BACLAYON</p><h2>Library members</h2><p class="module-muted">Register and maintain student and instructor patron records.</p></div>
@include('member2.partials.flash')
<div class="module-toolbar">
<form class="module-search" method="GET" action="{{ route('library-members.index') }}" data-live-search>
<input class="form-input" type="search" name="q" value="{{ $q }}" placeholder="Search library members..." aria-label="Search library members" autocomplete="off">
<button class="btn-secondary" type="submit">Search</button>
</form>
<a class="btn-primary" href="{{ route('library-members.create') }}">+ Add member</a>
</div>
<div id="module-results" class="module-card">
<div class="module-table-wrap"><table class="module-table"><thead><tr><th>Member</th><th>Email</th><th>Contact</th><th>Type</th><th>Actions</th></tr></thead><tbody>
@forelse($members as $item)
<tr>
<td><strong>{{ $item->full_name }}</strong><div class="module-muted">{{ $item->member_code }}</div></td><td>{{ $item->email }}</td><td>{{ $item->contact_number ?: "—" }}</td><td>{{ $item->memberType->name }}</td>
<td><div class="module-actions">
<a class="text-link" href="{{ route('library-members.show', $item) }}">View</a>
<a class="text-link" href="{{ route('library-members.edit', $item) }}">Edit</a>
@can('delete-records')
<form method="POST" action="{{ route('library-members.destroy', $item) }}" onsubmit="return confirm('Delete this record? This action cannot be undone.')">@csrf @method('DELETE')
<button class="text-link" type="submit" style="border:0;background:none;padding:0;color:#b84e42">Delete</button></form>
@endcan
</div></td></tr>
@empty<tr><td colspan="5" class="module-empty">No records found. Add your first record to get started.</td></tr>
@endforelse
</tbody></table></div>
<div class="module-pagination">{{ $members->links() }}</div>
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
